<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$user = new User();
if (!$user->isLoggedIn()) {
    redirect('login.php');
}

$userId = (int) $user->id();
$feedback = new Feedback();

// Handle inbox actions (mark-read / delete) — POST only, CSRF protected.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $valid = csrf_verify($_POST['csrf_token'] ?? null);
    $action = $_POST['action'] ?? '';
    $id = (int) ($_POST['id'] ?? 0);

    if ($valid && $id > 0) {
        if ($action === 'read') {
            $feedback->markRead($id, $userId);
            redirect('dashboard.php?flash=' . urlencode('Marked as read') . '&type=success');
        }
        if ($action === 'delete') {
            $feedback->delete($id, $userId);
            redirect('dashboard.php?flash=' . urlencode('Feedback deleted') . '&type=success');
        }
    }
    redirect('dashboard.php');
}

$me = $user->getCurrentUser();
$slug = $me['slug'] ?? '';
$shareLink = base_url() . '/feedback.php?u=' . $slug;
$items = $feedback->listForUser($userId);
$stats = $feedback->statsFor($userId);

$title = 'Dashboard';
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';

$statCards = [
    ['label' => 'Total feedback', 'value' => $stats['total'],     'accent' => 'text-indigo-600 dark:text-indigo-400'],
    ['label' => 'Unread',         'value' => $stats['unread'],    'accent' => 'text-emerald-600 dark:text-emerald-400'],
    ['label' => 'Last 7 days',    'value' => $stats['last_week'], 'accent' => 'text-sky-600 dark:text-sky-400'],
];
?>

<main class="mx-auto w-full max-w-5xl px-4 py-10 sm:px-6 lg:px-8">
    <div class="flex flex-col gap-1">
        <h1 class="text-2xl font-extrabold text-slate-900 dark:text-white">Your inbox</h1>
        <p class="text-sm text-slate-500 dark:text-slate-400">Anonymous feedback sent to you, newest first.</p>
    </div>

    <!-- Share link -->
    <div class="mt-6 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
        <p class="text-sm font-semibold text-slate-700 dark:text-slate-200">Share your feedback link</p>
        <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Anyone with this link can send you anonymous feedback — no account needed.</p>
        <div class="mt-3 flex flex-col gap-2 sm:flex-row">
            <input readonly value="<?= e($shareLink) ?>"
                class="w-full flex-1 rounded-lg border-0 bg-slate-50 px-3 py-2 font-mono text-sm text-slate-700 ring-1 ring-inset ring-slate-300 dark:bg-slate-800 dark:text-slate-200 dark:ring-slate-700"
                onclick="this.select()">
            <div class="flex gap-2">
                <button type="button" data-copy="<?= e($shareLink) ?>"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5m7.5 10.375H9.375a1.125 1.125 0 0 1-1.125-1.125v-9.25m12 6.625v-1.875a3.375 3.375 0 0 0-3.375-3.375h-1.5a1.125 1.125 0 0 1-1.125-1.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H9.75" /></svg>
                    Copy
                </button>
                <a href="<?= e($shareLink) ?>" target="_blank" rel="noopener"
                    class="inline-flex items-center rounded-lg bg-slate-100 px-3.5 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700">
                    Preview
                </a>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <?php foreach ($statCards as $card): ?>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <p class="text-xs font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400"><?= e($card['label']) ?></p>
                <p class="mt-1 text-3xl font-extrabold <?= $card['accent'] ?>"><?= (int) $card['value'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Search -->
    <?php if (!empty($items)): ?>
        <div class="mt-8">
            <div class="relative">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" /></svg>
                <input type="search" data-search placeholder="Search feedback…"
                    class="w-full rounded-lg border-0 bg-white py-2.5 pl-10 pr-3 text-sm text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 focus:ring-2 focus:ring-inset focus:ring-indigo-500 dark:bg-slate-900 dark:text-white dark:ring-slate-700">
            </div>
        </div>
    <?php endif; ?>

    <!-- Feedback list -->
    <div class="mt-6 space-y-3">
        <?php if (empty($items)): ?>
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white py-16 text-center dark:border-slate-700 dark:bg-slate-900">
                <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-slate-100 dark:bg-slate-800">
                    <svg class="h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75" /></svg>
                </div>
                <p class="mt-4 text-sm font-semibold text-slate-700 dark:text-slate-200">No feedback yet</p>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">Share your link above to start receiving anonymous feedback.</p>
            </div>
        <?php else: ?>
            <p data-search-empty class="hidden rounded-2xl border border-dashed border-slate-300 bg-white py-10 text-center text-sm text-slate-500 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-400">No feedback matches your search.</p>
            <?php foreach ($items as $item): ?>
                <?php $unread = empty($item['read_at']); ?>
                <article data-feedback-item data-text="<?= e($item['message']) ?>"
                    class="animate-fade-in-up rounded-2xl border bg-white p-5 shadow-sm transition dark:bg-slate-900 <?= $unread ? 'border-indigo-200 ring-1 ring-indigo-100 dark:border-indigo-500/40 dark:ring-indigo-500/10' : 'border-slate-200 dark:border-slate-800' ?>">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-2">
                            <?php if ($unread): ?>
                                <span class="inline-flex items-center gap-1 rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/10 dark:text-indigo-300">
                                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span> New
                                </span>
                            <?php endif; ?>
                            <span class="text-xs text-slate-400"><?= e(time_ago($item['created_at'])) ?></span>
                        </div>
                        <div class="flex shrink-0 items-center gap-1">
                            <?php if ($unread): ?>
                                <form method="POST" action="dashboard.php">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="read">
                                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                    <button type="submit" title="Mark as read" class="rounded-md px-2 py-1 text-xs font-medium text-slate-500 hover:bg-slate-100 hover:text-indigo-600 dark:text-slate-400 dark:hover:bg-slate-800">Mark read</button>
                                </form>
                            <?php endif; ?>
                            <form method="POST" action="dashboard.php" data-confirm="Delete this feedback permanently?">
                                <?= csrf_field() ?>
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                <button type="submit" title="Delete" class="rounded-md p-1.5 text-slate-400 hover:bg-rose-50 hover:text-rose-600 dark:hover:bg-slate-800">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" /></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                    <p class="mt-3 whitespace-pre-wrap break-words text-sm leading-relaxed text-slate-700 dark:text-slate-200"><?= e($item['message']) ?></p>
                </article>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
