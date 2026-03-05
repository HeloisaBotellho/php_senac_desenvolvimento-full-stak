<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>exercicio 19</title>
</head>
<body>
    <?php include('funcoes.php'); ?>
    <form method="POST">
        <label>0.0:</label>
        <input type="number" name="matriz[0][0]" id="primeiroNumero"/>
        <br>
        <label>0.1:</label>
        <input type="number" name="matriz[0][1]" id="primeiroNumero"/>
        <br>
        <label>0.2:</label>
        <input type="number" name="matriz[0][2]" id="primeiroNumero"/>
        <br>
        <label>0.3:</label>
        <input type="number" name="matriz[0][3]" id="primeiroNumero"/>
        <br>
        <label>1.0:</label>
        <input type="number" name="matriz[1][0]" id="primeiroNumero"/>
        <br>
        <label>1.1:</label>
        <input type="number" name="matriz[1][1]" id="primeiroNumero"/>
        <br>
        <label>1.2:</label>
        <input type="number" name="matriz[1][2]" id="primeiroNumero"/>
        <br>
        <label>1.3:</label>
        <input type="number" name="matriz[1][3]" id="primeiroNumero"/>
        <br>
        <label>2.0:</label>
        <input type="number" name="matriz[2][0]" id="primeiroNumero"/>
        <br>
        <label>2.1:</label>
        <input type="number" name="matriz[2][1]" id="primeiroNumero"/>
        <br>
        <label>2.2:</label>
        <input type="number" name="matriz[2][2]" id="primeiroNumero"/>
        <br>
        <label>2.3:</label>
        <input type="number" name="matriz[2][3]" id="primeiroNumero"/>
        <br>
        <label>3.0:</label>
        <input type="number" name="matriz[3][0]" id="primeiroNumero"/>
        <br>
        <label>3.1:</label>
        <input type="number" name="matriz[3][1]" id="primeiroNumero"/>
        <br>
        <label>3.2:</label>
        <input type="number" name="matriz[3][2]" id="primeiroNumero"/>
        <br>
        <label>3.3:</label>
        <input type="number" name="matriz[3][3]" id="primeiroNumero"/>
        <br>
       
        <button type="submit">
            <?php
                $mat = $_POST['matriz'];
                mostrarMatriz($mat);
            ?>
        </button>
    </form>

    <button><a href="index.php">Voltar</a></button> 
    <br>
  
</body>
</html>