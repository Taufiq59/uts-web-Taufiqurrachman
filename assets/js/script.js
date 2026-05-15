// Validasi sederhana untuk konfirmasi password di halaman register
function validateRegister() {
    const pass = document.getElementById('password').value;
    const confirm = document.getElementById('confirm_password').value;
    
    if (pass !== confirm) {
        alert("Konfirmasi password tidak cocok!");
        return false;
    }
    return true;
}


}