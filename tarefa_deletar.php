<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- Define a codificação de caracteres como UTF-8 para suporte a acentos e caracteres especiais -->
    <meta charset="UTF-8">
    <!-- Ajusta a viewport para garantir a responsividade em dispositivos móveis -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefa :: Deletar</title>

    <?php
    // Inclui o arquivo de referências (conexão com o banco de dados e arquivos CSS/Bootstrap)
    include "referencias.php";

    //OPERAÇÃO DE REMOÇÃO - DELETE

    //CAPTURAR O ID PARA SER REMOVIDO
    $id = $_GET["id"];

    $sql = $conexao->prepare("DELETE FROM tarefa WHERE id = ?");
    $sql->bind_param("i",$id);

    if ($sql->execute())
        {
            echo "<h1>Tarefa excluida</h1>";
        }
    else
        {
            echo "<h1>Erro ao excluir o registro</h1>";
        }



    

    ?>
</head>

<body>
    <br>
    <?php

    // INICIAR A CODIFICAÇÃO A PARTIR DAQUI

    ?>

    <!-- --- 5. NAVEGAÇÃO --- -->
    <!-- Botão para retornar à página principal (index.php) -->
    <a href="index.php">
        <button type="button" class="btn btn-danger" name="btVoltar">
            Voltar
        </button>
    </a>
</body>

</html>