<?php

include('protect.php');

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://unpkg.com/scrollreveal"></script>
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="src/telecall.ico" type="image/x-icon">

    <title>Modelagem</title>
</head>

<body>
    <nav id="sidebar">
        <div id="sidebar_content">
            <div id="user">
                <img src="src/avatar.jpg" id="avatar_user" alt="Avatar">
                <p id="user_infos">
                    <span class="item-description">
                        Professor
                    </span>
                    <span class="item-description">
                        <?php
                        print "" . $_SESSION["login"];
                        ?>
                    </span>
                </p>
            </div>
            <ul id="side_items">
                <li class="side_item">
                    <a href="#" id="linkMer">
                        </i><i class="fa-solid fa-network-wired"></i>
                        <span class="item-description">
                            MER
                        </span>
                    </a>
                </li>

                <li class="side_item">
                    <a href="#" id="linkDer">
                        <i class="fa-solid fa-kip-sign"></i>
                        <span class="item-description">
                            DER
                        </span>
                    </a>
                </li>

                <li class="side_item">
                    <a href="#" id="linkMl">
                        <i class="fa-solid fa-database"></i>
                        <span class="item-description">
                            Modelo Lógico
                        </span>
                    </a>
                </li>

            </ul>

            <button id="open_btn">
                <i id="open_btn_icon" class="fa-solid fa-chevron-right"></i>
            </button>
        </div>

        <div id="logout">
            <button id="logout_btn">
                <a href="../projeto/usuarios/logout.php"><i class="fa-solid fa-right-from-bracket"></i></a>
                <span class="item-description">
                    <?php
                    print "<a href='/projeto/usuarios/logout.php'>Logout</a>";
                    ?>
                </span>
            </button>
        </div>

    </nav>
    <main>
        
        <div class="mer" id="mer" style="display: none;">
            <h1>Modelo de Entidade Relacionamento</h1>
            <br>
            <div>
                <h3>MER (Modelo Entidade-Relacionamento)</h3> <p>É uma ferramenta conceitual usada para representar os dados em um sistema e suas inter-relações. No MER, os dados são organizados como entidades (objetos que existem independentemente), atributos (propriedades ou características das entidades) e relacionamentos (associações entre as entidades)</p>
            </div>
            <br>
            <div>
                <img src="../mer/src/mer.jpg" alt="MER">
            </div>
        </div>

        <div class="der" id="der" style="display: none;">
            <h1>Diagrama de Entidade Relacionamento</h1>
            <br>
            <div>
                <h3>DER (Diagrama Entidade-Relacionamento)</h3> <p>É uma representação gráfica do MER. Ele usa símbolos para representar entidades, atributos e relacionamentos. O DER é útil para visualizar a estrutura de dados de um sistema de banco de dados.</p>
            </div>
            <br>
            <div>
                <img src="../mer/src/der.jpg" alt="DER">
            </div>
        </div>

        <div class="ml" id="ml" style="display: none;">
            <h1>Modelo Lógico</h1>
            <br>
            <div>
                <h3>Modelo Lógico</h3><p> É a representação de um banco de dados em um nível lógico, que é mais próximo do modo como o usuário percebe os dados do que o modelo físico. No modelo lógico, os dados são organizados em tabelas, e as relações entre as tabelas são definidas por chaves primárias e estrangeiras. O modelo lógico é independente de qualquer sistema de gerenciamento de banco de dados específico.</p>
            </div>
            <br>
            <div>
                <img src="../mer/src/logico.jpg" alt="modelo lógico">
            </div>
        </div>

    </main>

    <script src="javascript/script.js"></script>
   
</body>

</html>