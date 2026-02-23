<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
    <<?php 
        Class Carro{
            public $ano;
            public $marca;
            public $cor;
            public $velocidade = 0;

            public function Acelerar(){
                $this -> velocidade += 10;
            }
            public function frear(){
                if($this -> velocidade <= 10)
                    $this -> velocidade -=10; 
            }

        }
        Acelerar();
        echo $this -> velocidade; 
    ?>
<body>
</body>
</html>