<?php
require_once 'functions.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_settings'])) {
        updateSetting('currency', $_POST['currency']);
        updateSetting('user_name', $_POST['user_name']);
        $message = 'Настройки сохранены!';
    }
    
    if (isset($_POST['reset_data'])) {
        resetAllData();
        $message = 'Все данные удалены!';
    }
}

$currency = getSetting('currency');
$userName = getSetting('user_name');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Настройки — BudgetFlow</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/sidebar.php'; ?>

    <main class="main-content">
        <div class="container">
            <header>
                <h1 class="section-title" style="font-size: 2rem;">Настройки</h1>
            </header>

            <?php if ($message): ?>
                <div class="card" style="margin-bottom: 2rem; border-color: var(--accent-income); background: rgba(34, 211, 238, 0.1);">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 2rem;">
                <!-- General Settings -->
                <div class="card">
                    <h2 class="section-title">Основные</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label>Валюта (символ)</label>
                            <input type="text" name="currency" value="<?php echo htmlspecialchars($currency); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Ваше имя</label>
                            <input type="text" name="user_name" value="<?php echo htmlspecialchars($userName); ?>" required>
                        </div>
                        <button type="submit" name="update_settings" class="btn btn-primary">Сохранить изменения</button>
                    </form>
                </div>

                <!-- Danger Zone -->
                <div class="card" style="border-color: rgba(225, 29, 72, 0.3);">
                    <h2 class="section-title" style="color: #f87171;">Опасная зона</h2>
                    <p style="color: var(--text-secondary); margin-bottom: 1.5rem; font-size: 0.9rem;">
                        Удаление всех данных необратимо. Будьте осторожны.
                    </p>
                    <form method="POST" onsubmit="return confirm('Вы уверены, что хотите удалить все транзакции?');">
                        <button type="submit" name="reset_data" class="btn" style="background: var(--gradient-expense); color: white;">
                            Очистить все данные
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <?php include 'includes/modal.php'; ?>
    <script src="js/app.js"></script>
</body>
</html>
