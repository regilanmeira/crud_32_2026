<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- Define o conjunto de caracteres como UTF-8 para garantir o suporte correto a acentos -->
    <meta charset="UTF-8">
    <!-- Configura a área de exibição para responsividade em dispositivos móveis -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarefa :: Atualizar</title>

    <?php
    // Inclui o arquivo de referências (conexão, folhas de estilo CSS e Bootstrap)
    include "referencias.php";

    //1º ETAPA: Capturar os dados vindo do formulários
    $id = $_GET["id"];

    $descricao = $_POST["txtDescricao"];
    $data_entrega = $_POST["txtData"];
    $prioridade = $_POST["txtPrioridade"];
    $responsavel = $_POST["txtResponsavel"];

    //2º ETAPA: preparar o comando e preencher as variaveis
    $sql = $conexao->prepare("UPDATE tarefa SET descricao = ?, data_entrega = ?, prioridade = ?, responsavel = ? WHERE id = ?");
    $sql->bind_param("ssssi",$descricao,$data_entrega,$prioridade,$responsavel,$id);

    //3° ETAPA: executar o comando
    if ($sql->execute())
        {
            echo "<h1>Atualizado com sucesso</h1>";
        }
    else
        {
            echo "<h1>Erro ao atualizar</h1>";
        }




    ?>
</head>

<body>
    <br>
    <?php

    // INICIAR A CODIFICAÇÂO A PARTIR DAQUI

    ?>
    
    <!-- --- 5. NAVEGAÇÃO --- -->
    <!-- Botão de navegação para retornar à página principal (index.php) -->
    <a href="index.php">
        <button type="button" class="btn btn-danger" name="btVoltar">
            Voltar
        </button>
    </a>
</body>

</html>