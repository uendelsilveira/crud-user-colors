<?php require_once __DIR__ . '/../layout.php'; ?>

<h1>Cores de <?= $user['name'] ?></h1>

<form action="index.php?action=sync_colors" method="post">
    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
    
    <?php foreach ($colors as $color): ?>
        <input type="checkbox" name="colors[]" value="<?= $color['id'] ?>" 
            <?= in_array($color['id'], $userColorIds) ? 'checked' : '' ?>>
        <?= $color['name'] ?>
        <br>
    <?php endforeach; ?>

    <button type="submit">Salvar</button>
</form>
