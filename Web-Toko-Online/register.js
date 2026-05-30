// Fungsi fake reCAPTCHA
document.getElementById('fakeCheck').addEventListener('click', function () {
    const box = this;
    const loader = box.querySelector('.loader');
    const checkmark = box.querySelector('.checkmark');
    if (box.classList.contains('checked')) return;
    loader.style.display = 'block';
    setTimeout(() => {
        loader.style.display = 'none';
        box.classList.add('checked');
    }, 1500);
});

// Fungsi toggle password
function togglePassword(inputId, toggleIcon) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
        toggleIcon.textContent = '🙈';
    } else {
        input.type = 'password';
        toggleIcon.textContent = '🐵';
    }
}