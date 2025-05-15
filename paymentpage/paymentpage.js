document.getElementById('card').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '').substring(0, 16);
    const parts = value.match(/.{1,4}/g);
    if(parts) {
        e.target.value = parts.join(' ');
    }
})

document.getElementById('checkoutForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const name = document.getElementById('name').value.trim();
        const card = document.getElementById('card').value.replace(/\s/g, '').trim();
        const expiry = document.getElementById('expiry').value.trim();
        const cvv = document.getElementById('cvv').value.trim();

        if (name === '') {
            alert("Name is required.");
            return;
        }

        if(!/^\d{16}$/.test(card)) {
            alert("Card number must be 16 digits.");
            return;
        }

        if(!/^\d{2}\/\d{2}$/.test(expiry)) {
            alert("Expiry date must be in MM/YY format.");
            return;
        }

        const [monthStr, yearStr] = expiry.split('/');
        const month = parseInt(monthStr, 10);
        const year = parseInt("20" + yearStr, 10);
        const now = new Date();
        const expiryDate = new Date(year, month - 1);

        if(month < 1 || month > 12 || expiryDate < new Date(now.getFullYear(), now.getMonth())) {
            alert("Expiry date is invalid or has passed.");
            return;
        }

        if(!/^\d{3}$/.test(cvv)) {
            alert("CVV must be 3 digits.");
            return;
        }

        document.getElementById('successMsg').style.display = 'block';
        this.reset();
    });

window.addEventListener('DOMContentLoaded', () => {
    document.getElementById('checkoutForm').reset();
});