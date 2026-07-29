<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?php echo BASE;?>styles/header2.css">

</head>
<body>
    <header class="header">
        <div class="headerTotal">
            <div class="logo-header">
                <img class="logo" alt="logo" src="<?php echo BASE;?>image/logo.png">
            </div>

            <div class="statusLojaHeader">
                <button type="button" id='aberto' class='abrirLoja aberto'>Loja aberta</button>
            </div>
                
            <!-- <button type="button" id="botao-hamburguer" class="botao-hamburguer">
                <i class="bi bi-list"></i>
            </button> -->
            
            <nav id="menu-mobile" class="headerInfo">
                <a href="../view/reserva.php"> Reserve </a>
                <a href="../view/reserva.php"> Cardápio </a>
                <a href="../view/reserva.php"> Sobre nós </a>
                
                <div class="carrinhoElements">
                    <button type="button" class='carrinho'><i class="bi bi-cart4"></i></button>
                    <p class="qntCarrinho">0</p>
                </div>
            </nav>

        </div>
    </header>
    <script src="<?php echo BASE;?>js/cabecalho.js"></script>
</body>
</html>