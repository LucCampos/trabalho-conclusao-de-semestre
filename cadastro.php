<?php
include('conexao.php');

// Verifica se o formulário foi enviado
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recebe os valores enviados pelo formulário (Alterações)
    $senha = $_POST['senha'];
    $nome = $_POST['usuario'];

    $senhacriptografada = password_hash($senha, PASSWORD_BCRYPT);

    // MySql de atualização
    $sql = "INSERT INTO usuarios (usuario, senha) VALUES ('$nome', '$senhacriptografada')";

    // Mensagem (Feedback para o usuário)
    if($conn->query($sql) === TRUE) {
        header("Location: login-dois.php");
    } else {
        echo "Erro ao cadastrar: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro — Level up!</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27><text y=%27.9em%27 font-size=%2790%27>🎵</text></svg>">
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            background-image: url("img/papel-de-parede-de-perspectiva-de-linha-de-sintetizador-retro-da-moda-com-efeito-de-fumaca_1017-43048.jpg");
        }
    </style>
</head>

<body class="login-page">

    <div class="login-card-novo">

        <div class="login-header">
            <div>
            <h1>Level up!</h1>    
            
            <p>Bem vindo ao Level Up!<br>CADASTRO</p></div>
            
        </div>

        <form method="post" action="">
            <div class="form-group">
                <label for="usuario">Usuário</label>
                <!--
                    htmlspecialchars() converte < > & em entidades HTML
                    evitando XSS (Cross-Site Scripting). Use sempre ao exibir
                    dados vindos do usuário.
                -->
                <input type="text"
                    id="usuario"
                    name="usuario"
                    value="<?php echo htmlspecialchars($_POST['usuario'] ?? ''); ?>"
                    required
                    autocomplete="username"
                    placeholder="Seu usuário"
                    style="color: black;">
            </div>

            <div class="form-group">
                <label for="senha">Senha</label>
                <input type="password" style="color: #7d35c6;"
                    id="senha"
                    name="senha"
                    required
                    autocomplete="current-password"
                    placeholder="Sua senha"
                    style="color: black;">
            </div>

            <button type="submit" class="btn-primary">Cadastrar</button>
        </form>

        <a class="link-cadastro" href="login-dois.php">Voltar ao login</a>

    </div>



         <div class="login-title">
            <div class="logo-header">
                   <img src="img/Design sem nome (3).png" alt="Logo" class="img-cadastro">

            </div>

        </div>



</body>

</html>