<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

// Already logged in? Go to the dashboard
if (is_admin_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email    = clean($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!csrf_check($_POST['csrf'] ?? '')) {
        $error = 'Your session expired. Please try again.';
    } else {
        $stmt = $pdo->prepare('SELECT id, email, password_hash FROM admins WHERE email = ?');
        $stmt->execute([$email]);
        $admin = $stmt->fetch();

        if ($admin && is_string($password) && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id']      = (int) $admin['id'];
            $_SESSION['admin_email']   = $admin['email'];
            $_SESSION['last_activity'] = time();

            header('Location: index.php');
            exit;
        }

        usleep(500000); // wait half a second, to slow down password guessing
        $error = 'Wrong email or password.';
    }
}

$pageTitle = 'Organizer login';
require '../includes/admin_header.php';
?>

<h1>Organizer login</h1>

<?php if ($error !== ''): ?>
    <div class="error-box"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form action="login.php" method="post" class="login-box">
    <input type="hidden" name="csrf" value="<?php echo htmlspecialchars(csrf_token()); ?>">

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email" required maxlength="150"
               value="<?php echo htmlspecialchars($email); ?>">
    </div>

    <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" required maxlength="72">
    </div>

    <button type="submit" class="btn-submit">Log in</button>
</form>

<?php require '../includes/admin_footer.php'; ?>