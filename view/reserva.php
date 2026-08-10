<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" href="../image/logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../styles/reserva.css">
    <title>Reserva - Disabore Gourmet</title>
</head>
<body>
    <?php
        include_once('../view/link.php');
        include_once('../template/header2.php');
        include_once('../template/util2.php');
    ?>
    <div class="reserva-body">
        <div class="reserva-labels">
            <div class="reserva-texto">
                <h1> Reserve uma mesa </h1>
                <p> As reservas são realizadas mediante um pedido mínimo de R$ 100,00 por mesa. </p>
            </div>
            <form class="reserva-form" action="#" method="POST">

                    <div class="linha">
                        <div class="campo">
                            <label for="data">Data</label>
                            <input type="date" id="data" name="data" required>
                        </div>

                        <div class="campo">
                            <label for="horario">Horário</label>
                            <select id="horario" name="horario" required>
                                <option value="" disabled selected>Selecione</option>
                                <option value="18:00">18:00</option>
                                <option value="18:30">18:30</option>
                                <option value="19:00">19:00</option>
                                <option value="19:30">19:30</option>
                                <option value="20:00">20:00</option>
                                <option value="20:30">20:30</option>
                                <option value="21:00">21:00</option>
                                <option value="21:30">21:30</option>
                            </select>
                        </div>
                    </div>

                    <div class="linha">
                        <div class="campo">
                            <label for="nome">Nome</label>
                            <input type="text" id="nome" name="nome"
                                placeholder="Seu nome" required>
                        </div>

                        <div class="campo">
                            <label for="sobrenome">Sobrenome</label>
                            <input type="text" id="sobrenome" name="sobrenome"
                                placeholder="Seu sobrenome" required>
                        </div>
                    </div>


                    <div class="linha">
                    <div class="campo">
                        <label for="pessoas">Quantidade de pessoas</label>

                        <select id="pessoas" name="pessoas" required>
                            <option value="" disabled selected>Selecione</option>
                            <option value="1">1 pessoa</option>
                            <option value="2">2 pessoas</option>
                            <option value="3">3 pessoas</option>
                            <option value="4">4 pessoas</option>
                            <option value="5">5 pessoas</option>
                            <option value="6">6 pessoas</option>
                            <option value="7">7 pessoas</option>
                            <option value="8">8 pessoas</option>
                            <option value="mais">Mais de 8 pessoas</option>
                        </select>
                    </div>

                        <div class="campo">
                            <label for="telefone">Telefone</label>
                            <input type="tel" id="telefone" name="telefone"
                                placeholder="(00) 00000-0000" required>
                        </div>

                    </div>

                    <div class="linha">
                        <div class="campo">
                            <label for="observacao">Observações</label>

                            <textarea id="observacao" name="observacao"
                                    placeholder="Alguma observação sobre sua reserva?"></textarea>
                        </div>
                    </div>


                    <button class="botao-reserva" type="submit">
                        Reservar mesa
                    </button>
                </form>
            </section>
        </div>

        <section class="reserva-imagem">
            <img src="../img/pizza-reserva.png" alt="Pizza da Disabore Gourmet">
        </section>

    </div>

    <?php
        include_once('../template/footer.php');
    ?>
   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>