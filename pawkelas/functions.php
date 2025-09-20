<?php
// functions.php - Kumpulan fungsi untuk aplikasi

class AgendaManager {
    
    // Fungsi untuk membaca data dari file JSON
    public static function bacaData($file) {
        if (file_exists($file)) {
            $data = file_get_contents($file);
            return json_decode($data, true) ?: [];
        }
        return [];
    }

    // Fungsi untuk menyimpan data ke file JSON
    public static function simpanData($file, $data) {
        return file_put_contents($file, json_encode($data, JSON_PRETTY_PRINT));
    }

    // Fungsi untuk mendapatkan nama hari dalam bahasa Indonesia
    public static function getNamaHari($hari) {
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
    public static function hitungTotalSKS($jadwalKuliah) {
        $totalSKS = 0;
        foreach ($jadwalKuliah as $kuliah) {
            $totalSKS += (int)$kuliah['sks'];
        }
        return $totalSKS;
    }

    // Fungsi untuk mengurutkan jadwal berdasarkan hari dan jam
    public static function urutkanJadwal($jadwal) {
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
    public static function urutkanTugas($tugas) {
        usort($tugas, function($a, $b) {
            return strtotime($a['deadline']) - strtotime($b['deadline']);
        });
        return $tugas;
    }

    // Fungsi untuk mendapatkan jadwal hari ini
    public static function getJadwalHariIni($jadwalKuliah) {
        $hariIni = self::getNamaHari(date('l'));
        $jadwalHariIni = [];
        
        foreach ($jadwalKuliah as $kuliah) {
            if ($kuliah['hari'] == $hariIni) {
                $jadwalHariIni[] = $kuliah;
            }
        }
        
        return $jadwalHariIni;
    }

    // Fungsi untuk mendapatkan tugas yang belum selesai
    public static function getTugasBelumSelesai($daftarTugas) {
        $tugasBelumSelesai = [];
        
        foreach ($daftarTugas as $tugas) {
            if ($tugas['status'] == 'belum') {
                $tugasBelumSelesai[] = $tugas;
            }
        }
        
        return $tugasBelumSelesai;
    }

    // Fungsi untuk mengecek tugas yang mendekati deadline (3 hari)
    public static function getTugasDeadlineDekat($daftarTugas) {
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

    // Fungsi untuk validasi input jadwal
    public static function validasiJadwal($data) {
        $errors = [];
        
        if (empty($data['nama_kuliah'])) {
            $errors[] = 'Nama mata kuliah harus diisi';
        }
        
        if (empty($data['hari'])) {
            $errors[] = 'Hari harus dipilih';
        }
        
        if (empty($data['jam'])) {
            $errors[] = 'Jam harus diisi';
        }
        
        if (empty($data['ruangan'])) {
            $errors[] = 'Ruangan harus diisi';
        }
        
        if (empty($data['dosen'])) {
            $errors[] = 'Nama dosen harus diisi';
        }
        
        if (empty($data['sks']) || $data['sks'] < 1 || $data['sks'] > 6) {
            $errors[] = 'SKS harus antara 1-6';
        }
        
        return $errors;
    }

    // Fungsi untuk validasi input tugas
    public static function validasiTugas($data) {
        $errors = [];
        
        if (empty($data['nama_tugas'])) {
            $errors[] = 'Nama tugas harus diisi';
        }
        
        if (empty($data['mata_kuliah'])) {
            $errors[] = 'Mata kuliah harus diisi';
        }
        
        if (empty($data['deadline'])) {
            $errors[] = 'Deadline harus diisi';
        } elseif (strtotime($data['deadline']) < strtotime('today')) {
            $errors[] = 'Deadline tidak boleh di masa lalu';
        }
        
        return $errors;
    }

    // Fungsi untuk memformat tanggal
    public static function formatTanggal($tanggal, $format = 'd/m/Y') {
        return date($format, strtotime($tanggal));
    }

    // Fungsi untuk menghitung sisa hari sampai deadline
    public static function hitungSisaHari($deadline) {
        $today = time();
        $deadlineTime = strtotime($deadline);
        $selisihDetik = $deadlineTime - $today;
        $selisihHari = ceil($selisihDetik / (60 * 60 * 24));
        
        return $selisihHari;
    }
}

class FormProcessor {
    
    // Proses form tambah jadwal
    public static function prosesJadwal($data) {
        $errors = AgendaManager::validasiJadwal($data);
        
        if (empty($errors)) {
            $jadwalKuliah = AgendaManager::bacaData(JADWAL_FILE);
            $jadwalBaru = [
                'id' => uniqid(),
                'nama_kuliah' => trim($data['nama_kuliah']),
                'hari' => $data['hari'],
                'jam' => trim($data['jam']),
                'ruangan' => trim($data['ruangan']),
                'dosen' => trim($data['dosen']),
                'sks' => (int)$data['sks']
            ];
            $jadwalKuliah[] = $jadwalBaru;
            AgendaManager::simpanData(JADWAL_FILE, $jadwalKuliah);
            return ['success' => true, 'message' => 'Jadwal kuliah berhasil ditambahkan!'];
        }
        
        return ['success' => false, 'errors' => $errors];
    }

    // Proses form tambah tugas
    public static function prosesTugas($data) {
        $errors = AgendaManager::validasiTugas($data);
        
        if (empty($errors)) {
            $daftarTugas = AgendaManager::bacaData(TUGAS_FILE);
            $tugasBaru = [
                'id' => uniqid(),
                'nama_tugas' => trim($data['nama_tugas']),
                'mata_kuliah' => trim($data['mata_kuliah']),
                'deadline' => $data['deadline'],
                'deskripsi' => trim($data['deskripsi']),
                'status' => 'belum'
            ];
            $daftarTugas[] = $tugasBaru;
            AgendaManager::simpanData(TUGAS_FILE, $daftarTugas);
            return ['success' => true, 'message' => 'Tugas berhasil ditambahkan!'];
        }
        
        return ['success' => false, 'errors' => $errors];
    }

    // Update status tugas
    public static function updateStatusTugas($tugasId, $status) {
        $daftarTugas = AgendaManager::bacaData(TUGAS_FILE);
        foreach ($daftarTugas as &$tugas) {
            if ($tugas['id'] == $tugasId) {
                $tugas['status'] = $status;
                break;
            }
        }
        AgendaManager::simpanData(TUGAS_FILE, $daftarTugas);
        return 'Status tugas berhasil diupdate!';
    }

    // Hapus jadwal
    public static function hapusJadwal($jadwalId) {
        $jadwalKuliah = AgendaManager::bacaData(JADWAL_FILE);
        $jadwalKuliah = array_filter($jadwalKuliah, function($jadwal) use ($jadwalId) {
            return $jadwal['id'] != $jadwalId;
        });
        AgendaManager::simpanData(JADWAL_FILE, array_values($jadwalKuliah));
        return 'Jadwal berhasil dihapus!';
    }

    // Hapus tugas
    public static function hapusTugas($tugasId) {
        $daftarTugas = AgendaManager::bacaData(TUGAS_FILE);
        $daftarTugas = array_filter($daftarTugas, function($tugas) use ($tugasId) {
            return $tugas['id'] != $tugasId;
        });
        AgendaManager::simpanData(TUGAS_FILE, array_values($daftarTugas));
        return 'Tugas berhasil dihapus!';
    }
}
?>