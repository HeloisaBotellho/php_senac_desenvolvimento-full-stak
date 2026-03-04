<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exercicio 04</title>
</head>
<body>
<?php include('funcoes.php'); ?>
    <h1>exercicio 04</h1>
    <h2>4.leia idade e verifique se pode votar</h2>
    <form method ="POST">
        <label> informe sua idade:</label>
        <input type="number" name="idade" id="idade"/>
        <br>
        <button type="submit"> calcular
            <?php
                $idade      = $_POST['idade'];
                $resultado  = podevotar ('$idade'); 
            ?>
    </form>
    <button><a href="index.php">Voltar</a></button> 
</body>
</html>