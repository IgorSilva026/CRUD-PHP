<?php
include_once "../../factory/conexao.php";
$cod = $_POST['id'];
$nome = $_POST['nome'];
$idade = $_POST['idade'];
$email = $_POST['email'];
$alterar = "UPDATE clientes SET nome = '$nome', email = '$email', idade = '$idade' WHERE codigo = '$cod'";


if ($conn->query($alterar) === TRUE) {
    echo "<script>
                alert('Cliente Alterado com sucesso')
                window.location.href = '/basiccrud/index.html'
            </script>";
} else {
    echo "Erro de conexão com o banco, 404";
}
