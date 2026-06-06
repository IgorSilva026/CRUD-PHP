<?php

include_once "../../factory/conexao.php";

$cod = $_GET['id'];

$excluir = "DELETE FROM produto WHERE codigo = '$cod'";


if ($conn->query($excluir) === TRUE) {
    echo "<script>
                alert('Produto Excluido com sucesso')
                window.location.href = '/basiccrud/produtos.html'
            </script>";
} else {
    echo "Erro de conexão com o banco, 404";
}
