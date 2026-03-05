<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exercicio 13</title>
</head>
<body>
<?php include('funcoes.php'); ?>  
    <h1>exercicio 13</h1>
    <h2>indique o maior numero </h2>
    <form method ="POST">
        <label> informe um numero:</label>
        <input type="number" name="primeironumero" id="horario"/>
        <br><br>
        <label> informe um segundo numero:</label>
        <input type="number" name="segundonumero" id="horario1"/>
        <br>
        <button type="submit">calcular</button>
        <?php
            $num = $_POST['primeironumero'];
            $num1 = $_POST['segundonumero'];
            $resultado = verificarnum ($num,$num1);
        ?>    
        </button>
    </form>
        <?php echo $resultado; ?>
        <button><a href="index.php">Voltar</a></button> 
    
</body>
</html>