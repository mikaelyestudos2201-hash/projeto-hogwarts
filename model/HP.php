<?php

class HARRY
{
    private ?int $id;
    private ?string $nome_completo;
    private ?string $casa;
    private ?int $ano_escolar;
    private ?string $animal_estimacao;
    private ?string $nucleo_varinha;
    private ?int $cadastro_ativo;

    public function __construct(
        ?int $id = null,
        ?string $nome_completo = null,
        ?string $casa = null,
        ?int $ano_escolar = null,
        ?string $animal_estimacao = null,
        ?string $nucleo_varinha = null,
        ?int $cadastro_ativo = null
    ) {
        $this->id = $id;
        $this->nome_completo = $nome_completo;
        $this->casa = $casa;
        $this->ano_escolar = $ano_escolar;
        $this->animal_estimacao = $animal_estimacao;
        $this->nucleo_varinha = $nucleo_varinha;
        $this->cadastro_ativo = $cadastro_ativo;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNomeCompleto(): ?string
    {
        return $this->nome_completo;
    }

    public function getCasa(): ?string
    {
        return $this->casa;
    }

    public function getAnoEscolar(): ?int
    {
        return $this->ano_escolar;
    }

    public function getAnimalEstimacao(): ?string
    {
        return $this->animal_estimacao;
    }

    public function getNucleoVarinha(): ?string
    {
        return $this->nucleo_varinha;
    }

    public function getCadastroAtivo(): ?int
    {
        return $this->cadastro_ativo;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function setNomeCompleto(?string $nome_completo): void
    {
        $this->nome_completo = $nome_completo;
    }

    public function setCasa(?string $casa): void
    {
        $this->casa = $casa;
    }

    public function setAnoEscolar(?int $ano_escolar): void
    {
        if ($ano_escolar > 7) {
            die('Ano Escolar Inválido');
        } else {
            $this->ano_escolar = $ano_escolar;
        }
    }

    public function setAnimalEstimacao(?string $animal_estimacao): void
    {
        $this->animal_estimacao = $animal_estimacao;
    }

    public function setNucleoVarinha(?string $nucleo_varinha): void
    {
        $this->nucleo_varinha = $nucleo_varinha;
    }

    public function setCadastroAtivo(?int $cadastro_ativo): void
    {
        $this->cadastro_ativo = $cadastro_ativo;
    }
}