<?php require_once __DIR__ . '/../layout.php'; ?>

<h1>Usuários</h1>

<a href="index.php?action=create">Novo Usuário</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Cores</th>
            <th>Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= $user['name'] ?></td>
                <td><?= $user['email'] ?></td>
                <td><?= $user['color_count'] ?? 0 ?></td>
                <td>
                    <a href="index.php?action=edit&id=<?= $user['id'] ?>">Editar</a>
                    <a href="index.php?action=delete&id=<?= $user['id'] ?>">Excluir</a>
                    <a href="index.php?action=colors&id=<?= $user['id'] ?>">Cores</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
