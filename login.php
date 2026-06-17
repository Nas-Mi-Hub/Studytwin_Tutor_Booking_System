<?php
// login.php
require_once 'config.php';

if (isset($_SESSION["loggedin"]) && $_SESSION["loggedin"] === true) {
    header("location: " . ($_SESSION["role"] === 'Tutor' ? "dashboard.php" : "index.php"));
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (!empty($email) && !empty($password)) {
        $sql = "SELECT user_id, full_name, password, role FROM users WHERE email = :email";
        if ($stmt = $pdo->prepare($sql)) {
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            if ($stmt->execute()) {
                if ($stmt->rowCount() == 1) {
                    if ($row = $stmt->fetch()) {
                        if (password_verify($password, $row['password'])) {
                            
                            $session_id = bin2hex(random_bytes(32));
                            $session_sql = "INSERT INTO user_sessions (session_id, user_id, ip_address, user_agent) VALUES (:session_id, :user_id, :ip, :ua)";
                            $session_stmt = $pdo->prepare($session_sql);
                            $session_stmt->execute([
                                ':session_id' => $session_id,
                                ':user_id' => $row['user_id'],
                                ':ip' => $_SERVER['REMOTE_ADDR'],
                                ':ua' => $_SERVER['HTTP_USER_AGENT']
                            ]);

                            $_SESSION["loggedin"] = true;
                            $_SESSION["user_id"] = $row['user_id'];
                            $_SESSION["username"] = $row['full_name'];
                            $_SESSION["role"] = $row['role'];
                            $_SESSION["db_session_id"] = $session_id;

                            header("location: " . ($row['role'] === 'Tutor' ? "dashboard.php" : "index.php"));
                            exit;
                        } else { $error = "The password you entered was not valid."; }
                    }
                } else { $error = "No account found with that email."; }
            }
        }
    } else { $error = "Please fill in all fields."; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8"><title>Studytwin - Sign In</title>
    <style>
        body { background-color: #0f172a; color: #f8fafc; font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; flex-direction: column; }
        .card { background: #1e293b; padding: 2.5rem; border-radius: 8px; border: 1px solid #334155; width: 100%; max-width: 400px; }
        h2 { color: #38bdf8; margin-top: 0; }
        .form-group { margin-bottom: 1.25rem; }
        label { display: block; margin-bottom: 0.5rem; color: #94a3b8; font-size: 0.9rem; }
        input { width: 100%; padding: 0.75rem; border-radius: 4px; border: 1px solid #334155; background: #0f172a; color: white; box-sizing: border-box; }
        input:focus { border-color: #38bdf8; outline: none; }
        .btn { background: #38bdf8; color: #0f172a; padding: 0.75rem; border: none; width: 100%; border-radius: 4px; font-weight: bold; cursor: pointer; }
        .error { color: #f87171; font-size: 0.85rem; margin-bottom: 1rem; }
        .links { text-align: center; margin-top: 1.5rem; font-size: 0.9rem; color: #94a3b8; display: flex; flex-direction: column; gap: 0.5rem; }
        .links a { color: #38bdf8; text-decoration: none; }
    </style>
</head>
<body>
    <div class="card">
        <h2>Sign In</h2>
        <?php if(!empty($error)) echo '<div class="error">'.$error.'</div>'; ?>
        <form action="login.php" method="post">
            <div class="form-group"><label>Email</label><input type="email" name="email" required></div>    
            <div class="form-group"><label>Password</label><input type="password" name="password" required></div>
            <button type="submit" class="btn">Login</button>
        </form>
        <div class="links">
            <div>New to platform? <a href="register.php">Create an account</a></div>
            <div><a href="index.php">← Back to Homepage</a></div>
        </div>
    </div>
</body>
</html>