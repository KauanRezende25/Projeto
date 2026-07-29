<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../image/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../styles/carrinho.css">
    <title>Carrinho</title>
</head>
<body>
    <?php 
        include_once('link.php');
        include_once('../template/header.php');

    ?>
    <div class="totalcarrinho">
        <h1 class="titulocarrinho">Produtos adicionados no carrinho:</h1>
        <div class="itenscarrinho">
            <?php
                include('../template/itemcarrinho.php');
               
                
            ?>
        </div>
    </div>

    <div class="areatotal">
        <div class="areaescritatotal">
            <p class="total">Total: R$255,60</p>
        </div>
        <button class='botaofinalizar' type="button"><i class="bi bi-bag-check-fill"></i>  Finalizar Pedido</button>
    </div>
    
</body>
</html>