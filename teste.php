<?php

/**
 * teste_simples.php - Testa apenas conexão com banco de dados
 * 
 * Este script verifica:
 * 1. Se o arquivo config.php existe e está correto
 * 2. Se o arquivo Database.php existe e está correto
 * 3. Se a conexão com o banco funciona
 */

// Ativa exibição de erros (ajuda no debug)
/*
Esta função define quais tipos de erro o PHP deve monitorar.
E_ALL: É uma constante que diz ao PHP para reportar absolutamente tudo: erros fatais, avisos (warnings), notas (notices) e até alertas de padrões de codificação (dependendo da versão).
Sem isso, o PHP pode ignorar "Notices" (como tentar usar uma variável que não foi definida), o que pode esconder bugs lógicos no seu código.
ini_set('display_errors', 1);
Esta função altera uma configuração do arquivo php.ini em tempo de execução.
display_errors: É a diretiva que controla se os erros devem ser impressos na tela como parte da saída do script.
1 (ou true): Ativa a exibição.
*/
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!DOCTYPE html>";
echo "<html lang='pt-br'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<title>Teste de Conexão - Passo 1</title>";
// Linha para importar o arquivo externo:
echo "<link rel='stylesheet' type='text/css' href='css/style_test.css'>";
echo "</head>";
echo "<body>";
echo "<div class='container'>";

echo "<h1>🔧 Teste de Conexão - CRUD HP</h1>";
echo "<p><strong>Passo 1:</strong> Verificando apenas a conexão com o banco de dados</p>";

// ============================================
// PASSO 1: Verificar se config.php existe
// ============================================
echo "<h2>📄 1. Verificando arquivo config/config.php</h2>";

$caminhoConfig = __DIR__ . '/config/config.php';

if (file_exists($caminhoConfig)) {
  echo "<div class='sucesso'>✅ Arquivo config/config.php encontrado!</div>";

  // Inclui o arquivo e verifica se as constantes foram definidas
  require_once $caminhoConfig;

  // Verifica se as constantes existem
  if (defined('DB_HOST') && defined('DB_NAME') && defined('DB_USER')) {
    echo "<div class='sucesso'>✅ Constantes definidas corretamente!</div>";
    echo "<div class='info'>";
    echo "🔹 DB_HOST: " . DB_HOST . "<br>";
    echo "🔹 DB_NAME: " . DB_NAME . "<br>";
    echo "🔹 DB_USER: " . DB_USER . "<br>";
    echo "🔹 DB_CHARSET: " . DB_CHARSET . "<br>";
    echo "</div>";
    $configOk = true;
  } else {
    echo "<div class='erro'>❌ Constantes não definidas! Verifique o arquivo config.php</div>";
    $configOk = false;
  }
} else {
  echo "<div class='erro'>❌ Arquivo config/config.php NÃO encontrado!</div>";
  echo "<div class='erro'>Verifique se a pasta 'config' existe e contém o arquivo 'config.php'</div>";
  $configOk = false;
}

// ============================================
// PASSO 2: Verificar se Database.php existe e carregar
// ============================================
echo "<h2>📄 2. Verificando arquivo core/Database.php</h2>";

$caminhoDatabase = __DIR__ . '/core/Database.php';

if (file_exists($caminhoDatabase)) {
  echo "<div class='sucesso'>✅ Arquivo core/Database.php encontrado!</div>";

  // Tenta incluir o arquivo
  try {
    require_once $caminhoDatabase;

    // Verifica se a classe Database existe
    if (class_exists('Database')) {
      echo "<div class='sucesso'>✅ Classe Database carregada com sucesso!</div>";
      $databaseOk = true;
    } else {
      echo "<div class='erro'>❌ Classe Database não foi definida no arquivo!</div>";
      $databaseOk = false;
    }
  } catch (Exception $e) {
    echo "<div class='erro'>❌ Erro ao incluir Database.php: " . $e->getMessage() . "</div>";
    $databaseOk = false;
  }
} else {
  echo "<div class='erro'>❌ Arquivo core/Database.php NÃO encontrado!</div>";
  echo "<div class='erro'>Verifique se a pasta 'core' existe e contém o arquivo 'Database.php'</div>";
  $databaseOk = false;
}

// ============================================
// PASSO 3: Testar a conexão com o banco
// ============================================
echo "<h2>🔌 3. Testando conexão com o banco de dados</h2>";

