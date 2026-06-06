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

        $sql = "SELECT * FROM professor WHERE id = '$cod'";

        $campos = $conn->query($sql);

        $res = $campos->fetch_array();

        ?>

        <form action="alterarProfessor.php" method="POST">
            <label for="">Código</label>
            <input type="text" name="id" value="<?= $res['id'] ?> " readonly>
            <label for="">Professor:</label>
            <input type="text" name="produto" value="<?= $res['professor'] ?>" style=" font-weight: bold; color: red; ba">
            <label for="">Materia:</label>
            <input type="text" value="<?= $res['materia'] ?> " name="qtde" style=" font-weight: bold; color: red ">
            <label for="">Curso:</label>
            <input type="text" value="<?= $res['curso'] ?> " name="fabricante" style=" font-weight: bold; color: red ">
            <input type="submit" value="Alterar">

        </form>

    </main>

</body>

</html>