<div class="container">
    <div class="card my-3">
        <div class="card-body">

            <!-- Imagem -->
            <img src="/imagem/bolos/<?= isset($Doceria['Imagem']) ? $Doceria['Imagem'] : 'default.png'; ?>" 
            class="img-fluid col-md-6 offset-md-3">


            <!-- Informações -->
            <h3><?= $Doceria['Nome']; ?></h3>
            <p><strong>Sabor:</strong> <?= $Doceria['Sabor']; ?></p>
            <p><strong>Peso:</strong> <?= $Doceria['Peso']; ?> kg</p>
            <p><strong>Preço:</strong> 
               R$ <?= number_format($Doceria['Preco'], 2, ',', '.'); ?>
            </p>

        </div>

        <div class="card-footer">
            <a href="javascript:history.back()" class="btn btn-primary">Voltar</a>
        </div>
    </div>
</div>
