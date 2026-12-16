<?php
include "../php/includes/conexao.php";
//session_start();
//if (!isset($_SESSION['login']) || !$_SESSION['login']) {
//    header("Location: login.php");
//
//    exit();
//}
try {
$conn = conectar();

    if(isset($_GET['pesquisa']) && !empty($_GET['pesquisa']) && is_string($_GET['pesquisa']) && trim($_GET['pesquisa']) !== '') {
        $termo = trim($_GET['pesquisa']);
        $sql_pesquisa = "SELECT 
                        L.idLivro, L.titulo, L.descricao, L.capa_url, L.descricao, L.numero,
                        GROUP_CONCAT(DISTINCT A.nome_autor SEPARATOR ', ') AS nome_autor, 
                        GROUP_CONCAT(DISTINCT G.nome_genero SEPARATOR ', ') AS nome_genero
                    FROM livros L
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

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
<link rel="stylesheet" href="../css/style_new.css">

    <title>EEMLMB - Resultado Pesquisa</title>
</head>
<body>

<?php
include "../php/includes/header.php";
?>

<?php if (isset($pesquisa)): ?>
    <section id="resultados-pesquisa">
        <h3 class="section-subtitle">Resultados da pesquisa</h3>
        <?php if (empty($pesquisa)): ?>
            <p>Nenhum resultado encontrado para a pesquisa.</p>
        <?php else: ?>
            <div class="container-fluid">
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxl-5 g-3">
                    <?php foreach ($pesquisa as $livro): ?>
                        <div class="col">
                            <div class="card h-100">
                                <div class="card-title text-center fs-5 border-bottom border-2">
                                    <?= $livro['titulo'] ?>
                                </div>
                                <img src="<?php echo "../" . $livro['capa_url'] ?>" alt="<?= $livro['titulo'] ?>" class="img-fluid m-auto py-0">
                                <div class="card-body">
                                    <p class="card-text novidades_p"><strong>Descrição: </strong>
                                        <?php echo $livro['descricao'] ?>
                                    </p>
                                    <p class="novidades_p"><strong>Autor: </strong>
                                    <?php echo $livro['nome_autor'] ?>
                                    </p>
                                    <p class="novidades_p"><strong>Gênero: </strong>Romance</p>
                                    <p class="novidades_p"><strong>Número: </strong><?php echo $livro['numero'] ?></p>
                                </div>
                                <div class="card-footer footer-card">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item footer-card">
                                            <a href="<?= "usuarios/visualizarLivro.php?idLivro=" . $livro['idLivro'] ?>"
                                               class="btn w-100 m-auto fs-4 p-1"><p>Leia mais...</p></a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </section>
<?php endif; ?>

<?php include "../php/includes/footer.php";?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>

</body>
</html>
