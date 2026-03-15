<?php
require_once '../config/db.php';
requireLogin();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        $stmt = $pdo->prepare("DELETE FROM membership_plans WHERE id = ?");
        $stmt->execute([$id]);
        redirect('index.php', 'Plan deleted successfully.');
    } catch (Exception $e) {
        redirect('index.php', 'Error deleting plan.', 'error');
    }
} else {
    redirect('index.php');
}
