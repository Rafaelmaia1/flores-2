<?php
require_once __DIR__ . '/../models/Jogo.php';

class JogoController {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Lista todos os jogos
    public function index() {
        $jogo = new Jogo($this->conn);
        return $jogo->readAll();
    }

    // Ler um jogo específico
    public function read($id) {
        $jogo = new Jogo($this->conn);
        $jogo->id = $id;
        $jogo->readOne();
        return $jogo;
    }

    // Cria um novo jogo
    public function create($nome, $descricao, $preco, $chave_jogo, $categoria_id, $imagem) {
        $jogo = new Jogo($this->conn);
        $jogo->nome = $nome;
        $jogo->descricao = $descricao;
        $jogo->preco = $preco;
        $jogo->chave_jogo = $chave_jogo;
        $jogo->categoria_id = $categoria_id;
        $jogo->imagem = $imagem;
        return $jogo->create();
    }

    // Atualiza jogo existente
    public function update($id, $nome, $descricao, $preco, $chave_jogo, $categoria_id, $imagem) {
        $jogo = new Jogo($this->conn);
        $jogo->id = $id;
        $jogo->nome = $nome;
        $jogo->descricao = $descricao;
        $jogo->preco = $preco;
        $jogo->chave_jogo = $chave_jogo;
        $jogo->categoria_id = $categoria_id;
        $jogo->imagem = $imagem;
        return $jogo->update();
    }

    // Excluir jogo
    public function delete($id) {
        $jogo = new Jogo($this->conn);
        $jogo->id = $id;
        return $jogo->delete();
    }

    // Categorias fixas
    public function listarCategoriasFixas() {
        return [
            1 => "Ação",
            2 => "RPG",
            3 => "Simulação",
            4 => "Esportes",
            5 => "Terror"
        ];
    }
}
?>