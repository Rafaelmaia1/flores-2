<?php
class Jogo {
    private $conn;
    private $table_name = "jogos";

    public $id;
    public $nome;
    public $descricao;
    public $preco;
    public $chave_jogo;
    public $categoria_id;
    public $imagem;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Criar novo jogo
    public function create() {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nome, descricao, preco, chave_jogo, categoria_id, imagem)
                  VALUES (:nome, :descricao, :preco, :chave_jogo, :categoria_id, :imagem)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":descricao", $this->descricao);
        $stmt->bindParam(":preco", $this->preco);
        $stmt->bindParam(":chave_jogo", $this->chave_jogo);
        $stmt->bindParam(":categoria_id", $this->categoria_id);
        $stmt->bindParam(":imagem", $this->imagem);

        return $stmt->execute();
    }

    // Ler todos os jogos
    public function readAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    // Ler um jogo específico
    public function readOne() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $this->nome = $row['nome'];
            $this->descricao = $row['descricao'];
            $this->preco = $row['preco'];
            $this->chave_jogo = $row['chave_jogo'];
            $this->categoria_id = $row['categoria_id'];
            $this->imagem = $row['imagem'];
        }
    }

    // Atualizar jogo
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET nome = :nome, descricao = :descricao, preco = :preco, 
                      chave_jogo = :chave_jogo, categoria_id = :categoria_id, imagem = :imagem
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":nome", $this->nome);
        $stmt->bindParam(":descricao", $this->descricao);
        $stmt->bindParam(":preco", $this->preco);
        $stmt->bindParam(":chave_jogo", $this->chave_jogo);
        $stmt->bindParam(":categoria_id", $this->categoria_id);
        $stmt->bindParam(":imagem", $this->imagem);
        $stmt->bindParam(":id", $this->id);

        return $stmt->execute();
    }

    // Excluir jogo
    public function delete() {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $this->id);
        return $stmt->execute();
    }
}
?>