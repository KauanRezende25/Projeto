document.addEventListener('DOMContentLoaded', () => 
{
    const alterarValor = (botao, mudanca) => 
    {
        const idProduto = botao.getAttribute('data-id')
        const input = document.getElementById('quantidade_' + idProduto)

        if (input) 
        {
            let atual = parseInt(input.value) || 1
            let novoValor = atual + mudanca
            const min = parseInt(input.getAttribute('min')) || 1

            if (novoValor >= min) 
            {
                input.value = novoValor
            }
        }
    }

    document.querySelectorAll('.botaomenos').forEach((btn) => 
    {
        btn.addEventListener('click', () => alterarValor(btn, -1))
    })

    document.querySelectorAll('.botaomais').forEach((btn) => 
    {
        btn.addEventListener('click', () => alterarValor(btn, 1))
    })
})