<?php
// functions.php
require_once 'database.php';

function getTransactions($limit = 10, $type = null) {
    global $db;
    $sql = "SELECT * FROM transactions";
    if ($type) {
        $sql .= " WHERE type = :type";
    }
    $sql .= " ORDER BY date DESC, created_at DESC LIMIT :limit";
    
    $stmt = $db->prepare($sql);
    if ($type) {
        $stmt->bindValue(':type', $type);
    }
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getStats() {
    global $db;
    
    $stats = [
        'total_income' => 0,
        'total_expense' => 0,
        'balance' => 0
    ];

    $stmt = $db->query("SELECT type, SUM(amount) as total FROM transactions GROUP BY type");
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($results as $row) {
        if ($row['type'] === 'income') {
            $stats['total_income'] = $row['total'];
        } else {
            $stats['total_expense'] = $row['total'];
        }
    }

    $stats['balance'] = $stats['total_income'] - $stats['total_expense'];
    return $stats;
}

function getCategoryData() {
    global $db;
    $stmt = $db->query("SELECT category, SUM(amount) as total FROM transactions WHERE type = 'expense' GROUP BY category");
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function addTransaction($type, $category, $amount, $description, $date) {
    global $db;
    $stmt = $db->prepare("INSERT INTO transactions (type, category, amount, description, date) VALUES (?, ?, ?, ?, ?)");
    return $stmt->execute([$type, $category, $amount, $description, $date]);
}

function deleteTransaction($id) {
    global $db;
    $stmt = $db->prepare("DELETE FROM transactions WHERE id = ?");
    return $stmt->execute([$id]);
}

function formatCurrency($amount) {
    $currency = getSetting('currency') ?: '$';
    return $currency . ' ' . number_format($amount, 2);
}

function getSetting($key) {
    global $db;
    $stmt = $db->prepare("SELECT value FROM settings WHERE key = ?");
    $stmt->execute([$key]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    return $result ? $result['value'] : null;
}

function updateSetting($key, $value) {
    global $db;
    $stmt = $db->prepare("UPDATE settings SET value = ? WHERE key = ?");
    return $stmt->execute([$value, $key]);
}

function resetAllData() {
    global $db;
    return $db->exec("DELETE FROM transactions");
}

function getStatsByPeriod($startDate, $endDate) {
    global $db;
    $stats = ['income' => 0, 'expense' => 0];
    $stmt = $db->prepare("SELECT type, SUM(amount) as total FROM transactions WHERE date BETWEEN ? AND ? GROUP BY type");
    $stmt->execute([$startDate, $endDate]);
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $stats[$row['type']] = $row['total'];
    }
    return $stats;
}

function getCategoryDataByPeriod($startDate, $endDate) {
    global $db;
    $stmt = $db->prepare("SELECT category, SUM(amount) as total FROM transactions WHERE type = 'expense' AND date BETWEEN ? AND ? GROUP BY category ORDER BY total DESC");
    $stmt->execute([$startDate, $endDate]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function getTrendDataByPeriod($startDate, $endDate) {
    global $db;
    // Groups by date to show a line chart
    $stmt = $db->prepare("SELECT date, type, SUM(amount) as total FROM transactions WHERE date BETWEEN ? AND ? GROUP BY date, type ORDER BY date ASC");
    $stmt->execute([$startDate, $endDate]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
