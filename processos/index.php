
<?php
session_start();
if (!isset($_SESSION['login']) || !$_SESSION['login']) {
    header("Location: login.php");

    exit();
}

include("../php/includes/conexao.php");
try {
$conn = conectar();
?>

<!DOCTYPE html>

<?php include "../php/includes/head_main.php" ?>
<title>E.E. MAria Luiza Miranda Bastos - Sistema de Biblioteca</title>
</head>
<body>

    <hr>
<?php include "../php/includes/header.php";?>
    <hr>


    <main>
        <!--    CARROSSEL-->
        <div id="carouselAutoplaying" class="carousel slide mt-1 carousel-dark" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="../imgs/library_05.jpg" class="d-block img-fluid rounded mx-auto w-100 h-50" alt="..." >
                </div>
                <div class="carousel-item">
                    <img src="../imgs/library_06.jpg" class="d-block img-fluid rounded mx-auto w-100" alt="..." >
                </div>
                <div class="carousel-item">
                    <img src="../imgs/library_07.jpg" class="d-block img-fluid rounded mx-auto w-100" alt="..." >
                </div>
                <div class="carousel-item">
                    <img src="./imgs/library_04.jpg" class="d-block img-fluid rounded mx-auto w-100" alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselAutoplaying" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselAutoplaying" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>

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
            where L.status = '2' limit 10;";

                    $result = $conn->query($sql);
                    $livros = [];
                    if ($result->num_rows > 0) {
                        while ($linha = $result->fetch_assoc()) {
                            $livros [] = $linha;

                            ?>
                            <div class="col">
                                <div class="card h-100">
                                    <img src="<?php echo '../' . $linha['capa_url'] ?>" class="card-img-top img-fluid m-auto py-2" alt="...">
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
                                                <a href="<?= "../usuarios/visualizarLivro.php?idLivro=" . $linha['idLivro'] ?>"
                                                   class="btn w-100 m-auto p-1"><p>Leia mais...</p></a>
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

                            <img src="<?php echo '../' . $linha_top10['capa_url'] ?>" class="card-img-top img-fluid m-auto py-0" alt="...">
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
                                        <a href="<?= "../usuarios/visualizarLivro.php?idLivro=" . $linha_top10['idLivro'] ?>"
                                           class="btn w-100 m-auto p-1"><p>Leia mais...</p></a>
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
            <hr>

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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>