<?php
// Load database security configuration
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ticket_id']) && isset($_POST['action'])) {
    $ticket_id = intval($_POST['ticket_id']);
    $action = $_POST['action'];

    // Determine the target ticket status mapped from the user's action button
    $new_status = ($action === 'success') ? 'vyreseno_ai' : 'predano_technikovi';

    // Establish PostgreSQL connection
    $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;
    
    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

        // Securely update the ticket status and amendment timestamp using parameter binding
        $sql = "UPDATE tickets SET status = :status, aktualizovano_at = NOW() WHERE id = :id";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':status' => $new_status,
            ':id' => $ticket_id
        ]);

    } catch (PDOException $e) {
        // Halt script execution safely and output message if database connection breaks
        die("Database update error: " . $e->getMessage());
    }
} else {
    // Prevent direct URL browsing attempts and bounce bad requests back to home entry point
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<!-- Dynamic language selection handling will be managed via the client script -->
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartHelp - Status Updated</title>
    <!-- Main global style structure sheets -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="app-card">
    
    <!-- Controls Section: Language switcher and Dark Mode toggle -->
    <div class="zone-controls">
        <div class="lang-switch">
            <span class="lang-option" id="lang-cz">CZ</span>
            <span class="lang-divider">|</span>
            <span class="lang-option active" id="lang-en">EN</span>
        </div>
        <button id="theme-switch" aria-label="Toggle dark mode">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"><path d="M480-120q-150 0-255-105T120-480q0-150 105-255t255-105q14 0 27.5 1t26.5 3q-41 29-65.5 75.5T444-660q0 90 63 153t153 63q55 0 101-24.5t75-65.5q2 13 3 26.5t1 27.5q0 150-105 255T480-120Z"/></svg>
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"><path d="M338.5-338.5Q280-397 280-480t58.5-141.5Q397-680 480-680t141.5 58.5Q680-563 680-480t-58.5 141.5Q563-280 480-280t-141.5-58.5ZM200-440H40v-80h160v80Zm720 0H760v-80h160v80ZM440-760v-160h80v160h-80Zm0 720v-160h80v160h-80ZM256-650l-101-97 57-59 96 100-52 56Zm492 496-97-101 53-55 101 97-57 59Zm-98-550 97-101 59 57-100 96-56-52ZM154-212l101-97 55 53-97 101-59-57Z"/></svg>
        </button>
    </div>

    <!-- Feedback UI segment conditionally rendered based on selected action outcome -->
    <?php if ($new_status === 'vyreseno_ai'): ?>
        <h2 data-cz="TICKET BYL UZAVŘEN" data-en="TICKET CLOSED">TICKET CLOSED</h2>
        <p data-cz="Děkujeme za potvrzení. Váš požadavek byl úspěšně označen jako vyřešený." 
           data-en="Thank you for confirmation. Your request has been successfully marked as resolved.">
            Thank you for confirmation. Your request has been successfully marked as resolved.
        </p>
    <?php else: ?>
        <h2 data-cz="POŽADAVEK BYL PŘEDÁN PODPOŘE" data-en="REQUEST ESCALATED TO SUPPORT">REQUEST ESCALATED TO SUPPORT</h2>
        <p data-cz="Váš ticket byl postoupen IT technikovi k manuálnímu zpracování. O dalším postupu vás budeme kontaktovat." 
           data-en="Your ticket has been forwarded to an IT technician for manual processing. We will contact you regarding the next steps.">
            Your ticket has been forwarded to an IT technician for manual processing. We will contact you regarding the next steps.
        </p>
    <?php endif; ?>
    
    <!-- Home redirection element link -->
    <a href="index.php" class="btn-back" data-cz="Zadat další požadavek" data-en="Submit Another Request">Submit Another Request</a>

</div>

    <!-- Global application logic script linkage -->
    <script src="js/app.js"></script>
</body>
</html>