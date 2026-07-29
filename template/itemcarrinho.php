<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../styles/itemcarrinho.css">
</head>
<body>
    <div class="adicionado">
        <div class="localimagem">
            <img src="../image/pizza-portuguesa.jpg" alt="Foto do produto" class="fotocarrinho">
        </div>
        <div class="informacoescarrinho">
            <h3 class="nomeproduto">Nome do Lanche</h3>
            <p class="observacao">Observações sobre o pedido</p>
            <div class="areapreco">
                <p class="preco">R$63,90</p>
                <div class="areaquantidade">
                    <button type="button" class="botaomenos" data-id="0">-</button>
                    <input type="number" id="quantidade_0" value="1" min="0" readonly class='quantidade'>
                    <button type="button" class="botaomais" data-id="0">+</button>
                </div>
            </div>
        </div>
    </div>
    <script src="../js/carrinho.js"></script>
</body>
</html>