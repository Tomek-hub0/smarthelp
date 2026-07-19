<?php
// Load global configuration architecture
require_once '../config.php';
session_start();

// Guard Clause: Strict protection mechanism routing unauthorized requests to the authentication entry point
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

// Validation Clause: Check for the presence and validity of the ticket ID parameter within the query string
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$ticket_id = intval($_GET['id']);
$dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;
$error = '';

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

    // 1. FORM PROCESSING & AUTOMATED NOTIFICATION DELIVERY ROUTINE
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['technik_odpoved'])) {
        $technik_odpoved = htmlspecialchars(trim($_POST['technik_odpoved']));

        if (!empty($technik_odpoved)) {
            // Retrieve contextual ticket record before modifying state properties for the email payload
            $sql_select = "SELECT * FROM tickets WHERE id = :id";
            $stmt_select = $pdo->prepare($sql_select);
            $stmt_select->execute([':id' => $ticket_id]);
            $ticket_data = $stmt_select->fetch(PDO::FETCH_ASSOC);

            if ($ticket_data) {
                // Email Notification Dispatch: Route transactional output back to the external user location
                $to = $ticket_data['user_email'];
                $subject = "=?UTF-8?B?" . base64_encode("Váš ticket #" . $ticket_data['id'] . " byl vyřešen") . "?=";
                
                // Formulate professional standard application distribution HTML mail view wrapper templates
                $message = "
                <html>
                <head>
                    <title>SmartHelp IT Podpora</title>
                </head>
                <body style='font-family: Arial, sans-serif; background-color: #f1f5f9; padding: 20px; margin: 0;'>
                    <div style='max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05);'>
                        <h2 style='color: #0084ff; margin-top: 0;'>Dobrý den, " . htmlspecialchars($ticket_data['user_name']) . ",</h2>
                        <p>Váš požadavek týkající se kategorie <strong>" . htmlspecialchars($ticket_data['category']) . "</strong> byl IT technikem úspěšně vyřešen.</p>
                        <div style='background: #f8f9fa; border-left: 4px solid #0084ff; padding: 15px; margin: 20px 0; font-style: italic; color: #334155;'>
                            " . nl2br($technik_odpoved) . "
                        </div>
                        <p style='font-size: 12px; color: #94a3b8; margin-top: 30px; border-top: 1px solid #e2e8f0; padding-top: 15px;'>
                            Tento e-mail byl vygenerován automaticky systémem SmartHelp IT.
                        </p>
                    </div>
                </body>
                </html>
                ";

                $headers[] = 'MIME-Version: 1.0';
                $headers[] = 'Content-type: text/html; charset=utf-8';
                $headers[] = 'From: SmartHelp Podpora <podpora@smarthelp.cz>';

                // Fire transactional mail payload using native execution pathways
                mail($to, $subject, $message, implode("\r\n", $headers));
            }

            // Persistence Loop: Update database status tags and write final technical resolution responses
            $sql_update = "UPDATE tickets 
                           SET status = 'vyreseno_technikem', 
                               technik_odpoved = :technik_odpoved, 
                               aktualizovano_at = NOW() 
                           WHERE id = :id";
            $stmt_update = $pdo->prepare($sql_update);
            $stmt_update->execute([
                ':technik_odpoved' => $technik_odpoved,
                ':id' => $ticket_id
            ]);

            header("Location: dashboard.php");
            exit();
        }
    }

    // 2. RETRIEVE TICKET CONTEXT FOR VIEWS AND DISPLAY BLOCKS
    $sql_select = "SELECT * FROM tickets WHERE id = :id";
    $stmt_select = $pdo->prepare($sql_select);
    $stmt_select->execute([':id' => $ticket_id]);
    $ticket = $stmt_select->fetch(PDO::FETCH_ASSOC);

    if (!$ticket) {
        header("Location: dashboard.php");
        exit();
    }

} catch (PDOException $e) {
    die("Database access error execution stopped: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartHelp - Vyřešit ticket #<?= $ticket['id'] ?></title>
    <!-- Core global layout style sheet -->
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<div class="app-card resolve-page-card">
    
    <div class="resolve-wrapper">
        <!-- Flexbox header grouping descriptive context blocks alongside controls switch vectors -->
        <div class="resolve-header-row">
            <div>
                <h2>Ticket #<?= $ticket['id'] ?></h2>
                <div class="badge-container" style="margin-top: 8px;">
                    <span class="pill-badge">Kategorie: <?= htmlspecialchars($ticket['category']) ?></span>
                    <span class="badge priority-<?= htmlspecialchars($ticket['priority']) ?>">Priorita: <?= htmlspecialchars($ticket['priority']) ?></span>
                </div>
            </div>
            
        </div>
        
        <!-- Recapitulation dataset block mapping inputs derived from structural client entries -->
        <div class="ticket-recap" style="margin-top: 20px;">
            <p><strong>Odesílatel:</strong> <?= htmlspecialchars($ticket['user_name']) ?> (<?= htmlspecialchars($ticket['user_email']) ?>)</p>
            <p><strong>Datum zadání:</strong> <?= htmlspecialchars($ticket['created_at']) ?></p>
            
            <div class="problem-description">
                <strong>Popis problému:</strong>
                <p><?= nl2br(htmlspecialchars($ticket['description'])) ?></p>
            </div>
        </div>

        <!-- Automated structural intelligence breakdown proposal record module -->
        <div class="ai-recap-box">
            <h4>Původní návrh Gemini AI (nevyřešeno):</h4>
            <p><?= nl2br(htmlspecialchars($ticket['ai_suggested_solution'])) ?></p>
        </div>

        <!-- Execution form layout supplying technical resolution inputs data maps -->
        <form action="resolve.php?id=<?= $ticket['id'] ?>" method="POST">
            <div class="form-group">
                <label for="technik_odpoved">Finální technická odpověď (bude odeslána e-mailem):</label>
                <textarea id="technik_odpoved" name="technik_odpoved" placeholder="Napište řešení..." required></textarea>
            </div>
            
            <div class="resolve-actions">
                <button type="submit" class="btn-submit">Ukončit požadavek</button>
                <a href="dashboard.php" class="back-link">← Zpět na přehled</a>
            </div>
        </form>
    </div>
</div>

    <!-- Shared application logic runtime handler wrapper link -->
    <script src="../js/app.js"></script>
</body>
</html>