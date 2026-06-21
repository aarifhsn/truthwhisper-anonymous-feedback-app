<?php

declare(strict_types=1);

class Feedback
{
    private const MAX_LENGTH = 2000;
    private const RATE_LIMIT_SECONDS = 30;

    private PDO $db;

    public function __construct()
    {
        $this->db = Database::pdo();
    }

    public static function maxLength(): int
    {
        return self::MAX_LENGTH;
    }

    /**
     * Public submit. Returns one of: 'ok' | 'rate_limited' | 'invalid' | 'no_recipient'.
     */
    public function submit(string $slug, string $message, ?string $ip, ?string $honeypot): string
    {
        if (!empty($honeypot)) {
            return 'rate_limited'; // silently drop bot-submitted forms
        }
        $message = trim($message);
        if ($message === '' || mb_strlen($message) > self::MAX_LENGTH) {
            return 'invalid';
        }
        $recipient = $this->findRecipientBySlug($slug);
        if (!$recipient) {
            return 'no_recipient';
        }

        // Session-cooldown rate limit (in addition to honeypot).
        if (isset($_SESSION['last_feedback_ts']) && (time() - (int) $_SESSION['last_feedback_ts']) < self::RATE_LIMIT_SECONDS) {
            return 'rate_limited';
        }
        $_SESSION['last_feedback_ts'] = time();

        $ipHash = $ip ? hash('sha256', $ip . APP_SALT) : null;
        $stmt = $this->db->prepare(
            'INSERT INTO feedback (recipient_id, message, ip_hash) VALUES (:rid, :msg, :ip)'
        );
        $stmt->execute([
            ':rid' => (int) $recipient['id'],
            ':msg' => $message,
            ':ip'  => $ipHash,
        ]);
        return 'ok';
    }

    public function findRecipientBySlug(string $slug): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, slug FROM users WHERE slug = :slug LIMIT 1');
        $stmt->execute([':slug' => $slug]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function listForUser(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT id, message, created_at, read_at FROM feedback
             WHERE recipient_id = :id
             ORDER BY created_at DESC'
        );
        $stmt->execute([':id' => $userId]);
        return $stmt->fetchAll();
    }

    public function statsFor(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN read_at IS NULL THEN 1 ELSE 0 END) AS unread,
                SUM(CASE WHEN created_at >= datetime(\'now\', \'-7 days\') THEN 1 ELSE 0 END) AS last_week
             FROM feedback WHERE recipient_id = :id'
        );
        $stmt->execute([':id' => $userId]);
        $row = $stmt->fetch();
        return [
            'total'     => (int) ($row['total'] ?? 0),
            'unread'    => (int) ($row['unread'] ?? 0),
            'last_week' => (int) ($row['last_week'] ?? 0),
        ];
    }

    public function markRead(int $feedbackId, int $userId): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE feedback SET read_at = datetime(\'now\')
             WHERE id = :id AND recipient_id = :rid AND read_at IS NULL'
        );
        $stmt->execute([':id' => $feedbackId, ':rid' => $userId]);
        return $stmt->rowCount() > 0;
    }

    public function delete(int $feedbackId, int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM feedback WHERE id = :id AND recipient_id = :rid');
        $stmt->execute([':id' => $feedbackId, ':rid' => $userId]);
        return $stmt->rowCount() > 0;
    }
}
