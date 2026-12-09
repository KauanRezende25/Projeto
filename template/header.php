<link rel="stylesheet" href="<?php echo BASE; ?>styles/header.css">
    <header class="cabecalho">
        <div class="cabecalhoTotal">
            
            <!-- BARRA SUPERIOR: Isola a logo e o hambúrguer para ficarem sempre alinhados na mesma linha -->
            <div class="barra-topo">
                <div class="botaoabrirlogo">
                    <div class="image">
                        <img class="logo" alt="logo" src="<?php echo BASE;?>image/logo.png">
                    </div>
                    <div class="statusLoja">
                        <button type="button" id='aberto' class='abrirLoja aberto'>Aberto</button>
                    </div>
                </div>
                
                <!-- STATUS DA LOJA: Fica logo abaixo da barra superior -->
                <button type="button" id="botao-hamburguer" class="botao-hamburguer">
                    <i class="bi bi-list"></i>
                </button>
            </div>
            

            <!-- MENU MOBILE: Quando abrir, ele vai se posicionar abaixo de tudo de forma limpa -->
            <nav id="menu-mobile" class="cabecalhoInfos">
                <button type="button" class='buttonsobrenos'>Cardápio</button>
                <button type="button" class='buttonsobrenos'>Sobre-Nós</button>
                <div class="carrinhoElements">
                    <button type="button" class='carrinho'><i class="bi bi-cart4"></i></button>
                    <p class="qntCarrinho">0</p>
                </div>
            </nav>

        </div>
    </header>
    <script src="<?php echo BASE;?>js/cabecalho.js"></script>
