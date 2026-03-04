<?php

    function exercicio01($num1, $num2){
        return "A soma é: ".((int)$num1 + (int)$num2);
    }//fim do exercício01  
    
    function subtrair($num1, $num2){
        return "A subtração é: ".((int)$num1 - (int)$num2);
    }//fim do método

    function multiplicacao($num1, $num2){
        return "A multiplicação é: ".((int)$num1 * (int)$num2);
    }//fim da multiplicação

    function divisao($num1, $num2){
        if($num2 == 0){
            return "Impossível dividir por zero!";
        }else if($num1 < 0 || $num2 < 0){
            return "Impossível dividir por número negativo!";
        }else{
            return "A divisão é: ".((int)$num1 / (int)$num2);
        }//fim do if
    }//fim do método

    function potencia($num1,$num2){
        if($num2 < 0){
            return "Impossível calcular a potência!";
        }else{
            return "A potência é: ".pow((int)$num1, (int)$num2);
        }//fim do if
    }//fim do potencia

    function raiz($num1){
        if($num1 < 0){
            return "Impossível calcular raiz de número negativo!";
        }else{
            return "A raiz é: ".sqrt((int)$num1);
        }//fim do if
    }//fim do método

    //1. Verifique se um ano é bissexto. 
    function bissexto($num1){
        if($num1 % 4 == 0 && $num1 % 100 != 0){
            return "O ano é bissexto!";
        }else{
            return "O ano não é bissexto!";
        }
    }//fim do bissexto

    //3. Verificar se um numero esta entre 100 e 200
    function verificarnumero($inicio,$fim,$num){
        for($i=$inicio;$i <= $fim;$i++){
            if($i == (int)$num){
                return true;
            }else{
                return false;
            }
        }
        return false;
        
    }// fim do metodo

    //4. leia a idade e verifique se pode votar
    function podevotar($idade){
        if($idade <= 16 && $idade < 18){
           return "voce pode votar (voto facultativo)";
        }else if ($idade >=18){
            return "voce tem que votar!";
        }else{
            return "voce nao precisa votar";
        }
    }//fim do metodo

    //5.verifique o dia da semana
    function diaDaSemana($num){
        switch($num){
            case 1:
                return "domingo";
                break;
            case 2:
                return "segunda feira";
                break;
            case 3:
                return "terca feira";
                break;
            case 4:
                return "quarta feira";
                break;
            case 5:
                return "quinta feira";
                break;
            case 6:
                return "sexta feira";
                break;
            case 7:
                return "sabado";
                break;
            default:
                return "o numero informado e invalido";
                break;
        }
 
    }

    // 6.verifique se uma senha digitada é valida.
    function verificarSenha($senha){
        $senhabd = 1234;
        if($senhabd == $senha){
            return "senha valida";
        }else{
            return "senha invalida"; 
        }
    }//fim do metodo

    // 7.leia 2 horarios e determine qual é mais tarde.
    function verificarHorario ($horario,$horario1){
        if($horario > $horario1){
            return"O horario $horario é maior que o $horario1";
          }else{
            return"O horario $horario1 é maior que o $horario";
        }   
    }//fim do metodo

    //8. leia 5 numeros e calcule a media
    function lerNumeros ($num1,$num2,$num3,$num4,$num5){
        $media = ((int)$num1+(int)$num2+(int)$num3+(int)$num4+(int)$num5)/5;
        return "A media é $media";
    }// fim do metodo

    // 9.Leia números até que a soma ultrapasse 100.
    function lersoma ($num1,$num2,$num3,$num4,$num5){
        $soma = ((int)$num1+(int)$num2+(int)$num3+(int)$num4+(int)$num5);
        return "A soma é $soma";
    }// fim do metodo

    //11. classifique uma pessoa com base na idade.
    function classificaridade ($idade){
        if($idade <=12){
                return "criança";
        }else if($idade > 12 && $idade <= 18){
            return "adolecente";
        }else if($idade >= 19 && $idade <= 59){
            return "adulto";
        }else if($idade >= 60){
            return "idoso";

        }
    }//fim do metodo

    // 12. verifique se um numero é impar ou par.
    function verificarparimpar ($num){
        if($num % 2 == 0){
            return "par";
        }else{
            return "impar";
        }
    }
    
   
    
   










?>