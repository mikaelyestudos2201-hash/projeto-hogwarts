<?php
require_once __DIR__ . '/dao/HPDAO.php';
require_once __DIR__ . '/model/HP.php';

$dao = new HPDAO();

if (isset($_GET['excluir'])) {
    $idExcluir = (int)$_GET['excluir'];
    $dao->delete($idExcluir);
    header("Location: index.php");
    exit;
}

$alunos = $dao->readAll();

$totalGeral = $dao->contarPorCasa();
$totalGrifinoria = $dao->contarPorCasa('Grifinória');
$totalSonserina = $dao->contarPorCasa('Sonserina');
$totalCorvinal = $dao->contarPorCasa('Corvinal');
$totalLufaLufa = $dao->contarPorCasa('Lufa-Lufa');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Hogwarts - Lista de Alunos</title>
    <link rel="stylesheet" href="css/style_index.css">
</head>
<body>

    <aside class="sidebar">
        <div>
            <div class="logo-area">
                <img src="imagens/hogs.png" alt="Hogwarts">
                <h2>Hogwarts</h2>
                <p>Sistema de Alunos</p>
            </div>
            <ul class="menu-links">
                <li><a href="cadastrar.php"><span class="icon">9¾</span> Cadastrar Aluno</a></li>
                <li><a href="index.php" class="active"><span class="icon">9¾</span> Lista de Alunos</a></li>
            </ul>
        </div>
    </aside>

    <main class="main-content">
        <div class="content-body">

            <div class="pergaminho-tabela">
                <div class="titulo">⚯ ͛ Alunos Matriculados</div>

                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Casa</th>
                            <th>Ano</th>
                            <th>Animal</th>
                            <th>Varinha</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if (empty($alunos)): ?>
                            <tr>
                                <td colspan="8" style="text-align: center;">Nenhum bruxo listado.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($alunos as $aluno): ?>
                                <tr>
                                    <td><?= $aluno->getId() ?></td>
                                    <td><strong><?= htmlspecialchars($aluno->getNomeCompleto()) ?></strong></td>
                                    <td><?= htmlspecialchars($aluno->getCasa() ?? '---') ?></td>
                                    <td><?= $aluno->getAnoEscolar() ?>º</td>
                                    <td><?= htmlspecialchars($aluno->getAnimalEstimacao() ?? 'Nenhum') ?></td>
                                    <td><?= htmlspecialchars($aluno->getNucleoVarinha() ?? 'Sem núcleo') ?></td>
                                    <td><?= $aluno->getCadastroAtivo() === 1 ? ' Ativo' : ' Inativo' ?></td>
                                    <td>
                                        <a href="edit.php?id=<?= $aluno->getId() ?>" class="btn-editar">𓅓</a>
                                        <a href="index.php?excluir=<?= $aluno->getId() ?>" class="btn-excluir" onclick="return confirm('Expulsar aluno?')">❌</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <div class="stats-footer">
                <div class="stat-card">
                    <span style="font-size: 24px;">͛⚯</span>
                    <div class="stat-info">
                        <p>Total de Alunos</p>
                        <h3><?= $totalGeral ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <img src="imagens/grif.png" alt="G">
                    <div class="stat-info">
                        <p>Grifinória</p>
                        <h3><?= $totalGrifinoria ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <img src="imagens/sons.png" alt="S">
                    <div class="stat-info">
                        <p>Sonserina</p>
                        <h3><?= $totalSonserina ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <img src="imagens/corv.png" alt="C">
                    <div class="stat-info">
                        <p>Corvinal</p>
                        <h3><?= $totalCorvinal ?></h3>
                    </div>
                </div>

                <div class="stat-card">
                    <img src="imagens/luf.png" alt="L">
                    <div class="stat-info">
                        <p>Lufa-Lufa</p>
                        <h3><?= $totalLufaLufa ?></h3>
                    </div>
                </div>
            </div>

        </div>
    </main>

</body>
</html>