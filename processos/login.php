<?php
include  '../php/includes/head_main.php';
?>
    <link rel="icon" href="../imgs/Ellipse%203.png" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/style_new.css">

    <title>EEMLMB - Login</title>

</head>
<body class="body-cadastro">
<?php
include  '../php/includes/header.php';
?>
<br>
<br>
<hr>
<!--<header>-->
<!--    <div class="header-left">-->
<!--        <img src="../imgs/Ellipse%203.png" alt="Logo EEMLMB" class="logo">-->
<!--        <h1>EEMLMB</h1>-->
<!--    </div>-->
<!--    <nav>-->
<!--        <a href="../index.php">INÍCIO</a>-->
<!--        <a href="https://www.mg.gov.br/instituicao_unidade/escola-estadual-maria-luiza-miranda-bastos" target="_blank" rel="noopener noreferrer">SOBRE</a>-->
<!--        <a href="../index.php#novidades">NOVIDADES</a>-->
<!--        <a href="../index.php#top10">TOP 10</a>-->
<!--        <a href="../index.php#eventos">EVENTOS</a>-->
<!--        <a href="../index.php#generos">GÊNEROS</a>-->
<!--    </nav>-->
<!--    <div class="header-right">-->
<!--        <div class="user-icon">-->
<!--            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>-->
<!--        </div>-->
<!--        <a href="https://www.instagram.com/eemarialuizaoficial/" target="_blank"><img src="../imgs/instagram%20(1).png" alt="Instagram" class="header-insta"></a>-->
<!--    </div>-->
<!--</header>-->

<main>
    <form action="../php/processos/logar.php" method="POST" class="login-container">
        <h2 class="page-title" style="margin-bottom: 15px;">Login</h2>

        <div>
            <label class="cad-label">Email</label>
            <input type="email" class="cad-input" name="email" required>
        </div>

        <div>
            <label class="cad-label">Senha</label>
            <input type="password" class="cad-input" name="senha" required>
        </div>

        <div class="login-buttons">
            <a href="../cadastros/cadastro_usuario.php" class="btn-blue-action">Cadastre-se</a>
            <button type="submit" class="btn-blue-action">Entrar</button>
        </div>
    </form>
</main>

<?php
include "../php/includes/footer_main.php";
?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>