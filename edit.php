<?php
include 'config.php';

$error = '';
$data = null;

// Ambil ID dari URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = mysqli_real_escape_string($conn, $_GET['id']);

// Ambil data berdasarkan ID
$sql = "SELECT * FROM ekstrakurikuler WHERE id = '$id'";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php");
    exit();
}

$data = mysqli_fetch_assoc($result);

// Proses update data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_ekskul = mysqli_real_escape_string($conn, trim($_POST['nama_ekskul']));
    $penanggung_jawab = mysqli_real_escape_string($conn, trim($_POST['penanggung_jawab']));
    $jadwal = mysqli_real_escape_string($conn, trim($_POST['jadwal']));
    $jumlah_anggota = mysqli_real_escape_string($conn, trim($_POST['jumlah_anggota']));
    $prestasi = mysqli_real_escape_string($conn, trim($_POST['prestasi']));

    // Validasi
    if (empty($nama_ekskul) || empty($penanggung_jawab) || empty($jadwal) || empty($jumlah_anggota)) {
        $error = "Semua field wajib diisi kecuali prestasi!";
    } elseif (!is_numeric($jumlah_anggota) || $jumlah_anggota < 0) {
        $error = "Jumlah anggota harus berupa angka positif!";
    } else {
        $sql = "UPDATE ekstrakurikuler SET 
                nama_ekskul = '$nama_ekskul',
                penanggung_jawab = '$penanggung_jawab',
                jadwal = '$jadwal',
                jumlah_anggota = '$jumlah_anggota',
                prestasi = '$prestasi'
                WHERE id = '$id'";

        if (mysqli_query($conn, $sql)) {
            header("Location: index.php?pesan=edit_berhasil");
            exit();
        } else {
            $error = "Gagal mengupdate data: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Ekstrakurikuler</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            min-height: 100vh;
            padding: 40px 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: 
                radial-gradient(circle at 20% 50%, rgba(240, 147, 251, 0.4), transparent 50%),
                radial-gradient(circle at 80% 80%, rgba(245, 87, 108, 0.4), transparent 50%),
                radial-gradient(circle at 50% 10%, rgba(255, 255, 255, 0.1), transparent 40%);
            pointer-events: none;
            z-index: 0;
            animation: gradientShift 15s ease infinite;
        }

        @keyframes gradientShift {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.8; }
        }

        .container {
            max-width: 700px;
            width: 100%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(30px);
            border-radius: 30px;
            box-shadow: 
                0 30px 90px rgba(0, 0, 0, 0.2),
                0 0 0 1px rgba(255, 255, 255, 0.6) inset,
                0 10px 40px rgba(245, 87, 108, 0.1);
            padding: 50px 45px;
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #ff6b6b 0%, #ee5a6f 50%, #ff6b6b 100%);
            background-size: 200% 100%;
            animation: gradientMove 3s linear infinite;
        }

        @keyframes gradientMove {
            0% { background-position: 0% 0%; }
            100% { background-position: 200% 0%; }
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        h1 {
            text-align: center;
            color: #1a1a2e;
            margin-bottom: 15px;
            font-size: 36px;
            font-weight: 700;
            letter-spacing: -1px;
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            animation: titlePulse 3s ease-in-out infinite;
        }

        @keyframes titlePulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        .subtitle {
            text-align: center;
            color: #64748b;
            margin-bottom: 40px;
            font-size: 15px;
            letter-spacing: 0.3px;
        }

        .alert {
            padding: 18px 24px;
            border-radius: 16px;
            margin-bottom: 30px;
            animation: slideDown 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            gap: 14px;
            font-size: 15px;
            font-weight: 500;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .alert::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
            animation: shimmer 2s infinite;
        }

        @keyframes shimmer {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        .alert-error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            color: #991b1b;
            border-color: #fca5a5;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-group {
            margin-bottom: 28px;
            animation: fadeIn 0.6s ease backwards;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }
        .form-group:nth-child(5) { animation-delay: 0.5s; }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        label {
            display: block;
            margin-bottom: 12px;
            color: #1e293b;
            font-weight: 600;
            font-size: 14px;
            letter-spacing: 0.3px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .required {
            color: #ef4444;
        }

        input[type="text"],
        input[type="number"],
        textarea {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            font-size: 15px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            font-family: 'Poppins', sans-serif;
            background: #ffffff;
            color: #1e293b;
        }

        input[type="text"]:hover,
        input[type="number"]:hover,
        textarea:hover {
            border-color: #cbd5e1;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        input[type="text"]:focus,
        input[type="number"]:focus,
        textarea:focus {
            outline: none;
            border-color: #ff6b6b;
            box-shadow: 0 0 0 4px rgba(255, 107, 107, 0.15), 0 4px 20px rgba(255, 107, 107, 0.2);
            background: #ffffff;
            transform: translateY(-2px);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .btn-group {
            display: flex;
            gap: 15px;
            margin-top: 45px;
            animation: fadeIn 0.6s ease backwards;
            animation-delay: 0.6s;
        }

        .btn {
            flex: 1;
            padding: 18px;
            border: none;
            border-radius: 14px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-submit {
            background: linear-gradient(135deg, #ff6b6b 0%, #ee5a6f 100%);
            color: white;
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.4);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(255, 107, 107, 0.5);
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        .btn-back {
            background: #f1f5f9;
            color: #475569;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .btn-back:hover {
            background: #e2e8f0;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
        }

        .btn-back:active {
            transform: translateY(-1px);
        }

        .help-text {
            font-size: 13px;
            color: #64748b;
            margin-top: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-left: 4px;
        }

        .icon-info {
            color: #94a3b8;
            font-size: 14px;
        }

        @media (max-width: 768px) {
            body {
                padding: 20px 15px;
            }

            .container {
                padding: 35px 25px;
            }

            h1 {
                font-size: 28px;
            }

            .btn-group {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>✏️ Edit Ekstrakurikuler</h1>
        <p class="subtitle">Perbarui informasi ekstrakurikuler yang sudah ada</p>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <span style="font-size: 20px;">❌</span>
                <span><?php echo $error; ?></span>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="nama_ekskul">
                    Nama Ekstrakurikuler 
                    <span class="required">*</span>
                </label>
                <input 
                    type="text" 
                    id="nama_ekskul" 
                    name="nama_ekskul" 
                    placeholder="Contoh: Pramuka, Basket, English Club" 
                    value="<?php echo isset($_POST['nama_ekskul']) ? htmlspecialchars($_POST['nama_ekskul']) : htmlspecialchars($data['nama_ekskul']); ?>" 
                    required
                >
            </div>

            <div class="form-group">
                <label for="penanggung_jawab">
                    Penanggung Jawab 
                    <span class="required">*</span>
                </label>
                <input 
                    type="text" 
                    id="penanggung_jawab" 
                    name="penanggung_jawab" 
                    placeholder="Contoh: Pak Budi Santoso" 
                    value="<?php echo isset($_POST['penanggung_jawab']) ? htmlspecialchars($_POST['penanggung_jawab']) : htmlspecialchars($data['penanggung_jawab']); ?>" 
                    required
                >
            </div>

            <div class="form-group">
                <label for="jadwal">
                    Jadwal Kegiatan 
                    <span class="required">*</span>
                </label>
                <input 
                    type="text" 
                    id="jadwal" 
                    name="jadwal" 
                    placeholder="Contoh: Senin & Rabu, 15:00 - 17:00" 
                    value="<?php echo isset($_POST['jadwal']) ? htmlspecialchars($_POST['jadwal']) : htmlspecialchars($data['jadwal']); ?>" 
                    required
                >
                <p class="help-text">
                    <span class="icon-info">ℹ️</span>
                    Masukkan hari dan jam pelaksanaan kegiatan
                </p>
            </div>

            <div class="form-group">
                <label for="jumlah_anggota">
                    Jumlah Anggota 
                    <span class="required">*</span>
                </label>
                <input 
                    type="number" 
                    id="jumlah_anggota" 
                    name="jumlah_anggota" 
                    placeholder="Contoh: 25" 
                    min="0" 
                    value="<?php echo isset($_POST['jumlah_anggota']) ? htmlspecialchars($_POST['jumlah_anggota']) : htmlspecialchars($data['jumlah_anggota']); ?>" 
                    required
                >
                <p class="help-text">
                    <span class="icon-info">ℹ️</span>
                    Jumlah siswa yang terdaftar saat ini
                </p>
            </div>

            <div class="form-group">
                <label for="prestasi">
                    Prestasi
                </label>
                <textarea 
                    id="prestasi" 
                    name="prestasi" 
                    placeholder="Contoh: Juara 1 Lomba Tingkat Kota 2024, Juara 2 Kompetisi Nasional 2023"
                ><?php echo isset($_POST['prestasi']) ? htmlspecialchars($_POST['prestasi']) : htmlspecialchars($data['prestasi']); ?></textarea>
                <p class="help-text">
                    <span class="icon-info">ℹ️</span>
                    Opsional - Kosongkan jika belum ada prestasi
                </p>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn btn-submit">
                    <span style="font-size: 18px;">💾</span>
                    <span>Update Data</span>
                </button>
                <a href="index.php" class="btn btn-back">
                    <span style="font-size: 18px;">↩️</span>
                    <span>Kembali</span>
                </a>
            </div>
        </form>
    </div>
</body>
</html>

<?php
mysqli_close($conn);
?>