<?php
require_once 'functions.php';

$filter = $_GET['filter'] ?? null;
$stats = getStats();
$transactions = getTransactions(20, $filter);
$categoryData = getCategoryData();
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BudgetFlow — Умный расчет бюджета</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div class="container">
            <header>
                <div>
                    <h1 class="section-title" style="font-size: 2rem; margin-bottom: 0.25rem;">Добрый день, <?php echo htmlspecialchars(getSetting('user_name')); ?>!</h1>
                    <p style="color: var(--text-secondary);">Ваш финансовый обзор на сегодня</p>
                </div>
                <button class="btn btn-primary" onclick="toggleModal(true)">
                    <span>+</span> Новая транзакция
                </button>
            </header>

        <!-- Stats -->
        <div class="stats-grid">
            <a href="index.php" class="card-link">
                <div class="card <?php echo !$filter ? 'active' : ''; ?>">
                    <div class="card-label">Общий баланс</div>
                    <div class="card-value"><?php echo formatCurrency($stats['balance']); ?></div>
                </div>
            </a>
            <a href="?filter=income" class="card-link">
                <div class="card <?php echo $filter === 'income' ? 'active' : ''; ?>" data-type="income">
                    <div class="card-label">Доходы</div>
                    <div class="card-value income">+ <?php echo formatCurrency($stats['total_income']); ?></div>
                </div>
            </a>
            <a href="?filter=expense" class="card-link">
                <div class="card <?php echo $filter === 'expense' ? 'active' : ''; ?>" data-type="expense">
                    <div class="card-label">Расходы</div>
                    <div class="card-value expense">- <?php echo formatCurrency($stats['total_expense']); ?></div>
                </div>
            </a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 3rem;">
            <!-- History -->
            <div>
                <h2 class="section-title">
                    <?php
                    if ($filter === 'income')
                        echo "История доходов";
                    elseif ($filter === 'expense')
                        echo "История расходов";
                    else
                        echo "Последние операции";
                    ?>
                </h2>
                <div class="transaction-list">
                    <?php if (empty($transactions)): ?>
                        <div style="color: var(--text-secondary); text-align: center; padding: 2rem;">
                            Пока нет операций. Добавьте первую!
                        </div>
                    <?php endif; ?>
                    <?php foreach ($transactions as $tx): ?>
                        <div class="transaction-item">
                            <div class="tx-info">
                                <span class="tx-category"><?php echo htmlspecialchars($tx['category']); ?></span>
                                <span class="tx-date"><?php echo $tx['date']; ?></span>
                            </div>
                            <div style="display: flex; align-items: center;">
                                <span class="tx-amount <?php echo $tx['type']; ?>">
                                    <?php echo ($tx['type'] == 'income' ? '+' : '-') . formatCurrency($tx['amount']); ?>
                                </span>
                                <form action="delete_transaction.php" method="POST" style="display: inline;">
                                    <input type="hidden" name="id" value="<?php echo $tx['id']; ?>">
                                    <button type="submit" class="tx-delete" onclick="return confirm('Удалить?')">✕</button>
                                </form>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Analysis -->
            <div class="charts-container">
                <h2 class="section-title">Аналитика расходов</h2>
                <div class="card">
                    <canvas id="categoryChart"></canvas>
                </div>
            </div>
        </div>
    </div>

        </div>
    </main>

    <!-- Modal -->
    <?php include 'includes/modal.php'; ?>

    <script src="js/app.js"></script>
    <script>
        // Inline chart data from PHP
        const categoryData = <?php echo json_encode($categoryData); ?>;

        if (categoryData.length > 0) {
            const ctx = document.getElementById('categoryChart').getContext('2d');
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: categoryData.map(d => d.category),
                    datasets: [{
                        data: categoryData.map(d => d.total),
                        backgroundColor: [
                            '#22d3ee', '#f472b6', '#fbbf24', '#818cf8', '#34d399', '#f87171'
                        ],
                        borderWidth: 0,
                        hoverOffset: 15
                    }]
                },
                options: {
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { color: '#94a3b8', padding: 20, font: { family: 'Outfit' } }
                        }
                    },
                    cutout: '70%'
                }
            });
        } else {
            document.querySelector('.charts-container').style.display = 'none';
        }
    </script>
</body>

</html>