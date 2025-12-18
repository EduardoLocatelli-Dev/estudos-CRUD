</php
    switch ($_REQUEST["acao"]) {
        case 'cadastrar':
            $produto = $_POST["produto"];
            $descricao = $_POST["descricao"];
            $valor = $_POST["valor"];

            $sql = "INSERT INTO produtos (produto, descricao, valor) VALUES ('{$produto}', '{$descricao}', '{$valor}')";
            $res = $conn->
            break;

        case 'editar':

            break;

        case 'excluir':

            break;
    }