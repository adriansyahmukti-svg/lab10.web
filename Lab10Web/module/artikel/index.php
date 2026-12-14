<?php
$db = new Database();
$articles = $db->getAllArticles();
?>
<h2>Daftar Artikel (CRUD Klasik Praktikum 10)</h2>
<p><a href="<?= BASE_URL ?>/artikel/tambah" class="btn">+ Tambah Artikel</a></p>
<table class="data-table">
    <thead>
        <tr>
            <th>ID</th>
            <th>Judul</th>
            <th>Isi</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($articles)): ?>
            <tr><td colspan="4">Belum ada data artikel.</td></tr>
        <?php else: ?>
            <?php foreach ($articles as $row): ?>
                <tr>
                    <td><?= (int)$row['id'] ?></td>
                    <td><?= htmlspecialchars($row['judul']) ?></td>
                    <td><?= htmlspecialchars($row['isi']) ?></td>
                    <td>
                        <a href="<?= BASE_URL ?>/artikel/ubah?id=<?= (int)$row['id'] ?>" class="btn btn-edit">Ubah</a>
                        <a href="<?= BASE_URL ?>/artikel/hapus?id=<?= (int)$row['id'] ?>" class="btn btn-delete" onclick="return confirm('Hapus data ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>
