document.addEventListener('DOMContentLoaded', function() {
    // Payment button logic
    const paymentBtn = document.querySelector('.payment-button');
    if (paymentBtn) {
        paymentBtn.addEventListener('click', function() {
            const total = paymentBtn.getAttribute('data-total');
            const tax = paymentBtn.getAttribute('data-tax');
            const final = paymentBtn.getAttribute('data-final');
            window.location.href = `../paymentpage/paymentpage.php?total=${total}&tax=${tax}&final=${final}`;
        });
    }

    // Remove from basket logic
    document.querySelectorAll('.remove-from-basket-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const serviceId = this.getAttribute('data-service-id');
            const serviceItem = this.closest('.service-item');
            // FIX: Find quantity span inside the same service-item
            const quantitySpan = serviceItem.querySelector('.basket-quantity-value');

            fetch('../database/remove_from_basket.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/x-www-form-urlencoded'},
                body: 'service_id=' + encodeURIComponent(serviceId),
                credentials: 'same-origin'
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (data.newQuantity > 0) {
                        quantitySpan.textContent = data.newQuantity;
                    } else {
                        serviceItem.remove();
                    }
                    // Update summary values without reload
                    updateOrderSummary();
                } else {
                    alert(data.error || 'Failed to remove item.');
                }
            });
        });
    });

    function updateOrderSummary() {
    // Recalculate subtotal, tax, and total
    let subtotal = 0;
    document.querySelectorAll('.service-item').forEach(item => {
        const price = parseFloat(item.querySelector('.service-price').textContent.replace('€', '').replace(',', '.'));
        const quantity = parseInt(item.querySelector('.basket-quantity-value').textContent, 10);
        subtotal += price * quantity;
    });
    const tax = subtotal * 0.23;
    const total = subtotal + tax;

    // Get all summary-value spans
    const summaryValues = document.querySelectorAll('.summary-value');
    if (summaryValues.length >= 3) {
        summaryValues[0].textContent = '€' + subtotal.toFixed(2);
        summaryValues[1].textContent = '€' + tax.toFixed(2);
        summaryValues[2].textContent = '€' + total.toFixed(2);
    }

    // Update payment button data attributes
    const paymentBtn = document.querySelector('.payment-button');
    if (paymentBtn) {
        paymentBtn.setAttribute('data-total', subtotal.toFixed(2));
        paymentBtn.setAttribute('data-tax', tax.toFixed(2));
        paymentBtn.setAttribute('data-final', total.toFixed(2));
    }
}
});