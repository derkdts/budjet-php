<!-- includes/modal.php -->
<div class="modal" id="addModal">
    <div class="modal-content">
        <h2 class="section-title" style="margin-bottom: 2rem;">Добавить транзакцию</h2>
        <form action="add_transaction.php" method="POST">
            <div class="form-group">
                <label>Тип</label>
                <select name="type" id="typeSelect" required onchange="updateCategories()">
                    <option value="expense">Расход</option>
                    <option value="income">Доход</option>
                </select>
            </div>
            <div class="form-group">
                <label>Категория</label>
                <select name="category" id="categorySelect" required>
                    <!-- Options populated by JS -->
                </select>
            </div>
            <div class="form-group">
                <label>Сумма</label>
                <input type="number" step="0.01" name="amount" placeholder="0.00" required>
            </div>
            <div class="form-group">
                <label>Дата</label>
                <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
            </div>
            <div style="display: flex; gap: 1rem; margin-top: 2rem;">
                <button type="submit" class="btn btn-primary" style="flex: 1; justify-content: center;">Сохранить</button>
                <button type="button" class="btn" style="background: rgba(255,255,255,0.1); flex: 1; justify-content: center;" onclick="toggleModal(false)">Отмена</button>
            </div>
        </form>
    </div>
</div>

<script>
const categories = {
    expense: ['Продукты', 'Жилье', 'Транспорт', 'Развлечения', 'Здоровье', 'Покупки', 'Подписки', 'Прочее'],
    income: ['Зарплата', 'Фриланс', 'Подарки', 'Инвестиции', 'Прочее']
};

function updateCategories() {
    const type = document.getElementById('typeSelect').value;
    const catSelect = document.getElementById('categorySelect');
    catSelect.innerHTML = '';
    
    categories[type].forEach(cat => {
        const option = document.createElement('option');
        option.value = cat;
        option.textContent = cat;
        catSelect.appendChild(option);
    });
}

// Initialize categories on load
document.addEventListener('DOMContentLoaded', updateCategories);
</script>
