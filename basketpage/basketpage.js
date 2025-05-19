document.addEventListener('DOMContentLoaded', function() {
    const paymentBtn = document.querySelector('.payment-button');
    if (paymentBtn) {
        paymentBtn.addEventListener('click', function() {
            const total = paymentBtn.getAttribute('data-total');
            const tax = paymentBtn.getAttribute('data-tax');
            const final = paymentBtn.getAttribute('data-final');
            window.location.href = `../paymentpage/paymentpage.php?total=${total}&tax=${tax}&final=${final}`;
        });
    }
});