<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/database.php';
require_once '../controllers/JogoController.php';
require_once '../models/Jogo.php';

$database = new Database();
$db = $database->getConnection();

$page = $_GET['page'] ?? 'jogos';
$action = $_GET['action'] ?? 'index';

$controller = new JogoController($db);

if ($action == 'index') {
    $result = $controller->index();
    include '../views/jogos/index_jogo.php';
} elseif ($action == 'create' && isset($_POST['salvar'])) {
    $controller->create($_POST['nome'], $_POST['descricao'], $_POST['preco'], $_POST['chave_jogo'], $_POST['categoria_id'], $_POST['imagem']);
    header("Location: index.php?page=jogos");
} elseif ($action == 'create') {
    include '../views/jogos/create_jogo.php';
} elseif ($action == 'edit' && isset($_GET['id'])) {
    $jogo = $controller->read($_GET['id']);
    if (isset($_POST['atualizar'])) {
        $controller->update($_GET['id'], $_POST['nome'], $_POST['descricao'], $_POST['preco'], $_POST['chave_jogo'], $_POST['categoria_id'], $_POST['imagem']);
        header("Location: index.php?page=jogos");
    }
    include '../views/jogos/edit_jogo.php';
} elseif ($action == 'delete' && isset($_GET['id'])) {
    $controller->delete($_GET['id']);
    header("Location: index.php?page=jogos");
}
?>
