<?php require_once __DIR__ . '/../layout.php'; ?>

<h1>Novo Usuário</h1>

<form action="index.php?action=store" method="post">
    <label for="name">Nome:</label>
    <input type="text" name="name" id="name" required>
    <br>
    <label for="email">Email:</label>
    <input type="email" name="email" id="email" required>
    <br>
    <button type="submit">Salvar</button>
</form>
