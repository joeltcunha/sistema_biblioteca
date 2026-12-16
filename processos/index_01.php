<?php

include("../php/includes/conexao.php");
session_start();
if (!isset($_SESSION['login']) || !$_SESSION['login']) {
    header("Location: login.php");

    exit();
}

try {
    $conn = conectar();
?>

<?php include "../php/includes/head.php"; ?>
<link rel="icon" href="../imgs/Ellipse%203.png" type="image/x-icon">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
<link rel="stylesheet" href="../css/style_new.css">

    <title>Sistema Bilbioteca - E.E. Maria Luiza Miranda Bastos</title>
</head>
<body>
<?php include "../php/includes/header_inicial.php"?>

<main>
<!--    CARROSSEL-->
<?php include "../php/includes/carousel_main.php"?>

  <!-- SEÇÃO 1: NOVIDADES -->
    <section id="novidades" class="novidades">
        <h3 class="section-subtitle">Novidades</h3>
        <div class="container-fluid">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxl-5 g-3">
    <?php

    $sql = "select AL.idAutor, AL.idLivro, L.idLivro, L.titulo, A.nome_autor, ED.nome_editora, L.capa_url
            from autor_has_livros AL
            inner join livros L on AL.idLivro = L.idLivro
            inner join autor A on AL.idAutor = A.idAutor
            inner join editora ED on ED.idEditora = L.idEditora
            where L.novidade = '1' limit 10;";

    $result = $conn->query($sql);
    $livros = [];
    if ($result->num_rows > 0) {
        while ($linha = $result->fetch_assoc()) {
            $livros [] = $linha;

            ?>
            <div class="col">
                <div class="card h-100">
                    <img src="<?php echo "../" . $linha['capa_url'] ?>" class="card-img-top img-fluid m-auto py-2" alt="...">
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $linha['titulo'] ?></h5>
                        <p class="card-text novidades_p">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam finibus ullamcorper tortor, sed dictum diam feugiat at. Morbi dapibus vel quam et maximus. Vivamus ut justo eget turpis tempor tristique. </p>
                        <p class="novidades_p"><strong>Autor: </strong><?php echo $linha['nome_autor'] ?></p>
                        <p class="novidades_p"><strong>Gênero: </strong>Romance</p>
                        <p class="novidades_p"><strong>Id Livro: </strong><?php echo $linha['idLivro'] ?></p>
                    </div>
                    <div class="card-footer footer-card">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item footer-card">
                                <a href="<?= "usuarios/visualizarLivro.php?idLivro=" . $linha['idLivro'] ?>"
                                   class="btn w-100 m-auto fs-4 p-1"><p>Leia mais...</p></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

<?php
        }
    }

?>
            </div>
        </div>
    </section>
    <section id="top10">
        <h3 class="section-subtitle">Top 10 livros mais alugados</h3>
        <div class="container-fluid">
            <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xxl-5 g-3">
<?php
    $sql_top_10 = "select
                count(EL.idLivro) as Total,
                EL.data_emprestimo,
                EL.data_entrega,
                AL.idLivro,
                AL.idAutor,
                L.titulo,
                A.nome_autor,
                L.descricao,
                L.capa_url
            from emprestimolivro EL 
            join autor_has_livros AL on EL.idLivro = AL.idLivro
            join livros L on AL.idLivro = L.idLivro
            join autor A on AL.idAutor = A.idAutor
            group by EL.idLivro order by Total desc limit 10";

    $result = $conn->query($sql_top_10);
    $top10 = [];
    while ($linha_top10 = $result->fetch_assoc()) {
        $top10[] = $linha_top10;
    }
    $i = 0;
    foreach ($top10 as $linha_top10) {
        $i ++;
        ?>

        <div class="col">
            <div class="card h-100">
                <card class="card-title text-center py-2 fw-bold bg-dark text-white"><?php echo "Posição: ". $i; ?></card>

                <img src="<?php echo "../" . $linha_top10['capa_url'] ?>" class="card-img-top img-fluid m-auto py-0" alt="...">
                <div class="card-body">
                    <h5 class="card-title"><?php echo $linha_top10['titulo'] ?></h5>
                    <p class="card-text novidades_p">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam
                        finibus ullamcorper tortor, sed dictum diam feugiat at. Morbi dapibus vel quam et maximus.
                        Vivamus ut justo eget turpis tempor tristique. </p>
                    <p class="novidades_p"><strong>Autor: </strong><?php echo $linha_top10['nome_autor'] ?></p>
                    <p class="novidades_p"><strong>Gênero: </strong>Romance</p>
                    <p class="novidades_p"><strong>Id Livro: </strong><?php echo $linha_top10['idLivro'] ?></p>
                </div>
                <div class="card-footer footer-card">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item footer-card">
                            <a href="<?= "usuarios/visualizarLivro.php?idLivro=" . $linha_top10['idLivro'] ?>"
                               class="btn w-100 m-auto fs-4 p-1"><p>Leia mais...</p></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <?php

    }

    $conn->close();
    } catch (Exception $e) {
        echo "Erro: " . $e->getMessage();
    }
    ?>
          </div>
      </div>
