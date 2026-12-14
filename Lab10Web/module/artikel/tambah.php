<?php
Auth::requireLogin();
$db = new Database();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if ($judul !== '' && $isi !== '') {
        $db->createArticle($judul, $isi);
        header('Location: ' . BASE_URL . '/artikel/index');
        exit;
    }
}
$form = new Form(BASE_URL . '/artikel/tambah', 'Simpan Artikel');
$form->addField('judul', 'Judul Artikel', 'text');
$form->addField('isi', 'Isi Artikel', 'textarea');
?>
<h2>Tambah Artikel</h2>
<?php $form->displayForm(); ?>
