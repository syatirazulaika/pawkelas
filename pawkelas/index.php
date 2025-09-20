<?php
session_start();

// File untuk menyimpan data
define('JADWAL_FILE', 'data/jadwal.json');
define('TUGAS_FILE', 'data/tugas.json');

// Buat folder data jika belum ada
if (!file_exists('data')) {
    mkdir('data', 0777, true);
}

// Fungsi untuk membaca data dari file JSON
function bacaData($file) {
    if (file_exists($file)) {
        $data = file_get_contents($file);
        return json_decode($data, true) ?: [];
    }
    return [];
}

// Fungsi untuk menyimpan data ke file JSON
function simpanData($file, $data) {
    return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
}

// Fungsi untuk mendapatkan nama hari dalam bahasa Indonesia
function getNamaHari($hari) {
    $namaHari = [
        'Monday' => 'Senin',
        'Tuesday' => 'Selasa', 
        'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis',
        'Friday' => 'Jumat',
        'Saturday' => 'Sabtu',
        'Sunday' => 'Minggu'
    ];
    return $namaHari[$hari] ?? $hari;
}

// Fungsi untuk menghitung total SKS
function hitungTotalSKS($jadwalKuliah) {
    $totalSKS = 0;
    foreach ($jadwalKuliah as $kuliah) {
        $totalSKS += (int)$kuliah['sks'];
    }
    return $totalSKS;
}

// Fungsi untuk mengurutkan jadwal berdasarkan hari dan jam
function urutkanJadwal($jadwal) {
    $urutanHari = ['Senin' => 1, 'Selasa' => 2, 'Rabu' => 3, 'Kamis' => 4, 'Jumat' => 5, 'Sabtu' => 6, 'Minggu' => 7];
    
    usort($jadwal, function($a, $b) use ($urutanHari) {
        if ($urutanHari[$a['hari']] == $urutanHari[$b['hari']]) {
            return strcmp($a['jam'], $b['jam']);
        }
        return $urutanHari[$a['hari']] - $urutanHari[$b['hari']];
    });
    
    return $jadwal;
}

// Fungsi untuk mengurutkan tugas berdasarkan deadline
function urutkanTugas($tugas) {
    usort($tugas, function($a, $b) {
        return strtotime($a['deadline']) - strtotime($b['deadline']);
    });
    return $tugas;
}

// Fungsi untuk mendapatkan jadwal hari ini
function getJadwalHariIni($jadwalKuliah) {
    $hariIni = getNamaHari(date('l'));
    $jadwalHariIni = [];
    
    foreach ($jadwalKuliah as $kuliah) {
        if ($kuliah['hari'] == $hariIni) {
            $jadwalHariIni[] = $kuliah;
        }
    }
    
    return $jadwalHariIni;
}

// Fungsi untuk mendapatkan tugas yang belum selesai
function getTugasBelumSelesai($daftarTugas) {
    $tugasBelumSelesai = [];
    
    foreach ($daftarTugas as $tugas) {
        if ($tugas['status'] == 'belum') {
            $tugasBelumSelesai[] = $tugas;
        }
    }
    
    return $tugasBelumSelesai;
}

// Fungsi untuk mengecek tugas yang mendekati deadline (3 hari)
function getTugasDeadlineDekat($daftarTugas) {
    $tugasDeadlineDekat = [];
    $today = time();
    
    foreach ($daftarTugas as $tugas) {
        if ($tugas['status'] == 'belum') {
            $deadline = strtotime($tugas['deadline']);
            $selisihHari = ($deadline - $today) / (60 * 60 * 24);
            
            if ($selisihHari <= 3 && $selisihHari >= 0) {
                $tugasDeadlineDekat[] = $tugas;
            }
        }
    }
    
    return $tugasDeadlineDekat;
}

