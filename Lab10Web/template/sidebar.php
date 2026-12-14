<?php $base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/'); ?>
<nav>
    <?php if (Auth::check()): ?>
        <a href="<?= $base ?>/dashboard/index">Dashboard</a>
        <a href="<?= $base ?>/artikel/index">Daftar Artikel</a>
        <a href="<?= $base ?>/artikel/tambah">Tambah Artikel</a>
        <a href="<?= $base ?>/auth/logout">Logout</a>
    <?php else: ?>
        <a href="<?= $base ?>/auth/login">Login</a>
        <a href="<?= $base ?>/auth/register">Registrasi</a>
    <?php endif; ?>
</nav>
