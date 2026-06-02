<h3>Usuários Cadastrados</h3>
<!-- nome da ´planilha -->

<table border="1" cellpadding="3">
<!-- organizpu o jeito da tabela como a borda  -->
    <tr>
        <th>ID</th>
        <th>Nome</th>
        <th>Senha</th>
    </tr>
<!-- sao as colunas com cada coisa que precisa saber dos usuarios -->
    <?php
    
    $sqlUsuarios = "SELECT * FROM users";
    $resultadoUsuarios = $conn->query($sqlUsuarios);
    
    while($linha = $resultadoUsuarios->fetch_assoc()){
// pega o resultad para colocar na tabela
        echo "
        <tr>
            <td>" . $linha["id"]."</td>
            <td>" . $linha["username"]."</td>
            <td>" . $linha["password"]."</td>
        </tr>
        ";
// tr usa para criar uma linha e o td para t=criar uma coluna, assim estruturando bonitinho nossa tabela
    }


    ?>

</table>

<!--  criou uma tabela para q o usuario tambem possa ver quem sao as pessoas logadas no sistema -->