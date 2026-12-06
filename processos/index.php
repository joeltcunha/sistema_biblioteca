<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EEMLMB - Início</title>
  <link rel="icon" href="../imgs/Ellipse%203.png" type="image/x-icon">
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<?php
session_start();
if (!isset($_SESSION['login']) || !$_SESSION['login']) {
    header("Location: login.php");
    exit();
}

include("../php/includes/conexao.php");
try {
    $conn = conectar();
    $sql = "SELECT 
		        L.idLivro, L.titulo, L.descricao, L.capa_url,
            GROUP_CONCAT(DISTINCT A.nome_autor SEPARATOR ', ') AS nome_autor, 
            GROUP_CONCAT(DISTINCT G.nome_genero SEPARATOR ', ') AS nome_genero
            FROM Livros L
            LEFT JOIN Autor_has_Livros AL ON L.idLivro = AL.idLivro
            LEFT JOIN Autor A ON AL.idAutor = A.idAutor
            LEFT JOIN Genero_has_Livros GL ON L.idLivro = GL.idLivro
            LEFT JOIN Genero G ON GL.idGenero = G.idGenero
            WHERE L.status = 1
            GROUP BY L.idLivro, L.titulo, L.descricao, L.capa_url, L.createdAt
            ORDER BY L.createdAt DESC LIMIT 10";
    $result = $conn->query($sql);
    $novidades = [];
    while ($linha = $result->fetch_assoc()) {
        $novidades [] = $linha;
    }

    $sql = "SELECT 
		        L.idLivro, L.titulo, L.descricao, L.capa_url,
            GROUP_CONCAT(DISTINCT A.nome_autor SEPARATOR ', ') AS nome_autor, 
            GROUP_CONCAT(DISTINCT G.nome_genero SEPARATOR ', ') AS nome_genero,
            COUNT(DISTINCT EL.idEmprestimoLivro) AS total_emprestimos
            FROM Livros L
            LEFT JOIN Autor_has_Livros AL ON L.idLivro = AL.idLivro
            LEFT JOIN Autor A ON AL.idAutor = A.idAutor
            LEFT JOIN Genero_has_Livros GL ON L.idLivro = GL.idLivro
            LEFT JOIN Genero G ON GL.idGenero = G.idGenero
            LEFT JOIN emprestimoLivro EL ON L.idLivro = EL.idLivro
            WHERE L.status = 1
            GROUP BY L.idLivro, L.titulo, L.descricao, L.capa_url
            ORDER BY total_emprestimos DESC, L.titulo ASC
            LIMIT 10";
    $result = $conn->query($sql);
    $top10 = [];
    while ($linha = $result->fetch_assoc()) {
        $top10 [] = $linha;
    }
    
    $sql = "SELECT 
                G_filtro.nome_genero AS categoria_atual,
                L.idLivro, L.titulo, L.descricao, L.capa_url,
                GROUP_CONCAT(DISTINCT A.nome_autor SEPARATOR ', ') AS nome_autor, 
                GROUP_CONCAT(DISTINCT G.nome_genero SEPARATOR ', ') AS nome_genero
            FROM Genero G_filtro
            INNER JOIN Genero_has_Livros GL_filtro ON G_filtro.idGenero = GL_filtro.idGenero
            INNER JOIN Livros L ON GL_filtro.idLivro = L.idLivro AND L.status = 1
            LEFT JOIN Autor_has_Livros AL ON L.idLivro = AL.idLivro
            LEFT JOIN Autor A ON AL.idAutor = A.idAutor
            LEFT JOIN Genero_has_Livros GL_todos ON L.idLivro = GL_todos.idLivro
            LEFT JOIN Genero G ON GL_todos.idGenero = G.idGenero
            GROUP BY G_filtro.nome_genero, L.idLivro, L.titulo, L.descricao, L.capa_url
            ORDER BY G_filtro.nome_genero ASC, L.titulo ASC";
    $result = $conn->query($sql);
    $livros_por_genero = [];
    while ($linha = $result->fetch_assoc()) {
      $categoria = $linha['categoria_atual'];
      $livros_por_genero[$categoria][] = $linha;
    }

    if(isset($_GET['pesquisa']) && !empty($_GET['pesquisa']) && is_string($_GET['pesquisa']) && trim($_GET['pesquisa']) !== '') {
        $termo = trim($_GET['pesquisa']);
        $sql = "SELECT 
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
        $stmt = $conn->prepare($sql);
        $termo_like = "%$termo%";
        $stmt->bind_param("ssss", $termo_like, $termo_like, $termo_like, $termo_like);
        $stmt->execute();
        $result = $stmt->get_result();
        $pesquisa = [];
        while ($linha = $result->fetch_assoc()) {
            $pesquisa [] = $linha;
        }
    }

    $conn->close();
} catch (Exception $e) {
    echo "Erro: " . $e->getMessage();
}

