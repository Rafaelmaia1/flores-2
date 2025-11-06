<?php
/******************************************************************************
Curso: Engenharia de Software
Disciplina: Linguagem e Técnicas de Programação
Professor: Flores
Turma: ESOFT-2B
Componentes:
    25291090-2 - João Lucas Veiga de Carvalho
    25164719-2 - Rafael Maia
    25033056-2 - Gabriel Michels Cubas
    25001118-2 - Emanuel Gomes de Almeida
    25361613-2 - Arthur Marinho Figueira
    25362639-2 - Roberti Mendes de Moura
Data: 04 de Novembro de 2025
Descritivo: Classe de conexão PDO com o banco de dados MySQL
*******************************************************************************/

class Database {
    private $host = "localhost";
    private $db_name = "steamkeys_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->exec("set names utf8mb4");
        } catch (PDOException $exception) {
            echo "Erro na conexão: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
