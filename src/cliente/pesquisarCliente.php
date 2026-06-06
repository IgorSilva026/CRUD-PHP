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
        if (!empty($_POST['pesquisa'])) {
            include_once "../../factory/conexao.php";

            $pesquisa = $_POST['pesquisa'];
            $sql = "SELECT * FROM clientes WHERE nome = '$pesquisa'";
            $campos = $conn->query($sql);
            $res = $campos->fetch_assoc();

            if(!$campos){
                die("Erro na query: " . $conn->error);
            }

            $res = $campos->fetch_assoc();

            if($res):
                echo "<script>alert('Dados Localizados com sucesso')</script>";
        ?>
            <form action="">
                <label>Nome:</label>
                <input type="text" value="<?= $res['nome'] ?>" disabled style="font-weight:bold; color:red">
                <label>Idade:</label>
                <input type="text" value="<?= $res['idade'] ?>" disabled style="font-weight:bold; color:red">
                <label>Email:</label>
                <input type="text" value="<?= $res['email'] ?>" disabled style="font-weight:bold; color:red">
                <section>
                    <a href="excluirCliente.php?id=<?= $res['codigo'] ?>">Excluir</a>
                    <a href="areaAlterarCliente.php?id=<?= $res['codigo'] ?>">Alterar</a>
                </section>
            </form>

        <?php else: ?>
            <script>
                alert('Dados Não Localizados');
                window.location.href = '/basiccrud/index.html';
            </script>
        <?php endif; ?>

        <?php
        } else {
            echo "<script>
                alert('Campo Pesquisa Vazio, Digite um Nome Válido');
                window.location.href = '/basiccrud/index.html';
            </script>";
        }

        ?>
    </main>
</body>
</html>