<?php
/*
 By Uendel Silveira
 Developer Web
 IDE: PhpStorm
 Created: 21/11/2025 03:28:16
*/

require_once __DIR__ . '/../layout.php'; ?>

<h1>Edit User</h1>

<form action="index.php?action=update" method="post">
    <input type="hidden" name="id" value="<?= $user['id'] ?>">
    <label for="name">Name:</label>
    <input type="text" name="name" id="name" value="<?= $user['name'] ?>" required>
    <br>
    <label for="email">Email:</label>
    <input type="email" name="email" id="email" value="<?= $user['email'] ?>" required>
    
    <div class="form-actions">
        <a href="index.php?action=list_user" class="btn btn-secondary">
            Back
        </a>
        <button type="submit" class="btn btn-primary">Save</button>
    </div>
</form>
