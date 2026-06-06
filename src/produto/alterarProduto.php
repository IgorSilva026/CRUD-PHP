<?php

include_once "../../factory/conexao.php";
$cod = $_POST['id'];
$nome = $_POST['nome'];
$qtde = $_POST['qtde'];
$marca = $_POST['marca'];
$lote = $_POST['lote'];
$alterar = "UPDATE produto SET nome = '$nome', qtde = '$qtde', marca = '$marca', lote = '$lote' WHERE codigo = '$cod'";


if ($conn->query($alterar) === TRUE) {
    echo "<script>
                alert('Produto Alterado com sucesso')
                window.location.href = '/basiccrud/produtos.html'
            </script>";
} else {
    echo "Erro de conexão com o banco, 404";
}
