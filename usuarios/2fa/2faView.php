<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style.css">
    <link rel="shortcut icon" href="imagens/telecall.ico" type="image/x-icon">
    <title>2FAutenticação</title>

</head>

<body>

    <div class="container">
        <div class="pergunta" id="pergunta"></div>

        <form action="2fa.php" method="post" onsubmit="return validacao();">
            <input type="hidden" id="perguntaCampo" name="pergunta">

            <span id="msg-error"></span>

            <input type="text" id="resposta" name="resposta" placeholder="Digite sua resposta aqui">
            <input type="submit" value="Enviar">
        </form>
    </div>

    <script src="js/script.js"></script>
</body>

</html>