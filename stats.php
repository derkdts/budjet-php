<?php
require_once 'functions.php';

$period = $_GET['period'] ?? 'month';
$startDate = $_GET['start'] ?? '';
$endDate = $_GET['end'] ?? '';

if (!$startDate || !$endDate) {
    switch ($period) {
        case 'week':
            $startDate = date('Y-m-d', strtotime('-7 days'));
            $endDate = date('Y-m-d');
            break;
        case 'year':
            $startDate = date('Y-01-01');
            $endDate = date('Y-12-31');
            break;
        case 'month':
        default:
            $startDate = date('Y-m-01');
            $endDate = date('Y-m-t');
            break;
    }
}

$stats = getStatsByPeriod($startDate, $endDate);
$categoryData = getCategoryDataByPeriod($startDate, $endDate);
$trendData = getTrendDataByPeriod($startDate, $endDate);

// Prepare Trend Data for JS
$labels = [];
$incomePoints = [];
$expensePoints = [];
foreach ($trendData as $row) {
    if (!in_array($row['date'], $labels)) {
        $labels[] = $row['date'];
    }
}
sort($labels);

foreach ($labels as $date) {
    $inc = 0; $exp = 0;
    foreach ($trendData as $row) {
        if ($row['date'] === $date) {
            if ($row['type'] === 'income') $inc = $row['total'];
            else $exp = $row['total'];
        }
    }
    $incomePoints[] = $inc;
    $expensePoints[] = $exp;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Статистика — BudgetFlow</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div class="container">
            <header>
                <h1 class="section-title" style="font-size: 2rem;">Статистика по периодам</h1>
                <button class="btn btn-primary" onclick="toggleModal(true)">
                    <span>+</span> Новая транзакция
                </button>
            </header>

        <div class="filter-bar">
            <a href="?period=week" class="filter-btn <?php echo $period == 'week' ? 'active' : ''; ?>">Неделя</a>
            <a href="?period=month" class="filter-btn <?php echo $period == 'month' ? 'active' : ''; ?>">Месяц</a>
            <a href="?period=year" class="filter-btn <?php echo $period == 'year' ? 'active' : ''; ?>">Год</a>
            <button class="filter-btn" onclick="document.getElementById('customForm').style.display='flex'">Свой период</button>
        </div>

        <form id="customForm" class="custom-range" style="display: <?php echo isset($_GET['start']) ? 'flex' : 'none'; ?>;">
            <input type="date" name="start" value="<?php echo $startDate; ?>">
            <input type="date" name="end" value="<?php echo $endDate; ?>">
            <button type="submit" class="btn btn-primary">Применить</button>
        </form>

        <div class="stats-grid">
            <div class="card">
                <div class="card-label">Выбрано за период</div>
                <div class="card-value"><?php echo formatCurrency($stats['income'] - $stats['expense']); ?></div>
            </div>
            <div class="card">
                <div class="card-label">Доходы за период</div>
                <div class="card-value income">+ <?php echo formatCurrency($stats['income']); ?></div>
            </div>
            <div class="card">
                <div class="card-label">Расходы за период</div>
                <div class="card-value expense">- <?php echo formatCurrency($stats['expense']); ?></div>
            </div>
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-top: 2rem;">
            <div class="card" style="grid-column: span 2;">
                <h3 class="section-title">Динамика (Доходы vs Расходы)</h3>
                <canvas id="trendChart"></canvas>
            </div>
            
            <div class="card">
                <h3 class="section-title">Расходы по категориям</h3>
                <canvas id="periodCategoryChart"></canvas>
            </div>

            <div class="card">
                <h3 class="section-title">Топ категорий</h3>
                <div style="margin-top: 1rem;">
                    <?php foreach (array_slice($categoryData, 0, 5) as $cat): ?>
                        <div style="display: flex; justify-content: space-between; padding: 0.75rem 0; border-bottom: 1px solid var(--border-color);">
                            <span><?php echo htmlspecialchars($cat['category']); ?></span>
                            <span class="expense" style="font-weight: 600;">- <?php echo formatCurrency($cat['total']); ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>

        </div>
    </main>

    <!-- Modal for new transaction (reused from index.php) -->
    <?php include 'includes/modal.php'; ?>

    <script src="js/app.js"></script>
    <script>
        const ctxTrend = document.getElementById('trendChart').getContext('2d');
        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($labels); ?>,
                datasets: [
                    {
                        label: 'Доходы',
                        data: <?php echo json_encode($incomePoints); ?>,
                        borderColor: '#22d3ee',
                        backgroundColor: 'rgba(34, 211, 238, 0.1)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Расходы',
                        data: <?php echo json_encode($expensePoints); ?>,
                        borderColor: '#f472b6',
                        backgroundColor: 'rgba(244, 114, 182, 0.1)',
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { labels: { color: '#94a3b8', font: { family: 'Outfit' } } }
                },
                scales: {
                    x: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } },
                    y: { ticks: { color: '#94a3b8' }, grid: { color: 'rgba(255,255,255,0.05)' } }
                }
            }
        });

        const ctxCat = document.getElementById('periodCategoryChart').getContext('2d');
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode(array_map(fn($c) => $c['category'], $categoryData)); ?>,
                datasets: [{
                    data: <?php echo json_encode(array_map(fn($c) => $c['total'], $categoryData)); ?>,
                    backgroundColor: ['#22d3ee', '#f472b6', '#fbbf24', '#818cf8', '#34d399', '#f87171'],
                    borderWidth: 0
                }]
            },
            options: {
                cutout: '75%',
                plugins: {
                    legend: { position: 'bottom', labels: { color: '#94a3b8', font: { family: 'Outfit' } } }
                }
            }
        });
    </script>
</body>
</html>