</section>

  <!-- SEÇÃO 3: EVENTOS -->
  <section id="eventos">
      <h3 class="section-subtitle">Eventos</h3>
      <div class="container-fluid">
          <div class="card-group justify-content-around">
              <div class="card m-3" style="max-width: 540px;">
                  <div class="row g-0">
                      <div class="col-md-4">
                          <img src="../imgs/agripa.png" class="img-fluid rounded-start" alt="...">
                      </div>
                      <div class="col-md-8">
                          <div class="card-body">
                              <h5 class="card-title">Box Agripa Vasconcelos</h5>
                              <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                              <p class="card-text"><small class="text-body-secondary">Data: de 03 a 10 de maio</small></p>
                              <p class="card-text"><small class="text-body-secondary">Local: Centerminas Expo</small></p>
                              <p class="card-text"><small class="text-body-secondary">Horário: 9h as 22h</small></p>
                          </div>
                      </div>
                  </div>
              </div>

              <div class="card m-3" style="max-width: 540px"">
                  <div class="row g-0">
                      <div class="col-md-4">
                          <img src="../imgs/bienal_mineira_do_livro.jpg" class="img-fluid rounded-start" alt="...">
                      </div>
                      <div class="col-md-8">
                          <div class="card-body">
                              <h5 class="card-title">Bienal Mineira do Livro</h5>
                              <p class="card-text">This is a wider card with supporting text below as a natural lead-in to additional content. This content is a little bit longer.</p>
                              <p class="card-text"><small class="text-body-secondary">Data: de 03 a 10 de maio</small></p>
                              <p class="card-text"><small class="text-body-secondary">Local: Centerminas Expo</small></p>
                              <p class="card-text"><small class="text-body-secondary">Horário: 9h as 22h</small></p>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>



      <br>

  <!-- SEÇÃO 4: CATEGORIAS E FILTROS -->
