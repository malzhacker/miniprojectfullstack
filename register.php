<?php
require_once __DIR__ . '/includes/init.php';
require_once __DIR__ . '/config/database.php';

if (isLoggedIn()) {
    redirect('booking.php');
}

$fullname = '';
$username = '';
$phone = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim(postString('fullname'));
    $username = trim(postString('username'));
    $phone = trim(postString('phone'));
    $password = postString('password');
    $confirmPassword = postString('confirm_password');

    if (!verifyCsrfToken()) {
        $errors[] = 'The form has expired. Please try again.';
    }
    if (textLength($fullname) < 3 || textLength($fullname) > 100) {
        $errors[] = 'Full name must be between 3 and 100 characters.';
    }
    if (!preg_match('/^[A-Za-z0-9_]{4,30}$/', $username)) {
        $errors[] = 'Username must be 4-30 characters and use only letters, numbers or underscore.';
    }
    if (strlen($password) < 8 || strlen($password) > 72) {
        $errors[] = 'Password must contain between 8 and 72 characters.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'Password confirmation does not match.';
    }
    if (!isValidPhone($phone)) {
        $errors[] = 'Please enter a valid Malaysian mobile number.';
    }

    if (!$errors) {
        $connection = getDatabaseConnection();
        $check = $connection->prepare('SELECT id FROM users WHERE username = ? LIMIT 1');
        $check->bind_param('s', $username);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $errors[] = 'That username is already taken.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $insert = $connection->prepare('INSERT INTO users (fullname, username, password, phone) VALUES (?, ?, ?, ?)');
            $insert->bind_param('ssss', $fullname, $username, $hashedPassword, $phone);

            try {
                $insert->execute();
                setFlash('success', 'Registration successful. You can now log in.');
                redirect('login.php');
            } catch (mysqli_sql_exception $exception) {
                error_log($exception->getMessage());
                $errors[] = 'Registration could not be completed. Please try another username.';
            }
        }
    }
}

$pageTitle = 'Register';
require_once __DIR__ . '/includes/header.php';
?>
<section class="form-page py-5">
    <div class="container">
        <div class="form-card mx-auto">
            <div class="form-card-heading">
                <span class="eyebrow text-danger">NEW CUSTOMER</span>
                <h1>Create your account</h1>
                <p>Register once, then manage all your bookings online.</p>
            </div>

            <?php if ($errors): ?>
                <div class="alert alert-danger" role="alert">
                    <strong>Please check the form:</strong>
                    <ul class="mb-0 mt-2"><?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?></ul>
                </div>
            <?php endif; ?>

            <form method="post" id="registrationForm" novalidate>
                <?= csrfField() ?>
                <div class="mb-3">
                    <label class="form-label" for="fullname">Full name</label>
                    <input class="form-control" type="text" id="fullname" name="fullname" value="<?= e($fullname) ?>" maxlength="100" autocomplete="name">
                    <div class="field-error" id="fullnameError"></div>
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="username">Username</label>
                        <input class="form-control" type="text" id="username" name="username" value="<?= e($username) ?>" maxlength="30" autocomplete="username">
                        <div class="field-error" id="usernameError"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="phone">Phone number</label>
                        <input class="form-control" type="tel" id="phone" name="phone" value="<?= e($phone) ?>" placeholder="0123456789" maxlength="15" autocomplete="tel">
                        <div class="field-error" id="phoneError"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="password">Password</label>
                        <input class="form-control" type="password" id="password" name="password" minlength="8" maxlength="72" autocomplete="new-password">
                        <div class="form-text">Use 8 to 72 characters.</div>
                        <div class="field-error" id="passwordError"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="confirm_password">Confirm password</label>
                        <input class="form-control" type="password" id="confirm_password" name="confirm_password" minlength="8" maxlength="72" autocomplete="new-password">
                        <div class="field-error" id="confirmPasswordError"></div>
                    </div>
                </div>
                <button class="btn btn-danger w-100 mt-4" type="submit">Register Account</button>
            </form>
            <p class="text-center mt-4 mb-0">Already registered? <a href="login.php">Log in here</a></p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
