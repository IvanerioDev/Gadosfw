<?php include('auth_check.php'); ?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdminFernandoWalter</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="../js/main.js"></script>
</head>
<body class="dashboard-container">
    <div class="sidebar">
        <div>
            <h2>Bem vindo</h2>
            <ul>
                <li><a href="dashboard.php?page=cadastro" class="<?php echo (!isset($_GET['page']) || $_GET['page'] == 'cadastro') ? 'active' : ''; ?>">Cadastrar Gado</a></li>
                <li><a href="dashboard.php?page=gerenciar" class="<?php echo (isset($_GET['page']) && $_GET['page'] == 'gerenciar') ? 'active' : ''; ?>">Gerenciar Gado</a></li>
            </ul>
        </div>
        <a href="../logout.php" class="btn">Sair</a>
    </div>
    <div class="main-content">
        <h1>FW Administrador!</h1>
        <?php
        $page = isset($_GET['page']) ? $_GET['page'] : 'cadastro';
        if ($page == 'cadastro') {
            include('cadastro_gado.php');
        } elseif ($page == 'gerenciar') {
            include('gerenciar_gado.php');
        }
        ?>
    </div>
</body>
</html>