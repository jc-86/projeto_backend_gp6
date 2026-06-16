
<?php

include('conexao.php');

if (isset($_POST['login']) || isset($_POST['senha'])) {


    $login = $mysqli->real_escape_string($_POST['login']);
    $senha = $mysqli->real_escape_string($_POST['senha']);

    $sql_code = "SELECT * FROM usuario WHERE login = '$login' AND senha = '$senha' ";
    $sql_query = $mysqli->query($sql_code) or die("Falha na Execução do Código SQL." . $mysqli->error);

    $quantidade = $sql_query->num_rows;

    if ($quantidade == 1) {

        header("Location: /projeto/usuarios/2fa/2faView.php");
    } else {

        header("Location: erro.php");
    }
}
?>