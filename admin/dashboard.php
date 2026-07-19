<?php
// Load global configuration architecture
require_once '../config.php';
session_start();

// Guard Clause: Strict protection mechanism routing unauthorized requests to the authentication entry point
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: ../login.php");
    exit();
}

// Session destruction routine matching action signals
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header("Location: ../login.php");
    exit();
}

// Establish PostgreSQL connection parameters
$dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME;
$tickets = [];

// Metric initialization states
$total_tickets = 0;
$pending_tickets = 0;
$solved_tickets = 0;
$ai_success_rate = 0.0;

// Chart data payloads matching chart distributions
$chart_days = ['Pondělí', 'Úterý', 'Středa', 'Čtvrtek', 'Pátek', 'Sobota', 'Neděle'];
$chart_day_counts = [0, 0, 0, 0, 0, 0, 0];

$chart_categories = [];
$chart_category_counts = [];

try {
    $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    
    // 1. Fetch KPI cards statistical aggregation data
    $total_tickets = $pdo->query("SELECT COUNT(*) FROM tickets")->fetchColumn();
    $pending_tickets = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'predano_technikovi'")->fetchColumn();
    $solved_tickets = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status IN ('vyreseno', 'vyreseno_ai')")->fetchColumn();
    
    $ai_yes = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status = 'vyreseno_ai'")->fetchColumn();
    $ai_total = $pdo->query("SELECT COUNT(*) FROM tickets WHERE status IN ('vyreseno_ai', 'predano_technikovi')")->fetchColumn();
    
    if ($ai_total > 0) {
        $ai_success_rate = round(($ai_yes / $ai_total) * 10, 1);
    } else {
        $ai_success_rate = 10.0;
    }

    // 2. Fetch dataset distribution maps feeding visual tracking components
    // Map A: Bar dataset gathering item velocities sorted via PostgreSQL day intervals (EXTRACT(ISODOW) returns 1-7)
    $sql_days = "SELECT EXTRACT(ISODOW FROM created_at) as dow, COUNT(*) as count 
                 FROM tickets 
                 WHERE created_at >= NOW() - INTERVAL '7 days'
                 GROUP BY dow";
    $stmt_days = $pdo->query($sql_days);
    while ($row = $stmt_days->fetch(PDO::FETCH_ASSOC)) {
        $index = intval($row['dow']) - 1; // Map structure to a 0-6 index allocation array
        if ($index >= 0 && $index < 7) {
            $chart_day_counts[$index] = intval($row['count']);
        }
    }

    // Map B: Categorized breakdown allocations for donut metrics tracking
    $sql_cats = "SELECT COALESCE(category, 'Neurčeno') as cat, COUNT(*) as count 
                 FROM tickets 
                 GROUP BY cat 
                 ORDER BY count DESC";
    $stmt_cats = $pdo->query($sql_cats);
    while ($row = $stmt_cats->fetch(PDO::FETCH_ASSOC)) {
        $chart_categories[] = $row['cat'];
        $chart_category_counts[] = intval($row['count']);
    }

    // 3. Populate datatable views with waiting technical assignments
    $sql = "SELECT * FROM tickets WHERE status = 'predano_technikovi' ORDER BY created_at DESC";
    $stmt = $pdo->query($sql);
    $tickets = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database access error execution stopped: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartHelp - Admin Dashboard</title>
    <!-- Core global layout style sheet -->
    <link rel="stylesheet" href="../css/style.css">
    
    <!-- Third-party metric rendering graph engines dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="dashboard-container">
    
    <!-- Header Navigation Grid Wrapper Section -->
    <div class="dashboard-header">
        <div class="logo">SMARTHELP DASHBOARD</div>
        
        <!-- Controls Section: Dark Mode toggle -->
        <div class="zone-controls" style="position: static;">
            
            <button id="theme-switch" aria-label="Toggle dark mode">
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"><path d="M480-120q-150 0-255-105T120-480q0-150 105-255t255-105q14 0 27.5 1t26.5 3q-41 29-65.5 75.5T444-660q0 90 63 153t153 63q55 0 101-24.5t75-65.5q2 13 3 26.5t1 27.5q0 150-105 255T480-120Z"/></svg>
                <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px"><path d="M338.5-338.5Q280-397 280-480t58.5-141.5Q397-680 480-680t141.5 58.5Q680-563 680-480t-58.5 141.5Q563-280 480-280t-141.5-58.5ZM200-440H40v-80h160v80Zm720 0H760v-80h160v80ZM440-760v-160h80v160h-80Zm0 720v-160h80v160h-80ZM256-650l-101-97 57-59 96 100-52 56Zm492 496-97-101 53-55 101 97-57 59Zm-98-550 97-101 59 57-100 96-56-52ZM154-212l101-97 55 53-97 101-59-57Z"/></svg>
            </button>
        </div>
    </div>

    <!-- Active Account Operational Metadata Ribbon Bar -->
    <div class="user-status-bar">
        <!-- Interactive session termination escape vector link -->
        <a href="dashboard.php?action=logout" class="logout-icon-btn" aria-label="Odhlásit se">
            <svg xmlns="http://www.w3.org/2000/svg" height="24px" viewBox="0 -960 960 960" width="24px">
                <path d="M200-120q-33 0-56.5-23.5T120-200v-560q0-33 23.5-56.5T200-840h280v80H200v560h280v80H200Zm440-160-55-58 102-102H360v-80h327L585-622l55-58 200 200-200 200Z"/>
            </svg>
        </a>
        <span>Přihlášen: <strong><?= htmlspecialchars($_SESSION['admin_username']) ?></strong></span>
    </div>

    <!-- Quantitative Operational Analytics Performance Block Layout -->
    <div class="stats-grid">
        <div class="stat-card">
            <span class="stat-title">Celkem ticketů</span>
            <span class="stat-number"><?= $total_tickets ?></span>
        </div>
        <div class="stat-card">
            <span class="stat-title">Čeká na vyřízení</span>
            <span class="stat-number"><?= $pending_tickets ?></span>
        </div>
        <div class="stat-card">
            <span class="stat-title">Vyřešeno</span>
            <span class="stat-number"><?= $solved_tickets ?></span>
        </div>
        <div class="stat-card">
            <span class="stat-title">Úspěšnost AI</span>
            <span class="stat-number"><?= str_replace('.', ',', $ai_success_rate) ?></span>
        </div>
    </div>

    <!-- Visual Chart Representation Data Containers Section -->
    <div class="charts-container-grid">
        
        <!-- Left Panel Viewport: Sequential Velocity Volume Plot tracking system entries -->
        <div class="chart-wrapper-card">
            <h3 class="chart-box-title">Týdenní přehled požadavků</h3>
            <div class="canvas-holder">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>

        <!-- Right Panel Viewport: Categorical volume distribution splits -->
        <div class="chart-wrapper-card">
            <h3 class="chart-box-title">Tickety podle kategorií</h3>
            <div class="canvas-holder">
                <canvas id="categoriesChart"></canvas>
            </div>
        </div>

    </div>

    <!-- Tabular Work Breakdown Structural Segments Grid View -->
    <h2 class="table-section-title">Tickety k vyřešení</h2>
    
    <?php if (empty($tickets)): ?>
        <div class="empty-state">
             Žádné tickety nečekají na vyřešení.
        </div>
    <?php else: ?>
        <table class="dashboard-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Zadavatel</th>
                    <th>Popis problému</th>
                    <th>Kategorie</th>
                    <th>Priorita</th>
                    <th>Akce</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tickets as $ticket): ?>
                    <tr>
                        <td style="font-weight: 700; color: var(--text-label);">#<?= $ticket['id'] ?></td>
                        <td>
                            <strong><?= htmlspecialchars($ticket['user_name']) ?></strong><br>
                            <span style="font-size: 12px; color: var(--text-label);"><?= htmlspecialchars($ticket['user_email']) ?></span>
                        </td>
                        <td style="max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <?= htmlspecialchars($ticket['description']) ?>
                        </td>
                        <td style="font-weight: 600;"><?= htmlspecialchars($ticket['category']) ?></td>
                        <td>
                            <span class="badge priority-<?= htmlspecialchars($ticket['priority']) ?>">
                                <?= htmlspecialchars($ticket['priority']) ?>
                            </span>
                        </td>
                        <td>
                            <a href="resolve.php?id=<?= $ticket['id'] ?>" class="btn-action-solve">Vyřešit</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>

