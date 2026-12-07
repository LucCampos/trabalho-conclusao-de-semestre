<?php
/*
 * =============================================
 * ARQUIVO: index.php
 * FUNÇÃO: Menu principal do sistema
 * =============================================
 *
 * Primeira página após o login.
 * valida_sessao.php garante que apenas usuários
 * logados chegam até aqui.
 */
include('valida_sessao.php');
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Principal — Catálogo de jogos</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27><text y=%27.9em%27 font-size=%2790%27>🎵</text></svg>">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <!-- Botão de sair alinhado à direita -->
    <div class="topbar">
        <div class="menu-grid-novo">
            <a><div>Sobre</div></a>
            <a><div>Jogos populares</div></a>
            <a><div>Nos contate</div></a>
            <a href="logout.php" style="color: white;"><div>Sair</div></a>  
        </div>
    </div>


    <!-- Cabeçalho de boas-vindas -->
    <div class="page-header">
        <h1>Catálogo de jogos</h1>
        <!--
            $_SESSION['usuario'] contém o nome salvo no login.
            htmlspecialchars() protege contra XSS na exibição.
        -->
        <p>Olá, <strong><?php echo htmlspecialchars($_SESSION['usuario']); ?></strong>! Bem vindo a um reino de ideias, onde planeja começar?</p>

    </div>

    <div class="exemplo-1">
            <img src="img/ultrakill.jpg" width="1550">
            <p style="color: white;">Nosso site traz para você as experiências mais incriveis diretamente a você! Garantindo que também possa passar seus jogos favoritos para que outras pessoas conheçam.</p>
    </div><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>

        <div class="exemplo-2">
            <p style="color: white;">Nosso site traz para você as experiências mais incriveis diretamente a você! Garantindo que também possa passar seus jogos favoritos para que outras pessoas conheçam.</p>
            <img src="img/ultrakill.jpg" width="1550">
    </div><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br><br>

    <!-- Grade de cards do menu -->
    <div class="menu-grid">

        <div class="menu-card">
            <a href="cadastro_artista.php">
                <div class="menu-card-icon">🕹️</div>
                <div class="menu-card-title">Gerenciar Empresas</div>
                <div class="menu-card-desc">Cadastre e edite as empresas</div>
            </a>
        </div>

        <div class="menu-card">
            <a href="cadastro_jogo.php">
                <div class="menu-card-icon">🎮</div>
                <div class="menu-card-title">Cadastrar Jogos</div>
                <div class="menu-card-desc">Adicione jogos ao sistema</div>
            </a>
        </div>

        <div class="menu-card">
            <a href="listagem_jogos.php">
                <div class="menu-card-icon">🔍</div>
                <div class="menu-card-title">Listagem de jogos</div>
                <div class="menu-card-desc">Visualize e filtre todos os jogos</div>
            </a>
        </div>

    </div>

</div>

<footer>
    $copy teste teste teste 2026
</footer>
</body>
</html>