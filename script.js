document.querySelector('form').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    if (password.length < 6) {
        alert('La contraseña debe tener al menos 6 caracteres.');
        e.preventDefault();
    }
});