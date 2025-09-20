<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? $pageTitle . ' - ' : '' ?>Agenda Digital Mahasiswa</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <meta name="description" content="Aplikasi agenda digital untuk mahasiswa - kelola jadwal kuliah dan tugas">
    <meta name="keywords" content="agenda, mahasiswa, jadwal kuliah, tugas, organisasi">
    <link rel="icon" type="image/x-icon" href="assets/images/favicon.ico">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📚 Agenda Digital Mahasiswa</h1>
            <p>Kelola jadwal kuliah dan tugas dengan mudah</p>
        </div>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-success">
                <?= htmlspecialchars($_SESSION['message']) ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($_SESSION['error']) ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['errors']) && is_array($_SESSION['errors'])): ?>
            <div class="alert alert-danger">
                <ul style="margin: 0; padding-left: 20px;">
                    <?php foreach ($_SESSION['errors'] as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php unset($_SESSION['errors']); ?>
        <?php endif; ?>

        <?php if (!empty($tugasDeadlineDekat)): ?>
            <div class="alert alert-warning">
                <strong>⚠️ Peringatan:</strong> Ada <?= count($tugasDeadlineDekat) ?> tugas yang mendekati deadline!
                <ul style="margin: 10px 0 0 0; padding-left: 20px;">
                    <?php foreach ($tugasDeadlineDekat as $tugas): ?>
                        <li>
                            <strong><?= htmlspecialchars($tugas['nama_tugas']) ?></strong> 
                            (<?= htmlspecialchars($tugas['mata_kuliah']) ?>) - 
                            Deadline: <?= AgendaManager::formatTanggal($tugas['deadline']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>