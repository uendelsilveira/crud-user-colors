<?php require_once __DIR__ . '/../layout.php'; ?>

<h1>Nova Cor</h1>

<form action="index.php?action=store_color" method="post">
    <label for="name">Nome:</label>
    <input type="text" name="name" id="name" required>
    <br>
    <button type="submit">Salvar</button>
</form>
