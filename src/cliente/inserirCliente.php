<?php 

    if($_POST['nome']!= ""){
        include_once "../../factory/conexao.php";

        $nome = $_POST['nome'];
        $idade = $_POST['idade'];
        $email = $_POST['email'];

        $sql = "INSERT INTO clientes (nome,email,idade) VALUES ('$nome','$email','$idade')";

        $conn->query($sql); 

        echo "
        <script>
            alert('Cliente Cadastrado Com Sucesso');
            window.location.href = '/basiccrud/index.html'
        </script>
        ";

    }else{

            echo "
        <script>
            alert('Campo Nome Vazio, Digite um Nome Válido');
            window.location.href = '/basiccrud/index.html'
        </script>
        ";

    }

    

?>