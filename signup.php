<?php
session_start();
include "koneksi.php";

// Proses registrasi
if(isset($_POST['nama_lengkap'])){
    $nama = $_POST['nama_lengkap'];
    $keluarga = $_POST['nama_keluarga'];
    $kelas = $_POST['kelas'];
    $nilai = $_POST['rata_rata_rapot'];
    $ptn = $_POST['ptn_tujuan'];
    $jurusan = $_POST['jurusan_tujuan'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);
    
    // Perbaiki query SQL
    $query = mysqli_query($koneksi, "INSERT INTO user_siswa(nama_lengkap, nama_keluarga, kelas, rata_rata_rapot, ptn_tujuan, jurusan_tujuan, email, password) 
                                    VALUES('$nama','$keluarga','$kelas','$nilai','$ptn','$jurusan','$email','$password')");
    
    if($query) {
        echo '<script>alert("Selamat, pendaftaran anda berhasil. Silahkan login.")</script>';
    } else {
        echo '<script>alert("Pendaftaran gagal.")</script>';
        echo "Error: " . mysqli_error($koneksi); // Untuk debugging
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Siswa - Student Track SMARIDASA</title>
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
        input[type="number"],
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
        input[type="number"]:focus,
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
            background: linear-gradient(135deg, #8f6341 0%, #331905 100%);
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
            background: linear-gradient(135deg, #8f6341, #331905);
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
            <h1>Daftar Akun Siswa</h1>
            <p class="subtitle">Student Track SMARIDASA</p>
        </div>

        <!-- Alert Messages -->
        <div id="alertContainer"></div>

        <form id="registrationForm" method="post">
            <div class="section-title">Data Pribadi</div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap <span class="required">*</span></label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" required placeholder="Masukkan nama lengkap">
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
                    <label for="kelas">Kelas <span class="required">*</span></label>
                    <select id="kelas" name="kelas" required>
                        <option value="">Pilih Kelas</option>
                        <option value="XII-1">XII-1</option>
                        <option value="XII-2">XII-2</option>
                        <option value="XII-3">XII-3</option>
                        <option value="XII-4">XII-4</option>
                        <option value="XII-5">XII-5</option>
                        <option value="XII-6">XII-6</option>
                        <option value="XII-7">XII-7</option>
                        <option value="XII-8">XII-8</option>
                        <option value="XII-9">XII-9</option>
                        <option value="XII-10">XII-10</option>
                        <option value="XII-11">XII-11</option>
                        <option value="XII-12">XII-12</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="rata_rata_rapot">Rata-rata Nilai Rapor <span class="required">*</span></label>
                    <input type="number" id="rata_rata_rapot" name="rata_rata_rapot" step="0.01" required placeholder="Contoh: 85.75">
                    <p class="input-note">Masukkan angka saja (gunakan titik untuk desimal)</p>
                </div>
            </div>

            <hr class="section-divider">
            <div class="section-title">Tujuan Pendidikan Tinggi</div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="ptn_tujuan">PTN Tujuan <span class="required">*</span></label>
                    <input type="text" id="ptn_tujuan" name="ptn_tujuan" required placeholder="Masukkan PTN tujuan">
                </div>

                <div class="form-group">
                    <label for="jurusan_tujuan">Jurusan Tujuan <span class="required">*</span></label>
                    <input type="text" id="jurusan_tujuan" name="jurusan_tujuan" required placeholder="Masukkan jurusan tujuan">
                </div>
            </div>

            <hr class="section-divider">
            <div class="section-title">Keamanan Akun</div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="email">Email <span class="required">*</span></label>
                    <input type="email" id="email" name="email" required placeholder="contoh: namaemail@gmail.com" pattern="[a-zA-Z0-9._%+-]+@gmail\.com$">
                    <p class="input-note">Hanya menerima alamat email @gmail.com</p>
                </div>

                <div class="form-group">
                    <label for="password">Password <span class="required">*</span></label>
                    <input type="password" id="password" name="password" required placeholder="Buat password">
                    <p class="input-note">Password harus terdiri dari minimal 8 karakter, mengandung huruf kapital, angka, dan titik (.) atau garis bawah (_)</p>
                </div>

                <div class="form-group full-width">
                    <label for="konfirmasi_password">Konfirmasi Password <span class="required">*</span></label>
                    <input type="password" id="konfirmasi_password" name="konfirmasi_password" required placeholder="Ulangi password">
                </div>
            </div>

            <button type="submit" class="submit-btn">
                Daftar Akun
            </button>
        </form>

        <div class="link-section">
            <p class="link-text">Sudah punya akun?</p>
            <a href="login.php" class="auth-link">Login di sini</a>
        </div>

        <div class="link-section">
            <p class="link-text">Daftar sebagai alumni?</p>
            <a href="signinalumni.php" class="auth-link">Daftar disini</a>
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
            const hasNumber = /\d/.test(password);
            const hasSymbol = /[._]/.test(password);
            
            return {
                isValid: minLength && hasUpper && hasNumber && hasSymbol,
                requirements: {
                    minLength,
                    hasUpper,
                    hasNumber,
                    hasSymbol
                }
            };
        }

        // Form submission handler
        document.getElementById('registrationForm').addEventListener('submit', function(e) {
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
                showAlert('Password harus memenuhi: minimal 8 karakter, mengandung huruf kapital, angka, dan tanda baca (. atau _)', 'error');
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

        // Real-time validation for password
        document.getElementById('password').addEventListener('input', function(e) {
            const password = e.target.value;
            if (password.length > 0) {
                const validation = validatePassword(password);
                if (!validation.isValid) {
                    this.style.borderColor = '#e53e3e';
                } else {
                    this.style.borderColor = '#38a169';
                }
            }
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

        // Real-time validation for email
        document.getElementById('email').addEventListener('input', function(e) {
            const email = e.target.value;
            if (email.length > 0) {
                if (!isValidEmail(email)) {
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