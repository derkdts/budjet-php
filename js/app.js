// app.js

function toggleModal(show) {
    const modal = document.getElementById('addModal');
    if (show) {
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
    } else {
        modal.classList.remove('active');
        document.body.style.overflow = 'auto';
    }
}

// Close modal on click outside
window.onclick = function(event) {
    const modal = document.getElementById('addModal');
    if (event.target == modal) {
        toggleModal(false);
    }
}

// Subtle entry animation for transaction list items
document.querySelectorAll('.transaction-item').forEach((item, index) => {
    item.style.animationDelay = `${index * 0.1}s`;
});
