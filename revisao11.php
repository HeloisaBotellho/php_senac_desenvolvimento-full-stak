<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exercicio 20</title>
</head>
<body>
<?php include('funcoes.php'); ?>  
    <h1>exercicio 20</h1>
    <h2>20. informe o numero</h2>
    <form method ="POST">
        <label> informe o numero</label>
        <input type="number" name="numero" id="fatorial"/>
        <br>
        <button type="number">calcular</button>
        <?php
            $fatorial = $_POST['numero'];
            $resultado = fatorial($fatorial);
        ?>    
        </button>
    </form>
        <?php echo $resultado; ?>
        <button><a href="index.php">Voltar</a></button> 

</body>
</html>