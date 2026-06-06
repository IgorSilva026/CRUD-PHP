-- Active: 1762812838728@@localhost@3306@aulaphp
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

        if ($_POST['pesquisa'] != "") {
            include_once "../../factory/conexao.php";

            $pesquisa = $_POST['pesquisa'];

            $sql = "SELECT * FROM professor WHERE professor = '$pesquisa'";

            $campos = $conn->query($sql);

            $res = $campos->fetch_array();

            if($res){
                echo "<script>alert('Dados Localizados com sucesso')</script>";
            }else{
                echo "<script>
                        alert('Dados Não Localizados')
                        window.location.href = '/basiccrud/index.html'
                    </script>";
            }

            ?>

            <form action="">
                <label for="">Professor:</label>
                <input type="text" name="" value="<?= $res['professor'] ?>" disabled style=" font-weight: bold; color: red; ba">
                <label for="">Materia:</label>
                <input type="text" value="<?= $res['materia'] ?> " disabled style=" font-weight: bold; color: red ">
                <label for="">Curso:</label>
                <input type="text" value="<?= $res['curso'] ?> " disabled style=" font-weight: bold; color: red ">
                
            </form>

            <section>
                <a href="excluirProfessor.php?id=<?= $res['id'] ?>">Excluir</a>
                <a href="areaAlterarProfessor.php?id=<?= $res['id'] ?>">Alterar</a>
            </section>
                



            <?php

        } else {

            echo "
                <script>
                    alert('Campo Pesquisa Vazio, Digite um Nome Válido para a pesquisa');
                    window.location.href = '/basiccrud/index.html'
                </script>
                ";

        }



        ?>

    </main>

</body>

</html>