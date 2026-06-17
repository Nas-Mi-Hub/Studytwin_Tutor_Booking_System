<?php
// register.php
require_once 'config.php';

$error = ''; $success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $password  = trim($_POST['password']);
    $confirm_p = trim($_POST['confirm_password']);
    $phone     = trim($_POST['phone']);
    $role      = trim($_POST['role']);

    if (empty($full_name) || empty($email) || empty($password) || empty($phone) || empty($role)) {
        $error = "All fields are required.";
    } elseif ($password !== $confirm_p) {
        $error = "Passwords do not match.";
    }

    if (empty($error)) {
        try {
            $check_stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = :email");
            $check_stmt->execute([':email' => $email]);

            if ($check_stmt->rowCount() > 0) {
                $error = "This email is already registered.";
            } else {
                $pdo->beginTransaction();
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                $user_stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, phone, role) VALUES (:name, :email, :pass, :phone, :role)");
                $user_stmt->execute([':name' => $full_name, ':email' => $email, ':pass' => $hashed_password, ':phone' => $phone, ':role' => $role]);
                $new_id = $pdo->lastInsertId();

                if ($role === 'Tutor') {
                    $tutor_stmt = $pdo->prepare("INSERT INTO tutors (user_id, bio, qualification, experience, hourly_rate, status) VALUES (:id, '', '', '', 0.00, 'Pending')");
                    $tutor_stmt->execute([':id' => $new_id]);
                }

                $pdo->commit();
                $success = "Registration successful! Redirecting to login...";
                header("refresh:2;url=login.php");
            }
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) { $pdo->rollBack(); }
            $error = "Error saving data: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Studytwin - Sign Up</title>
    <style>
        body { background-color: #0f172a; color: #f8fafc; font-family: sans-serif; display: flex; justify-content: center; align-items: center; min-height: 100vh; margin: 0; padding: 2rem 0; flex-direction: column; }
        .card { background: #1e293b; padding: 2.5rem; border-radius: 8px; border: 1px solid #334155; width: 100%; max-width: 450px; box-sizing: border-box; }
        h2 { color: #38bdf8; margin-top: 0; }
        .form-group { margin-bottom: 1.25rem; }
        label { display: block; margin-bottom: 0.5rem; color: #94a3b8; font-size: 0.9rem; }
        input, select { width: 100%; padding: 0.75rem; border-radius: 4px; border: 1px solid #334155; background: #0f172a; color: white; box-sizing: border-box; }
        .btn { background: #34d399; color: #0f172a; padding: 0.75rem; border: none; width: 100%; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .error { color: #f87171; margin-bottom: 1rem; font-size: 0.85rem; }
        .success { color: #34d399; margin-bottom: 1rem; font-size: 0.85rem; }
        .links { text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: #94a3b8; display: flex; flex-direction: column; gap: 0.5rem; }
        .links a { color: #38bdf8; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Create Account</h2>
        <?php if(!empty($error)) echo '<div class="error">'.$error.'</div>'; ?>
        <?php if(!empty($success)) echo '<div class="success">'.$success.'</div>'; ?>
        <form action="register.php" method="post">
            <div class="form-group"><label>Full Name</label><input type="text" name="full_name" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>
            <div class="form-group"><label>Phone</label><input type="text" name="phone" required></div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" required>
                    <option value="Student">Student (Find and book classes)</option>
                    <option value="Tutor">Tutor (Teach classes)</option>
                </select>
            </div>
            <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
            <div class="form-group"><label>Confirm Password</label><input type="password" name="confirm_password" required></div>
            <button type="submit" class="btn">Register</button>
        </form>
        <div class="links">
            <div>Existing account? <a href="login.php">Sign In here</a></div>
            <div><a href="index.php">← Cancel and Go Home</a></div>
        </div>
    </div>
</body>
</html>