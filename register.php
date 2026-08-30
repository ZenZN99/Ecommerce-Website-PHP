<?php
require_once __DIR__ . '/config/functions.php';

if (isLoggedIn()) redirect('index.php');

$pageTitle = 'Create Account';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid session, please try again.';
    }

    $fullName = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || strlen($fullName) < 3) {
        $errors[] = 'Please enter your full name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if (strlen($password) < 6) {
        $errors[] = 'Password must be at least 6 characters.';
    }
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    if (empty($errors)) {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $check->execute([':email' => $email]);
        if ($check->fetch()) {
            $errors[] = 'This email is already registered.';
        }
    }

    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $insert = $pdo->prepare("INSERT INTO users (full_name, email, password) VALUES (:name, :email, :password)");
        $insert->execute([
            ':name'     => $fullName,
            ':email'    => $email,
            ':password' => $hashed,
        ]);

        setFlash('success', 'Account created successfully! You can now log in.');
        redirect('login.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="section auth-section">
    <div class="container">
        <div class="auth-card">
            <h1>Create your account</h1>
            <p class="auth-sub">Join Zen Store to enjoy a faster checkout.</p>

            <?php foreach ($errors as $error): ?>
                <div class="alert alert-error"><?= clean($error) ?></div>
            <?php endforeach; ?>

            <form method="POST" action="register.php" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">

                <label for="full_name">Full Name</label>
                <input type="text" id="full_name" name="full_name" value="<?= clean($_POST['full_name'] ?? '') ?>" required>

                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= clean($_POST['email'] ?? '') ?>" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" required>

                <button type="submit" class="btn btn-primary btn-block">Create Account</button>
            </form>

            <p class="auth-switch">Already have an account? <a href="login.php">Log in</a></p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
