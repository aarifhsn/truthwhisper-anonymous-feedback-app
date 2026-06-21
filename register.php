<?php

declare(strict_types=1);

require_once __DIR__ . '/config.php';

$user = new User();
if ($user->isLoggedIn()) {
    redirect('dashboard.php');
}

$error = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $error['general'] = 'Your session expired. Please try again.';
    }

    // Name
    if (empty($_POST['name'])) {
        $error['name'] = 'Name is required';
    } else {
        $name = sanitize($_POST['name']);
    }

    // Email
    if (empty($_POST['email'])) {
        $error['email'] = 'Email is required';
    } else {
        $email = sanitize($_POST['email']);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error['email'] = 'Email is invalid';
        }
    }

    // Password — keep raw; never HTML-escape before hashing
    $password = (string) ($_POST['password'] ?? '');
    if ($password === '') {
        $error['password'] = 'Password is required';
    } elseif (strlen($password) < 8) {
        $error['password'] = 'Password must be at least 8 characters';
    }

    // Confirm
    $confirm = (string) ($_POST['confirm_password'] ?? '');
    if ($confirm === '') {
        $error['confirm_password'] = 'Please confirm your password';
    } elseif ($password !== $confirm) {
        $error['confirm_password'] = 'Passwords do not match';
    }

    if (empty($error)) {
        if ($user->userExists($email)) {
            $error['general'] = 'Email already registered. Please <a class="font-semibold underline" href="login.php">log in</a>.';
        } elseif ($user->register($name, $email, $password)) {
            redirect('login.php?flash=' . urlencode('Registration successful — please log in.'));
        } else {
            $error['general'] = 'Registration failed. Please try again.';
        }
    }
}

$title = 'Create account';
require __DIR__ . '/partials/head.php';
require __DIR__ . '/partials/header.php';

$inputClass = 'mt-1.5 block w-full rounded-lg border-0 bg-slate-50 px-3 py-2.5 text-slate-900 shadow-sm ring-1 ring-inset ring-slate-300 placeholder:text-slate-400 focus:ring-2 focus:ring-inset focus:ring-indigo-500 dark:bg-slate-800 dark:text-white dark:ring-slate-700';
?>

<main class="mx-auto flex min-h-[calc(100vh-9rem)] w-full max-w-md flex-col justify-center px-6 py-12">
    <div class="animate-fade-in-up rounded-2xl border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/50 dark:border-slate-800 dark:bg-slate-900 dark:shadow-none">
        <h1 class="text-center text-2xl font-extrabold text-slate-900 dark:text-white">Create your account</h1>
        <p class="mt-1 text-center text-sm text-slate-500 dark:text-slate-400">Get a private link and start collecting feedback.</p>

        <?php if (isset($error['general'])): ?>
            <div class="mt-6 rounded-lg bg-rose-50 px-4 py-3 text-center text-sm font-medium text-rose-600 dark:bg-rose-500/10 dark:text-rose-400">
                <?= $error['general'] /* contains a safe inline link */ ?>
            </div>
        <?php endif; ?>

        <form class="mt-6 space-y-4" action="register.php" method="POST">
            <?= csrf_field() ?>
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Name</label>
                <input id="name" name="name" type="text" required value="<?= e($name) ?>" class="<?= $inputClass ?>">
                <?php if (isset($error['name'])): ?><p class="mt-1 text-xs text-rose-500"><?= e($error['name']) ?></p><?php endif; ?>
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email address</label>
                <input id="email" name="email" type="email" autocomplete="email" required value="<?= e($email) ?>" class="<?= $inputClass ?>">
                <?php if (isset($error['email'])): ?><p class="mt-1 text-xs text-rose-500"><?= e($error['email']) ?></p><?php endif; ?>
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Password</label>
                <input id="password" name="password" type="password" autocomplete="new-password" required class="<?= $inputClass ?>">
                <?php if (isset($error['password'])): ?><p class="mt-1 text-xs text-rose-500"><?= e($error['password']) ?></p><?php endif; ?>
            </div>
            <div>
                <label for="confirm_password" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Confirm password</label>
                <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required class="<?= $inputClass ?>">
                <?php if (isset($error['confirm_password'])): ?><p class="mt-1 text-xs text-rose-500"><?= e($error['confirm_password']) ?></p><?php endif; ?>
            </div>
            <button type="submit"
                class="flex w-full justify-center rounded-lg bg-indigo-600 px-3 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                Create account
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-slate-500 dark:text-slate-400">
            Already have an account?
            <a href="login.php" class="font-semibold text-indigo-600 hover:text-indigo-500">Log in</a>
        </p>
    </div>
</main>

<?php require __DIR__ . '/partials/footer.php'; ?>
