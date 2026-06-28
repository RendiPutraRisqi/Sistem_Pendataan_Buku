<?php
// hapus.php
require_once 'functions/functions.php';
require_once 'config/koneksi.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    if (deleteBook($conn, $id)) {
        header('Location: data_buku.php?msg=deleted');
    } else {
        header('Location: data_buku.php?error=delete_failed');
    }
} else {
    header('Location: data_buku.php');
}
exit;
?>