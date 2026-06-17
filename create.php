<?php
require_once __DIR__ . '/dao/HPDAO.php';
require_once __DIR__ . '/model/HP.php';

$mensagem = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome_completo = $_POST['nome_completo'] ?? '';
    $casa = $_POST['casa'] ?? '';
    $ano_escolar = (int)($_POST['ano_escolar'] ?? 0);
    $animal_estimacao = $_POST['animal_estimacao'] ?? '';
    $nucleo_varinha = $_POST['nucleo_varinha'] ?? '';
    $cadastro_ativo = (int)($_POST['cadastro_ativo'] ?? 1);

    $cadastro = new HARRY(
        null,
        $nome_completo,
        $casa,
        $ano_escolar,
        $animal_estimacao,
        $nucleo_varinha,
        $cadastro_ativo
    );

    $dao = new HPDAO();
    $id = $dao->create($cadastro);

    if ($id) {
        $mensagem = "Aluno cadastrado com sucesso! ID: $id";
    } else {
        $mensagem = "Erro ao criar";
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar cadastro</title>
    <link rel="stylesheet" href="css/style_test.css">
</head>
<body>
    <h2>Liana Linda</h2>

    <?php if ($mensagem): ?>
        <p><?= $mensagem ?></p>
    <?php endif; ?>
</body>
</html>