if ($configOk && $databaseOk) {
  try {
    // Tenta obter a conexão usando o Singleton
    echo "<div class='info'>🔄 Tentando conectar ao banco de dados...</div>";

    $db = Database::getInstance();
    $conn = $db->getConnection();

    if ($conn) {
      echo "<div class='sucesso'>✅ CONEXÃO ESTABELECIDA COM SUCESSO!</div>";

      // Mostra informações da conexão
      echo "<div class='info'>";
      echo "<strong>📊 Informações da conexão:</strong><br>";
      echo "🔹 Driver PDO: " . $conn->getAttribute(PDO::ATTR_DRIVER_NAME) . "<br>";
      echo "🔹 Versão do servidor: " . $conn->getAttribute(PDO::ATTR_SERVER_VERSION) . "<br>";
      echo "🔹 Versão do cliente: " . $conn->getAttribute(PDO::ATTR_CLIENT_VERSION) . "<br>";
      echo "</div>";

      // Teste simples: verificar se o banco de dados existe
      $sql = "SELECT DATABASE() as banco_atual";
      $stmt = $conn->query($sql);
      $resultado = $stmt->fetch();

      echo "<div class='sucesso'>✅ Banco de dados atual: " . $resultado['banco_atual'] . "</div>";

      // Verificar se a tabela 'cadastros' existe
      $sql = "SHOW TABLES LIKE 'cadastros'";
      $stmt = $conn->query($sql);

      if ($stmt->rowCount() > 0) {
        echo "<div class='sucesso'>✅ Tabela 'cadastros' encontrado!</div>";

        // Conta quantas cadastros existem
        $sql = "SELECT COUNT(*) as total FROM cadastros";
        $stmt = $conn->query($sql);
        $total = $stmt->fetch();
        echo "<div class='info'>📊 Total de alunos cadastrados: " . $total['total'] . "</div>";
      } else {
        echo "<div class='erro'>⚠️ Tabela 'cadastros' NÃO encontrado!</div>";
        echo "<div class='info'>💡 Execute o script database.sql no phpMyAdmin para criar a tabela.</div>";
      }

      $conexaoOk = true;
    }
  } catch (PDOException $e) {
    echo "<div class='erro'>❌ ERRO DE CONEXÃO!</div>";
    echo "<div class='erro'>Mensagem: " . $e->getMessage() . "</div>";

    // Dicas de erro comuns
    echo "<div class='info'>🔧 Possíveis soluções:<br>";
    echo "• Verifique se o MySQL está rodando no XAMPP<br>";
    echo "• Confira as credenciais no arquivo config/config.php<br>";
    echo "• DB_USER: 'root' (padrão XAMPP)<br>";
    echo "• DB_PASS: '' (vazio no XAMPP padrão)<br>";
    echo "• Verifique se o banco 'crud_bts' foi criado no phpMyAdmin</div>";

    $conexaoOk = false;
  } catch (Exception $e) {
    echo "<div class='erro'>❌ ERRO GERAL: " . $e->getMessage() . "</div>";
    $conexaoOk = false;
  }
} else {
  echo "<div class='erro'>❌ Não foi possível testar a conexão devido a erros anteriores.</div>";
  $conexaoOk = false;
}

// ============================================
// RESUMO FINAL
// ============================================
echo "<h2>📊 Resultado Final</h2>";

if ($configOk && $databaseOk && $conexaoOk) {
  echo "<div class='sucesso' style='font-size: 18px; text-align: center;'>";
  echo "🎉 PARABÉNS! Tudo está funcionando perfeitamente! 🎉<br><br>";
  echo "✅ config.php está correto<br>";
  echo "✅ Database.php está correto<br>";
  echo "✅ Conexão com o banco de dados está OK<br><br>";
  echo "<strong>Você pode prosseguir para criar os próximos arquivos!</strong>";
  echo "</div>";
} else {
  echo "<div class='erro' style='font-size: 16px; text-align: center;'>";
  echo "⚠️ ALGUMAS VERIFICAÇÕES FALHARAM! ⚠️<br><br>";
  echo "Verifique os erros acima e corrija antes de continuar.";
  echo "</div>";

  // Sugestões específicas
  echo "<h3>🔧 O que verificar:</h3>";
  echo "<ul>";
  if (!$configOk) {
    echo "<li><strong>Problema no config.php:</strong>";
    echo "<ul><li>Verifique se o arquivo existe em: <code>config/config.php</code></li>";
    echo "<li>Verifique se as constantes estão definidas corretamente</li>";
    echo "<li>Confirme se o usuário/senha do banco estão corretos</li></ul></li>";
  }
  if (!$databaseOk) {
    echo "<li><strong>Problema no Database.php:</strong>";
    echo "<ul><li>Verifique se o arquivo existe em: <code>core/Database.php</code></li>";
    echo "<li>Verifique se a classe se chama 'Database' (com D maiúsculo)</li>";
    echo "<li>Verifique se o arquivo não tem erros de sintaxe</li></ul></li>";
  }
  if ($configOk && $databaseOk && !$conexaoOk) {
    echo "<li><strong>Problema de conexão com o banco:</strong>";
    echo "<ul><li>O MySQL está rodando no XAMPP?</li>";
    echo "<li>O banco de dados 'crud_bts' foi criado?</li>";
    echo "<li>As configurações em config.php estão corretas?</li></ul></li>";
  }
  echo "</ul>";
}

echo "</div>";
echo "</body>";
echo "</html>";
