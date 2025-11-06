<?php include '../views/includes/header.php'; ?>

<?php
$categoriasFixas = [
    1 => "Ação",
    2 => "RPG",
    3 => "Simulação",
    4 => "Esportes",
    5 => "Terror"
];
?>

<h2>Lista de Jogos</h2>
<a href="index.php?page=jogos&action=create">+ Novo Jogo</a>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Categoria</th>
        <th>Preço</th>
        <th>Imagem</th>
        <th>Ações</th>
    </tr>

    <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['nome']) ?></td>
            <td><?= $categoriasFixas[$row['categoria_id']] ?? 'N/A' ?></td>
            <td>R$ <?= number_format($row['preco'], 2, ',', '.') ?></td>
            <td><img src="<?= htmlspecialchars($row['imagem']) ?>" width="120"></td>
            <td>
                <a href="index.php?page=jogos&action=edit&id=<?= $row['id'] ?>">Editar</a> |
                <a href="index.php?page=jogos&action=delete&id=<?= $row['id'] ?>" onclick="return confirm('Deseja excluir este jogo?')">Excluir</a>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

<?php include '../views/includes/footer.php'; ?>
