<?php
require_once __DIR__ . '/dao/HPDAO.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $dao = new HPDAO();
    $sucesso = $dao->delete($id);

    if ($sucesso) {
        header("Location: index.php?msg=deleted");
    } else {
        header("Location: index.php?msg=error");
    }

    exit;
} else {
    header("Location: index.php");
    exit;
}