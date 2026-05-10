<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo cadastro</title>
    <script src="/js/validaNovo.js"></script>
    <link rel="stylesheet" href="css/novoUsuario.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Play&display=swap" rel="stylesheet">
</head>
<body>
    <span class="cabecalho">
        <h2>cadastrar novo atleta</h2>
    </span>
    <div class="container_dados">
    
        <form action="config/cadastrarUsuario.php" method="post">
            <table>
                <tr>
                    <td><label for="nome">Nome</label></td>
                    <td><input type="text" name="nome" id="nome" required ></td>
                </tr>
                <tr>
                    <td><label for="sobrenome">Sobrenome</label></td>
                    <td><input type="text" name="sobrenome" id="sobrenome" required></td>
                </tr>
                <tr>
                    <td><label for="idade">Idade</label></td>
                    <td><input type="number" name="idade" id="idade" min="1" max="99" required></td>
                </tr>
                <tr>
                    <td><label for="genero">Gênero</label></td>
                    <td>
                        <input class="inputRadio" type="radio" name="genero" value="masculino" id="masculino" required>masculino
                        <input class="inputRadio" type="radio" name="genero" value="feminino" id="feminino" required>feminino
                        <input class="inputRadio" type="radio" name="genero" value="outro" id="outro" required>outro
                    </td>
                </tr>
                <tr>
                    <td>Faixa</td>
                    <td><select name="lista" id="faixa" title="informe a faixa!" required>
                        <option value="vazio"></option>
                        <option value="branca">branca - 10° Gub</option>
                        <option id="opCinza" value="cinza">cinza - 10° Gub</opption>
                        <option id="opAmarelo" value="amarela">amarelo - 10° Gub</option>
                        <option id="oplaranja" value="laranja">laranja - 10° Gub</option>
                        <option id="opVerde" value="verde">verde claro - 10° Gub</option>
                        <option id="opVerdeEscuro" value="verde escuro">verde escuro - 10° Gub</option>
                        <option id="opAzul" value="azul">azul claro - 10° gub</option>
                        <option id="opAzulEscuro" value="azul escuro">azul escuro - 10° Gub</option>
                        <option id="opVermelho" value="vermelha">vermelho claro - 10° Gub</option>
                        <option id="opVermelhoEscuro" value="vermelha escuro">vermelho escuro - 10° Gub</option>
                        <option id="opPreto" value="Preta">Preto - 1° a 9° Dan</option>
                    </select></td>
                </tr>
                <tr>
                    <td><label for="peso">Peso</label></td>
                    <td><input type="number" name="peso" id="peso" required title="peso em kilos"></td>
                </tr>
                <tr>
                    <td><label for="login">Login</label></td>
                    <td><input type="text" name="login" id="login" required></td>
                </tr>
                <tr>
                    <td><label for="senha">senha</label></td>
                    <td><input type="password" name="senha" pattern=".{8,}" title="a senha deve conter no mínimo 8 caracteres!"></td>
                </tr>
                <tr>
                    <td><input id="salvar" type="submit" value="salvar"></td>
                </tr>
            </table>
            
        </form>               
    </div>
    
         
   
</body>
</html>