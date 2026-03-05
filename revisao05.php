<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exercicio15</title>
</head>
<body>
<?php include('funcoes.php'); ?>  
    <h1>exercicio 15</h1>
    <h2>indique se um numero é multiplo de 3 ou 5.</h2>
    <form method ="POST">
        <label> informe um numero:</label>
        <input type="number" name="primeiro" id="idades"/>
        <button type="submit">enter</button>
        <?php
            $num = $_POST['primeiro'];
            $resultado = verificarmultiplo ($num);
        ?>    
    </form>
        <?php echo $resultado; ?>
        <button><a href="index.php">Voltar</a></button> 
    
    
    
</body>
</html>