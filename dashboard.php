<?php
// dashboard.php
require_once 'config.php';

if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'Tutor') {
    header("location: login.php");
    exit;
}

$metrics = ['total_bookings_received' => 0, 'total_earnings' => 0.00, 'rating_average' => 0.0];

try {
    $tutor_stmt = $pdo->prepare("SELECT tutor_id FROM tutors WHERE user_id = :user_id");
    $tutor_stmt->execute([':user_id' => $_SESSION["user_id"]]);
    if ($tutor = $tutor_stmt->fetch()) {
        $view_stmt = $pdo->prepare("SELECT * FROM view_tutor_dashboard WHERE tutor_id = :tutor_id");
        $view_stmt->execute([':tutor_id' => $tutor['tutor_id']]);
        if ($data = $view_stmt->fetch()) { $metrics = $data; }
    }
} catch (PDOException $e) { /* Fallback defaults handled */ }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Tutor Dashboard</title>
    <style>
        body { background-color: #0f172a; color: #f8fafc; font-family: sans-serif; margin: 0; display: flex; }
        .sidebar { width: 260px; background: #1e293b; height: 100vh; padding: 2rem 1rem; box-sizing: border-box; border-right: 1px solid #334155; }
        .sidebar h3 { color: #38bdf8; margin-top: 0; }
        .nav-links { list-style: none; padding: 0; margin-top: 2rem; }
        .nav-links li { margin-bottom: 1rem; }
        .nav-links a { color: #94a3b8; text-decoration: none; display: block; padding: 0.5rem; border-radius: 4px; }
        .nav-links a:hover, .nav-links a.active { background: #334155; color: white; }
        .main-content { flex: 1; padding: 3rem; }
        .header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #334155; padding-bottom: 1rem; }
        .grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 2rem; }
        .card { background: #1e293b; border: 1px solid #334155; border-radius: 8px; padding: 1.5rem; }
        .card h4 { margin: 0; color: #94a3b8; font-size: 0.85rem; text-transform: uppercase; }
        .card .value { font-size: 2.25rem; font-weight: bold; margin-top: 0.5rem; }
    </style>
</head>
<body>
    <div class="sidebar">
        <h3>studytwin</h3>
        <p style="font-size: 0.85rem; color: #94a3b8;">Welcome, <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong></p>
        <ul class="nav-links">
            <li><a href="dashboard.php" class="active">Overview Dashboard</a></li>
            <li><a href="index.php">← View Public Site</a></li>
            <li><a href="logout.php" style="color: #f87171;">Sign Out</a></li>
        </ul>
    </div>
    <div class="main-content">
        <div class="header">
            <h2>Tutor Management Performance</h2>
            <span style="background: rgba(56,189,248,0.1); color: #38bdf8; padding: 0.5rem 1rem; border-radius: 20px; font-size: 0.85rem; font-weight: bold;">Tutor Account Channel</span>
        </div>
        <div class="grid">
            <div class="card"><h4>Bookings</h4><div class="value"><?php echo $metrics['total_bookings_received']; ?></div></div>
            <div class="card"><h4>Earnings</h4><div class="value">$<?php echo number_format($metrics['total_earnings'], 2); ?></div></div>
            <div class="card"><h4>Rating Mix</h4><div class="value"><?php echo $metrics['rating_average']; ?> ★</div></div>
        </div>
    </div>
</body>
</html>