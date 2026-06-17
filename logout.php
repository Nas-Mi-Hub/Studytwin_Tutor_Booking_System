<?php
// logout.php
require_once 'config.php';

if (isset($_SESSION["db_session_id"])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM user_sessions WHERE session_id = :session_id");
        $stmt->execute([':session_id' => $_SESSION["db_session_id"]]);
    } catch (PDOException $e) { /* Fail silently during teardown */ }
}

$_SESSION = array();
session_destroy();
header("location: login.php");
exit;
?>