<?php
Auth::requireLogin();
$db = new Database();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$artikel = $id ? $db->getArticleById($id) : null;
if (!$artikel) {
    echo "<p>Artikel tidak ditemukan.</p>";
    return;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $judul = trim($_POST['judul'] ?? '');
    $isi = trim($_POST['isi'] ?? '');
    if ($judul !== '' && $isi !== '') {
        $db->updateArticle($id, $judul, $isi);
        header('Location: ' . BASE_URL . '/artikel/index');
        exit;
    }
}
$form = new Form(BASE_URL . '/artikel/ubah?id=' . $id, 'Update Artikel');
$form->addField('judul', 'Judul Artikel', 'text', $artikel['judul']);
$form->addField('isi', 'Isi Artikel', 'textarea', $artikel['isi']);
?>
<h2>Ubah Artikel</h2>
<?php $form->displayForm(); ?>
