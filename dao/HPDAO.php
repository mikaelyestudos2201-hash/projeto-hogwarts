<?php
require_once __DIR__ . '/../core/Database.php';
require_once __DIR__ . '/../model/HP.php';

class HPDAO
{
    private $pdo;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    public function create(HARRY $cadastro)
    {
        $sql = "INSERT INTO alunos_hogwarts (nome_completo, casa, ano_escolar, animal_estimacao, nucleo_varinha, cadastro_ativo) 
                VALUES (:nome_completo, :casa, :ano_escolar, :animal_estimacao, :nucleo_varinha, :cadastro_ativo)";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':nome_completo', $cadastro->getNomeCompleto());
        $stmt->bindValue(':casa', $cadastro->getCasa());
        $stmt->bindValue(':ano_escolar', $cadastro->getAnoEscolar());
        $stmt->bindValue(':animal_estimacao', $cadastro->getAnimalEstimacao());
        $stmt->bindValue(':nucleo_varinha', $cadastro->getNucleoVarinha());
        $stmt->bindValue(':cadastro_ativo', $cadastro->getCadastroAtivo());

        $stmt->execute();
        return $this->pdo->lastInsertId();
    }

    public function readAll()
    {
        $sql = "SELECT * FROM alunos_hogwarts ORDER BY id";
        $stmt = $this->pdo->query($sql);

        $lista = [];
        while ($row = $stmt->fetch()) {
            $cadastro = new HARRY(
                (int)$row['id'],
                $row['nome_completo'] ?? '',
                $row['casa'] ?? null,
                isset($row['ano_escolar']) ? (int)$row['ano_escolar'] : null,
                $row['animal_estimacao'] ?? null,
                $row['nucleo_varinha'] ?? null,
                isset($row['cadastro_ativo']) ? (int)$row['cadastro_ativo'] : 1
            );
            $lista[] = $cadastro;
        }

        return $lista;
    }

    public function readById($id)
    {
        $sql = "SELECT * FROM alunos_hogwarts WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        if ($row = $stmt->fetch()) {
            return new HARRY(
                (int)$row['id'],
                $row['nome_completo'] ?? '',
                $row['casa'] ?? null,
                isset($row['ano_escolar']) ? (int)$row['ano_escolar'] : null,
                $row['animal_estimacao'] ?? null,
                $row['nucleo_varinha'] ?? null,
                isset($row['cadastro_ativo']) ? (int)$row['cadastro_ativo'] : 1
            );
        }

        return null;
    }

    public function update(HARRY $cadastro)
    {
        $sql = "UPDATE alunos_hogwarts SET 
                nome_completo = :nome_completo, 
                casa = :casa, 
                ano_escolar = :ano_escolar, 
                animal_estimacao = :animal_estimacao, 
                nucleo_varinha = :nucleo_varinha, 
                cadastro_ativo = :cadastro_ativo 
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':id', $cadastro->getId(), PDO::PARAM_INT);
        $stmt->bindValue(':nome_completo', $cadastro->getNomeCompleto());
        $stmt->bindValue(':casa', $cadastro->getCasa());
        $stmt->bindValue(':ano_escolar', $cadastro->getAnoEscolar());
        $stmt->bindValue(':animal_estimacao', $cadastro->getAnimalEstimacao());
        $stmt->bindValue(':nucleo_varinha', $cadastro->getNucleoVarinha());
        $stmt->bindValue(':cadastro_ativo', $cadastro->getCadastroAtivo());

        return $stmt->execute();
    }

    public function delete($id)
    {
        $sql = "DELETE FROM alunos_hogwarts WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function contarPorCasa($casa = null)
    {
        if ($casa) {
            $sql = "SELECT COUNT(*) as total FROM alunos_hogwarts WHERE casa = :casa";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':casa', $casa);
            $stmt->execute();
        } else {
            $sql = "SELECT COUNT(*) as total FROM alunos_hogwarts";
            $stmt = $this->pdo->query($sql);
        }
        
        $row = $stmt->fetch();
        return (int)($row['total'] ?? 0);
    }
}