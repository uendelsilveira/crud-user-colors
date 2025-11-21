<?php
/*
 By Uendel Silveira
 Developer Web
 IDE: PhpStorm
 Created: 21/11/2025 03:28:16
*/

require_once __DIR__ . '/layout.php'; ?>

<div class="dashboard-container">
    <div class="dashboard-header">
        <div class="header-content">
            <h1>Dashboard</h1>
            <p class="subtitle">Welcome to the dashboard</p>
        </div>
        <div class="date-badge">
            <?= date('d M, Y') ?>
        </div>
    </div>

    <div class="dashboard-stats">
        <!-- Card Users -->
        <div class="stat-card users-card">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
            </div>
            <div class="stat-info">
                <span class="stat-label">Total Users</span>
                <span class="stat-value"><?= $totalUsers ?></span>
            </div>
            <a href="index.php?action=list_user" class="stat-link">View all <span class="arrow">→</span></a>
        </div>

        <!-- Card Colors -->
        <div class="stat-card colors-card">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="4"></circle><line x1="4.93" y1="4.93" x2="19.07" y2="19.07"></line></svg>
            </div>
            <div class="stat-info">
                <span class="stat-label">Total Colors</span>
                <span class="stat-value"><?= $totalColors ?></span>
            </div>
            <a href="index.php?action=list_color" class="stat-link">View all <span class="arrow">→</span></a>
        </div>
        
        <!-- Card Average -->
        <div class="stat-card avg-card">
            <div class="stat-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
            </div>
            <div class="stat-info">
                <span class="stat-label">Average Colors/User</span>
                <span class="stat-value"><?= $avgColors ?></span>
            </div>
            <div class="stat-link disabled">Global Metric</div>
        </div>
    </div>

    <h2 class="section-title">Quick Actions</h2>
    
    <div class="quick-actions-grid">
        <a href="index.php?action=create" class="action-card">
            <div class="action-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="8.5" cy="7" r="4"></circle><line x1="20" y1="8" x2="20" y2="14"></line><line x1="23" y1="11" x2="17" y2="11"></line></svg>
            </div>
            <span>New User</span>
        </a>
        
        <a href="index.php?action=create_color" class="action-card">
            <div class="action-icon">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="16"></line><line x1="8" y1="12" x2="16" y2="12"></line></svg>
            </div>
            <span>New Color</span>
        </a>
    </div>
</div>
