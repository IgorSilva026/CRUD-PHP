<?php 

    if($_POST['nome']!= ""){
        include_once "../../factory/conexao.php";

        $nome = $_POST['nome'] ;
        $qtde = $_POST['qtde'];
        $marca = $_POST['marca'] ;
        $lote = $_POST['lote'];

        $sql = "INSERT INTO produto (nome, qtde, marca, lote) VALUES ('$nome','$qtde','$marca', '$lote')";

        $conn->query($sql); 

        echo "
        <script>
            alert('Produto Cadastrado Com Sucesso');
            window.location.href = '/basiccrud/produtos.html'
        </script>
        ";

    }else{

            echo "
        <script>
            alert('Campo Produto Vazio, Digite um Produto Válido');
            window.location.href = '/basiccrud/produtos.html'
        </script>
        ";

    }

    

?>