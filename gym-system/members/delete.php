<?php
require_once '../config/db.php';
requireLogin();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        // Get photo to delete file
        $stmt = $pdo->prepare("SELECT photo FROM members WHERE id = ?");
        $stmt->execute([$id]);
        $member = $stmt->fetch();

        if ($member && $member['photo']) {
            $filePath = '../uploads/' . $member['photo'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $stmt = $pdo->prepare("DELETE FROM members WHERE id = ?");
        $stmt->execute([$id]);
        redirect('index.php', 'Member deleted successfully.');
    } catch (Exception $e) {
        redirect('index.php', 'Error deleting member.', 'error');
    }
} else {
    redirect('index.php');
}
