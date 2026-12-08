<?php
/*
 * =============================================
 * ARQUIVO: conexao.php
 * FUNÇÃO: Conectar ao MySQL e criar o banco/tabelas
 *         automaticamente caso não existam.
 * =============================================
 */

$servername = "localhost";
$username   = "root";
$password   = "Senai@118";
$dbname     = "sistema_jogos";

// 1. Conecta apenas ao servidor MySQL (sem selecionar banco ainda)
$conn = new mysqli($servername, $username, $password);

if ($conn->connect_error) {
    die("Falha na conexão com o servidor MySQL: " . $conn->connect_error);
}

// 2. Cria o banco de dados se não existir e o seleciona
$sql_db = "CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!$conn->query($sql_db)) {
    die("Erro ao criar o banco de dados: " . $conn->error);
}
$conn->select_db($dbname);
$conn->set_charset("utf8mb4");

// 3. Cria a tabela 'usuarios' (para login.php e cadastrar.php)
$sql_usuarios = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(100) NOT NULL UNIQUE,
    senha VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($sql_usuarios);

// 4. Cria a tabela 'artistas' (Empresas/Desenvolvedoras)
$sql_artistas = "CREATE TABLE IF NOT EXISTS artistas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    genero VARCHAR(100),
    pais VARCHAR(100),
    imagem VARCHAR(255)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($sql_artistas);

// 5. Cria a tabela 'jogos' (antiga 'musicas')
$sql_jogos = "CREATE TABLE IF NOT EXISTS jogos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    artista_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    album VARCHAR(100),
    genero VARCHAR(100),
    letra TEXT,
    youtube_link VARCHAR(255),
    imagem_capa VARCHAR(255),
    FOREIGN KEY (artista_id) REFERENCES artistas(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
$conn->query($sql_jogos);

// 6. Cria um usuário padrão (admin / 123) caso a tabela esteja vazia
$res_user = $conn->query("SELECT COUNT(*) AS total FROM usuarios");
if ($res_user && $res_user->fetch_assoc()['total'] == 0) {
    $usuario_padrao = 'admin';
    $senha_hash     = password_hash('123', PASSWORD_BCRYPT);
    
    $stmt = $conn->prepare("INSERT INTO usuarios (usuario, senha) VALUES (?, ?)");
    $stmt->bind_param("ss", $usuario_padrao, $senha_hash);
    $stmt->execute();
    $stmt->close();
}

// 7. Garante que a pasta de imagens exista
if (!file_exists("img")) {
    mkdir("img", 0777, true);
}