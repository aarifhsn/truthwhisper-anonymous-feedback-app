<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$user = new User();

$title = 'Anonymous feedback — share your truth';
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';

$cta = $user->isLoggedIn() ? 'dashboard.php' : 'register.php';
$ctaLabel = $user->isLoggedIn() ? 'Open dashboard' : 'Create your free account';
?>

<main class="relative overflow-hidden">
    <div class="absolute inset-x-0 -top-24 -z-10 flex justify-center">
        <div
            class="h-[480px] w-[480px] rounded-full bg-gradient-to-br from-indigo-300/40 via-sky-300/30 to-emerald-300/40 blur-3xl dark:from-indigo-500/20 dark:via-sky-500/10 dark:to-emerald-500/20">
        </div>
    </div>

    <section class="mx-auto max-w-6xl px-6 pb-20 pt-16 text-center sm:pt-24 lg:px-8">
        <span
            class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white/80 px-3 py-1 text-xs font-medium text-slate-600 shadow-sm backdrop-blur dark:border-slate-800 dark:bg-slate-900/80 dark:text-slate-300">
            Built for honest conversations
        </span>
        <h1 class="mt-6 text-4xl font-extrabold tracking-tight text-slate-900 sm:text-6xl dark:text-white">
            Anonymous feedback
            <span
                class="block bg-gradient-to-r from-indigo-600 via-sky-500 to-emerald-500 bg-clip-text text-transparent">made
                simple.</span>
        </h1>
        <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-slate-600 dark:text-slate-400">
            Get your own private link, share it anywhere, and receive honest, anonymous feedback.
            No accounts for your senders, no awkward conversations.
        </p>
        <div class="mt-8 flex flex-col items-center justify-center gap-3 sm:flex-row">
            <a href="<?= e($cta) ?>"
                class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">
                <?= e($ctaLabel) ?>
                <svg class="ml-1.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
            </a>
            <a href="login.php"
                class="inline-flex items-center justify-center rounded-lg px-6 py-3 text-sm font-semibold text-slate-700 hover:text-indigo-600 dark:text-slate-300">I
                have an account</a>
        </div>
    </section>

    <section class="mx-auto grid max-w-6xl gap-4 px-6 pb-24 sm:grid-cols-3 lg:px-8">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div
                class="grid h-10 w-10 place-items-center rounded-lg bg-indigo-50 text-indigo-600 dark:bg-indigo-500/10">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M13.19 8.688a4.5 4.5 0 0 1 1.242 7.244l-4.5 4.5a4.5 4.5 0 0 1-6.364-6.364l1.757-1.757m13.35-.622 1.757-1.757a4.5 4.5 0 0 0-6.364-6.364l-4.5 4.5a4.5 4.5 0 0 0 1.242 7.244" />
                </svg>
            </div>
            <h3 class="mt-4 text-lg font-semibold text-slate-900 dark:text-white">Your private link</h3>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Each user gets a unique, unguessable URL that
                routes feedback straight to their inbox.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div
                class="grid h-10 w-10 place-items-center rounded-lg bg-emerald-50 text-emerald-600 dark:bg-emerald-500/10">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <h3 class="mt-4 text-lg font-semibold text-slate-900 dark:text-white">Truly anonymous</h3>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Senders never need an account. IPs are hashed
                before storage so privacy is built in.</p>
        </div>
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="grid h-10 w-10 place-items-center rounded-lg bg-sky-50 text-sky-600 dark:bg-sky-500/10">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                </svg>
            </div>
            <h3 class="mt-4 text-lg font-semibold text-slate-900 dark:text-white">Stay organized</h3>
            <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">Search, filter, mark as read, and track trends
                with at-a-glance stats.</p>
        </div>
    </section>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>