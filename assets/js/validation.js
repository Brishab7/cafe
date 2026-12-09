// Pokhara Cafe JavaScript scaffold.
document.addEventListener('DOMContentLoaded', () => {
    const resDate = document.getElementById('reservation_date');
    if (resDate) {
        resDate.min = new Date().toISOString().split('T')[0];
    }

    document.querySelectorAll('form[data-validate]').forEach(form => {
        form.addEventListener('submit', (e) => {
            const phone = form.querySelector('input[name="phone"]');
            if (phone && phone.value.trim() !== '' && !/^[0-9+\-\s()]{7,20}$/.test(phone.value.trim())) {
                e.preventDefault();
                alert('Please enter a valid phone number.');
                phone.focus();
            }
        });
    });
});