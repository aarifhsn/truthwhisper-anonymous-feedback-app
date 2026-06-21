<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$user = new User();
$feedback = new Feedback();

$slug = isset($_GET['u']) ? trim((string) $_GET['u']) : '';
$recipient = $slug !== '' ? $feedback->findRecipientBySlug($slug) : null;

$error = isset($_GET['error']) ? sanitize($_GET['error']) : null;
$maxLen = Feedback::maxLength();

$title = $recipient ? ('Send feedback to ' . $recipient['name']) : 'Feedback';
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>

<main class="mx-auto flex min-h-[calc(100vh-9rem)] w-full max-w-lg flex-col justify-center px-6 py-12">
    <?php if (!$recipient): ?>
        <div class="animate-fade-in-up rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-xl shadow-slate-200/50 dark:border-slate-800 dark:bg-slate-900 dark:shadow-none">
            <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-rose-50 dark:bg-rose-500/10">
                <svg class="h-6 w-6 text-rose-500" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" /></svg>
            </div>
            <h1 class="mt-4 text-xl font-bold text-slate-900 dark:text-white">Invalid feedback link</h1>
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">This link is broken or the account no longer exists.</p>
            <a href="index.php" class="mt-6 inline-flex rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500">Go home</a>
        </div>
    <?php else: ?>
        <div class="animate-fade-in-up rounded-2xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/50 dark:border-slate-800 dark:bg-slate-900 dark:shadow-none">
            <div class="text-center">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> 100% anonymous
                </span>
                <h1 class="mt-4 text-2xl font-extrabold text-slate-900 dark:text-white">
                    Send feedback to <?= e($recipient['name']) ?>
                </h1>
                <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">They'll never know who wrote this. Be honest, be kind.</p>
            </div>

            <?php if ($error): ?>
                <div class="mt-6 rounded-lg bg-rose-50 px-4 py-3 text-center text-sm font-medium text-rose-600 dark:bg-rose-500/10 dark:text-rose-400">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form class="mt-6 space-y-4" action="store_feedback.php" method="POST">
                <?= csrf_field() ?>
                <input type="hidden" name="u" value="<?= e($recipient['slug']) ?>">
                <!-- Honeypot: bots fill this; humans never see it -->
                <div class="hidden" aria-hidden="true">
                    <label>Leave this empty <input type="text" name="website" tabindex="-1" autocomplete="off"></label>
                </div>
                <div>
                    <label for="feedback" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Your message</label>
                    <textarea id="feedback" name="feedback" rows="7" required maxlength="<?= $maxLen ?>" data-char-count
                        placeholder="Share your honest thoughts…"
                        class="mt-1.5 block w-full rounded-lg border-0 bg-slate-50 px-3 py-2.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-indigo-500 dark:bg-slate-800 dark:text-white dark:ring-slate-700"></textarea>
                    <div class="mt-1 text-right text-xs text-slate-400" data-char-counter></div>
                </div>
                <button type="submit"
                    class="flex w-full justify-center rounded-lg bg-indigo-600 px-3 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                    Send anonymously
                </button>
            </form>
        </div>
    <?php endif; ?>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
