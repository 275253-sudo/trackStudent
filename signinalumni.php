<?php
session_start();
include "koneksi.php";

// Proses registrasi alumni
if(isset($_POST['nama_lengkap'])){
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    $nama = $_POST['nama_lengkap'];
    $keluarga = $_POST['nama_keluarga'];
    $angkatan = $_POST['angkatan'];
    $ptn = $_POST['ptn'];
    $fakultas = $_POST['fakultas'];
    $jurusan = $_POST['jurusan_prodi'];
    $jalur = $_POST['jalur'];
    $whatsapp = $_POST['kontak_whatsapp'];
    $instagram = $_POST['kontak_instagram'];
    $konfirmasi_password = $_POST['konfirmasi_password'];
    
    // Validasi konfirmasi password
    if($_POST['password'] !== $konfirmasi_password){
        echo '<script>alert("Password dan konfirmasi password tidak cocok!")</script>';
    } else {
        // Perbaiki query SQL untuk tabel user_alumni
        $query = mysqli_query($koneksi, "INSERT INTO user_alumni(
            nama_lengkap, 
            nama_keluarga, 
            angkatan, 
            ptn, 
            fakultas, 
            jurusan_prodi, 
            jalur, 
            kontak_whatsapp, 
            kontak_instagram, 
            email, 
            password,
            konfirmasi_password
        ) VALUES(
            '$nama',
            '$keluarga',
            '$angkatan',
            '$ptn',
            '$fakultas',
            '$jurusan',
            '$jalur',
            '$whatsapp',
            '$instagram',
            '$email',
            '$password',
            '" . md5($konfirmasi_password) . "'
        )");
        
        if($query) {
            echo '<script>alert("Selamat, pendaftaran sebagai alumni berhasil. Silahkan login.")</script>';
            echo '<script>window.location.href = "login.php";</script>';
        } else {
            echo '<script>alert("Pendaftaran gagal.")</script>';
            echo "Error: " . mysqli_error($koneksi); // Untuk debugging
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Alumni - Student Track SMARIDASA</title>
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
            max-width: 800px;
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

        .logo {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, #744a29, #331905);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 24px;
            font-weight: bold;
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

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 14px;
            font-family: 'Inter', sans-serif;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"],
        select {
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 16px;
            font-family: 'Inter', sans-serif;
            transition: all 0.3s ease;
            background: #f7fafc;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        select:focus {
            outline: none;
            border-color: #331905;
            background: white;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        select {
            cursor: pointer;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='m6 8 4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 12px center;
            background-repeat: no-repeat;
            background-size: 16px;
            padding-right: 40px;
        }

        .submit-btn {
            background: linear-gradient(135deg, #744a29, #331905 100%);
            color: white;
            padding: 16px 32px;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 30px;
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

            .form-grid {
                grid-template-columns: 1fr;
            }

            h1 {
                font-size: 24px;
            }
        }

        .section-divider {
            border: none;
            height: 2px;
            background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
            margin: 30px 0;
        }

        .section-title {
            color: #4a5568;
            font-size: 18px;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
        }

        .section-title::before {
            content: '';
            width: 4px;
            height: 20px;
            background: linear-gradient(135deg, #744a29, #331905, #8f6341);
            border-radius: 2px;
            margin-right: 10px;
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

        .alert-warning {
            background-color: #fef5e7;
            border: 1px solid #f6e05e;
            color: #975a16;
        }

        .alert-info {
            background-color: #ebf8ff;
            border: 1px solid #90cdf4;
            color: #2a69ac;
        }

        .alert-link {
            color: #667eea;
            text-decoration: underline;
            cursor: pointer;
            font-weight: 600;
        }

        .alert-link:hover {
            color: #764ba2;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .password-requirements {
            font-size: 12px;
            color: #718096;
            margin-top: 5px;
            line-height: 1.4;
        }

        .password-requirements.invalid {
            color: #e53e3e;
        }

        .password-requirements.valid {
            color: #38a169;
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
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">ST</div>
            <h1>Daftar Alumni Student Track</h1>
            <p class="subtitle">SMARIDASA - Sistem Tracking Alumni</p>
        </div>

        <!-- Alert Messages -->
        <div id="alertContainer"></div>

        <form id="alumniForm" method="post">
            <div class="section-title">Data Pribadi</div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" required>
                </div>

                <div class="form-group">
                    <label for="nama_keluarga">Nama Keluarga di SMA <span class="required">*</span></label>
                    <select id="nama_keluarga" name="nama_keluarga" required>
                        <option value="">Pilih Keluarga</option>
                        <option value="Titanium ordo">Titanium ordo</option>
                        <option value="Sinus Zinc">Sinus Zinc</option>
                        <option value="Kubus Gradien">Kubus Gradien</option>
                        <option value="Limas Tangen">Limas Tangen</option>
                        <option value="Polygon Matrix">Polygon Matrix</option>
                        <option value="Implikasi Tembereng">Implikasi Tembereng</option>
                        <option value="Silikon Oksigen">Silikon Oksigen</option>
                        <option value="Natriun Neon">Natriun Neon</option>
                        <option value="Differensial Limit">Differensial Limit</option>
                        <option value="Vektor Lithium">Vektor Lithium</option>
                        <option value="Modus Aurum">Modus Aurum</option>
                        <option value="Iodium Phytagoras">Iodium Phytagoras</option>
                        <option value="Parabola Chlorine">Parabola Chlorine</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="angkatan">Angkatan <span class="required">*</span></label>
                    <select id="angkatan" name="angkatan" required>
                        <option value="">Pilih Angkatan</option>
                        <option value="Angkatan 25 (HIVE)">Angkatan 25 (HIVE)</option>
                        <option value="Angkatan 26 (ONYX)">Angkatan 26 (ONYX)</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" required pattern="[a-zA-Z0-9._%+-]+@gmail\.com$">
                    <div class="password-requirements">Hanya menerima alamat email @gmail.com</div>
                </div>
            </div>

            <hr class="section-divider">
            <div class="section-title">Informasi Pendidikan Tinggi</div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="ptn">PTN <span class="required">*</span></label>
                    <input type="text" id="ptn" name="ptn" required placeholder="Contoh: Universitas Indonesia">
                </div>

                <div class="form-group">
                    <label for="fakultas">Fakultas <span class="required">*</span></label>
                    <input type="text" id="fakultas" name="fakultas" required placeholder="Contoh: Fakultas Teknik">
                </div>

                <div class="form-group">
                    <label for="jurusan_prodi">Jurusan/Program Studi <span class="required">*</span></label>
                    <input type="text" id="jurusan_prodi" name="jurusan_prodi" required placeholder="Contoh: Teknik Informatika">
                </div>

                <div class="form-group">
                    <label for="jalur">Jalur Masuk <span class="required">*</span></label>
                    <select id="jalur" name="jalur" required>
                        <option value="">Pilih Jalur</option>
                        <option value="SNBP">SNBP</option>
                        <option value="SNBT">SNBT</option>
                        <option value="MANDIRI">MANDIRI</option>
                    </select>
                </div>
            </div>

            <hr class="section-divider">
            <div class="section-title">Informasi Kontak</div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="kontak_whatsapp">Kontak WhatsApp <span class="required">*</span></label>
                    <input type="text" id="kontak_whatsapp" name="kontak_whatsapp" placeholder="0812xxxxxxx" required>
                </div>

                <div class="form-group">
                    <label for="kontak_instagram">Kontak Instagram <span class="required">*</span></label>
                    <input type="text" id="kontak_instagram" name="kontak_instagram" placeholder="@username" required>
                </div>
            </div>

            <hr class="section-divider">
            <div class="section-title">Keamanan Akun</div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="password">Password <span class="required">*</span></label>
                    <input type="password" id="password" name="password" required>
                    <div id="passwordReq" class="password-requirements">
                        Password harus minimal 8 karakter, mengandung huruf besar, huruf kecil, angka, dan simbol
                    </div>
                </div>

                <div class="form-group">
                    <label for="konfirmasi_password">Konfirmasi Password <span class="required">*</span></label>
                    <input type="password" id="konfirmasi_password" name="konfirmasi_password" required>
                </div>
            </div>

            <button type="submit" class="submit-btn">
                Daftar Sebagai Alumni
            </button>
        </form>

        <div class="link-section">
            <p class="link-text">Sudah punya akun?</p>
            <a href="login.php" class="auth-link">Login di sini</a>
        </div>

        <div class="footer">
            <p>&copy; 2025 Student Track SMARIDASA. Hak Cipta Dilindungi.</p>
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

            // Auto hide after 10 seconds
            setTimeout(() => {
                alertDiv.classList.remove('show');
                setTimeout(() => {
                    if (alertDiv.parentNode) {
                        alertDiv.parentNode.removeChild(alertDiv);
                    }
                }, 300);
            }, 10000);
        }

        // Fungsi validasi email
        function isValidEmail(email) {
            const emailRegex = /^[a-zA-Z0-9._%+-]+@gmail\.com$/;
            return emailRegex.test(email);
        }

        // Fungsi validasi password
        function validatePassword(password) {
            const minLength = password.length >= 8;
            const hasUpper = /[A-Z]/.test(password);
            const hasLower = /[a-z]/.test(password);
            const hasNumber = /\d/.test(password);
            const hasSymbol = /[!@#$%^&*(),.?":{}|<>]/.test(password);
            
            return {
                isValid: minLength && hasUpper && hasLower && hasNumber && hasSymbol,
                requirements: {
                    minLength,
                    hasUpper,
                    hasLower,
                    hasNumber,
                    hasSymbol
                }
            };
        }

        // Event listener untuk password validation
        document.getElementById('password').addEventListener('input', function(e) {
            const password = e.target.value;
            const validation = validatePassword(password);
            const reqDiv = document.getElementById('passwordReq');
            
            if (password === '') {
                reqDiv.className = 'password-requirements';
                reqDiv.textContent = 'Password harus minimal 8 karakter, mengandung huruf besar, huruf kecil, angka, dan simbol';
            } else if (validation.isValid) {
                reqDiv.className = 'password-requirements valid';
                reqDiv.textContent = 'Password sudah sesuai syarat ✓';
            } else {
                reqDiv.className = 'password-requirements invalid';
                const missing = [];
                if (!validation.requirements.minLength) missing.push('minimal 8 karakter');
                if (!validation.requirements.hasUpper) missing.push('huruf besar');
                if (!validation.requirements.hasLower) missing.push('huruf kecil');
                if (!validation.requirements.hasNumber) missing.push('angka');
                if (!validation.requirements.hasSymbol) missing.push('simbol');
                
                reqDiv.textContent = `Kurang: ${missing.join(', ')}`;
            }
        });

        // Form submission handler
        document.getElementById('alumniForm').addEventListener('submit', function(e) {
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('konfirmasi_password').value;
            
            // Validasi email
            if (!isValidEmail(email)) {
                e.preventDefault();
                showAlert('Hanya menerima alamat email dengan domain @gmail.com', 'error');
                return;
            }

            // Validasi password
            const passwordValidation = validatePassword(password);
            if (!passwordValidation.isValid) {
                e.preventDefault();
                showAlert('Password tidak memenuhi syarat keamanan. Pastikan password memiliki minimal 8 karakter dengan kombinasi huruf besar, huruf kecil, angka, dan simbol.', 'error');
                return;
            }

            // Validasi konfirmasi password
            if (password !== confirmPassword) {
                e.preventDefault();
                showAlert('Konfirmasi password tidak sesuai dengan password yang dimasukkan', 'error');
                return;
            }

            // Validasi field wajib
            const requiredFields = this.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#e53e3e';
                } else {
                    field.style.borderColor = '#e2e8f0';
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showAlert('Mohon lengkapi semua field yang wajib diisi (bertanda *)', 'error');
                return;
            }

            // Tampilkan loading state
            const submitBtn = document.querySelector('.submit-btn');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Memproses...';
            submitBtn.disabled = true;

            // Reset button setelah 3 detik
            setTimeout(() => {
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });

        // Real-time validation for confirm password
        document.getElementById('konfirmasi_password').addEventListener('input', function(e) {
            const password = document.getElementById('password').value;
            const confirmPassword = e.target.value;
            
            if (confirmPassword.length > 0) {
                if (password !== confirmPassword) {
                    this.style.borderColor = '#e53e3e';
                } else {
                    this.style.borderColor = '#38a169';
                }
            }
        });

        // Auto focus on first field
        window.addEventListener('load', function() {
            document.getElementById('nama_lengkap').focus();
        });
    </script>
</body>
</html>