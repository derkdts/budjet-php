<?php
require_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? 'expense';
    $category = $_POST['category'] ?? 'General';
    $amount = (float)($_POST['amount'] ?? 0);
    $date = $_POST['date'] ?? date('Y-m-d');
    $description = $_POST['description'] ?? '';

    if ($amount > 0) {
        addTransaction($type, $category, $amount, $description, $date);
    }
}

header('Location: index.php');
exit();
?>