?>

<header>
  <div class="header-left">
    <img src="../imgs/Ellipse 3.png" alt="Logo EEMLMB" class="logo">
    <h1>EEMLMB</h1>
  </div>
  <nav>
    <a href="index.php">INÍCIO</a>
    <a href="https://www.mg.gov.br/instituicao_unidade/escola-estadual-maria-luiza-miranda-bastos" target="_blank" rel="noopener noreferrer">SOBRE</a>
    <a href="#novidades">NOVIDADES</a>
    <a href="#top10">TOP 10</a>
    <a href="#eventos">EVENTOS</a>
    <a href="#generos">GÊNEROS</a>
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
    <a href="https://www.instagram.com/eemarialuizaoficial/" target="_blank"><img src="../imgs/instagram (1).png" alt="Instagram" class="header-insta"></a>
  </div>
</header>

<main>
  <h2 class="page-title" style="margin-bottom: 15px;">Início</h2>

  <form action="index.php" method="GET" class="search-form">
    <div class="search-section">
      <label for="search-input">Buscar por</label>
      <input type="text" class="search-input" id="search-input" name="pesquisa" placeholder="Título, autor, editora ou gênero">
      <button class="btn-blue" id="btn-pesquisar">Pesquisar</button>
    </div>
  </form>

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
                  <a href=<?= "../usuarios/visualizarLivro.php?idLivro=" . $livro['idLivro'] . "&origem=pesquisa"?> class="read-more">Leia mais...</a>
              </div>
              <a href=<?= "../usuarios/visualizarLivro.php?idLivro=" . $livro['idLivro'] . "&origem=pesquisa"?> class="btn-cyan">Quero pegar</a>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  <?php endif; ?>

  <!-- SEÇÃO 1: NOVIDADES -->
  <section id="novidades">
    <h3 class="section-subtitle">Novidades</h3>
    <div class="books-grid">
      <?php foreach ($novidades as $livro): ?>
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
  </section>

  <!-- SEÇÃO 2: TOP 10 LIVROS ALUGADOS -->
  <section id="top10">
    <h3 class="section-subtitle">Top 10 livros alugados</h3>
    <div class="books-grid">
      <?php if (empty($top10)) $top10 = $novidades; ?>
        <?php foreach ($top10 as $livro): ?>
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
  </section>

  <!-- SEÇÃO 3: EVENTOS -->
  <section id="eventos" hidden>
    <h3 class="section-subtitle">Eventos</h3>
    <div class="events-grid">
      <!-- Evento 1 -->
      <div class="event-card">
        <div class="event-title">Exposição "Agripa Vasconcelos - 130 anos: entre sagas e memórias"</div>
        <div class="event-body">
          <img src="../imgs/evento1.jpg" alt="Exposição Agripa Vasconcelos" class="event-img">
          <div class="event-info">
            <p>A mostra apresenta aspectos da vida e da obra de Agripa Vasconcelos, reunindo memórias, narrativas e parte de sua produção literária que marcou gerações.</p>
            <p><strong>Data Inicial:</strong> 09/04/26</p>
            <p><strong>Data Final:</strong> 30/06/26</p>
            <p><strong>Horário:</strong> 08:00 - 17:00</p>
            <p><strong>Valor:</strong> Gratuito</p>
            <p><strong>Local:</strong> Praça da Liberdade, 21 - Savassi (2º andar)</p>
          </div>
        </div>
        <button type="button" class="btn-event-blue">Ingresso</button>
      </div>

      <!-- Evento 2 -->
      <div class="event-card">
        <div class="event-title">17ª Noite Mineira de Museus e Bibliotecas</div>
        <div class="event-body">
          <img src="../imgs/evento2.jpg" alt="Noite Mineira de Museus" class="event-img">
          <div class="event-info">
            <p>O evento promete reunir editores, livreiros, autores consagrados e novos talentos em uma programação que inclui lançamentos, debates e palestras, fortalecendo o diálogo entre leitores e criadores.</p>
            <p><strong>Data Inicial:</strong> 18/06/26</p>
            <p><strong>Data Final:</strong> 18/06/26</p>
            <p><strong>Horário:</strong> 19:00</p>
            <p><strong>Valor:</strong> Gratuito</p>
            <p><strong>Local:</strong> Praça da Liberdade, 21, Setor de Obras Raras e Coleções Especiais.</p>
          </div>
        </div>
        <button type="button" class="btn-event-blue">Ingresso</button>
      </div>

      <!-- Evento 3 -->
      <div class="event-card">
        <div class="event-title">Feira Mineira do Livro</div>
        <div class="event-body">
          <img src="../imgs/evento3.jpg" alt="Feira Mineira do Livro" class="event-img">
          <div class="event-info">
            <p>O evento promete reunir editores, livreiros, autores consagrados e novos talentos em uma programação que inclui lançamentos, debates e palestras, fortalecendo o diálogo entre leitores e criadores.</p>
            <p><strong>Data Inicial:</strong> 17/09/25</p>
            <p><strong>Data Final:</strong> 19/09/25</p>
            <p><strong>Horário:</strong> 09:00 - 22:00</p>
            <p><strong>Valor:</strong> Gratuito</p>
            <p><strong>Local:</strong> Praça da Liberdade, 21, Belo Horizonte - MG</p>
          </div>
        </div>
        <button type="button" class="btn-event-blue">Ingresso</button>
      </div>
    </div>
  </section>

  <!-- SEÇÃO 4: CATEGORIAS E FILTROS -->
  <section id="generos">
    <select class="cad-input" style="width: 20%; margin-bottom: 10px" id="genero" name="genero">
      <option value="todos">Todos os Gêneros</option>
        <?php foreach (array_keys($livros_por_genero) as $nome_genero): ?>
          <?php $id_genero = strtolower(str_replace(' ', '-', $nome_genero)); ?>
            <option value="<?= htmlspecialchars($id_genero) ?>">
                <?= htmlspecialchars($nome_genero) ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php foreach ($livros_por_genero as $genero => $livros): ?>
       <?php $id_genero = strtolower(str_replace(' ', '-', $genero)); ?>
       <div class="genero-secao" id="secao-<?= htmlspecialchars($id_genero) ?>">
        <h3 class="section-subtitle"><?= htmlspecialchars($genero) ?></h3>
        <div class="books-grid">
          <?php foreach ($livros as $livro): ?>
            <div class="book-card">
              <div class="book-card-title"><?= htmlspecialchars($livro['titulo']) ?></div>
              <img src="<?= $livro['capa_url'] ?>" alt="<?= htmlspecialchars($livro['titulo']) ?>" class="book-card-cover">
              <div class="book-card-details">
                  <p><strong>Autor:</strong> <?= htmlspecialchars($livro['nome_autor']) ?></p>
                  <p><strong>Gênero:</strong> <?= htmlspecialchars($livro['nome_genero']) ?></p>
                  <p class="desc">Descrição: <?= htmlspecialchars($livro['descricao']) ?></p>
                  <a href="../usuarios/visualizarLivro.php?idLivro=<?= $livro['idLivro'] ?>" class="read-more">Leia mais...</a>
              </div>
              <a href="../usuarios/visualizarLivro.php?idLivro=<?= $livro['idLivro'] ?>" class="btn-cyan">Quero pegar</a>
            </div>
          <?php endforeach; ?>
        </div>
        </div>
    <?php endforeach; ?>
  </section>
