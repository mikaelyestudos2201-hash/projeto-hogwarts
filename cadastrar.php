<?php
require_once __DIR__ . '/dao/HPDAO.php';
require_once __DIR__ . '/model/HP.php';

$mensagem = '';
$sucesso = false;

$dao = new HPDAO();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome_completo'] ?? '';
    $casa = $_POST['casa'] ?? ''; 
    $ano = (int)($_POST['ano_escolar'] ?? 1);
    $animal = $_POST['animal_estimacao'] ?? '';
    $varinha = $_POST['nucleo_varinha'] ?? '';   
    $ativo = (int)($_POST['cadastro_ativo'] ?? 1);

    $novoAluno = new HARRY(null, $nome, $casa, $ano, $animal, $varinha, $ativo);

    if ($dao->create($novoAluno)) {
        $mensagem = " Aluno enviado com sucesso para o Chapéu Seletor!";
        $sucesso = true;
    } else {
        $mensagem = " Erro ao realizar o cadastro no Ministério da Magia.";
    }
}

$totalGeral     = $dao->contarPorCasa();
$totalGrifinoria = $dao->contarPorCasa('Grifinória');
$totalSonserina  = $dao->contarPorCasa('Sonserina');
$totalCorvinal   = $dao->contarPorCasa('Corvinal');
$totalLufaLufa   = $dao->contarPorCasa('Lufa-Lufa');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Hogwarts - Sistema de Cadastro</title>
   <link rel="stylesheet" href="css/style_cadastrar.css">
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
                <li>
    <a href="#" class="active"><span class="icon">9¾</span> Cadastrar Aluno </a></li>
    </a>
</li>
                <li><a href="index.php"> Lista de Alunos</a></li>
            </ul>
        </div>
    </aside>

    <main class="main-content">
        <div class="content-body">
            
            <div class="pergaminho">
                <div class="pergaminho-titulo">⚡︎ Cadastro de Aluno ⚡︎</div>

                <?php if ($mensagem): ?>
                    <div class="alert <?= $sucesso ? 'alert-sucesso' : 'alert-erro' ?>">
                        <?= $mensagem ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="form-grid">
                        
                        <div class="form-group form-group-full">
                            <label>Nome Completo do Aluno</label>
                            <input type="text" name="nome_completo" required placeholder="Ex.: Harry James Potter" value="<?= $sucesso ? '' : htmlspecialchars($_POST['nome_completo'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>Casa</label>
                            <div class="casas-container">
                                <label class="casa-opcao">
                                    <img src="imagens/grif.png" alt="Grifinória">
                                    <span><input type="radio" name="casa" value="Grifinória" checked> Grif.</span>
                                </label>
                                <label class="casa-opcao">
                                    <img src="imagens/sons.png" alt="Sonserina">
                                    <span><input type="radio" name="casa" value="Sonserina"> Sons.</span>
                                </label>
                                <label class="casa-opcao">
                                    <img src="imagens/corv.png" alt="Corvinal">
                                    <span><input type="radio" name="casa" value="Corvinal"> Corv.</span>
                                </label>
                                <label class="casa-opcao">
                                    <img src="imagens/luf.png" alt="Lufa-Lufa">
                                    <span><input type="radio" name="casa" value="Lufa-Lufa"> Lufa.</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Ano de Formação</label>
                            <select name="ano_escolar" required>
                                <option value="" disabled selected>Selecione o ano</option>
                                <?php for($i=1; $i<=7; $i++): ?>
                                    <option value="<?= $i ?>"><?= $i ?>º Ano</option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Animal de Estimação</label>
                            <input type="text" name="animal_estimacao" placeholder="Ex.: Coruja Edwiges" value="<?= $sucesso ? '' : htmlspecialchars($_POST['animal_estimacao'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>Núcleo da Varinha</label>
                            <input type="text" name="nucleo_varinha" placeholder="Ex.: Pena de Fênix" value="<?= $sucesso ? '' : htmlspecialchars($_POST['nucleo_varinha'] ?? '') ?>">
                        </div>

                        <div class="form-group form-group-full">
                            <label>Status do Cadastro</label>
                            <div class="status-container">
                                <label class="status-label">
                                    <input type="radio" name="cadastro_ativo" value="1" checked> Ativo
                                </label>
                                <label class="status-label">
                                    <input type="radio" name="cadastro_ativo" value="0"> Inativo
                                </label>
                            </div>
                        </div>

                        <div class="btn-container">
                            <button type="submit" class="btn-salvar">Salvar Cadastro </button>
                        </div>

                    </div>
                </form>
            </div>

            <div class="stats-footer">
                <div class="stat-card">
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