</div>

    <!-- Shared application logic runtime handler wrapper link -->
    <script src="../js/app.js"></script>

    <!-- Isolated localized layout plotting routines configurations -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Contextual interface palette mapping based on current active dark schema
            const isDark = document.body.classList.contains('dark-mode');
            const labelColor = isDark ? '#94a3b8' : '#666666';
            const gridColor = isDark ? '#2c2c2c' : '#ededed';

            // Intercept standard theme configuration switch behaviors to securely handle real-time graphs scaling refreshes
            const targetThemeButton = document.getElementById('theme-switch');
            if (targetThemeButton) {
                targetThemeButton.addEventListener('click', () => {
                    // Timeout allows classes modification synchronization loops to terminate predictably before trigger refreshes
                    setTimeout(() => {
                        location.reload();
                    }, 50);
                });
            }

            // --- Chart Node A Execution Module: Bar Velocity Graph ---
            const ctxWeekly = document.getElementById('weeklyChart').getContext('2d');
            new Chart(ctxWeekly, {
                type: 'bar',
                data: {
                    labels: <?= json_encode($chart_days) ?>,
                    datasets: [{
                        label: 'Počet požadavků',
                        data: <?= json_encode($chart_day_counts) ?>,
                        backgroundColor: '#0084ff',
                        borderRadius: 6,
                        borderSkipped: false
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { color: labelColor }
                        },
                        y: {
                            grid: { color: gridColor },
                            ticks: { color: labelColor, stepSize: 1, precision: 0 },
                            beginAtZero: true
                        }
                    }
                }
            });

            // --- Chart Node B Execution Module: Categorical Ring Allocation Splittings ---
            const ctxCats = document.getElementById('categoriesChart').getContext('2d');
            new Chart(ctxCats, {
                type: 'doughnut',
                data: {
                    labels: <?= json_encode($chart_categories) ?>,
                    datasets: [{
                        data: <?= json_encode($chart_category_counts) ?>,
                        backgroundColor: ['#0084ff','#475569','#94a3b8', '#cbd5e1','#e2e8f0','#f1f5f9'],
                        borderWidth: isDark ? 3 : 2,
                        borderColor: isDark ? '#1e1e1e' : '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: { color: labelColor, font: { weight: '600', size: 12 } }
                        }
                    },
                    cutout: '70%'
                }
            });
        });
    </script>
</body>
</html>