<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/core/Database.php'; 
require_once __DIR__ . '/dao/HPDAO.php';
require_once __DIR__ . '/model/HP.php';

$dao = new HPDAO();
$mensagem = '';
$sucesso = false;
$id = $_GET['id'] ?? 0;


$cadastro = $dao->readById($id);

if (!$cadastro) {
    die("Aluno não encontrado. <a href='index.php'>Voltar à lista</a>");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $cadastro->setNomeCompleto($_POST['nome_completo'] ?? '');
    $cadastro->setCasa($_POST['casa'] ?? '');
    $cadastro->setAnoEscolar((int)($_POST['ano_escolar'] ?? 0));
    $cadastro->setAnimalEstimacao($_POST['animal_estimacao'] ?? '');
    $cadastro->setNucleoVarinha($_POST['nucleo_varinha'] ?? '');
    $cadastro->setCadastroAtivo((int)($_POST['cadastro_ativo'] ?? 0));

    if ($dao->update($cadastro)) {
        $mensagem = "🧙‍♂️ Cadastro atualizado com sucesso!";
        $sucesso = true;
        $cadastro = $dao->readById($id);
    } else {
        $mensagem = "❌ Erro ao atualizar cadastro.";
        $sucesso = false;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>✏️ Editar Aluno - Hogwarts</title>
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
                <li><a href="cadastrar.php"><span class="icon">9¾</span> Cadastrar Aluno</a></li>
                <li><a href="index.php">Lista de Alunos</a></li>
            </ul>
        </div>
    </aside>

    <main class="main-content">
        <div class="content-body">
            
            <div class="pergaminho">
                <div class="pergaminho-titulo">⚡︎ MODIFICAR CADASTRO DO ALUNO ⚡︎</div>

                <?php if ($mensagem): ?>
                    <div class="alert <?= $sucesso ? 'alert-sucesso' : 'alert-erro' ?>" style="text-align: center; font-weight: bold; padding: 12px; margin-bottom: 20px; border-radius: 4px;">
                        <?= htmlspecialchars($mensagem) ?>
                    </div>
                <?php endif; ?>

                <form method="post">
                    <div class="form-grid">
                        
                        <div class="form-group form-group-full">
                            <label>NOME COMPLETO DO ALUNO</label>
                            <input type="text" name="nome_completo" required value="<?= htmlspecialchars($cadastro->getNomeCompleto()) ?>">
                        </div>

                        <div class="form-group form-group-full">
                            <label>CASA</label>
                            <div class="casas-container">
                                <label class="casa-opcao">
                                    <img src="imagens/grif.png" alt="Grifinória">
                                    <span><input type="radio" name="casa" value="Grifinória" <?= $cadastro->getCasa() === 'Grifinória' ? 'checked' : '' ?>> GRIF.</span>
                                </label>
                                <label class="casa-opcao">
                                    <img src="imagens/sons.png" alt="Sonserina">
                                    <span><input type="radio" name="casa" value="Sonserina" <?= $cadastro->getCasa() === 'Sonserina' ? 'checked' : '' ?>> SONS.</span>
                                </label>
                                <label class="casa-opcao">
                                    <img src="imagens/corv.png" alt="Corvinal">
                                    <span><input type="radio" name="casa" value="Corvinal" <?= $cadastro->getCasa() === 'Corvinal' ? 'checked' : '' ?>> CORV.</span>
                                </label>
                                <label class="casa-opcao">
                                    <img src="imagens/luf.png" alt="Lufa-Lufa">
                                    <span><input type="radio" name="casa" value="Lufa-Lufa" <?= $cadastro->getCasa() === 'Lufa-Lufa' ? 'checked' : '' ?>> LUFA.</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>ANO ESCOLAR</label>
                            <select name="ano_escolar" required>
                                <?php for($i=1; $i<=7; $i++): ?>
                                    <option value="<?= $i ?>" <?= $cadastro->getAnoEscolar() === $i ? 'selected' : '' ?>><?= $i ?>º Ano</option>
                                <?php endfor; ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>ANIMAL DE ESTIMAÇÃO</label>
                            <input type="text" name="animal_estimacao" value="<?= htmlspecialchars($cadastro->getAnimalEstimacao() ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>NÚCLEO DA VARINHA</label>
                            <input type="text" name="nucleo_varinha" value="<?= htmlspecialchars($cadastro->getNucleoVarinha() ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label>STATUS DO CADASTRO</label>
                            <div class="status-container">
                                <label class="status-label">
                                    <input type="radio" name="cadastro_ativo" value="1" <?= $cadastro->getCadastroAtivo() === 1 ? 'checked' : '' ?>> Ativo
                                </label>
                                <label class="status-label">
                                    <input type="radio" name="cadastro_ativo" value="0" <?= $cadastro->getCadastroAtivo() === 0 ? 'checked' : '' ?>> Inativo
                                </label>
                            </div>
                        </div>

                        <div class="btn-container form-group-full" style="display: flex; gap: 15px; margin-top: 20px;">
                            <button type="submit" class="btn-salvar" style="flex: 1;">💾 Salvar Alterações</button>
                            <a href="index.php" class="btn-cancelar" style="flex: 1; text-align: center; text-decoration: none; display: inline-block; padding: 10px; border-radius: 4px; font-weight: bold;">↩ Voltar à Lista</a>
                        </div>

                    </div>
                </form>
            </div>

        </div>
    </main>

</body>
</html>