<?php
// iniciou uma sessão 
    session_start();
    if(!isset($_SESSION["usuario"])){
        header("Location: ../index.php");    
        //  saiu da pasta e entrou em outra
        exit();
    }

    include("../infra/db/connect.php");

    // criou um post, para verificar qual o nome e senha dos usuarios 

    if($_SERVER["REQUEST_METHOD"] == "POST"){

        $novoUsuario = $_POST["usuario"];
        $novaSenha = $_POST["senha"];
        // pegou pos valores de senha e usuario para usar no codigo 

        $sql = "INSERT INTO users(username, password) VALUES ('$novoUsuario','$novaSenha')";

        if($conn->query($sql) === TRUE){

            echo "<script> alert('Usuário Cadastrado com Sucesso!');</script>";

        }else{
            echo "<script> alert('Erro: Usuário Não Cadastrado!');</script>";  
        }
// if e else para caso o cadastro nao tenha dado certo seja avisado. 
    }

?>
<html lang="en">
<head>
    <title>Home</title>
    <link rel="stylesheet" href="../styles/style.css">   
    <!-- saiu da pasta e entrou no style, para puxar as configurações e ficar bonito visualmente -->
</head>
<body>

    <?php
    include("components/navbar.php")
    ?>

    <h1>Bem vindo, <?php echo $_SESSION["usuario"]; ?> </h1>
    <!-- colocou um cabeçario dando boas vindoas e ao lado o nome do nosso usuario -->

    <a href="logout.php">Sair</a>
<!-- criou um link um botao ´para sair da pagina logada -->
    <hr>
    <h3>Cadastrar Novos Usuários</h3>
    <!-- criou um titulo  -->
    <form method="POST">
        <label>Usuario</label>
        <input type="text" name="usuario"> <br>
        <label>Senha</label>
        <input type="password" name="senha"> <br>
        <br>
        <!-- colocou nome e senha na tela de cadastr para que o usuario  cadestre uma  nova pessoa para entrar no sistema  -->
        <button type="submit">cadastrar</button>
        <!--  colocou um botao para c=poder clilcar e ele entrar na pagina  -->
    </form>
<!-- usou br para pular linha, nomeou o tipo de cada escrita para o sistema achar oq e  -->
    <hr>
    <!-- usa hr para colocar uma linha na ela como se fosse uma divisoria  -->
    <?php
    include("components/table.php")
    ?>
<!-- inclui as coisas -->

</body>
</html>