<link rel="stylesheet" href="<?php echo BASE; ?>styles/header2.css">
<body>
    <header class="header">
        <div class="headerTotal">
            <div class="logo-header">
                <img class="logo" alt="logo" src="<?php echo BASE;?>image/logo.png">
            </div>

            <div class="statusLojaHeader">
                <button type="button" id='aberto' class='abrirLoja aberto'>Aberto</button>
            </div>
                
            <button type="button" id="botao-hamburguer" class="botao-hamburguer">
                <i class="bi bi-list"></i>
            </button>
            
            <nav id="menu-mobile" class="headerInfo">
                <a href="../view/reserva.php"> Reserve </a>
                <a href="../index.php"> Cardápio </a>
                <a href="../view/reserva.php"> Sobre nós </a>
                
                <div class="carrinhoElements">
                    <a href='./view/carrinho.php' class='carrinho'><i class="bi bi-cart4"></i></a>
                    <p class="qntCarrinho">0</p>
                </div>
            </nav>

        </div>
    </header>
    <script src="<?php echo BASE;?>js/cabecalho.js"></script>
