<?php
include('valida_sessao.php');
include('conexao.php');

// -----------------------------------------------
// EXCLUSÃO DO JOGO (DELETE)
// -----------------------------------------------
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);

    // 1. Busca o caminho da imagem para apagar o arquivo físico do servidor
    $stmt = $conn->prepare("SELECT imagem_capa FROM musicas WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    $stmt->execute();
    $arq = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($arq && !empty($arq['imagem_capa']) && file_exists($arq['imagem_capa'])) {
        unlink($arq['imagem_capa']);
    }

    // 2. Exclui o registro do banco de dados
    $stmt = $conn->prepare("DELETE FROM musicas WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    $sucesso = $stmt->execute();
    $stmt->close();

    // 3. Redireciona de volta para a listagem com feedback na URL
    if ($sucesso) {
        header("Location: listagem_jogos.php?msg=excluido");
    } else {
        header("Location: listagem_jogos.php?msg=erro");
    }
    exit;
}

// -----------------------------------------------
// LEITURA DOS DADOS DO JOGO (READ)
// -----------------------------------------------
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: listagem_jogos.php");
    exit;
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("
    SELECT m.*, a.nome AS artista_nome
    FROM musicas m
    JOIN artistas a ON m.artista_id = a.id
    WHERE m.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$jogo = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$jogo) {
    header("Location: listagem_jogos.php");
    exit;
}

function getYoutubeVideoId(?string $url) {
    if (empty($url)) return "";
    $patterns = [
        '/youtube\.com\/watch\?v=([^\&\?\/]+)/',
        '/youtube\.com\/embed\/([^\&\?\/]+)/',
        '/youtube\.com\/v\/([^\&\?\/]+)/',
        '/youtu\.be\/([^\&\?\/]+)/'
    ];
    foreach ($patterns as $p) {
        if (preg_match($p, $url, $m)) return $m[1];
    }
    return "";
}

// Usa a coluna 'youtube_link' conforme cadastro_musica.php
$videoId = getYoutubeVideoId($jogo['youtube_link'] ?? '');
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🕹️ <?php echo htmlspecialchars($jogo['titulo']); ?></title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 100 100%27><text y=%27.9em%27 font-size=%2790%27>🕹️</text></svg>">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
    <div class="page-header-bar">
        <h2>🕹️ Catálogo de jogos</h2>
        <div class="header-actions">
            <a href="listagem_jogos.php" class="btn-back">⬅ Voltar ao Catálogo</a>
            
            <!-- Botão de Excluir usando a classe .btn-delete que já existe no seu styles.css -->
            <a href="jogo.php?delete_id=<?php echo $jogo['id']; ?>" 
               class="btn-delete"
               onclick="return confirm('Tem certeza que deseja excluir o jogo <?php echo addslashes(htmlspecialchars($jogo['titulo'])); ?> do catálogo?')">
               🗑️ Excluir Jogo
            </a>
        </div>
    </div>

    <section class="secao-jogo">
        <div>
            <h1 class="titulo-jogo"><?php echo htmlspecialchars($jogo['titulo']); ?></h1>
            <small class="desenvolvedor">Desenvolvido por <?php echo htmlspecialchars($jogo['artista_nome']); ?></small>
            
            <?php if (!empty($videoId)): ?>
                <iframe class="video-youtube" width="560" height="315"
                    src="https://www.youtube.com/embed/<?php echo htmlspecialchars($videoId); ?>"
                    frameborder="0"
                    allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen>
                </iframe>
            <?php endif; ?>
            
            <section class="teste">
                <div class="botao-preco">
                    <!-- Usa a coluna 'album' onde você está salvando o preço -->
                    <p class="preco">Preço: <?php echo htmlspecialchars($jogo['album'] ?: 'Grátis'); ?></p>
                </div>
                <div>
                    <button class="buy-button">Comprar</button>
                </div>
            </section>
        </div>
        
        <div class="jogo-descricao">
            <br><br><br>
            <!-- Usa a coluna 'letra' onde você está salvando a descrição -->
            <p class="descricao"><?php echo nl2br(htmlspecialchars($jogo['letra'] ?? 'Sem descrição disponível.')); ?></p>
        </div>
    </section>
</div>
</body>
</html>