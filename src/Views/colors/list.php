<?php require_once __DIR__ . '/../layout.php'; ?>

<h1>Cores</h1>

<a href="index.php?action=create_color">Nova Cor</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Usuários</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($colors as $color): ?>
            <tr>
                <td><?= $color['id'] ?></td>
                <td><?= $color['name'] ?></td>
                <td><?= $color['user_count'] ?? 0 ?></td>
                <td>
                    <a href="index.php?action=edit_color&id=<?= $color['id'] ?>">Editar</a>
                    <a href="index.php?action=delete_color&id=<?= $color['id'] ?>">Excluir</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
