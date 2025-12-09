<div class="container">

    <?php if ($session->get('logged_id')): ?>
        <p>
            Bem-vindo(a) à doceria, <?= $session->get('nome') ?>!
            <a href="/Usuario/logout">Sair</a>
        </p>
    <?php endif; ?>

    <!-- Carregar bolos da tabela -->
    <?php if (!empty($Doceria)): ?>
        <?php foreach ($Doceria as $bolo): ?>
            <div class="card my-5">

                <div class="card-body">

                    <!-- Nome do bolo -->
                    <h3><?= $bolo['Nome']; ?></h3>

                    <!-- Sabor -->
                    <p><strong>Sabor:</strong> <?= $bolo['Sabor']; ?></p>

                    <!-- Peso -->
                    <p><strong>Peso:</strong> <?= $bolo['Peso']; ?> kg</p>

                    <!-- Preço -->
                    <p><strong>Preço:</strong> R$ <?= number_format($bolo['Preco'], 2, ',', '.'); ?></p>

                    <!-- Imagem, se existir -->
                    <?php if (!empty($bolo['Imagem'])): ?>
                        <img src="/imagem/bolos/<?= $bolo['Imagem']; ?>" 
                             alt="Imagem do bolo" 
                             class="img-fluid mt-3" 
                             style="max-width:300px;">
                    <?php endif; ?>

                </div>

                <div class="card-footer">
                    <!-- Link para detalhes do bolo -->
                    <a href="/item/<?= $bolo['ID_Bolos']; ?>" class="btn btn-success">
                        Saiba mais
                    </a>
                </div>

            </div>
        <?php endforeach; ?>

    <?php else: ?>
        <h3>Sem Bolos Cadastrados</h3>
        <p>No momento não há bolos disponíveis.</p>
    <?php endif; ?>
</div>
