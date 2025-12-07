<?php
session_start();
include "koneksi.php";

// Proses login
if(isset($_POST['email'])){
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $query = mysqli_query($koneksi, "SELECT * FROM user_siswa where email='$email' and password='$password'");
    
    if(mysqli_num_rows($query)>0){
        $data = mysqli_fetch_array($query);
        $_SESSION['user_siswa'] = $data;
        echo '<script>alert("Selamat datang, '.$data['nama_lengkap'].'"); location.href="index.php";</script>';
    }else{
        echo '<script>alert("Email/password tidak sesuai.");</script>';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa - Student Track SMARIDASA</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap');
        
        body {
            font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, #744a29, #331905, #8f6341 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 500px;
            width: 100%;
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #744a29, #331905, #8f6341);
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        h1 {
            color: #2d3748;
            font-size: 28px;
            margin-bottom: 10px;
            font-weight: 700;
            font-family: 'Poppins', sans-serif;
        }

        .subtitle {
            color: #718096;
            font-size: 16px;
            margin-bottom: 30px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            margin-bottom: 25px;
        }

        label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
        }

        input[type="email"],
        input[type="password"] {
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 16px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            background: #f7fafc;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #331905;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        .submit-btn {
            background: linear-gradient(135deg, #331905 0%, #532d0f 100%);
            color: white;
            padding: 16px 32px;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            width: 100%;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .submit-btn:active {
            transform: translateY(-1px);
        }

        .submit-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .required {
            color: #e53e3e;
        }

        @media (max-width: 768px) {
            .container {
                padding: 30px 20px;
            }

            h1 {
                font-size: 24px;
            }
        }

        /* Alert Styles */
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: none;
            animation: slideIn 0.3s ease;
        }

        .alert.show {
            display: block;
        }

        .alert-error {
            background-color: #fed7d7;
            border: 1px solid #feb2b2;
            color: #9b2c2c;
        }

        .alert-success {
            background-color: #c6f6d5;
            border: 1px solid #9ae6b4;
            color: #22543d;
        }

        .alert-info {
            background-color: #ebf8ff;
            border: 1px solid #90cdf4;
            color: #331905;
        }

        .alert-link {
            color: #331905;
            text-decoration: underline;
            cursor: pointer;
            font-weight: 600;
        }

        .alert-link:hover {
            color: hsl(270, 37%, 46%);
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .input-note {
            font-size: 12px;
            color: #718096;
            margin-top: 5px;
            line-height: 1.4;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #718096;
            font-size: 14px;
        }

        .link-section {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }

        .link-text {
            color: #718096;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .auth-link {
            color: #331905;
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .auth-link:hover {
            color: #df993f;
        }

        .forgot-password {
            display: block;
            color: #331905;
            text-decoration: none;
            font-size: 14px;
            text-align: center;
            margin-top: 15px;
            transition: color 0.3s ease;
        }

        .forgot-password:hover {
            color: #d39d5f;
            text-decoration: underline;
        }

        /* Modal untuk forgot password */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            animation: fadeIn 0.3s ease;
        }

        .modal-content {
            background-color: white;
            margin: 15% auto;
            padding: 30px;
            border-radius: 15px;
            width: 90%;
            max-width: 400px;
            text-align: center;
            position: relative;
        }

        .modal-close {
            position: absolute;
            right: 15px;
            top: 15px;
            font-size: 24px;
            cursor: pointer;
            color: #718096;
        }

        .modal-close:hover {
            color: #2d3748;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Login Siswa</h1>
            <p class="subtitle">Student Track SMARIDASA</p>
        </div>

        <!-- Alert Messages -->
        <div id="alertContainer"></div>

        <form id="loginForm" method="post">
            <div class="form-group">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" required placeholder="Masukkan email Anda" pattern="[a-zA-Z0-9._%+-]+@gmail\.com$">
                <p class="input-note">Gunakan email @gmail.com yang telah didaftarkan</p>
            </div>

            <div class="form-group">
                <label for="password">Password <span class="required">*</span></label>
                <input type="password" id="password" name="password" required placeholder="Masukkan password">
            </div>

            <a href="#" class="forgot-password" onclick="showForgotPasswordModal()">Lupa Password?</a>

            <button type="submit" class="submit-btn">
                Masuk
            </button>
        </form>

        <div class="link-section">
            <p class="link-text">Belum punya akun?</p>
            <a href="signup.php" class="auth-link">Daftar di sini</a>
        </div>

        <div class="link-section">
            <p class="link-text">Login sebagai alumni?</p>
            <a href="loginalumni.php" class="auth-link">Login Alumni</a>
        </div>

        <div class="footer">
            <p>&copy; 2025 Student Track SMARIDASA. Hak Cipta Dilindungi.</p>
        </div>
    </div>

    <!-- Modal untuk Lupa Password -->
    <div id="forgotPasswordModal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeForgotPasswordModal()">&times;</span>
            <h3 style="margin-bottom: 20px; color: #2d3748;">Lupa Password?</h3>
            <p style="color: #718096; margin-bottom: 20px;">Hubungi administrator sekolah untuk reset password</p>
            <button onclick="closeForgotPasswordModal()" style="width: 100%; padding: 10px; background: linear-gradient(135deg, #331905 0%, #532d0f 100%); color: white; border: none; border-radius: 8px; cursor: pointer;">
                Tutup
            </button>
        </div>
    </div>

    <script>
        // Fungsi untuk menampilkan alert
        function showAlert(message, type, includeLink = false, linkText = '', linkAction = null) {
            const alertContainer = document.getElementById('alertContainer');
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type}`;
            
            let linkHtml = '';
            if (includeLink) {
                linkHtml = ` <span class="alert-link" onclick="${linkAction}">${linkText}</span>`;
            }
            
            alertDiv.innerHTML = message + linkHtml;
            alertContainer.innerHTML = '';
            alertContainer.appendChild(alertDiv);
            
            setTimeout(() => {
                alertDiv.classList.add('show');
            }, 100);

            // Auto hide after 8 seconds
            setTimeout(() => {
                alertDiv.classList.remove('show');
                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.parentNode.removeChild(alertDiv);
                    }
                }, 300);
            }, 8000);
        }

        // Fungsi validasi email
        function isValidEmail(email) {
            const emailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
            return emailRegex.test(email);
        }

        // Form submission handler
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            
            // Validasi input kosong
            if (!email || !password) {
                e.preventDefault();
                showAlert('Mohon lengkapi email dan password', 'error');
                return;
            }

            // Validasi format email
            if (!isValidEmail(email)) {
                e.preventDefault();
                showAlert('Format email tidak valid. Gunakan email @gmail.com', 'error');
                return;
            }

            // Tampilkan loading state
            const submitBtn = document.querySelector('.submit-btn');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Memverifikasi...';
            submitBtn.disabled = true;

            // Reset button setelah 2 detik (untuk kasus validasi client side)
            setTimeout(() => {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }, 2000);
        });

        // Fungsi untuk modal forgot password
        function showForgotPasswordModal() {
            document.getElementById('forgotPasswordModal').style.display = 'block';
        }

        function closeForgotPasswordModal() {
            document.getElementById('forgotPasswordModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('forgotPasswordModal');
            if (event.target == modal) {
                closeForgotPasswordModal();
            }
        }

        // Auto focus on email field saat halaman dimuat
        window.addEventListener('load', function() {
            document.getElementById('email').focus();
        });

        // Enter key handling
        document.getElementById('email').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                document.getElementById('password').focus();
            }
        });
    </script>
</body>
</html>