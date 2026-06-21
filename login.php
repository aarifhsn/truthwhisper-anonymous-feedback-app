<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$user = new User();
if ($user->isLoggedIn()) {
    redirect('dashboard.php');
}

$loginError = null;
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $loginError = 'Your session expired. Please try again.';
    } else {
        $email = sanitize($_POST['email'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        if ($user->login($email, $password)) {
            redirect('dashboard.php');
        }
        $loginError = 'Invalid email or password.';
    }
}

$flash = isset($_GET['flash']) ? sanitize($_GET['flash']) : null;
$title = 'Log in';
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';
?>

<main class="mx-auto flex min-h-[calc(100vh-9rem)] w-full max-w-md flex-col justify-center px-6 py-12">
    <div class="animate-fade-in-up rounded-2xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/50 dark:border-slate-800 dark:bg-slate-900 dark:shadow-none">
        <h1 class="text-center text-2xl font-extrabold text-slate-900 dark:text-white">Welcome back</h1>
        <p class="mt-1 text-center text-sm text-slate-500 dark:text-slate-400">Log in to read your feedback.</p>

        <?php if ($flash): ?>
            <div class="mt-6 rounded-lg bg-emerald-50 px-4 py-3 text-center text-sm font-medium text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-400">
                <?= e($flash) ?>
            </div>
        <?php endif; ?>

        <?php if ($loginError): ?>
            <div class="mt-6 rounded-lg bg-rose-50 px-4 py-3 text-center text-sm font-medium text-rose-600 dark:bg-rose-500/10 dark:text-rose-400">
                <?= e($loginError) ?>
            </div>
        <?php endif; ?>

        <form class="mt-6 space-y-5" action="login.php" method="POST">
            <?= csrf_field() ?>
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email address</label>
                <input id="email" name="email" type="email" autocomplete="email" required value="<?= e($email) ?>"
                    class="mt-1.5 block w-full rounded-lg border-0 bg-slate-50 px-3 py-2.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-indigo-500 dark:bg-slate-800 dark:text-white dark:ring-slate-700">
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required
                    class="mt-1.5 block w-full rounded-lg border-0 bg-slate-50 px-3 py-2.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-indigo-500 dark:bg-slate-800 dark:text-white dark:ring-slate-700">
            </div>
            <button type="submit"
                class="flex w-full justify-center rounded-lg bg-indigo-600 px-3 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Sign in
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">
            Not a member?
            <a href="register.php" class="font-semibold text-indigo-600 hover:text-indigo-500">Register now</a>
        </p>
    </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
