<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exercicio 16</title>
</head>
<body>
<?php include('funcoes.php'); ?>  
    <h1>exercicio 16</h1>
    <h2>indentifique que tipo de triangulo é pelos lados</h2>
    <form method ="POST">
        <label> informe um numero:</label>
        <input type="number" name="primeiro" id="idades"/>
        <label> informe um numero:</label>
        <input type="number" name="primeiro" id="idades"/>
        <label> informe um numero:</label>
        <input type="number" name="primeiro" id="idades"/>
        <button type="submit">enter</button>
        <?php
            $num = $_POST['primeiro'];
            $resultado = triangulo ($num);
        ?>    
    </form>
        <?php echo $resultado; ?>
        <button><a href="index.php">Voltar</a></button> 
    
    
    
</body>
</html>