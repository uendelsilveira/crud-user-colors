<?php require_once __DIR__ . '/../layout.php'; ?>

<h1>Editar Usuário</h1>

<form action="index.php?action=update" method="post">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">
    <label for="name">Nome:</label>
    <input type="text" name="name" id="name" value="<?= $user['name'] ?>" required>
    <br>
    <label for="email">Email:</label>
    <input type="email" name="email" id="email" value="<?= $user['email'] ?>" required>
    <br>
    <button type="submit">Salvar</button>
</form>
