<?php

    session_start();
    session_destroy();
     
    header("Location: ../index.php");
    exit();

?>
<!-- criado uma sessão que inicia e quando fecha quebra tudo, fazendo nao conseguir voltar a pagina de admin logagada -->