<?php
/** @var User $user — must be set by the including page */
$loggedIn = isset($user) && $user instanceof User && $user->isLoggedIn();
?>
<header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/80 backdrop-blur dark:border-slate-800 dark:bg-slate-950/80">
    <nav class="mx-auto flex max-w-6xl items-center justify-between p-4 lg:px-8" aria-label="Global">
        <a href="./index.php" class="-m-1.5 flex items-center gap-2 p-1.5">
            <span class="grid h-8 w-8 place-items-center rounded-lg bg-gradient-to-br from-indigo-500 to-sky-400 text-sm font-extrabold text-white">T</span>
            <span class="bg-gradient-to-r from-indigo-600 via-sky-500 to-emerald-500 bg-clip-text text-lg font-extrabold text-transparent">TruthWhisper</span>
        </a>

        <div class="flex items-center gap-2">
            <button type="button" data-theme-toggle aria-label="Toggle dark mode"
                class="grid h-9 w-9 place-items-center rounded-lg text-slate-500 transition hover:bg-slate-100 dark:text-slate-400 dark:hover:bg-slate-800">
                <svg data-theme-icon="light" class="hidden h-5 w-5 dark:block" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" /></svg>
                <svg data-theme-icon="dark" class="block h-5 w-5 dark:hidden" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" /></svg>
            </button>

            <div class="hidden items-center gap-4 sm:flex">
                <?php if ($loggedIn): ?>
                    <span class="text-sm text-slate-500 dark:text-slate-400">Hi, <span class="font-semibold text-slate-700 dark:text-slate-200"><?= e($user->getUserName()) ?></span></span>
                    <a href="dashboard.php" class="text-sm font-semibold text-slate-700 hover:text-indigo-600 dark:text-slate-200">Dashboard</a>
                    <a href="logout.php" class="rounded-lg bg-slate-100 px-3 py-1.5 text-sm font-semibold text-rose-600 transition hover:bg-rose-50 dark:bg-slate-800 dark:hover:bg-slate-700">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="text-sm font-semibold text-slate-700 hover:text-indigo-600 dark:text-slate-200">Log in</a>
                    <a href="register.php" class="rounded-lg bg-indigo-600 px-3.5 py-1.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500">Get started</a>
                <?php endif; ?>
            </div>

            <button type="button" data-menu-toggle aria-label="Open menu"
                class="grid h-9 w-9 place-items-center rounded-lg text-slate-600 hover:bg-slate-100 dark:text-slate-300 dark:hover:bg-slate-800 sm:hidden">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
            </button>
        </div>
    </nav>

    <!-- Mobile menu -->
    <div data-mobile-menu class="hidden border-t border-slate-200 bg-white px-4 pb-4 dark:border-slate-800 dark:bg-slate-950 sm:hidden">
        <div class="flex flex-col gap-1 pt-2">
            <?php if ($loggedIn): ?>
                <span class="px-3 py-2 text-sm text-slate-500 dark:text-slate-400">Hi, <?= e($user->getUserName()) ?></span>
                <a href="dashboard.php" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">Dashboard</a>
                <a href="logout.php" class="rounded-lg px-3 py-2 text-sm font-semibold text-rose-600 hover:bg-rose-50 dark:hover:bg-slate-800">Logout</a>
            <?php else: ?>
                <a href="login.php" class="rounded-lg px-3 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100 dark:text-slate-200 dark:hover:bg-slate-800">Log in</a>
                <a href="register.php" class="rounded-lg bg-indigo-600 px-3 py-2 text-center text-sm font-semibold text-white">Get started</a>
            <?php endif; ?>
        </div>
    </div>
</header>
