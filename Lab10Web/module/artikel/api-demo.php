<h2>Demo REST API Artikel (Fetch / AJAX)</h2>
<p>Status Autentikasi:
    <?php if (Auth::check()): ?>
        <strong>Login sebagai <?= htmlspecialchars(Auth::user()['nama']) ?></strong> (Dapat menambah, mengubah, dan menghapus artikel via API).
    <?php else: ?>
        <strong>Belum Login</strong> (Hanya dapat membaca GET; operasi POST/PUT/DELETE akan ditolak status 401).
        <a href="<?= BASE_URL ?>/auth/login">Login di sini</a>
    <?php endif; ?>
</p>

<section>
    <h3>Form Tambah / Edit Artikel via Fetch</h3>
    <form id="form-artikel">
        <input type="hidden" id="artikel-id" value="">
        <label for="judul">Judul</label>
        <input type="text" id="judul" required placeholder="Masukkan judul artikel">
        <label for="isi">Isi</label>
        <textarea id="isi" required placeholder="Masukkan isi artikel"></textarea>
        <button type="submit" id="btn-submit-artikel">Simpan Artikel</button>
        <button type="button" id="btn-batal-edit" class="btn-secondary" style="display:none;">Batal Edit</button>
    </form>
    <p id="pesan-api" aria-live="polite"></p>
</section>

<hr>

<section>
    <h2>Daftar Artikel dari API</h2>
    <div id="daftar-artikel" aria-live="polite">
        Data akan dimuat...
    </div>
</section>

<script src="<?= BASE_URL ?>/assets/js/artikel-api.js" defer></script>
