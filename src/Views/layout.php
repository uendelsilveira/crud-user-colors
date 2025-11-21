<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Usuários e Cores</title>
	<link rel="stylesheet" href="../css/styles.css">
</head>
<body>
    <nav>
        <a href="index.php">Usuários</a>
        <a href="index.php?action=list_colors">Cores</a>
    </nav>

    <main>
        <?php
        if (isset($_SESSION['error'])) {
            echo '<p style="color: red;">' . $_SESSION['error'] . '</p>';
            unset($_SESSION['error']);
        }
        ?>

    </main>
</body>
</html>
