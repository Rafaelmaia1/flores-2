<?php include '../views/includes/header.php'; ?>
<h2>Editar Jogo</h2>

<?php
require_once '../controllers/JogoController.php';
$controllerTemp = new JogoController($db);
$categorias = $controllerTemp->listarCategoriasFixas();
?>

<form method="POST">
    <label>Nome:</label>
    <input type="text" name="nome" value="<?= htmlspecialchars($jogo->nome) ?>" required>

    <label>Descrição:</label>
    <textarea name="descricao" required><?= htmlspecialchars($jogo->descricao) ?></textarea>

    <label>Preço (R$):</label>
    <input type="number" step="0.01" name="preco" value="<?= htmlspecialchars($jogo->preco) ?>" required>

    <label>Chave do Jogo (Steam):</label>
    <input type="text" name="chave_jogo" value="<?= htmlspecialchars($jogo->chave_jogo) ?>" required>

    <label>Categoria:</label>
    <select name="categoria_id" required>
        <?php foreach ($categorias as $id => $nome): ?>
            <option value="<?= $id ?>" <?= $id == $jogo->categoria_id ? 'selected' : '' ?>>
                <?= htmlspecialchars($nome) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <label>URL da Imagem (capa do jogo):</label>
    <input type="url" name="imagem" value="<?= htmlspecialchars($jogo->imagem) ?>" required>

    <button type="submit" name="atualizar">Atualizar</button>
</form>

<?php include '../views/includes/footer.php'; ?>
