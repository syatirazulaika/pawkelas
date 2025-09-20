<?php
// Definisi menu navigasi
$menuItems = [
    'dashboard' => [
        'title' => 'Dashboard',
        'icon' => '🏠',
        'description' => 'Ringkasan jadwal dan tugas'
    ],
    'jadwal' => [
        'title' => 'Jadwal Kuliah', 
        'icon' => '📅',
        'description' => 'Lihat semua jadwal kuliah'
    ],
    'tugas' => [
        'title' => 'Tugas',
        'icon' => '📝', 
        'description' => 'Kelola tugas perkuliahan'
    ],
    'tambah_jadwal' => [
        'title' => 'Tambah Jadwal',
        'icon' => '➕',
        'description' => 'Tambah jadwal kuliah baru'
    ],
    'tambah_tugas' => [
        'title' => 'Tambah Tugas',
        'icon' => '📋',
        'description' => 'Tambah tugas baru'
    ]
];
?>

<nav class="nav">
    <ul>
        <?php foreach ($menuItems as $page => $item): ?>
            <li>
                <a href="?page=<?= $page ?>" 
                   class="<?= $currentPage == $page ? 'active' : '' ?>"
                   title="<?= $item['description'] ?>">
                    <span class="nav-icon"><?= $item['icon'] ?></span>
                    <span class="nav-text"><?= $item['title'] ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</nav>

<style>
.nav-icon {
    display: inline-block;
    margin-right: 8px;
    font-size: 1.1em;
}

@media (max-width: 768px) {
    .nav-text {
        display: block;
        font-size: 0.9em;
        margin-top: 2px;
    }
    
    .nav a {
        text-align: center;
        padding: 10px 15px;
    }
}
</style>