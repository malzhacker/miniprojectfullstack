<?php
require_once __DIR__ . '/config.php';

if (filter_input(INPUT_GET, 'action') === 'logout') {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $parameters = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $parameters['path'], $parameters['domain'], $parameters['secure'], $parameters['httponly']);
    }

    session_destroy();
    redirect('login.php');
}

if (isLoggedIn()) {
    redirect('booking.php');
}

$rememberedUsername = cookieString('remembered_username');
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$username = trim($isPost ? postString('username') : $rememberedUsername);
$error = '';
$now = time();
$loginAttempts = $_SESSION['login_attempts'] ?? ['count' => 0, 'started_at' => $now];

if (!is_array($loginAttempts) || $now - (int) ($loginAttempts['started_at'] ?? 0) >= 300) {
    $loginAttempts = ['count' => 0, 'started_at' => $now];
}

if ($isPost) {
    $password = postString('password');

    if (!verifyCsrfToken()) {
        $error = 'The form has expired. Please try again.';
    } elseif ((int) $loginAttempts['count'] >= 5) {
        $error = 'Too many login attempts. Please wait 5 minutes and try again.';
    } elseif ($username === '' || $password === '' || strlen($password) > 72) {
        $error = 'Invalid username or password.';
    } else {
        $connection = getDatabaseConnection();
        $statement = $connection->prepare('SELECT id, fullname, username, password, phone, role, regdate FROM users WHERE username = ? LIMIT 1');
        $statement->bind_param('s', $username);
        $statement->execute();
        $user = $statement->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password']) && $user['role'] === 'customer') {
            unset($_SESSION['login_attempts']);
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['phone'] = $user['phone'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['regdate'] = $user['regdate'];
            $_SESSION['last_activity'] = time();

            $rememberUsername = postString('remember') === '1';
            $cookieOptions = [
                'expires' => $rememberUsername ? time() + 604800 : time() - 3600,
                'path' => '/',
                'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'httponly' => true,
                'samesite' => 'Lax',
            ];
            setcookie('remembered_username', $rememberUsername ? $user['username'] : '', $cookieOptions);

            setFlash('success', 'Welcome back, ' . $user['fullname'] . '!');
            redirect('booking.php');
        }

        $loginAttempts['count'] = (int) $loginAttempts['count'] + 1;
        $_SESSION['login_attempts'] = $loginAttempts;
        $error = $loginAttempts['count'] >= 5
            ? 'Too many login attempts. Please wait 5 minutes and try again.'
            : 'Invalid username or password.';
    }
}

$pageTitle = 'Login';
require_once __DIR__ . '/includes/header.php';
?>
<section class="form-page py-5">
    <div class="container">
        <div class="form-card login-card mx-auto">
            <div class="text-center mb-4">
                <div class="login-icon">KZ</div>
                <h1 class="mt-3">Customer Login</h1>
                <p class="text-secondary">Enter your details to continue booking.</p>
            </div>
            <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
            <form method="post">
                <?= csrfField() ?>
                <div class="mb-3">
                    <label class="form-label" for="username">Username</label>
                    <input class="form-control" type="text" id="username" name="username" value="<?= e($username) ?>" maxlength="30" autocomplete="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" type="password" id="password" name="password" maxlength="72" autocomplete="current-password" required>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="remember" name="remember" value="1" <?= $rememberedUsername !== '' ? 'checked' : '' ?>>
                    <label class="form-check-label" for="remember">Remember my username for 7 days</label>
                </div>
                <button class="btn btn-danger w-100" type="submit">Log In Securely</button>
            </form>
            <p class="text-center mt-4 mb-0">No account yet? <a href="register.php">Register now</a></p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
