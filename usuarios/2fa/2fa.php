<?php

$host = 'localhost';
$usuario = 'root';
$senha = '';
$bd = 'login';

$mysqli = new mysqli ($host, $usuario, $senha, $bd);

if($mysqli->connect_error){
    die("Falha na conexão com o Banco de Dados.".$mysqli->connect_error);
}

$resposta = $_POST['resposta'];
$pergunta = $_POST['pergunta'];

$campo = null;
switch ($pergunta) {
    case "1 - Qual o nome da sua mãe?":
        $campo = "mae";
        break;
    case "2 - Qual o seu CEP?":
        $campo = "cep";
        break;
    case "3 - Qual a sua data de nascimento?":
        $campo = "nasc";
        break;
}

$tipos = [1, 2];
foreach ($tipos as $tipo) {
    $consulta = $mysqli->prepare("SELECT * FROM usuario WHERE $campo = ? and tipo = ?");
    $consulta->bind_param('si', $resposta, $tipo);
    $consulta->execute();
    $result = $consulta->get_result();

    if ($result->num_rows == 1) {
        $login = $result->fetch_assoc();

        if(!isset($_SESSION)){
            session_start();
        }

        $_SESSION["login"] = $login["login"];

        $dashboard = $tipo == 1 ? 'usuario_comum.php' : 'dashboard_master.php';
        header("Location: /projeto/usuarios/$dashboard");
        exit();
    }
}

header("Location: /projeto/Login/erro.php");

$mysqli->close();
?>




