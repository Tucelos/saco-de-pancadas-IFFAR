<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login - sistema</title>
    <link rel="stylesheet" href="css/styleIndex.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Play&display=swap" rel="stylesheet">
</head>
<body>
    <span>
        <h2>Monitoramento de treino</h2>
    </span>         
        <div class="container_login">
            <form  action="config/logIn.php" method="post">
                <label for="usuario">login</label>
                <input type="text" name="usuario" id="login">
                <label for="senha">senha</label>
                <input type="password" name="senha" id="senha">             
                <input id="submit"type="submit" value="entrar">
            </form>            
            <br>
            <a href="novoUsuario.php">novo usuario</a>
        </div>
</body>
</html>