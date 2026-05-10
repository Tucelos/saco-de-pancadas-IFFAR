<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Novo Cadastro - Sistema de Monitoramento</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <script src="/js/validaNovo.js"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .form-container {
            padding-top: 3rem;
            padding-bottom: 3rem;
        }
        .form-card {
            max-width: 800px;
            margin: auto;
        }
    </style>
</head>
<body>
    <div class="container form-container">
        <div class="card shadow-sm form-card">
            <div class="card-body p-5">
                <h2 class="card-title text-center mb-4">Cadastrar Novo Atleta</h2>

                <form action="config/cadastrarUsuario.php" method="post">
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="nome" class="form-label">Nome</label>
                            <input type="text" class="form-control" name="nome" id="nome" required>
                        </div>
                        <div class="col-md-6">
                            <label for="sobrenome" class="form-label">Sobrenome</label>
                            <input type="text" class="form-control" name="sobrenome" id="sobrenome" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="idade" class="form-label">Idade</label>
                            <input type="number" class="form-control" name="idade" id="idade" min="1" max="99" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Gênero</label>
                            <div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="genero" id="masculino" value="masculino" required>
                                    <label class="form-check-label" for="masculino">Masculino</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="genero" id="feminino" value="feminino" required>
                                    <label class="form-check-label" for="feminino">Feminino</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="genero" id="outro" value="outro" required>
                                    <label class="form-check-label" for="outro">Outro</label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="faixa" class="form-label">Faixa</label>
                            <select class="form-select" name="lista" id="faixa" title="informe a faixa!" required>
                                <option value="" selected disabled>Selecione a faixa...</option>
                                <option value="branca">Branca - 10° Gub</option>
                                <option value="cinza">Cinza - 9° Gub</option>
                                <option value="amarela">Amarela - 8° Gub</option>
                                <option value="laranja">Laranja - 7° Gub</option>
                                <option value="verde">Verde Clara - 6° Gub</option>
                                <option value="verde escuro">Verde Escura - 5° Gub</option>
                                <option value="azul">Azul Clara - 4° gub</option>
                                <option value="azul escuro">Azul Escura - 3° Gub</option>
                                <option value="vermelha">Vermelha Clara - 2° Gub</option>
                                <option value="vermelha escuro">Vermelha Escura - 1° Gub</option>
                                <option value="Preta">Preta - 1° a 9° Dan</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="peso" class="form-label">Peso (kg)</label>
                            <input type="number" class="form-control" name="peso" id="peso" required title="peso em quilos">
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="login" class="form-label">Login</label>
                            <input type="text" class="form-control" name="login" id="login" required>
                        </div>
                        <div class="col-md-6">
                            <label for="senha" class="form-label">Senha</label>
                            <input type="password" class="form-control" name="senha" pattern=".{8,}" title="A senha deve conter no mínimo 8 caracteres!" required>
                            <div class="form-text">A senha deve conter no mínimo 8 caracteres.</div>
                        </div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-secondary">Voltar</a>
                        <input class="btn btn-primary" id="salvar" type="submit" value="Salvar Cadastro">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>