// Proses form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'tambah_jadwal':
                $jadwalKuliah = bacaData(JADWAL_FILE);
                $jadwalBaru = [
                    'id' => uniqid(),
                    'nama_kuliah' => $_POST['nama_kuliah'],
                    'hari' => $_POST['hari'],
                    'jam' => $_POST['jam'],
                    'ruangan' => $_POST['ruangan'],
                    'dosen' => $_POST['dosen'],
                    'sks' => $_POST['sks']
                ];
                $jadwalKuliah[] = $jadwalBaru;
                simpanData(JADWAL_FILE, $jadwalKuliah);
                $_SESSION['message'] = 'Jadwal kuliah berhasil ditambahkan!';
                break;
                
            case 'tambah_tugas':
                $daftarTugas = bacaData(TUGAS_FILE);
                $tugasBaru = [
                    'id' => uniqid(),
                    'nama_tugas' => $_POST['nama_tugas'],
                    'mata_kuliah' => $_POST['mata_kuliah'],
                    'deadline' => $_POST['deadline'],
                    'deskripsi' => $_POST['deskripsi'],
                    'status' => 'belum'
                ];
                $daftarTugas[] = $tugasBaru;
                simpanData(TUGAS_FILE, $daftarTugas);
                $_SESSION['message'] = 'Tugas berhasil ditambahkan!';
                break;
                
            case 'update_status_tugas':
                $daftarTugas = bacaData(TUGAS_FILE);
                foreach ($daftarTugas as &$tugas) {
                    if ($tugas['id'] == $_POST['tugas_id']) {
                        $tugas['status'] = $_POST['status'];
                        break;
                    }
                }
                simpanData(TUGAS_FILE, $daftarTugas);
                $_SESSION['message'] = 'Status tugas berhasil diupdate!';
                break;
                
            case 'hapus_jadwal':
                $jadwalKuliah = bacaData(JADWAL_FILE);
                $jadwalKuliah = array_filter($jadwalKuliah, function($jadwal) {
                    return $jadwal['id'] != $_POST['jadwal_id'];
                });
                simpanData(JADWAL_FILE, array_values($jadwalKuliah));
                $_SESSION['message'] = 'Jadwal berhasil dihapus!';
                break;
                
            case 'hapus_tugas':
                $daftarTugas = bacaData(TUGAS_FILE);
                $daftarTugas = array_filter($daftarTugas, function($tugas) {
                    return $tugas['id'] != $_POST['tugas_id'];
                });
                simpanData(TUGAS_FILE, array_values($daftarTugas));
                $_SESSION['message'] = 'Tugas berhasil dihapus!';
                break;
        }
        header('Location: ' . $_SERVER['PHP_SELF'] . '?page=' . ($_GET['page'] ?? 'dashboard'));
        exit;
    }
}

// Ambil data
$jadwalKuliah = urutkanJadwal(bacaData(JADWAL_FILE));
$daftarTugas = urutkanTugas(bacaData(TUGAS_FILE));
$jadwalHariIni = getJadwalHariIni($jadwalKuliah);
$tugasBelumSelesai = getTugasBelumSelesai($daftarTugas);
$tugasDeadlineDekat = getTugasDeadlineDekat($daftarTugas);
$totalSKS = hitungTotalSKS($jadwalKuliah);

