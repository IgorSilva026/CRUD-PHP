<?php 
    include_once "../../factory/conexao.php";   
    $cod = $_GET['id'];
    $excluir = "DELETE FROM clientes WHERE codigo = '$cod'";
    

    if($conn->query($excluir) === TRUE){
        echo "<script>
                alert('Cliente Excluido com sucesso')
                window.location.href = '/basiccrud/index.html'
            </script>";
    }else{
        echo "Erro de conexão com o banco, 404";
    }

    

?>