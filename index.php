<?php
// index.php
require_once 'config.php';

$is_logged_in = isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true;
$user_name = $is_logged_in ? $_SESSION["username"] : '';
$user_role = $is_logged_in ? $_SESSION["role"] : '';

// Fetch available subjects
try {
    $subject_stmt = $pdo->query("SELECT subject_id, subject_name, description FROM subjects ORDER BY subject_name ASC LIMIT 6");
    $subjects = $subject_stmt->fetchAll();
} catch (PDOException $e) {
    $subjects = []; 
}

// Fetch active tutors
try {
    $tutor_sql = "
        SELECT t.tutor_id, u.full_name, t.qualification, t.hourly_rate, IFNULL(tv.identity_verified, 0) AS is_verified
        FROM tutors t
        JOIN users u ON t.user_id = u.user_id
        LEFT JOIN tutor_verifications tv ON t.tutor_id = tv.tutor_id
        WHERE t.status = 'Active'
        ORDER BY t.tutor_id DESC LIMIT 4";
    $tutor_stmt = $pdo->query($tutor_sql);
    $active_tutors = $tutor_stmt->fetchAll();
} catch (PDOException $e) {
    $active_tutors = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Studytwin - Home</title>
    <style>
        :root { --bg-primary: #0f172a; --bg-secondary: #1e293b; --accent-blue: #38bdf8; --accent-green: #34d399; --text-main: #f8fafc; --text-muted: #94a3b8; --border-color: #334155; }
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: sans-serif; }
        body { background-color: var(--bg-primary); color: var(--text-main); line-height: 1.6; }
        nav { background-color: var(--bg-secondary); border-bottom: 1px solid var(--border-color); padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
        nav .brand { font-size: 1.5rem; font-weight: bold; color: white; text-decoration: none; }
        nav .brand span { color: var(--accent-blue); }
        nav .nav-menu { display: flex; gap: 1.5rem; align-items: center; list-style: none; }
        nav .nav-menu a { color: var(--text-muted); text-decoration: none; font-size: 0.95rem; }
        nav .nav-menu a:hover { color: white; }
        .nav-btn { background: var(--accent-blue); color: var(--bg-primary) !important; padding: 0.5rem 1rem; border-radius: 4px; font-weight: bold; }
        .hero { padding: 5rem 2rem; text-align: center; background: linear-gradient(180deg, var(--bg-secondary) 0%, var(--bg-primary) 100%); border-bottom: 1px solid var(--border-color); }
        .hero h1 span { color: var(--accent-blue); }
        .container { max-width: 1200px; margin: 0 auto; padding: 4rem 2rem; }
        .grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; }
        .subject-card, .tutor-card { background: var(--bg-secondary); border: 1px solid var(--border-color); border-radius: 8px; padding: 1.5rem; }
        .badge-verified { background: rgba(52, 211, 153, 0.15); color: var(--accent-green); font-size: 0.75rem; padding: 0.1rem 0.4rem; border-radius: 4px; border: 1px solid rgba(52, 211, 153, 0.3); }
        .footer-meta { display: flex; justify-content: space-between; align-items: center; margin-top: 1rem; padding-top: 1rem; border-top: 1px solid var(--border-color); }
        .booking-btn { border: 1px solid var(--accent-blue); color: var(--accent-blue); padding: 0.4rem 0.8rem; border-radius: 4px; text-decoration: none; font-size: 0.85rem; font-weight: bold; }
        .booking-btn:hover { background: var(--accent-blue); color: var(--bg-primary); }
    </style>
</head>
<body>

    <nav>
        <a href="index.php" class="brand">studytwin<span>.</span></a>
        <ul class="nav-menu">
            <li><a href="index.php">Home</a></li>
            <?php if ($is_logged_in): ?>
                <?php if ($user_role === 'Tutor'): ?>
                    <li><a href="dashboard.php" class="nav-btn">Tutor Dashboard</a></li>
                <?php endif; ?>
                <li><a href="logout.php" style="color: #f87171;">Sign Out</a></li>
            <?php else: ?>
                <li><a href="login.php">Sign In</a></li>
                <li><a href="register.php" class="nav-btn">Get Started</a></li>
            <?php endif; ?>
        </ul>
    </nav>

    <div class="hero">
        <?php if ($is_logged_in): ?>
            <h1>Welcome back, <span><?php echo htmlspecialchars($user_name); ?></span></h1>
            <p>You are safely authorized as a <strong><?php echo $user_role; ?></strong>.</p>
        <?php else: ?>
            <h1>Find the Perfect <span>Tutor</span></h1>
            <p>Seamless processing schedules, expert mapping systems, and custom transactional pipelines.</p>
        <?php endif; ?>
    </div>

    <div class="container">
        <section style="margin-bottom: 4rem;">
            <h2 style="margin-bottom: 1.5rem;">Academic Subjects</h2>
            <div class="grid">
                <?php if (!empty($subjects)): ?>
                    <?php foreach ($subjects as $subject): ?>
                        <div class="subject-card">
                            <h3><?php echo htmlspecialchars($subject['subject_name']); ?></h3>
                            <p style="color: var(--text-muted); font-size: 0.9rem;"><?php echo htmlspecialchars($subject['description']); ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="subject-card"><p>No subjects loaded into system registry.</p></div>
                <?php endif; ?>
            </div>
        </section>

        <section>
            <h2 style="margin-bottom: 1.5rem;">Available Tutors</h2>
            <div class="grid">
                <?php if (!empty($active_tutors)): ?>
                    <?php foreach ($active_tutors as $tutor): ?>
                        <div class="tutor-card">
                            <h3><?php echo htmlspecialchars($tutor['full_name']); ?> <?php if($tutor['is_verified']) echo '<span class="badge-verified">Verified</span>'; ?></h3>
                            <p style="color: var(--text-muted); font-size: 0.85rem; margin-bottom: 1rem;"><?php echo htmlspecialchars($tutor['qualification']); ?></p>
                            <div class="footer-meta">
                                <div><strong>$<?php echo htmlspecialchars(number_format($tutor['hourly_rate'], 2)); ?></strong>/hr</div>
                                <a href="#" class="booking-btn">Request Slot</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="tutor-card"><p>No active verified tutors registered yet.</p></div>
                <?php endif; ?>
            </div>
        </section>
    </div>
</body>
</html>