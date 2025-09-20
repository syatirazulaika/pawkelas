<?php
// config.php - File konfigurasi utama

// Mulai session
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Definisi konstanta untuk file data
define('JADWAL_FILE', 'data/jadwal.json');
define('TUGAS_FILE', 'data/tugas.json');
define('DATA_DIR', 'data');

// Buat folder data jika belum ada
if (!file_exists(DATA_DIR)) {
    mkdir(DATA_DIR, 0777, true);
}

// Timezone
date_default_timezone_set('Asia/Jakarta');

// Include file functions
require_once 'functions.php';
?>