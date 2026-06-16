<?php

if(!isset($_SESSION)) {
    session_start();
}

if (!isset($_SESSION['login'])){
    die("Você não pode acessar esta página, porque não está logado. Por favor efetue o Login. <p> <a href=\"/projeto/Login/loginView.php\">Login</a></p>");
}

?>