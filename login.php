<?php
require_once 'includes/config.php';
require_once 'includes/db.php';

$page_title = 'Login';
$current_page = 'login';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $_SESSION['error'] = 'Please fill all fields';
    } else {
        $user = $db->getOne('SELECT * FROM users WHERE username = ?', [$username]);
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: dashboard.php');
            exit;
        } else {
            $_SESSION['error'] = 'Invalid credentials';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-lg">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <i class="bi bi-shield-lock display-1 text-primary"></i>
                    <h2 class="card-title mt-3">Login</h2>
                    <p class="text-muted">Access the University Record System</p>
                </div>
                
                <form method="POST" class="needs-validation" novalidate>
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required minlength="3" value="<?php echo htmlspecialchars($_POST['username'] ?? 'admin'); ?>">
                        <div class="invalid-feedback">Username is required (min 3 chars)</div>
                    </div>
                    <div class="mb-4">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required minlength="6">
                        <div class="invalid-feedback">Password is required (min 6 chars)</div>
                        <small class="form-text text-muted">Default: admin / password</small>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Login <i class="bi bi-arrow-right ms-1"></i></button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

