<?php
Auth::requireLogin();
$db = new Database();
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id) {
    $db->deleteArticle($id);
}
header('Location: ' . BASE_URL . '/artikel/index');
exit;
