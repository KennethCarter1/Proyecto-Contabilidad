function toggleModo() {
    var b = document.body, i = document.getElementById('icono-modo');
    b.classList.toggle('dark-mode');
    i.classList.toggle('fa-sun');
    i.classList.toggle('fa-moon');
    localStorage.setItem('darkMode', b.classList.contains('dark-mode'));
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

if (localStorage.getItem('darkMode') === 'true') {
    document.body.classList.add('dark-mode');
    var icono = document.getElementById('icono-modo');
    if (icono) {
        icono.classList.remove('fa-sun');
        icono.classList.add('fa-moon');
    }
}
