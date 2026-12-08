<?php
include "../php/includes/conexao.php";
session_start();
if (!isset($_SESSION['login']) || !$_SESSION['login']) {
    header("Location: login.php");

    exit();
}
try {
$conn = conectar();

    if(isset($_GET['pesquisa']) && !empty($_GET['pesquisa']) && is_string($_GET['pesquisa']) && trim($_GET['pesquisa']) !== '') {
        $termo = trim($_GET['pesquisa']);
        $sql_pesquisa = "SELECT 
                        L.idLivro, L.titulo, L.descricao, L.capa_url,
                        GROUP_CONCAT(DISTINCT A.nome_autor SEPARATOR ', ') AS nome_autor, 
                        GROUP_CONCAT(DISTINCT G.nome_genero SEPARATOR ', ') AS nome_genero
                    FROM Livros L
                    LEFT JOIN Autor_has_Livros AL ON L.idLivro = AL.idLivro
                    LEFT JOIN Autor A ON AL.idAutor = A.idAutor
                    LEFT JOIN Genero_has_Livros GL ON L.idLivro = GL.idLivro
                    LEFT JOIN Genero G ON GL.idGenero = G.idGenero
                    LEFT JOIN Editora E ON L.idEditora = E.idEditora
                    WHERE L.status = 1 AND (L.titulo LIKE ? OR EXISTS (SELECT 1 FROM Autor_has_Livros AL2 JOIN Autor A2 ON AL2.idAutor = A2.idAutor WHERE AL2.idLivro = L.idLivro AND A2.nome_autor LIKE ?) OR E.nome_editora LIKE ? OR G.nome_genero LIKE ?)
                    GROUP BY L.idLivro, L.titulo, L.descricao, L.capa_url";
        $stmt = $conn->prepare($sql_pesquisa);
        $termo_like = "%$termo%";
        $stmt->bind_param("ssss", $termo_like, $termo_like, $termo_like, $termo_like);
        $stmt->execute();
        $result = $stmt->get_result();
        $pesquisa = [];
        while ($linha_pesquisa = $result->fetch_assoc()) {
            $pesquisa [] = $linha_pesquisa;
        }
    }
    $conn->close();
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
?>
<!doctype html>
<?php include "../php/includes/head_main.php";?>
    <title>EEMLMB - Resultado Pesquisa</title>
</head>
<body>

<?php include "../php/includes/header.php";?>

<h3 class="mt-3">Resultados da pesquisa</h3>

<?php if (isset($pesquisa)): ?>
    <section id="resultados-pesquisa">
        <h3 class="section-subtitle">Resultados da pesquisa</h3>
        <?php if (empty($pesquisa)): ?>
            <p>Nenhum resultado encontrado para a pesquisa.</p>
        <?php else: ?>
            <div class="books-grid">
                <?php foreach ($pesquisa as $livro): ?>
                    <div class="book-card">
                        <div class="book-card-title"><?= htmlspecialchars($livro['titulo']) ?></div>
                        <img src="<?= $livro['capa_url'] ?>" alt="<?= htmlspecialchars($livro['titulo']) ?>" class="book-card-cover">
                        <div class="book-card-details">
                            <p><strong>Autor:</strong> <?= htmlspecialchars($livro['nome_autor']) ?></p>
                            <p><strong>Gênero:</strong> <?= htmlspecialchars($livro['nome_genero']) ?></p>
                            <p class="desc">Descrição: <?= htmlspecialchars($livro['descricao']) ?></p>
                            <a href=<?= "../usuarios/visualizarLivro.php?idLivro=" . $livro['idLivro'] ?> class="read-more">Leia mais...</a>
                        </div>
                        <a href=<?= "../usuarios/visualizarLivro.php?idLivro=" . $livro['idLivro'] ?> class="btn-cyan">Quero pegar</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>
</body>
</html>
