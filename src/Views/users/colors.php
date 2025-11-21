<?php
/*
 By Uendel Silveira
 Developer Web
 IDE: PhpStorm
 Created: 21/11/2025 03:28:16
*/

require_once __DIR__ . '/../layout.php'; ?>

<h1>Colors of <?= $user['name'] ?></h1>

<form action="index.php?action=sync_colors" method="post">
    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
    
    <div class="colors-grid">
        <?php foreach ($colors as $color): ?>
            <label class="color-checkbox" for="color_<?= $color['id'] ?>">
                <input 
                    type="checkbox" 
                    name="colors[]" 
                    value="<?= $color['id'] ?>" 
                    id="color_<?= $color['id'] ?>"
                    <?= in_array($color['id'], $userColorIds) ? 'checked' : '' ?>
                >
                <span class="color-label">
                    <span class="color-preview" style="background-color: <?= $color['hex_color'] ?? '#4f46e5' ?>"></span>
                    <span class="color-name"><?= $color['name'] ?></span>
                </span>
            </label>
        <?php endforeach; ?>
    </div>

    <div class="form-actions">
        <a href="index.php?action=list_user" class="btn btn-secondary">Back</a>
        <button type="submit" class="btn btn-primary">Save Changes</button>
    </div>
</form>
