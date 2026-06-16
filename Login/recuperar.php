<?php
session_start();
ob_start();
include_once 'conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="imagens/telecall.ico" type="image/x-icon">
    <link rel="stylesheet" href=".css">
    <title>Recuperar Senha</title>
</head>

<body>
    <h1>Recuperar Senha</h1>
    <div class="line" style="width: 170px; border: 1px solid gray; margin-top: -15px;"></div>
    <br><br>

    <?php
    $dados = filter_input_array(INPUT_POST, FILTER_DEFAULT);

    if (!empty($dados['Recuperar'])) {
        var_dump($dados);

        $query_email = "SELECT id, nome, email FROM usuario WHERE email = ? LIMIT 1";

        $result_email = $mysqli->prepare($query_email);
        $result_email->bind_Param('s', $dados['email']);
        $result_email->execute();

        if (($result_email) AND ($result_email->num_rows() != 0)) {
            echo "e-mail Enviado.";
        } else {
            $_SESSION['msg'] = "<p style='color: #ff0000'> Erro: E-mail inexistente!</p>";
        }
    }

    if (isset($SESSION['msg'])) {
        echo $_SESSION['msg'];
        unset($_SESSION['msg']);
    }
    ?>

    <form action="" method="POST" onsubmit="">

        <span id="msg-error"></span>

        <div class="recuperar">
            <label id="recuperar_email" for='email'>E-mail</label>
            <input type="text" name="email" id="email" placeholder="Digite o e-mail cadastrado" value="<?php 
            if (isset($dados['email'])){ echo $dados['email'];} ?>">
        </div>
        <br>
        <div class="btn">
            <input type="submit" value="Recuperar" name="Recuperar">
        </div>

    </form>

</body>

</html>