<!--  <section id="categorias">-->
<!--    <select class="genre-select">-->
<!--      <option value="1">Selecione o Gênero</option>-->
<!--      <option value="2">Fantasia</option>-->
<!--      <option value="3">Suspense</option>-->
<!--      <option value="4">Terror</option>-->
<!--      <option value="5">Finanças</option>-->
<!--      <option value="6">Autoajuda</option>-->
<!--    </select>-->
<!---->
<!--     Grid inicial sob o selector -->
<!--    <div class="books-grid">-->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">A Hora da Estrela</div>-->
<!--        <img src="imgs/a_hora_da_estrela.jpg" alt="A Hora da Estrela" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">O Cortiço</div>-->
<!--        <img src="imgs/o_cortico.jpg" alt="O Cortiço" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Quarto de Despejo</div>-->
<!--        <img src="imgs/quarto_de_despejo.jpg" alt="Quarto de Despejo" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Vidas Secas</div>-->
<!--        <img src="imgs/vidas_secas.jpg" alt="Vidas Secas" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Dom Casmurro</div>-->
<!--        <img src="imgs/dom_casmurro.jpg" alt="Dom Casmurro" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!--    </div>-->
<!---->
<!--    FANTASIA -->
<!--    <h3 class="section-subtitle">Fantasia</h3>-->
<!--    <div class="books-grid">-->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Capitães de Areia</div>-->
<!--        <img src="imgs/capitaes_da_areia.jpg" alt="Capitães de Areia" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Sobrevivendo ao Racismo</div>-->
<!--        <img src="imgs/sovrevivendo_ao_racismo.jpg" alt="Sobrevivendo ao Racismo" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Ideias para Adiar o Fim do Mundo</div>-->
<!--        <img src="imgs/ideias_para_adiar_o_fim_do_mundo.jpg" alt="Ideias para Adiar o Fim do Mundo" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Vidas Secas</div>-->
<!--        <img src="imgs/vidas_secas.jpg" alt="Vidas Secas" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">A Hora da Estrela</div>-->
<!--        <img src="imgs/a_hora_da_estrela.jpg" alt="A Hora da Estrela" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!--    </div>-->
<!---->
<!--    SUSPENSE -->
<!--    <h3 class="section-subtitle">Suspense</h3>-->
<!--    <div class="books-grid">-->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Quarto de Despejo</div>-->
<!--        <img src="imgs/quarto_de_despejo.jpg" alt="Quarto de Despejo" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Sentimento do Mundo</div>-->
<!--        <img src="imgs/sentimento_do_mundo.jpg" alt="Sentimento do Mundo" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Senhora</div>-->
<!--        <img src="imgs/senhora.jpg" alt="Senhora" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Dom Casmurro</div>-->
<!--        <img src="imgs/dom_casmurro.jpg" alt="Dom Casmurro" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">O Cortiço</div>-->
<!--        <img src="imgs/o_cortico.jpg" alt="O Cortiço" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!--    </div>-->
<!---->
<!--    TERROR -->
<!--    <h3 class="section-subtitle">Terror</h3>-->
<!--    <div class="books-grid">-->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Capitães de Areia</div>-->
<!--        <img src="imgs/capitaes_da_areia.jpg" alt="Capitães de Areia" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Sobrevivendo ao Racismo</div>-->
<!--        <img src="imgs/sovrevivendo_ao_racismo.jpg" alt="Sobrevivendo ao Racismo" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Ideias para Adiar o Fim do Mundo</div>-->
<!--        <img src="imgs/ideias_para_adiar_o_fim_do_mundo.jpg" alt="Ideias para Adiar o Fim do Mundo" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Vidas Secas</div>-->
<!--        <img src="imgs/vidas_secas.jpg" alt="Vidas Secas" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">A Hora da Estrela</div>-->
<!--        <img src="imgs/a_hora_da_estrela.jpg" alt="A Hora da Estrela" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!--    </div>-->
<!---->
<!--    FINANÇAS -->
<!--    <h3 class="section-subtitle">Finanças</h3>-->
<!--    <div class="books-grid">-->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Quarto de Despejo</div>-->
<!--        <img src="imgs/quarto_de_despejo.jpg" alt="Quarto de Despejo" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Sentimento do Mundo</div>-->
<!--        <img src="imgs/sentimento_do_mundo.jpg" alt="Sentimento do Mundo" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Senhora</div>-->
<!--        <img src="imgs/senhora.jpg" alt="Senhora" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Dom Casmurro</div>-->
<!--        <img src="imgs/dom_casmurro.jpg" alt="Dom Casmurro" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">O Cortiço</div>-->
<!--        <img src="imgs/o_cortico.jpg" alt="O Cortiço" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!--    </div>-->
<!---->
<!--    AUTOAJUDA -->
<!--    <h3 class="section-subtitle">Autoajuda</h3>-->
<!--    <div class="books-grid">-->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Capitães de Areia</div>-->
<!--        <img src="imgs/capitaes_da_areia.jpg" alt="Capitães de Areia" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Sobrevivendo ao Racismo</div>-->
<!--        <img src="imgs/sovrevivendo_ao_racismo.jpg" alt="Sobrevivendo ao Racismo" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Ideias para Adiar o Fim do Mundo</div>-->
<!--        <img src="imgs/ideias_para_adiar_o_fim_do_mundo.jpg" alt="Ideias para Adiar o Fim do Mundo" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">Vidas Secas</div>-->
<!--        <img src="imgs/vidas_secas.jpg" alt="Vidas Secas" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!---->
<!--      <div class="book-card">-->
<!--        <div class="book-card-title">A Hora da Estrela</div>-->
<!--        <img src="imgs/a_hora_da_estrela.jpg" alt="A Hora da Estrela" class="book-card-cover">-->
<!--        <div class="book-card-details">-->
<!--          <p class="desc">Descrição: Capitães da Areia, de Jorge Amado, retrata o cotidiano de meninos de rua em Salvador. Unidos pela sobrevivência, eles praticam furtos, enfrentam preconceitos e buscam liberdade em uma sociedade desigual.</p>-->
<!--          <p><strong>Autor:</strong> Jorge Amado</p>-->
<!--          <p><strong>Gênero:</strong> Romance</p>-->
<!--          <a href="usuarios/visualizarLivro.php" class="read-more">Leia mais...</a>-->
<!--        </div>-->
<!--        <a href="usuarios/visualizarLivro.php" class="btn-reservar-card">Quero pegar</a>-->
<!--      </div>-->
<!--    </div>-->
<!--  </section>-->
</main>

<?php
include "../php/includes/footer.php";
?>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>