<?php

declare(strict_types=1);

class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo === null) {
            $dbFile = __DIR__ . '/../data/app.db';
            $dir = dirname($dbFile);
            if (!is_dir($dir)) {
                mkdir($dir, 0777, true);
            }

            try {
                $pdo = new PDO('sqlite:' . $dbFile);
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
                $pdo->exec('PRAGMA foreign_keys = ON;');
            } catch (PDOException $e) {
                die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
            }

            self::$pdo = $pdo;
            self::migrate($pdo);
        }
        return self::$pdo;
    }

    private static function migrate(PDO $pdo): void
    {
        $pdo->exec(<<<'SQL'
            CREATE TABLE IF NOT EXISTS users (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                email TEXT NOT NULL UNIQUE,
                slug TEXT NOT NULL UNIQUE,
                password TEXT NOT NULL,
                created_at TEXT NOT NULL DEFAULT (datetime('now'))
            );
        SQL);

        $pdo->exec(<<<'SQL'
            CREATE TABLE IF NOT EXISTS feedback (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                recipient_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
                message TEXT NOT NULL,
                created_at TEXT NOT NULL DEFAULT (datetime('now')),
                read_at TEXT,
                ip_hash TEXT
            );
        SQL);

        $pdo->exec('CREATE INDEX IF NOT EXISTS idx_feedback_recipient ON feedback(recipient_id, created_at DESC);');

        self::migrateLegacy($pdo);
    }

    /**
     * One-shot import of the old JSON files. Runs only when the users table is empty
     * so re-running the app never duplicates data. Legacy passwords keep working
     * because we copy the bcrypt hash verbatim.
     */
    private static function migrateLegacy(PDO $pdo): void
    {
        $count = (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn();
        if ($count > 0) {
            return;
        }

        $usersFile = __DIR__ . '/../data/users.json';
        $feedbackFile = __DIR__ . '/../feedback.json';

        $insert = $pdo->prepare(
            'INSERT INTO users (name, email, slug, password) VALUES (:name, :email, :slug, :password)'
        );
        $insertFeedback = $pdo->prepare(
            'INSERT INTO feedback (recipient_id, message, created_at) VALUES (:rid, :msg, :ts)'
        );

        $firstUserId = null;

        if (is_readable($usersFile)) {
            $raw = file_get_contents($usersFile);
            $users = json_decode($raw ?: '[]', true) ?: [];
            foreach ($users as $u) {
                if (empty($u['email']) || empty($u['password'])) {
                    continue;
                }
                $slug = bin2hex(random_bytes(4));
                $insert->execute([
                    ':name'     => $u['name'] ?? 'Anonymous',
                    ':email'    => $u['email'],
                    ':slug'     => $slug,
                    ':password' => $u['password'], // already bcrypt; reuse it
                ]);
                $firstUserId = $firstUserId ?? (int) $pdo->lastInsertId();
            }
        }

        if ($firstUserId !== null && is_readable($feedbackFile)) {
            $raw = file_get_contents($feedbackFile);
            $items = json_decode($raw ?: '[]', true) ?: [];
            foreach ($items as $item) {
                $msg = trim((string) ($item['feedback'] ?? ''));
                if ($msg === '') {
                    continue;
                }
                $insertFeedback->execute([
                    ':rid' => $firstUserId,
                    ':msg' => $msg,
                    ':ts'  => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }
}
