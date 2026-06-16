<?php 

$host = 'localhost';
$usuario = 'root';
$senha = '';
$bd = 'login';

$mysqli = new mysqli ($host, $usuario, $senha, $bd);

if($mysqli->error){
    die("Falha na conexão com o Banco de Dados.".$mysqli->error);

}