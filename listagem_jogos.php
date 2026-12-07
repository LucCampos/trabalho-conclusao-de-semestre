<?php
include('valida_sessao.php');
include('conexao.php');

$mensagem = null;
$tipo_msg = null;

function getYoutubeVideoId(string $url) {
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

$where  = "1=1";
$params = [];
$types  = "";

if (!empty($_GET['artista'])) {
    $where   .= " AND a.id = ?";
    $params[] = intval($_GET['artista']);
    $types   .= "i";
}

if (!empty($_GET['genero'])) {
    $where   .= " AND j.genero LIKE ?";
    $params[] = "%" . $_GET['genero'] . "%";
    $types   .= "s";
}

if (!empty($_GET['busca'])) {
    $where   .= " AND (j.titulo LIKE ? OR j.album LIKE ? OR a.nome LIKE ?)";
    $busca    = "%" . $_GET['busca'] . "%";
    $params[] = $busca;
    $params[] = $busca;
    $params[] = $busca;
    $types   .= "sss";
}

$artistas = $conn->query("SELECT id, nome FROM artistas ORDER BY nome");
$generos  = $conn->query("SELECT DISTINCT genero FROM jogos WHERE genero != '' ORDER BY genero");

if (isset($_GET['delete_id'])) {
    $id   = intval($_GET['delete_id']);
    $stmt = $conn->prepare("SELECT imagem_capa FROM jogos WHERE id = ?");
    $stmt->bind_param("i", $id); $stmt->execute();
    $arq  = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($arq && !empty($arq['imagem_capa']) && file_exists($arq['imagem_capa'])) {
        unlink($arq['imagem_capa']);
    }

    $stmt = $conn->prepare("DELETE FROM jogos WHERE id = ?");
    $stmt->bind_param("i", $id);
    $tipo_msg = $stmt->execute() ? "success" : "error";
    $mensagem = $tipo_msg === "success" ? "Jogo excluído!" : "Erro: " . $stmt->error;
    $stmt->close();
}

$sql = "SELECT j.*, a.nome AS artista_nome
        FROM jogos j
        JOIN artistas a ON j.artista_id = a.id
        WHERE $where
        ORDER BY a.nome, j.titulo";

if (!empty($params)) {
    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $jogos = $stmt->get_result();
} else {
    $jogos = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>🕹️ Catálogo de Jogos</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">

    <div class="page-header-bar">
        <h2>🕹️ Catálogo de Jogos</h2>
        <div class="header-actions">
            <a href="index.php" class="btn-back">⬅ Voltar ao Menu</a>
            <a href="cadastro_jogo.php" class="btn-primary">➕ Novo Jogo</a>
        </div>
    </div>

    <div>
        <form method="get" class="filter-form">
            <div class="filter-group">
                <div class="filter-item">
                    <label for="busca" style="color: white;">Busca geral</label>
                    <input style="color: black;" type="text" name="busca" id="busca"
                           value="<?php echo htmlspecialchars($_GET['busca'] ?? ''); ?>"
                           placeholder="Título, preço ou empresa…">
                </div>
                <div class="filter-item">
                    <label for="artista" style="color: white;">Empresa</label>
                    <select style="color: black;" name="artista" id="artista">
                        <option value="">Todas as empresas</option>
                        <?php while ($a = $artistas->fetch_assoc()): ?>
                            <option value="<?php echo $a['id']; ?>"
                                <?php echo (isset($_GET['artista']) && $_GET['artista'] == $a['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($a['nome']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="filter-item">
                    <label for="genero" style="color: white;">Gênero</label>
                    <select style="color: black;" name="genero" id="genero">
                        <option value="">Todos os gêneros</option>
                        <?php while ($g = $generos->fetch_assoc()): ?>
                            <option value="<?php echo htmlspecialchars($g['genero']); ?>"
                                <?php echo (isset($_GET['genero']) && $_GET['genero'] == $g['genero']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($g['genero']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn-primary">🔍 Filtrar</button>
                <?php if (!empty($_GET)): ?>
                    <a href="listagem_jogos.php" class="btn-back">✖ Limpar</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <?php if (isset($mensagem)): ?>
        <div class="message <?php echo $tipo_msg; ?>">
            <?php echo $tipo_msg === 'success' ? '✅' : '⚠️'; ?> <?php echo $mensagem; ?>
        </div>
    <?php endif; ?>

    <div class="grid-jogos">
        <?php if ($jogos->num_rows > 0): ?>
            <?php while ($row = $jogos->fetch_assoc()): ?>
                <?php if ($row['imagem_capa']): ?>
                    <a href="jogo.php?id=<?php echo $row['id']; ?>">
                        <img class="jogo-card" src="<?php echo htmlspecialchars($row['imagem_capa']); ?>" alt="Capa" loading="lazy">
                    </a>
                <?php else: ?>
                    <div class="no-image">Sem<br>capa</div>
                <?php endif; ?>
            <?php endwhile; ?>
        <?php else: ?>
            <?php echo !empty($_GET) ? '<p style="color: white;">Nenhum jogo encontrado com esses filtros.</p>' : '<p style="color: white;">Nenhum jogo cadastrado ainda.</p>'; ?>
        <?php endif; ?>
    </div>

</div>
</body>
</html>