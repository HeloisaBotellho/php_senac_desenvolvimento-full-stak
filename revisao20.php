<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>revisao 26</title>
</head>
    <body>
        <?php include('funcoes.php'); ?>  
        <h1>revisao 20</h1>
        <h2>20. imforme se e multiplo de 3 ou 5</h2>
        <form method ="POST">
            <label> informe o numero</label>
            <input type="number" name="numero" id="multiploveri"/>
            <br>
            <input type="number" name="numero1" id="multiploveri"/>
            <br>
            <input type="number" name="numero2" id="multiploveri"/>
            <br>
            <button type="number">calcular</button>
            <?php
                $numero = $_POST['numero'];
                $numero1 = $_POST['numero1'];
                $numero2 = $_POST['numero2'];
                $resultado = mediaDoAluno($numero,$numero1,$numero2);
            ?>    
            </button>
        </form>
            <?php echo $resultado; ?>
    </body>
</html>