<?php
if(session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../menu_telecall/menu.css">
    <title>menu</title>

</head>

<body>
    <header>
        <nav class="nav-bar">

            <div class="logo">
                <img src="../menu_telecall/imagens/logo-rodape.png" alt="Logo" id="logo">

            </div>

            <div class="nav-list">
                <ul>
                    <li class="nav-item"><a href="/projeto/index.php" class="nav-link">Home</a></li>
                    <li class="nav-item"><a href="/projeto/2FA/2FA.php" class="nav-link">2FA</a></li>
                    <li class="nav-item"><a href="/projeto/Número Máscara/Mascara.php" class="nav-link">Número Máscara</a></li>
                    <li class="nav-item"><a href="/projeto/Google Verified Calls/googleVerifiedCalls.php" class="nav-link">Google Verified Calls</a></li>
                    <li class="nav-item"><a href="/projeto/SMS Programável/sms.php" class="nav-link">SMS Programável</a></li>
                    
                    <div class="hidden1" id="hidden">

                        <li class="nav-list" id="username">
                            <?php
                            echo "Olá, " . $_SESSION["login"];
                            ?>
                        </li>

                        <li class="nav-list" id="logout-button">
                            <button onclick="logout()">Logout</button>
                        </li>
                    </div>

                </ul>
            </div>


            <div class="login-button">
                <button><a href="/projeto/Login/loginView.php">Área do Cliente</a></button>
            </div>


            <div class="mobile-menu-icon">
                <button onclick="menuShow()"><img src="../menu_telecall/imagens/menu_white_36dp.svg" class="icon"></button>
            </div>
        </nav>


        <div class="mobile-menu">
            <ul>
                <li class="nav-item"><a href="/projeto/index.php" class="nav-link">Home</a></li>
                <li class="nav-item"><a href="/projeto/2FA/2FA.php" class="nav-link">2FA</a></li>
                <li class="nav-item"><a href="/projeto/Número Máscara/Mascara.php" class="nav-link">Número Máscara</a></li>
                <li class="nav-item"><a href="/projeto/Google Verified Calls/googleVerifiedCalls.php" class="nav-link">Google Verified Calls</a></li>
                <li class="nav-item"><a href="/projeto/SMS Programável/sms.php" class="nav-link">SMS Programável</a></li>
            </ul>
            <div class="login-button">
                <button><a href="/projeto/Login/loginView.php">Área do Cliente</a></button>
            </div>
        </div>

    </header>

    <script src="../menu_telecall/menu.js"></script>

</body>

</html>