</main>

<footer>
  <div class="footer-content-wrapper">
    <h4>Escola Estadual Maria Luiza Miranda Bastos</h4>
    <div class="footer-links">
      <a href="index.php">INÍCIO</a>
      <a href="https://www.mg.gov.br/instituicao_unidade/escola-estadual-maria-luiza-miranda-bastos" target="_blank" rel="noopener noreferrer">SOBRE A ESCOLA</a>
    </div>
    <div class="footer-info">
      Rua São José do Jacuri, 60 - Planalto - Belo Horizonte - MG | CEP 31720-370 | (31) 3443 7477<br>
      ©2026 E.E. MLMB. Todos os direitos reservados.
    </div>
  </div>
  <div class="footer-social">
    <a href="https://www.instagram.com/eemarialuizaoficial/" target="_blank" rel="noopener noreferrer"><img src="../imgs/instagram (1).png" alt="Instagram"></a>
    <a href="https://www.facebook.com/pages/Escola-Estadual-Maria-Luiza-Miranda-Bastos/196619360362700" target="_blank" rel="noopener noreferrer"><img src="../imgs/facebook.png" alt="Facebook"></a>
    <a href="https://api.whatsapp.com/send?phone=553134437477" target="_blank" rel="noopener noreferrer"><img src="../imgs/whastapp.png" alt="WhatsApp"></a>
  </div>
</footer>
<script>
  document.getElementById('genero').addEventListener('change', function() {
      const valorSelecionado = this.value;
      const secoes = document.querySelectorAll('.genero-secao');

      secoes.forEach(secao => {
          if (valorSelecionado === 'todos' || secao.id === 'secao-' + valorSelecionado) {
              secao.style.display = 'block';
          } else {
              secao.style.display = 'none';
          }
      });
  });
</script>
</body>
</html>