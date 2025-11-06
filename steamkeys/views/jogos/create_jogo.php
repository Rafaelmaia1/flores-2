<?php include '../views/includes/header.php'; ?>
<h2>Novo Jogo</h2>

<form method="POST">
    <label>Nome:</label>
    <input type="text" name="nome" required>

    <label>Descrição:</label>
    <textarea name="descricao" required></textarea>

    <label>Preço (R$):</label>
    <input type="number" step="0.01" name="preco" required>

    <label>Chave do Jogo (Steam):</label>
    <input type="text" name="chave_jogo" required>

    <label>Categoria:</label>
    <select name="categoria_id" required>
        <option value="1">Ação</option>
        <option value="2">RPG</option>
        <option value="3">Simulação</option>
        <option value="4">Esportes</option>
        <option value="5">Terror</option>
    </select>

    <label>URL da Imagem (capa do jogo):</label>
    <input type="url" name="imagem" placeholder="https://..." required>

    <button type="submit" name="salvar">Salvar</button>
</form>

<?php include '../views/includes/footer.php'; ?>
