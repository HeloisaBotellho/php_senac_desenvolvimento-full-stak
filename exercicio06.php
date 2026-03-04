<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exercicio 06</title>
</head>
<body>
<?php include('funcoes.php'); ?>  
    <h1>exercicio 06</h1>
    <h2>06. informe a senha</h2>
    <form method ="POST">
        <label> informe a senha</label>
        <input type="number" name="senha" id="verificarSenha"/>
        <br>
        <button type="number">calcular</button>
        <?php
            $senha = $_POST['senha'];
            $resultado = verificarSenha($senha);
        ?>    
        </button>
    </form>
        <?php echo $resultado; ?>
        <button><a href="index.php">Voltar</a></button> 
</body>
</html>