function toggleModo() {
    var b = document.body, i = document.getElementById('icono-modo');
    b.classList.toggle('dark-mode');
    i.classList.toggle('fa-sun');
    i.classList.toggle('fa-moon');
}

function togglePass() {
    var p = document.getElementById('pass');
    var i = p.nextElementSibling;
    if (p.type === 'password') {
        p.type = 'text';
        i.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        p.type = 'password';
        i.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