// Tentukan halaman yang aktif
$currentPage = $_GET['page'] ?? 'dashboard';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Digital Mahasiswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .nav {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .nav ul {
            list-style: none;
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .nav li {
            margin: 0 10px;
        }
        
        .nav a {
            text-decoration: none;
            color: #333;
            padding: 10px 20px;
            border-radius: 5px;
            transition: background-color 0.3s;
        }
        
        .nav a:hover, .nav a.active {
            background-color: #667eea;
            color: white;
        }
        
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .card h2 {
            color: #333;
            margin-bottom: 15px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 5px;
        }
        
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
        
        .stat-card h3 {
            font-size: 2em;
            margin-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #333;
        }
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        
        .form-group textarea {
            height: 80px;
            resize: vertical;
        }
        
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin: 5px;
            transition: background-color 0.3s;
        }
        
        .btn-primary {
            background-color: #667eea;
            color: white;
        }
        
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn:hover {
            opacity: 0.9;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        
        .table th, .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }
        
        .table tr:hover {
            background-color: #f5f5f5;
        }
        
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border: 1px solid transparent;
            border-radius: 5px;
        }
        
        .alert-success {
            background-color: #d4edda;
            border-color: #c3e6cb;
            color: #155724;
        }
        
        .alert-warning {
            background-color: #fff3cd;
            border-color: #ffeaa7;
            color: #856404;
        }
        
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        
        .status-belum {
            background-color: #ffeaa7;
            color: #856404;
        }
        
        .status-selesai {
            background-color: #d4edda;
            color: #155724;
        }
        
        .deadline-dekat {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        @media (max-width: 768px) {
            .nav ul {
                flex-direction: column;
            }
            
            .nav li {
                margin: 5px 0;
            }
            
            .table {
                font-size: 12px;
            }
            
            .dashboard-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Agenda Digital Mahasiswa</h1>
            <p>Kelola jadwal kuliah dan tugas dengan mudah</p>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?= $_SESSION['message'] ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <?php if (!empty($tugasDeadlineDekat)): ?>
            <div class="alert alert-warning">
                <strong>⚠️ Peringatan:</strong> Ada <?= count($tugasDeadlineDekat) ?> tugas yang mendekati deadline!
            </div>
        <?php endif; ?>

        <nav class="nav">
            <ul>
                <li><a href="?page=dashboard" class="<?= $currentPage == 'dashboard' ? 'active' : '' ?>">🏠 Dashboard</a></li>
                <li><a href="?page=jadwal" class="<?= $currentPage == 'jadwal' ? 'active' : '' ?>">📅 Jadwal Kuliah</a></li>
                <li><a href="?page=tugas" class="<?= $currentPage == 'tugas' ? 'active' : '' ?>">📝 Tugas</a></li>
                <li><a href="?page=tambah_jadwal" class="<?= $currentPage == 'tambah_jadwal' ? 'active' : '' ?>">➕ Tambah Jadwal</a></li>
                <li><a href="?page=tambah_tugas" class="<?= $currentPage == 'tambah_tugas' ? 'active' : '' ?>">📋 Tambah Tugas</a></li>
            </ul>
        </nav>

        <?php if ($currentPage == 'dashboard' || $currentPage == ''): ?>
            <!-- HALAMAN DASHBOARD -->
            <div class="dashboard-grid">
                <div class="stat-card">
                    <h3><?= count($jadwalKuliah) ?></h3>
                    <p>Total Mata Kuliah</p>
                </div>
                <div class="stat-card">
                    <h3><?= $totalSKS ?></h3>
                    <p>Total SKS</p>
                </div>
                <div class="stat-card">
                    <h3><?= count($tugasBelumSelesai) ?></h3>
                    <p>Tugas Belum Selesai</p>
                </div>
                <div class="stat-card">
                    <h3><?= count($jadwalHariIni) ?></h3>
                    <p>Kuliah Hari Ini</p>
                </div>
            </div>

            <div class="card">
                <h2>📅 Jadwal Kuliah Hari Ini (<?= getNamaHari(date('l')) ?>)</h2>
                <?php if (!empty($jadwalHariIni)): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Jam</th>
                                <th>Mata Kuliah</th>
                                <th>Ruangan</th>
                                <th>Dosen</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jadwalHariIni as $kuliah): ?>
                                <tr>
                                    <td><?= htmlspecialchars($kuliah['jam']) ?></td>
                                    <td><?= htmlspecialchars($kuliah['nama_kuliah']) ?></td>
                                    <td><?= htmlspecialchars($kuliah['ruangan']) ?></td>
                                    <td><?= htmlspecialchars($kuliah['dosen']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Tidak ada jadwal kuliah hari ini.</p>
                <?php endif; ?>
            </div>

            <div class="card">
                <h2>📝 Tugas yang Belum Selesai</h2>
                <?php if (!empty($tugasBelumSelesai)): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Tugas</th>
                                <th>Mata Kuliah</th>
                                <th>Deadline</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($tugasBelumSelesai as $tugas): ?>
                                <tr class="<?= in_array($tugas, $tugasDeadlineDekat) ? 'deadline-dekat' : '' ?>">
                                    <td><?= htmlspecialchars($tugas['nama_tugas']) ?></td>
                                    <td><?= htmlspecialchars($tugas['mata_kuliah']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($tugas['deadline'])) ?></td>
                                    <td>
                                        <form method="post" style="display: inline;">
                                            <input type="hidden" name="action" value="update_status_tugas">
                                            <input type="hidden" name="tugas_id" value="<?= $tugas['id'] ?>">
                                            <input type="hidden" name="status" value="selesai">
                                            <button type="submit" class="btn btn-success">Selesai</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Semua tugas sudah selesai! 🎉</p>
                <?php endif; ?>
            </div>

        <?php elseif ($currentPage == 'jadwal'): ?>
            <!-- HALAMAN JADWAL KULIAH -->
            <div class="card">
                <h2>📅 Jadwal Kuliah</h2>
                <?php if (!empty($jadwalKuliah)): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Mata Kuliah</th>
                                <th>Hari</th>
                                <th>Jam</th>
                                <th>Ruangan</th>
                                <th>Dosen</th>
                                <th>SKS</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($jadwalKuliah as $kuliah): ?>
                                <tr>
                                    <td><?= htmlspecialchars($kuliah['nama_kuliah']) ?></td>
                                    <td><?= htmlspecialchars($kuliah['hari']) ?></td>
                                    <td><?= htmlspecialchars($kuliah['jam']) ?></td>
                                    <td><?= htmlspecialchars($kuliah['ruangan']) ?></td>
                                    <td><?= htmlspecialchars($kuliah['dosen']) ?></td>
                                    <td><?= htmlspecialchars($kuliah['sks']) ?></td>
                                    <td>
                                        <form method="post" style="display: inline;">
                                            <input type="hidden" name="action" value="hapus_jadwal">
                                            <input type="hidden" name="jadwal_id" value="<?= $kuliah['id'] ?>">
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus jadwal ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <p><strong>Total SKS: <?= $totalSKS ?></strong></p>
                <?php else: ?>
                    <p>Belum ada jadwal kuliah. <a href="?page=tambah_jadwal" class="btn btn-primary">Tambah jadwal</a></p>
                <?php endif; ?>
            </div>

        <?php elseif ($currentPage == 'tugas'): ?>
            <!-- HALAMAN DAFTAR TUGAS -->
            <div class="card">
                <h2>📝 Daftar Tugas</h2>
                <?php if (!empty($daftarTugas)): ?>
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Tugas</th>
                                <th>Mata Kuliah</th>
                                <th>Deadline</th>
                                <th>Status</th>
                                <th>Deskripsi</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($daftarTugas as $tugas): ?>
                                <tr>
                                    <td><?= htmlspecialchars($tugas['nama_tugas']) ?></td>
                                    <td><?= htmlspecialchars($tugas['mata_kuliah']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($tugas['deadline'])) ?></td>
                                    <td>
                                        <span class="status-badge status-<?= $tugas['status'] ?>">
                                            <?= ucfirst($tugas['status']) ?>
                                        </span>
                                    </td>
                                    <td><?= htmlspecialchars($tugas['deskripsi']) ?></td>
                                    <td>
                                        <?php if ($tugas['status'] == 'belum'): ?>
                                            <form method="post" style="display: inline;">
                                                <input type="hidden" name="action" value="update_status_tugas">
                                                <input type="hidden" name="tugas_id" value="<?= $tugas['id'] ?>">
                                                <input type="hidden" name="status" value="selesai">
                                                <button type="submit" class="btn btn-success">Selesai</button>
                                            </form>
                                        <?php endif; ?>
                                        <form method="post" style="display: inline;">
                                            <input type="hidden" name="action" value="hapus_tugas">
                                            <input type="hidden" name="tugas_id" value="<?= $tugas['id'] ?>">
                                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus tugas ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p>Belum ada tugas. <a href="?page=tambah_tugas" class="btn btn-primary">Tambah tugas</a></p>
                <?php endif; ?>
            </div>

        <?php elseif ($currentPage == 'tambah_jadwal'): ?>
            <!-- HALAMAN TAMBAH JADWAL -->
            <div class="card">
                <h2>➕ Tambah Jadwal Kuliah</h2>
                <form method="post">
                    <input type="hidden" name="action" value="tambah_jadwal">
                    
                    <div class="form-group">
                        <label for="nama_kuliah">Nama Mata Kuliah:</label>
                        <input type="text" id="nama_kuliah" name="nama_kuliah" required placeholder="Contoh: Pemrograman Web">
                    </div>
                    
                    <div class="form-group">
                        <label for="hari">Hari:</label>
                        <select id="hari" name="hari" required>
                            <option value="">Pilih Hari</option>
                            <option value="Senin">Senin</option>
                            <option value="Selasa">Selasa</option>
                            <option value="Rabu">Rabu</option>
                            <option value="Kamis">Kamis</option>
                            <option value="Jumat">Jumat</option>
                            <option value="Sabtu">Sabtu</option>
                            <option value="Minggu">Minggu</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="jam">Jam:</label>
                        <input type="text" id="jam" name="jam" placeholder="contoh: 08:00-10:00" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="ruangan">Ruangan:</label>
                        <input type="text" id="ruangan" name="ruangan" required placeholder="Contoh: Lab Komputer 1">
                    </div>
                    
                    <div class="form-group">
                        <label for="dosen">Dosen:</label>
                        <input type="text" id="dosen" name="dosen" required placeholder="Contoh: Dr. Budi Santoso">
                    </div>
                    
                    <div class="form-group">
                        <label for="sks">SKS:</label>
                        <input type="number" id="sks" name="sks" min="1" max="6" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Tambah Jadwal</button>
                    <a href="?page=dashboard" class="btn" style="background-color: #6c757d; color: white;">Kembali</a>
                </form>
            </div>

        <?php elseif ($currentPage == 'tambah_tugas'): ?>
            <!-- HALAMAN TAMBAH TUGAS -->
            <div class="card">
                <h2>➕ Tambah Tugas</h2>
                <form method="post">
                    <input type="hidden" name="action" value="tambah_tugas">
                    
                    <div class="form-group">
                        <label for="nama_tugas">Nama Tugas:</label>
                        <input type="text" id="nama_tugas" name="nama_tugas" required placeholder="Contoh: Tugas UTS Pemrograman">
                    </div>
                    
                    <div class="form-group">
                        <label for="mata_kuliah">Mata Kuliah:</label>
                        <input type="text" id="mata_kuliah" name="mata_kuliah" required placeholder="Contoh: Pemrograman Web">
                    </div>
                    
                    <div class="form-group">
                        <label for="deadline">Deadline:</label>
                        <input type="date" id="deadline" name="deadline" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="deskripsi">Deskripsi:</label>
                        <textarea id="deskripsi" name="deskripsi" placeholder="Deskripsi detail tugas..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Tambah Tugas</button>
                    <a href="?page=dashboard" class="btn" style="background-color: #6c757d; color: white;">Kembali</a>
                </form>
            </div>

        <?php else: ?>
            <!-- HALAMAN NOT FOUND -->
            <div class="card">
                <h2>❌ Halaman Tidak Ditemukan</h2>
                <p>Maaf, halaman yang Anda cari tidak ditemukan.</p>
                <a href="?page=dashboard" class="btn btn-primary">Kembali ke Dashboard</a>
            </div>
        <?php endif; ?>

    </div>

    <script>
        // Auto-hide alert messages
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                alert.style.transition = 'opacity 0.5s';
                alert.style.opacity = '0';
                setTimeout(function() {
                    if (alert.parentNode) {
                        alert.parentNode.removeChild(alert);
                    }
                }, 500);
            });
        }, 3000);

        // Set minimum date for deadline input
        document.addEventListener('DOMContentLoaded', function() {
            const deadlineInputs = document.querySelectorAll('input[name="deadline"]');
            const today = new Date().toISOString().split('T')[0];
            
            deadlineInputs.forEach(function(input) {
                input.setAttribute('min', today);
            });
        });
    </script>
</body>
</html>