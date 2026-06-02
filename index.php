<?php

// iniciar sessão no servidor
session_start();

//incluir conexão com o banco
include("infra/db/connect.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){

    // estas nomeando qqos dados dos usuarios 
    $usuario = $_POST["usuario"];
    $senha = $_POST["senha"];

    // no console aparecera se o usuario e senha foi captado
    echo "<script> console.log('usuario captado com sucesso $usuario') </script>";
    echo "<script> console.log('senha captado com sucesso $senha') </script>";

    $sql = "SELECT * FROM users WHERE username ='$usuario' AND password ='$senha'";
    // fala oq o sql é, no caso nomeia eles para o sistema identificar 

    $resultado = $conn -> query($sql);
    // faz funcionar o query e guarda o resultado

    if($resultado->num_rows > 0){
        $_SESSION["usuario"] = $usuario;
        header("Location: public/home.php");
        exit();
        // verifica se o usuario ou senha ja estao cadastrados no sistema
    }else{
        $erro = "Usuário ou senha inválidos.";
    }
    // caso nao estejam cadastrados ele avisa que  ta invalido 
}
?>

<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Login</title>
    <link rel="stylesheet" href="styles/style.css">
    <!-- criou o titulo e colocou as configurações do style para ficar bonito -->

</head>
<body>
    <?php
    include("public/components/navbar.php")
    // inclui as outras paginas
    ?>
    <h1>Tela de Login - PHP</h1>
    <!-- criado um titulo para a pagina -->
    <form method="POST">

        <label>Usuario</label>
        <input type="text" name="usuario"> <br>
        <label>Senha</label>
        <input type="password" name="senha"> <br>
        <?php
        // criado as linhas para colocar a o nome e a senha do usuario cadastrado ja 
        if(isset($erro)){
            echo $erro;
        }
        // caso tenha  erro na variavel, ele faz mostrar esse erro  
        ?>
        <br>
        <button type="submit">Entrar</button>
        <!-- criou um botão para entrart no sistema com o usuario e senha -->
    </form>
</body>
</html>