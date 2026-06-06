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

        include_once "../../factory/conexao.php";

        $cod = $_GET['id'];

        $sql = "SELECT * FROM clientes WHERE codigo = '$cod'";

        $campos = $conn->query($sql);

        $res = $campos->fetch_assoc();

        ?>

        <form action="alterarCliente.php" method="POST">
            <label for="">Código</label>
            <input type="text" name="id" value="<?= $res['codigo'] ?>" readonly>
            <label for="">Nome:</label>
            <input type="text" name="nome" value="<?= $res['nome'] ?>" style=" font-weight: bold; color: red; ba">
            <label for="">Idade:</label>
            <input type="text" name="idade" value="<?= $res['idade'] ?>" style=" font-weight: bold; color: red ">
            <label for="">Email:</label>
            <input type="text" name="email" value="<?= $res['email'] ?>" style=" font-weight: bold; color: red ">
            <input type="submit" value="Alterar">

        </form>

    </main>

</body>

</html>