<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$title = 'Thanks for your feedback';
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>

<main class="mx-auto flex min-h-[calc(100vh-9rem)] w-full max-w-md flex-col justify-center px-6 py-12 text-center">
    <div class="animate-fade-in-up rounded-2xl border border-slate-200 bg-white p-10 shadow-xl shadow-slate-200/50 dark:border-slate-800 dark:bg-slate-900 dark:shadow-none">
        <div class="mx-auto grid h-16 w-16 place-items-center rounded-full bg-emerald-50 dark:bg-emerald-500/10">
            <svg class="h-8 w-8 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
        </div>
        <h1 class="mt-5 text-2xl font-extrabold text-slate-900 dark:text-white">Thanks for your feedback!</h1>
        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
            Your message has been sent anonymously. The recipient can read it in their private inbox.
        </p>
        <a href="index.php" class="mt-6 inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-indigo-500">
            Back to TruthWhisper
        </a>
    </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
