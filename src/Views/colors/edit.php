<?php require_once __DIR__ . '/../layout.php'; ?>

<h1>Editar Cor</h1>

<form action="index.php?action=update_color" method="post">
    <input type="hidden" name="id" value="<?= $color['id'] ?>">
    <label for="name">Nome:</label>
    <input type="text" name="name" id="name" value="<?= $color['name'] ?>" required>
    <br>
    <button type="submit">Salvar</button>
</form>
