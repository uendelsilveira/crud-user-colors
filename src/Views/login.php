<?php
/*
 By Uendel Silveira
 Developer Web
 IDE: PhpStorm
 Created: 21/11/2025 18:51:40
*/

$errorMessage = $_SESSION['error'] ?? null;
$successMessage = $_SESSION['success'] ?? null;
unset($_SESSION['error']);
unset($_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CRUD User and Colors</title>
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="stylesheet" href="/css/styles.css">
    <style>
        .auth-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 20px;
        }
        
        .auth-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            width: 100%;
            max-width: 420px;
        }
        
        .auth-card h1 {
            margin-bottom: 10px;
            color: #333;
            font-size: 28px;
            text-align: center;
        }
        
        .auth-subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .auth-form .form-group {
            margin-bottom: 20px;
        }
        
        .auth-form label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
        }
        
        .auth-form .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .auth-form .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-block {
            width: 100%;
            margin-top: 10px;
        }
        
        .auth-footer {
            margin-top: 20px;
            text-align: center;
        }
        
        .text-muted {
            color: #999;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h1>🔐 System Login</h1>
            <p class="auth-subtitle">Enter your credentials to access the system</p>
            
            <?php
            if ($errorMessage) {
                echo '<div class="alert alert-error" style="background: #fee; border: 1px solid #fcc; color: #c00; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px;">' . htmlspecialchars($errorMessage) . '</div>';
            }
            if ($successMessage) {
                echo '<div class="alert alert-success" style="background: #efe; border: 1px solid #cfc; color: #0a0; padding: 12px; border-radius: 6px; margin-bottom: 20px; font-size: 14px;">' . htmlspecialchars($successMessage) . '</div>';
            }
            ?>
            
            <form method="POST" action="/login" class="auth-form">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input 
                        type="email" 
                        id="email" 
                        name="email" 
                        required 
                        autofocus
                        placeholder="uendel@admin.com"
                        class="form-control"
                    >
                </div>
                
                <div class="form-group">
                    <label for="password">Password</label>
                    <input 
                        type="password" 
                        id="password" 
                        name="password" 
                        required
                        placeholder="••••••••"
                        class="form-control"
                    >
                </div>
                
                <button type="submit" class="btn btn-primary btn-block">
                    Sign in
                </button>
            </form>
            
            <div class="auth-footer">
                <p class="text-muted">
                    <small>Default credentials: uendel@admin.com / admin123</small>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
