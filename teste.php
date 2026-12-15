<?php
include "php/includes/conexao.php";
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">

    <title>Document</title>
</head>
<body>
<div class="container-fluid my-5">
    <form action="#" method="post">
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Número do livro</label>
            <input type="text" class="form-control" id="exampleInputEmail1" name="numero" aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        </div>
        <?php
            @$numeroLivro = $_POST['numero'];
           $conn = conectar();
           $sql_livros = "SELECT * FROM livros WHERE numero = '$numeroLivro'";
           $result_livros = $conn->query($sql_livros);
           $livros = [];
           if ($result_livros->num_rows > 0) {
               while ($linha = $result_livros->fetch_assoc()) {
                   $livros[] = $linha;
                   ?>
                   <div class="mb-3">
                       <label for="exampleInputEmail1" class="form-label">Titulo</label>
                       <input type="text" class="form-control" id="exampleInputEmail1" name="titulo" aria-describedby="emailHelp" value="<?php echo $livros['titulo']; ?>">

                       <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
                   </div>

        <?php
              var_dump($linha);
               }
           }
           ?>





        ?>
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Titulo</label>
            <input type="text" class="form-control" id="exampleInputEmail1" name="titulo" aria-describedby="emailHelp">
            <div id="emailHelp" class="form-text">We'll never share your email with anyone else.</div>
        </div>
        <div class="mb-3">
            <label for="exampleInputPassword1" class="form-label">Password</label>
            <input type="password" class="form-control" id="exampleInputPassword1">
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="exampleCheck1">
            <label class="form-check-label" for="exampleCheck1">Check me out</label>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js" integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>
