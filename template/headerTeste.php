<link rel="stylesheet" href="<?php echo BASE; ?>styles/headerTeste.css">
<body>
    <header class="headerTeste">
        <div class="headerTotalTeste">
            <div class="parteUm">
                <div class="logoH">
                    <img class="logo" alt="logo" src="<?php echo BASE;?>image/logo.png">
                </div>

                <div class="statusLojaH">
                    <button type="button" id='aberto' class='abrirLoja aberto'>Aberto</button>
                </div>
                    
               <!-- <button type="button" id="botao-hamburguer" class="botao-hamburguerH">
                    <i class="bi bi-list"></i>
                </button> -->
            </div>   

            <div class="parteDois">
                <nav id="menu-mobile" class="headerInf">
                    <a href="../view/reserva.php"> Reserve </a>
                    <a href="../index.php"> Cardápio </a>
                    <a href="../view/reserva.php"> Sobre nós </a>
                    
                    <div class="carrinhoElementos">
                        <a href='./view/carrinho.php' class='carrinho'><i class="bi bi-cart4"></i></a>
                        <p class="qntCarrinho">0</p>
                    </div>
                </nav>
            </div>

        </div>
    </header>
    <script src="<?php echo BASE;?>js/cabecalho.js"></script>
