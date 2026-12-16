document.addEventListener('DOMContentLoaded', () => {
    const checkbox = document.getElementById('paidConfirmation');
    const button = document.getElementById('confirmPaymentButton');
    const form = document.getElementById('checkoutForm');

    if (!checkbox || !button || !form) {
        return;
    }

    checkbox.addEventListener('change', () => {
        button.disabled = !checkbox.checked;
    });

    form.addEventListener('submit', () => {
        button.disabled = true;
        button.textContent = 'Mengirim konfirmasi...';
    });
});
