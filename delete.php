<?php
require 'config.php';

if (isset($_GET['delete'])) {
    $users_id = $_GET['delete'];

    $stmt = $pdo->prepare("DELETE FROM orders WHERE users_id = ?");
    $stmt->execute([$users_id]);

    $stmt2 = $pdo->prepare("DELETE FROM users WHERE users_id = ?");
    $stmt2->execute([$users_id]);
}
?>
