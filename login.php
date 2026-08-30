<?php
require_once __DIR__ . '/config/functions.php';

if (isLoggedIn()) redirect('index.php');

$pageTitle = 'Login';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid session, please try again.';
    }

    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Please enter your email and password.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = 'Invalid email or password.';
        } else {
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role']      = $user['role'];

            setFlash('success', 'Welcome back, ' . $user['full_name'] . '!');
            redirect($user['role'] === 'admin' ? 'admin/index.php' : 'index.php');
        }
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="section auth-section">
    <div class="container">
        <div class="auth-card">
            <h1>Welcome back</h1>
            <p class="auth-sub">Log in to continue shopping.</p>

            <?php foreach ($errors as $error): ?>
                <div class="alert alert-error"><?= clean($error) ?></div>
            <?php endforeach; ?>

            <form method="POST" action="login.php" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">

                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= clean($_POST['email'] ?? '') ?>" required>

                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>

                <button type="submit" class="btn btn-primary btn-block">Log In</button>
            </form>

            <p class="auth-switch">Don't have an account? <a href="register.php">Sign up</a></p>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
