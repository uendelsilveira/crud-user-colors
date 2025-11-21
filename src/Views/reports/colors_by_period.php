<?php
/*
 By Uendel Silveira
 Developer Web
 IDE: PhpStorm
 Created: 21/11/2025 18:51:40
*/

require_once __DIR__ . '/../layout.php'; ?>

<div class="report-container">
    <h1>📊 Linked Colors by Period Report</h1>
    
    <!-- Filter Form -->
    <div class="filter-card">
        <h3>Filters</h3>
        <form method="GET" action="index.php" class="filter-form">
            <input type="hidden" name="action" value="reports">
            
            <div class="filter-row">
                <div class="form-group">
                    <label for="start_date">Start Date *</label>
                    <input 
                        type="date" 
                        id="start_date" 
                        name="start_date" 
                        value="<?= htmlspecialchars($filters['start_date']) ?>"
                        required
                        class="form-control"
                    >
                </div>
                
                <div class="form-group">
                    <label for="end_date">End Date *</label>
                    <input 
                        type="date" 
                        id="end_date" 
                        name="end_date" 
                        value="<?= htmlspecialchars($filters['end_date']) ?>"
                        required
                        class="form-control"
                    >
                </div>
                
                <div class="form-group">
                    <label for="user_id">User (optional)</label>
                    <select id="user_id" name="user_id" class="form-control">
                        <option value="">All users</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?= $user['id'] ?>" <?= $filters['user_id'] == $user['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($user['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="color_id">Color (optional)</label>
                    <select id="color_id" name="color_id" class="form-control">
                        <option value="">All colors</option>
                        <?php foreach ($colors as $color): ?>
                            <option value="<?= $color['id'] ?>" <?= $filters['color_id'] == $color['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($color['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">
                    🔍 Generate Report
                </button>
                <a href="index.php?action=reports" class="btn btn-secondary">
                    Clear Filters
                </a>
            </div>
        </form>
    </div>
    
    <?php if (!empty($results)): ?>
        <!-- Statistics -->
        <div class="stats-grid">
            <div class="stat-box">
                <div class="stat-value"><?= $stats['total_links'] ?></div>
                <div class="stat-label">Total Links</div>
            </div>
            <div class="stat-box">
                <div class="stat-value"><?= $stats['unique_users'] ?></div>
                <div class="stat-label">Unique Users</div>
            </div>
            <div class="stat-box">
                <div class="stat-value"><?= $stats['unique_colors'] ?></div>
                <div class="stat-label">Unique Colors</div>
            </div>
        </div>
        
        <!-- Results Table -->
        <div class="results-card">
            <h3>Results (<?= count($results) ?> records)</h3>
            <div class="table-responsive">
                <table class="report-table">
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Color</th>
                            <th>Swatch</th>
                            <th>Link Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $row): ?>
                            <tr>
                                <td><?= htmlspecialchars($row['user_name']) ?></td>
                                <td><?= htmlspecialchars($row['user_email']) ?></td>
                                <td><?= htmlspecialchars($row['color_name']) ?></td>
                                <td>
                                    <div class="color-swatch" style="background-color: <?= htmlspecialchars($row['hex_color']) ?>"></div>
                                </td>
                                <td><?= date('d/m/Y H:i', strtotime($row['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php elseif ($filters['start_date'] && $filters['end_date']): ?>
        <div class="empty-state">
            <p>📭 No links found for the selected period.</p>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <p>👆 Select a period to generate the report.</p>
        </div>
    <?php endif; ?>
</div>

<style>
    .report-container {
        max-width: 1200px;
        margin: 0 auto;
    }
    
    .report-container h1 {
        margin-bottom: 25px;
        color: #333;
    }
    
    .filter-card, .results-card {
        background: white;
        border-radius: 8px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    
    .filter-card h3, .results-card h3 {
        margin-top: 0;
        margin-bottom: 20px;
        color: #555;
    }
    
    .filter-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
        margin-bottom: 20px;
    }
    
    .filter-form .form-group {
        margin-bottom: 0;
    }
    
    .filter-form label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        color: #555;
    }
    
    .filter-form .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 4px;
        font-size: 14px;
    }
    
    .filter-actions {
        display: flex;
        gap: 10px;
    }
    
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }
    
    .stat-box {
        background: white;
        border: 2px solid #667eea;
        border-left: 5px solid #667eea;
        color: #333;
        padding: 25px;
        border-radius: 8px;
        text-align: center;
        box-shadow: 0 2px 8px rgba(102, 126, 234, 0.1);
        transition: transform 0.2s, box-shadow 0.2s;
    }
    
    .stat-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
    }
    
    .stat-value {
        font-size: 36px;
        font-weight: bold;
        margin-bottom: 5px;
        color: #667eea;
    }
    
    .stat-label {
        font-size: 14px;
        color: #666;
    }
    
    .table-responsive {
        overflow-x: auto;
    }
    
    .report-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .report-table th {
        background: #f8f9fa;
        padding: 12px;
        text-align: left;
        font-weight: 600;
        color: #555;
        border-bottom: 2px solid #dee2e6;
    }
    
    .report-table td {
        padding: 12px;
        border-bottom: 1px solid #dee2e6;
    }
    
    .report-table tbody tr:hover {
        background: #f8f9fa;
    }
    
    .color-swatch {
        width: 40px;
        height: 25px;
        border-radius: 4px;
        border: 1px solid #ddd;
    }
    
    .empty-state {
        background: #f8f9fa;
        padding: 60px 20px;
        text-align: center;
        border-radius: 8px;
        color: #999;
        font-size: 16px;
    }
    
    .btn-secondary {
        background: #6c757d;
    }
    
    .btn-secondary:hover {
        background: #5a6268;
    }
</style>
