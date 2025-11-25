<?php
/**
 * @var array $colors
 * @var int $totalPages
 * @var int $total
 * @var int $currentPage
 */

/*
 By Uendel Silveira
 Developer Web
 IDE: PhpStorm
 Created: 21/11/2025 03:28:16
*/

require_once __DIR__ . '/../layout.php'; ?>

<div class="dashboard-header">
    <div class="header-content">
        <h1>Colors</h1>
    </div>
    <a href="/colors/create" class="btn btn-primary">
        New Color
    </a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Color</th>
            <th>Users</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($colors as $color): ?>
            <tr>
                <td><?= $color['id'] ?></td>
                <td><?= $color['name'] ?></td>
                <td>
                    <div class="color-preview" style="background-color: <?= $color['hex_color'] ?? '#4f46e5' ?>"></div>
                    <span class="hex-code"><?= $color['hex_color'] ?? '#4f46e5' ?></span>
                </td>
                <td><span class="badge"><?= $color['user_count'] ?? 0 ?></span></td>
                <td>
                    <a href="/colors/edit?id=<?= $color['id'] ?>">Edit</a>
                    <a href="/colors/delete?id=<?= $color['id'] ?>">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if ($totalPages > 1): ?>
<div class="pagination-container">
    <div class="pagination-info">
        Showing <?= count($colors) ?> of <?= $total ?> colors
    </div>
    <div class="pagination">
        <?php if ($currentPage > 1): ?>
            <a href="/colors?page=<?= $currentPage - 1 ?>">← Previous</a>
        <?php else: ?>
            <span class="disabled">← Previous</span>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i == $currentPage): ?>
                <span class="current"><?= $i ?></span>
            <?php else: ?>
                <a href="/colors?page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        
        <?php if ($currentPage < $totalPages): ?>
            <a href="/colors?page=<?= $currentPage + 1 ?>">Next →</a>
        <?php else: ?>
            <span class="disabled">Next →</span>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
