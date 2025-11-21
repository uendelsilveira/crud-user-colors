<?php
/*
 By Uendel Silveira
 Developer Web
 IDE: PhpStorm
 Created: 21/11/2025 03:28:16
*/

require_once __DIR__ . '/../layout.php'; ?>

<div class="dashboard-header">
    <div class="header-content">
        <h1>Users</h1>
    </div>
    <a href="index.php?action=create" class="btn btn-primary">
        New User
    </a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Colors</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><?= $user['id'] ?></td>
                <td><?= $user['name'] ?></td>
                <td><?= $user['email'] ?></td>
                <td><span class="badge"><?= $user['color_count'] ?? 0 ?></span></td>
                <td>
                    <a href="index.php?action=edit&id=<?= $user['id'] ?>">Edit</a>
                    <a href="index.php?action=delete&id=<?= $user['id'] ?>">Delete</a>
                    <a href="index.php?action=colors&id=<?= $user['id'] ?>">Colors</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php if ($totalPages > 1): ?>
<div class="pagination-container">
    <div class="pagination-info">
        Showing <?= count($users) ?> of <?= $total ?> users
    </div>
    <div class="pagination">
        <?php if ($currentPage > 1): ?>
            <a href="index.php?action=list_user&page=<?= $currentPage - 1 ?>">← Previous</a>
        <?php else: ?>
            <span class="disabled">← Previous</span>
        <?php endif; ?>
        
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
            <?php if ($i == $currentPage): ?>
                <span class="current"><?= $i ?></span>
            <?php else: ?>
                <a href="index.php?action=list_user&page=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>
        
        <?php if ($currentPage < $totalPages): ?>
            <a href="index.php?action=list_user&page=<?= $currentPage + 1 ?>">Next →</a>
        <?php else: ?>
            <span class="disabled">Next →</span>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
