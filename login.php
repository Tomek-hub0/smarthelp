<?php
// Load security configuration (sensitive data hidden from GitHub)
require_once 'config.php';
session_start();

// If the admin is already logged in, redirect them straight to the dashboard
if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header("Location: admin/dashboard.php");
    exit();
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;
        
        try {
            $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
            
            // Find the user entry based on the provided username
            $sql = "SELECT * FROM users WHERE username = :username";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':username' => $username]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            // If the user exists, verify the password against the stored database hash
            if ($user && password_verify($password, $user['password_hash'])) {
                // Successful login! Populate session array variables
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $user['username'];
                
                // Redirect directly to the administration dashboard
                header("Location: admin/dashboard.php");
                exit();
            } else {
                $error = "Nesprávné uživatelské jméno nebo heslo.";
            }
        } catch (PDOException $e) {
            $error = "Chyba databáze: " . $e->getMessage();
        }
    } else {
        $error = "Prosím, vyplňte všechna pole.";
    }
}
?>
<!DOCTYPE html>
<!-- Dynamic language selection handling will be managed via the client script -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartHelp Admin - Přihlášení</title>
    <!-- Core global layout style sheet -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="app-card login-page-card">
    
    <!-- Controls Section: Dark Mode toggle -->
    <div class="zone-controls">
        <button id="theme-switch" aria-label="Toggle dark mode">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"><path d="M480-120q-150 0-255-105T120-480q0-150 105-255t255-105q14 0 27.5 1t26.5 3q-41 29-65.5 75.5T444-660q0 90 63 153t153 63q55 0 101-24.5t75-65.5q2 13 3 26.5t1 27.5q0 150-105 255T480-120Z"/></svg>
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"><path d="M338.5-338.5Q280-397 280-480t58.5-141.5Q397-680 480-680t141.5 58.5Q680-563 680-480t-58.5 141.5Q563-280 480-280t-141.5-58.5ZM200-440H40v-80h160v80Zm720 0H760v-80h160v80ZM440-760v-160h80v160h-80Zm0 720v-160h80v160h-80ZM256-650l-101-97 57-59 96 100-52 56Zm492 496-97-101 53-55 101 97-57 59Zm-98-550 97-101 59 57-100 96-56-52ZM154-212l101-97 55 53-97 101-59-57Z"/></svg>
        </button>
    </div>

    <!-- Login Authentication Block Layout -->
    <div class="login-wrapper">
        <h2>SmartHelp Admin</h2>
        
        <?php if (!empty($error)): ?>
            <div class="error-msg"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label for="username">Uživatelské jméno</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">Heslo</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-submit btn-login">Přihlásit se</button>
        </form>
    </div>
</div>

    <!-- Global application logic script linkage -->
    <script src="js/app.js"></script>
</body>
</html>