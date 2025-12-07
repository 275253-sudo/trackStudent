<?php
session_start();

// Koneksi ke database
$host = 'localhost';
$dbname = 'student_track';
$username = 'root';
$password = '';

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Koneksi gagal: " . $e->getMessage());
}

// Cek apakah user sudah login
if (!isset($_SESSION['user_siswa'])) {
    header("Location: login.php");
    exit();
}

// Ambil ID siswa dari session
$id_siswa = $_SESSION['user_siswa']['id_siswa'];

// Ambil data siswa dari database
$stmt = $conn->prepare("SELECT * FROM user_siswa WHERE id_siswa = :id_siswa");
$stmt->bindParam(':id_siswa', $id_siswa);
$stmt->execute();
$siswa = $stmt->fetch(PDO::FETCH_ASSOC);

// Variabel untuk pesan
$success_message = '';
$error_message = '';

// Proses update data jika form disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_lengkap = $_POST['nama_lengkap'];
    $kelas = $_POST['kelas'];
    $nama_keluarga = $_POST['nama_keluarga'];
    $ptn_tujuan = $_POST['ptn_tujuan'];
    $jurusan_tujuan = $_POST['jurusan_tujuan'];
    $rata_rata_rapot = $_POST['nilai_rapor'];
    
    // Handle upload foto profil
    $foto_profil = $siswa['foto_profil'] ?? null;
    
    if (isset($_FILES['foto_profil']) && $_FILES['foto_profil']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['foto_profil']['name'];
        $filetype = pathinfo($filename, PATHINFO_EXTENSION);
        
        if (in_array(strtolower($filetype), $allowed)) {
            $new_filename = 'siswa_' . $id_siswa . '_' . time() . '.' . $filetype;
            $upload_path = 'uploads/' . $new_filename;
            
            // Buat folder uploads jika belum ada
            if (!file_exists('uploads')) {
                mkdir('uploads', 0777, true);
            }
            
            if (move_uploaded_file($_FILES['foto_profil']['tmp_name'], $upload_path)) {
                $foto_profil = $new_filename;
            }
        }
    }
    
    // Update data ke database
    $update_stmt = $conn->prepare("UPDATE user_siswa SET 
        nama_lengkap = :nama_lengkap,
        kelas = :kelas,
        nama_keluarga = :nama_keluarga,
        ptn_tujuan = :ptn_tujuan,
        jurusan_tujuan = :jurusan_tujuan,
        rata_rata_rapot = :rata_rata_rapot,
        foto_profil = :foto_profil
        WHERE id_siswa = :id_siswa");
    
    $update_stmt->bindParam(':nama_lengkap', $nama_lengkap);
    $update_stmt->bindParam(':kelas', $kelas);
    $update_stmt->bindParam(':nama_keluarga', $nama_keluarga);
    $update_stmt->bindParam(':ptn_tujuan', $ptn_tujuan);
    $update_stmt->bindParam(':jurusan_tujuan', $jurusan_tujuan);
    $update_stmt->bindParam(':rata_rata_rapot', $rata_rata_rapot);
    $update_stmt->bindParam(':foto_profil', $foto_profil);
    $update_stmt->bindParam(':id_siswa', $id_siswa);
    
    if ($update_stmt->execute()) {
        $success_message = "Data berhasil diperbarui!";
        // Refresh data siswa setelah update
        $stmt->execute();
        $siswa = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        $error_message = "Gagal memperbarui data!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil Siswa</title>

    <!-- Import Font Poppins dari Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f5f0;
            margin: 0;
            padding: 0;
        }

        header {
            background-color: #8B5E3C;
            color: white;
            padding: 20px;
            text-align: center;
            font-size: 1.8em;
            font-weight: bold;
            letter-spacing: 1px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .container {
            max-width: 600px;
            margin: 30px auto;
            background: #fff8f0;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            text-align: center;
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            font-weight: 500;
        }

        .success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #8B5E3C;
            display: block;
            margin: 0 auto 10px;
        }

        .upload-btn {
            display: inline-block;
            padding: 8px 15px;
            background-color: #A0522D;
            color: white;
            border-radius: 6px;
            cursor: pointer;
            margin-bottom: 20px;
            transition: 0.3s;
        }

        .upload-btn:hover {
            background-color: #8B4513;
            transform: scale(1.05);
        }

        input[type="file"] {
            display: none;
        }

        label {
            font-weight: 500;
            display: block;
            margin-top: 10px;
            color: #5C4033;
            text-align: left;
        }

        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border: 1px solid #d2b48c;
            border-radius: 6px;
            background-color: #fff;
            transition: 0.3s;
            font-family: 'Poppins', sans-serif;
            box-sizing: border-box;
        }

        input:focus, select:focus {
            border-color: #8B5E3C;
            box-shadow: 0 0 8px rgba(139, 94, 60, 0.4);
            outline: none;
            transform: scale(1.02);
        }

        button {
            margin-top: 20px;
            padding: 12px 15px;
            background-color: #A0522D;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1em;
            transition: 0.3s;
            width: 100%;
            font-family: 'Poppins', sans-serif;
            font-weight: 500;
        }

        button:hover {
            background-color: #8B4513;
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>

    <header>Edit Profil</header>

    <div class="container">
        <?php if ($success_message): ?>
            <div class="message success"><?php echo $success_message; ?></div>
        <?php endif; ?>
        
        <?php if ($error_message): ?>
            <div class="message error"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <!-- Foto Profil -->
        <img src="<?php echo isset($siswa['foto_profil']) && file_exists('uploads/' . $siswa['foto_profil']) ? 'uploads/' . $siswa['foto_profil'] : 'https://via.placeholder.com/120'; ?>" alt="Foto Profil" id="preview" class="profile-pic">
        
        <!-- Form Data Siswa -->
        <form method="POST" enctype="multipart/form-data">
            <label for="upload" class="upload-btn">Upload Foto</label>
            <input type="file" id="upload" name="foto_profil" accept="image/*" onchange="previewImage(event)">

            <label for="user_id">ID Siswa (Username)</label>
            <input type="text" id="user_id" name="user_id" value="<?php echo htmlspecialchars($siswa['id_siswa']); ?>" readonly>

            <label for="nama_lengkap">Nama Lengkap</label>
            <input type="text" id="nama_lengkap" name="nama_lengkap" value="<?php echo htmlspecialchars($siswa['nama_lengkap']); ?>" required>

            <label for="kelas">Kelas</label>
            <select id="kelas" name="kelas" required>
                <option value="">-- Pilih Kelas --</option>
                <?php
                $kelas_options = ['XII-1', 'XII-2', 'XII-3', 'XII-4', 'XII-5', 'XII-6', 'XII-7', 'XII-8', 'XII-9', 'XII-10', 'XII-11', 'XII-12'];
                foreach ($kelas_options as $k) {
                    $selected = ($siswa['kelas'] == $k) ? 'selected' : '';
                    echo "<option value='$k' $selected>$k</option>";
                }
                ?>
            </select>

            <label for="nama_keluarga">Nama Keluarga</label>
            <select id="nama_keluarga" name="nama_keluarga" required>
                <option value="">-- Pilih Nama Keluarga --</option>
                <?php
                $keluarga_options = [
                    'Titanium ordo',
                    ' â Sinus Zinc',
                    'Kubus Gradien',
                    'Limas Tangen',
                    'Polygon Matrix',
                    'Implikasi Tembereng',
                    'Silikon Oksigen',
                    'Natriun Neon',
                    'Differensial Limit',
                    'Vektor Lithium',
                    'Modus Aurum',
                    'Iodium Phytagoras',
                    'ParabolaÂ Chlorine'
                ];
                foreach ($keluarga_options as $kel) {
                    $selected = ($siswa['nama_keluarga'] == $kel) ? 'selected' : '';
                    echo "<option value='" . htmlspecialchars($kel) . "' $selected>" . htmlspecialchars($kel) . "</option>";
                }
                ?>
            </select>

            <label for="ptn_tujuan">PTN Tujuan</label>
            <input type="text" id="ptn_tujuan" name="ptn_tujuan" value="<?php echo htmlspecialchars($siswa['ptn_tujuan'] ?? ''); ?>">

            <label for="jurusan_tujuan">Jurusan Tujuan</label>
            <input type="text" id="jurusan_tujuan" name="jurusan_tujuan" value="<?php echo htmlspecialchars($siswa['jurusan_tujuan'] ?? ''); ?>">

            <label for="nilai_rapor">Rata-rata Nilai Rapor (4 Semester)</label>
            <input type="number" step="0.01" id="nilai_rapor" name="nilai_rapor" value="<?php echo htmlspecialchars($siswa['rata_rata_rapot'] ?? ''); ?>" min="0" max="100">

            <button type="submit">Simpan Perubahan</button>
        </form>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function(){
                document.getElementById('preview').src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>

</body>
</html>