<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minha Estante</title>
    <link rel="icon" href="../imgs/Ellipse%203.png" type="image/x-icon">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php
session_start();
if (!isset($_SESSION['login']) || !$_SESSION['login']) {
    header("Location: ../processos/login.php");
    exit();
}

$idUsuario = null;
$idFuncionario = null;

if (isset($_SESSION['aluno']) && $_SESSION['aluno']) {
        $idUsuario = $_SESSION['idUsuario'];
    } elseif (isset($_SESSION['funcionario']) && $_SESSION['funcionario']) {
        $idFuncionario = $_SESSION['idFuncionario'];
    } else{
        header("Location: ../processos/login.php");
        exit();
    }

include("../php/includes/conexao.php");
try {
    $conn = conectar();
    $sql = "SELECT  
            H.tipo_interacao, MAX(H.createdAt) AS data_interacao, L.idLivro, L.titulo, L.descricao, L.capa_url,
            GROUP_CONCAT(DISTINCT A.nome_autor SEPARATOR ', ') AS nome_autor, 
            GROUP_CONCAT(DISTINCT G.nome_genero SEPARATOR ', ') AS nome_genero
            FROM Historico_Usuario_Livros H
            INNER JOIN Livros L ON H.idLivro = L.idLivro
            LEFT JOIN Autor_has_Livros AL ON L.idLivro = AL.idLivro
            LEFT JOIN Autor A ON AL.idAutor = A.idAutor
            LEFT JOIN Genero_has_Livros GL ON L.idLivro = GL.idLivro
            LEFT JOIN Genero G ON GL.idGenero = G.idGenero
            WHERE (H.idUsuario = ? OR H.idCadastroFuncionarios = ?) AND H.tipo_interacao IN ('Favoritado', 'Avaliado', 'Reservado')
            GROUP BY H.tipo_interacao, L.idLivro, L.titulo, L.descricao, L.capa_url
            ORDER BY data_interacao DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $idUsuario, $idFuncionario);
    $stmt->execute();
    $result = $stmt->get_result();
    $historico_por_tipo = [];
    while ($linha = $result->fetch_assoc()) {
    $tipo = $linha['tipo_interacao'];
    $historico_por_tipo[$tipo][] = $linha;
    }
    $stmt->close();
    $conn->close();
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}
?>
<header>
    <div class="header-left">
        <img src="../imgs/Ellipse%203.png" alt="Logo EEMLMB" class="logo">
        <h1>EEMLMB</h1>
    </div>
    <nav>
        <a href="../index_01.php">INÍCIO</a>
        <a href="minha_estante.php">MINHA ESTANTE</a>
        <a href="historico.php">HISTÓRICO</a>
        <a href="https://www.mg.gov.br/instituicao_unidade/escola-estadual-maria-luiza-miranda-bastos" target="_blank" rel="noopener noreferrer">SOBRE</a>
    </nav>
    <div class="header-right">
        <div class="user-icon">
            <a href="../php/processos/logout.php" title="Sair" aria-label="Sair" onclick="return confirm('Deseja realmente sair?')">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                    <polyline points="16 17 21 12 16 7"></polyline>
                    <line x1="21" y1="12" x2="9" y2="12"></line>
                </svg>
            </a>
        </div>
        <a href="https://www.instagram.com/eemarialuizaoficial/" target="_blank" rel="noopener noreferrer">
            <img src="../imgs/instagram%20(1).png" alt="Instagram da Escola" class="header-insta">
        </a>
    </div>
</header>

<main>
<section id="minha-estante">
    <h2 class="page-title">Minha Estante</h2>

    <?php include("../php/includes/pesquisar.php"); ?>

    <?php if (empty($historico_por_tipo)): ?>
        <p>Você ainda não possui interações registradas.</p>
    <?php else: ?>
        <?php 
            $titulos_secao = [
                'Favoritado' => 'Livros Favoritados',
                'Avaliado' => 'Livros Avaliados',
                'Reservado' => 'Livros Reservados'
            ];
        ?>

        <?php foreach ($historico_por_tipo as $tipo => $livros): ?>
            <div class="historico-secao">
                <h3 class="section-subtitle"><?= $titulos_secao[$tipo] ?? htmlspecialchars($tipo) ?></h3>
                <div class="books-grid">
                    <?php foreach ($livros as $livro): ?>
                        <?php $data = date('Y-m-d', strtotime($livro['data_interacao'])); ?>
                        <div class="book-card" data-data="<?= $data ?>">
                            <div class="book-card-title"><?= htmlspecialchars($livro['titulo']) ?></div>
                            <img src="<?= $livro['capa_url'] ?>" alt="<?= htmlspecialchars($livro['titulo']) ?>" class="book-card-cover">
                            <div class="book-card-details">
                                <p><strong>Autor:</strong> <?= htmlspecialchars($livro['nome_autor']) ?></p>
                                <p><strong>Gênero:</strong> <?= htmlspecialchars($livro['nome_genero']) ?></p>
                                <p class="desc">Descrição: <?= htmlspecialchars($livro['descricao']) ?></p>
                                <p><small>Data: <?= date('d/m/Y', strtotime($livro['data_interacao'])) ?></small></p>
                                <a href=<?= "visualizarLivro.php?idLivro=" . $livro['idLivro'] ?> class="read-more">Leia mais...</a>
                            </div>
                            <a href=<?= "visualizarLivro.php?idLivro=" . $livro['idLivro'] ?> class="btn-cyan">Quero pegar</a>
                        </div>
                        <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    </section>
</main>

<footer>
    <div class="footer-content-wrapper">
        <h4>Escola Estadual Maria Luiza Miranda Bastos</h4>
        <div class="footer-links">
            <a href="../index_01.php">INÍCIO</a>
            <a href="https://www.mg.gov.br/instituicao_unidade/escola-estadual-maria-luiza-miranda-bastos" target="_blank" rel="noopener noreferrer">SOBRE A ESCOLA</a>
        </div>
        <div class="footer-info">
            Rua São José do Jacuri, 60 - Planalto - Belo Horizonte - MG | CEP 31720-370 | (31) 3443 7477<br>
            ©2026 E.E. MLMB. Todos os direitos reservados.
        </div>
    </div>

    <div class="footer-social">
        <a href="https://www.instagram.com/eemarialuizaoficial/" target="_blank" rel="noopener noreferrer" title="Instagram da Escola">
            <img src="../imgs/instagram%20(1).png" alt="Instagram">
        </a>
        <a href="https://www.facebook.com/pages/Escola-Estadual-Maria-Luiza-Miranda-Bastos/196619360362700" target="_blank" rel="noopener noreferrer" title="Facebook da Escola">
            <img src="../imgs/facebook.png" alt="Facebook">
        </a>
        <a href="https://api.whatsapp.com/send?phone=553134437477" target="_blank" rel="noopener noreferrer" title="WhatsApp da Escola">
            <img src="../imgs/whastapp.png" alt="WhatsApp">
        </a>
    </div>
</footer>

</body>
</html>