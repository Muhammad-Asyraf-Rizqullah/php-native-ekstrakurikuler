<?php
include 'config.php';

// Proses delete
if (isset($_GET['delete'])) {
    $id = mysqli_real_escape_string($conn, $_GET['delete']);
    $sql = "DELETE FROM ekstrakurikuler WHERE id = '$id'";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?pesan=hapus_berhasil");
        exit();
    } else {
        $error = "Gagal menghapus data: " . mysqli_error($conn);
    }
}

// Ambil data ekstrakurikuler
$sql = "SELECT * FROM ekstrakurikuler ORDER BY created_at DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Ekstrakurikuler Sekolah</title>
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

        /* Floating particles */
        body::after {
            content: '';
            position: fixed;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            background-image: 
                radial-gradient(2px 2px at 20% 30%, rgba(255,255,255,0.3), transparent),
                radial-gradient(2px 2px at 60% 70%, rgba(255,255,255,0.3), transparent),
                radial-gradient(1px 1px at 50% 50%, rgba(255,255,255,0.3), transparent),
                radial-gradient(1px 1px at 80% 10%, rgba(255,255,255,0.3), transparent);
            background-size: 200% 200%;
            animation: particleFloat 20s ease-in-out infinite;
            pointer-events: none;
            z-index: 0;
        }

        @keyframes particleFloat {
            0%, 100% { background-position: 0% 0%; }
            50% { background-position: 100% 100%; }
        }

        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(30px);
            border-radius: 30px;
            box-shadow: 
                0 30px 90px rgba(0, 0, 0, 0.2),
                0 0 0 1px rgba(255, 255, 255, 0.6) inset,
                0 10px 40px rgba(245, 87, 108, 0.1);
            padding: 50px 50px;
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
            background: linear-gradient(90deg, #f093fb 0%, #f5576c 50%, #f093fb 100%);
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

        .header {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }

        h1 {
            color: #1a1a2e;
            margin-bottom: 15px;
            font-size: 42px;
            font-weight: 700;
            letter-spacing: -1px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            position: relative;
            display: inline-block;
            animation: titlePulse 3s ease-in-out infinite;
        }

        @keyframes titlePulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.02); }
        }

        .subtitle {
            color: #64748b;
            font-size: 16px;
            font-weight: 400;
            letter-spacing: 0.5px;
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

        .alert-success {
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            color: #065f46;
            border-color: #6ee7b7;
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

        .action-bar {
            margin-bottom: 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn-tambah {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 16px 32px;
            text-decoration: none;
            border-radius: 16px;
            font-weight: 600;
            font-size: 15px;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 
                0 6px 20px rgba(240, 147, 251, 0.4),
                0 0 20px rgba(245, 87, 108, 0.2);
            position: relative;
            overflow: hidden;
        }

        .btn-tambah::before {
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

        .btn-tambah:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn-tambah:hover {
            transform: translateY(-4px);
            box-shadow: 
                0 12px 30px rgba(240, 147, 251, 0.5),
                0 0 30px rgba(245, 87, 108, 0.3);
        }

        .btn-tambah:active {
            transform: translateY(-2px);
        }

        .table-wrapper {
            overflow-x: auto;
            border-radius: 20px;
            box-shadow: 
                0 10px 40px rgba(0, 0, 0, 0.1),
                0 0 0 1px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            background: white;
        }

        thead {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            position: relative;
        }

        thead::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background: rgba(255, 255, 255, 0.3);
        }

        th {
            padding: 20px 24px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 1px;
            color: white;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        th:first-child {
            border-top-left-radius: 20px;
        }

        th:last-child {
            border-top-right-radius: 20px;
        }

        td {
            padding: 20px 24px;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        tbody tr {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
        }

        tbody tr::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            width: 4px;
            height: 100%;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        tbody tr:hover::before {
            transform: scaleY(1);
        }

        tbody tr:hover {
            background: linear-gradient(to right, rgba(240, 147, 251, 0.05), rgba(245, 87, 108, 0.05));
            transform: translateX(8px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        }

        tbody tr:last-child td:first-child {
            border-bottom-left-radius: 20px;
        }

        tbody tr:last-child td:last-child {
            border-bottom-right-radius: 20px;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        .ekskul-name {
            font-weight: 600;
            color: #1e293b;
            font-size: 15px;
        }

        .btn-action {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 10px 18px;
            margin: 3px;
            text-decoration: none;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .btn-action::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: translate(-50%, -50%);
            transition: width 0.4s, height 0.4s;
        }

        .btn-action:hover::before {
            width: 200px;
            height: 200px;
        }

        .btn-edit {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #78350f;
            box-shadow: 0 4px 12px rgba(251, 191, 36, 0.3);
        }

        .btn-edit:hover {
            box-shadow: 0 6px 20px rgba(251, 191, 36, 0.5);
            transform: translateY(-2px);
            border-color: #fcd34d;
        }

        .btn-delete {
            background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
        }

        .btn-delete:hover {
            box-shadow: 0 6px 20px rgba(239, 68, 68, 0.5);
            transform: translateY(-2px);
            border-color: #f87171;
        }

        .no-data {
            text-align: center;
            padding: 100px 20px;
            color: #94a3b8;
            font-style: italic;
            font-size: 16px;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
            transition: all 0.3s ease;
        }

        .badge:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
        }

        .prestasi {
            max-width: 300px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            color: #475569;
            position: relative;
        }

        .prestasi:hover {
            color: #1e293b;
            cursor: help;
        }

        .no-prestasi {
            color: #cbd5e1;
            font-style: italic;
            font-size: 13px;
        }

        /* Stats card */
        .stats-info {
            background: linear-gradient(135deg, rgba(240, 147, 251, 0.1), rgba(245, 87, 108, 0.1));
            border-radius: 16px;
            padding: 12px 20px;
            margin-bottom: 20px;
            border: 2px solid rgba(240, 147, 251, 0.2);
            font-size: 14px;
            color: #64748b;
            font-weight: 500;
        }

        @media (max-width: 768px) {
            body {
                padding: 20px 10px;
            }

            .container {
                padding: 30px 20px;
                border-radius: 25px;
            }

            h1 {
                font-size: 32px;
            }

            .subtitle {
                font-size: 14px;
            }

            table {
                font-size: 13px;
            }

            th, td {
                padding: 14px 12px;
            }

            .btn-action {
                padding: 8px 14px;
                font-size: 12px;
            }

            .btn-tambah {
                width: 100%;
                justify-content: center;
            }

            tbody tr:hover {
                transform: translateX(4px);
            }
        }
    </style>
    <script>
        function confirmDelete(namaEkskul) {
            return confirm('Apakah Anda yakin ingin menghapus ekstrakurikuler "' + namaEkskul + '"?');
        }
    </script>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Data Ekstrakurikuler Sekolah</h1>
            <p class="subtitle">Kelola semua kegiatan ekstrakurikuler di sekolah</p>
        </div>

        <?php
        // Tampilkan pesan
        if (isset($_GET['pesan'])) {
            if ($_GET['pesan'] == 'tambah_berhasil') {
                echo '<div class="alert alert-success">
                        <span style="font-size: 20px;">✅</span>
                        <span>Data ekstrakurikuler berhasil ditambahkan!</span>
                      </div>';
            } elseif ($_GET['pesan'] == 'edit_berhasil') {
                echo '<div class="alert alert-success">
                        <span style="font-size: 20px;">✅</span>
                        <span>Data ekstrakurikuler berhasil diupdate!</span>
                      </div>';
            } elseif ($_GET['pesan'] == 'hapus_berhasil') {
                echo '<div class="alert alert-success">
                        <span style="font-size: 20px;">✅</span>
                        <span>Data ekstrakurikuler berhasil dihapus!</span>
                      </div>';
            }
        }

        if (isset($error)) {
            echo '<div class="alert alert-error">
                    <span style="font-size: 20px;">❌</span>
                    <span>' . $error . '</span>
                  </div>';
        }

        // Hitung total ekstrakurikuler
        $total_ekskul = mysqli_num_rows($result);
        mysqli_data_seek($result, 0); // Reset pointer
        ?>

        <div class="stats-info">
            📊 Total Ekstrakurikuler: <strong><?php echo $total_ekskul; ?></strong> kegiatan
        </div>

        <div class="action-bar">
            <a href="tambah.php" class="btn-tambah">
                <span style="font-size: 18px;">➕</span>
                <span>Tambah Ekstrakurikuler</span>
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Ekstrakurikuler</th>
                        <th>Penanggung Jawab</th>
                        <th>Jadwal</th>
                        <th style="width: 140px;">Jumlah Anggota</th>
                        <th>Prestasi</th>
                        <th style="width: 200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($result)) {
                            echo '<tr>';
                            echo '<td>' . $no++ . '</td>';
                            echo '<td class="ekskul-name">' . htmlspecialchars($row['nama_ekskul']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['penanggung_jawab']) . '</td>';
                            echo '<td>' . htmlspecialchars($row['jadwal']) . '</td>';
                            echo '<td><span class="badge"><span>👥</span>' . $row['jumlah_anggota'] . ' orang</span></td>';
                            
                            $prestasi = htmlspecialchars($row['prestasi']);
                            if (!empty($prestasi)) {
                                echo '<td class="prestasi" title="' . $prestasi . '">' . $prestasi . '</td>';
                            } else {
                                echo '<td class="no-prestasi">Belum ada prestasi</td>';
                            }
                            
                            echo '<td>
                                    <a href="edit.php?id=' . $row['id'] . '" class="btn-action btn-edit">
                                        <span>✏️</span> Edit
                                    </a>
                                    <a href="index.php?delete=' . $row['id'] . '" class="btn-action btn-delete" onclick="return confirmDelete(\'' . htmlspecialchars($row['nama_ekskul']) . '\')">
                                        <span>🗑️</span> Hapus
                                    </a>
                                  </td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="7" class="no-data">📭 Belum ada data ekstrakurikuler.<br><br>Silakan tambah data baru!</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>

<?php
mysqli_close($conn);
?>