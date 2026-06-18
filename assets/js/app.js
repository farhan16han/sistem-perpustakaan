const togglePassword = document.getElementById('togglePassword');
const passwordInput = document.getElementById('passwordInput');
const loginForm = document.getElementById('loginForm');
const btnLogin = document.getElementById('btnLogin');

if (togglePassword && passwordInput) {
    togglePassword.addEventListener('click', function () {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);

        this.innerHTML = type === 'password'
            ? '<i class="bi bi-eye"></i>'
            : '<i class="bi bi-eye-slash"></i>';
    });
}

if (loginForm && btnLogin) {
    loginForm.addEventListener('submit', function () {
        btnLogin.querySelector('.btn-text').classList.add('d-none');
        btnLogin.querySelector('.btn-loading').classList.remove('d-none');
        btnLogin.disabled = true;
    });
}

const btnSidebar = document.getElementById('btnSidebar');
const sidebar = document.getElementById('sidebar');

if (btnSidebar && sidebar) {
    btnSidebar.addEventListener('click', function () {
        sidebar.classList.toggle('show');
    });
}

const deleteButtons = document.querySelectorAll('.btn-delete');

if (deleteButtons.length > 0 && typeof Swal !== 'undefined') {
    deleteButtons.forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();

            const href = this.getAttribute('href');

            Swal.fire({
                title: 'Hapus data?',
                text: 'Data yang sudah dihapus tidak bisa dikembalikan.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });
}

// Konfirmasi logout
const logoutButtons = document.querySelectorAll('.btn-logout');

if (logoutButtons.length > 0 && typeof Swal !== 'undefined') {
    logoutButtons.forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.preventDefault();

            const href = this.getAttribute('href');

            Swal.fire({
                title: 'Keluar dari sistem?',
                text: 'Sesi login kamu akan diakhiri.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, logout',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
        });
    });
}

// Alert sukses otomatis hilang
const alerts = document.querySelectorAll('.alert');

if (alerts.length > 0) {
    setTimeout(() => {
        alerts.forEach((alert) => {
            alert.style.transition = '0.4s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-8px)';

            setTimeout(() => {
                alert.remove();
            }, 400);
        });
    }, 3500);
}

// Efek klik tombol submit
const submitButtons = document.querySelectorAll('button[type="submit"]');

submitButtons.forEach((button) => {
    button.addEventListener('click', function () {
        this.classList.add('disabled');
    });
});