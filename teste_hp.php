<?php

require_once 'dao/HPDAO.php';
require_once 'model/HP.php';

echo "<h1>🚀 Teste Completo do CRUD</h1>";
echo "<hr>";

$dao = new HPDAO();
$idTeste = null;

echo "<h2>📝 1. Teste CREATE</h2>";

$cadastro = new HARRY(
    null,
    "Hermione Granger",
    "Grifinoria",
    6,
    "Coruja",
    "Pena de Fênix",
    1
);

$idTeste = $dao->create($cadastro);

echo $idTeste
    ? "✅ CREATE ok! ID gerado no banco: $idTeste<br>"
    : "❌ CREATE falhou<br>";

echo "<hr>";

echo "<h2>🔍 2. Teste READ BY ID</h2>";

$cadastroEncontrado = $dao->readById($idTeste);

if ($cadastroEncontrado) {
    echo "✅ READ BY ID ok!<br>";
    echo "Nome Completo: " . $cadastroEncontrado->getNomeCompleto() . "<br>";
    echo "Casa: " . $cadastroEncontrado->getCasa() . "<br>";
    echo "Ano escolar: " . $cadastroEncontrado->getAnoEscolar() . "<br>";
    echo "Animal Estimacao: " . $cadastroEncontrado->getAnimalEstimacao() . "<br>";
    echo "Nucleo Varinha: " . $cadastroEncontrado->getNucleoVarinha() . "<br>";
    echo "Cadastro Ativo: " . $cadastroEncontrado->getCadastroAtivo() . "<br>";
} else {
    echo "❌ READ BY ID falhou<br>";
}

echo "<hr>";

echo "<h2>🔄 3. Teste UPDATE</h2>";

$cadastroParaAtualizar = $dao->readById($idTeste);

if ($cadastroParaAtualizar) {
    $nomeAntigo = $cadastroParaAtualizar->getNomeCompleto();

    $cadastroParaAtualizar->setNomeCompleto("Hermione Atualizada");
    $cadastroParaAtualizar->setCasa("Lufa-Lufa");

    if ($dao->update($cadastroParaAtualizar)) {
        echo "✅ UPDATE ok!<br>";
        echo "Nome antigo: $nomeAntigo<br>";
        echo "Nome novo: " . $cadastroParaAtualizar->getNomeCompleto() . "<br>";
    } else {
        echo "❌ UPDATE falhou no banco de dados.<br>";
    }
} else {
    echo "❌ Não foi possível encontrar o registro para atualizar.<br>";
}

echo "<hr>";