<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/style.css">
    <title>PHP com banco de dados</title>
</head>
<body>
    <main>
        <?php
        if(!empty($_POST['pesquisa'])){
            include_once "../../factory/conexao.php";

            $pesquisa = $_POST['pesquisa'];
            $sql = "SELECT * FROM produto WHERE nome = '$pesquisa'";
            $campos = $conn->query($sql);

            // ✅ Verifica se a query funcionou
            if(!$campos){
                die("Erro na query: " . $conn->error);
            }

            $res = $campos->fetch_assoc();

            if($res): // ✅ Form só aparece se encontrou
                echo "<script>alert('Dados Localizados com sucesso')</script>";
        ?>
            <form action="">
                <label>Nome:</label>
                <input type="text" value="<?= $res['nome'] ?>" disabled style="font-weight:bold; color:red">
                <label>Quantidade:</label>
                <input type="text" value="<?= $res['qtde'] ?>" disabled style="font-weight:bold; color:red">
                <label>Marca:</label>
                <input type="text" value="<?= $res['marca'] ?>" disabled style="font-weight:bold; color:red">
                <label>Lote:</label>
                <input type="text" value="<?= $res['lote'] ?>" disabled style="font-weight:bold; color:red">
            </form>

            <section>
                <a href="excluirProduto.php?id=<?= $res['codigo'] ?>">Excluir</a>
                <a href="areaAlterarProduto.php?id=<?= $res['codigo'] ?>">Alterar</a>
            </section>
            
        <?php else: ?>
            <script>
                alert('Dados Não Localizados');
                window.location.href = '/basiccrud/produtos.html';
            </script>
        <?php endif; ?>

        <?php
        } else {
            echo "<script>
                alert('Campo Pesquisa Vazio, Digite um Nome Válido');
                window.location.href = '/basiccrud/produtos.html';
            </script>";
        }
        ?>
    </main>
</body>
</html>