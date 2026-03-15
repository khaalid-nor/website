<?php
require_once '../config/db.php';
requireLogin();

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    try {
        // Get photo to delete file
        $stmt = $pdo->prepare("SELECT photo FROM trainers WHERE id = ?");
        $stmt->execute([$id]);
        $trainer = $stmt->fetch();

        if ($trainer && $trainer['photo']) {
            $filePath = '../uploads/' . $trainer['photo'];
            if (file_exists($filePath)) {
                unlink($filePath);
            }
        }

        $stmt = $pdo->prepare("DELETE FROM trainers WHERE id = ?");
        $stmt->execute([$id]);
        redirect('index.php', 'Trainer deleted successfully.');
    } catch (Exception $e) {
        redirect('index.php', 'Error deleting trainer.', 'error');
    }
} else {
    redirect('index.php');
}
