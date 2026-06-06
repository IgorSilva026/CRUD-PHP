<?php

include_once "../../factory/conexao.php";
$cod = $_POST['id'];
$professor = $_POST['professor'];
$materia = $_POST['materia'];
$curso = $_POST['curso'];

$alterar = "UPDATE professor SET professor = '$professor', materia = '$materia', curso = '$curso' WHERE id = '$cod'";


if ($conn->query($alterar) === TRUE) {
    echo "<script>
                alert('Professor Alterado com sucesso')
                window.location.href = '/basiccrud/index.html'
            </script>";
} else {
    echo "Erro de conexão com o banco, 404";
}
