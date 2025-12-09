<div class="container">
    <!-- Caixa de diálogo para erros de validação -->
    <?php if (!empty(\Config\Services::validation()->getErrors())): ?>
        <div class="alert alert-primary my-3">
            <?= \Config\Services::validation()->listErrors(); ?>
        </div>
    <?php endif; ?>

    <!-- Formulário para cadastro de bolos -->
    <form action="<?= base_url('/gravar'); ?>" method="post" enctype="multipart/form-data">
        
        <div class="form-group">
            <label for="Nome">Nome do Bolo</label>
            <input type="text" class="form-control" name="Nome" 
                   placeholder="Ex: Bolo de Chocolate"
                   value="<?= isset($bolo['Nome']) ? $bolo['Nome'] : set_value('Nome') ?>"/>
        </div>

        <div class="form-group">
            <label for="Sabor">Sabor</label>
            <input type="text" class="form-control" name="Sabor"
                   placeholder="Ex: Chocolate, Morango, Baunilha"
                   value="<?= isset($bolo['Sabor']) ? $bolo['Sabor'] : set_value('Sabor') ?>"/>
        </div>

        <div class="form-group">
            <label for="Peso">Peso (em kg)</label>
            <input type="number" step="0.1" class="form-control" name="Peso"
                   placeholder="Ex: 1.5"
                   value="<?= isset($bolo['Peso']) ? $bolo['Peso'] : set_value('Peso') ?>"/>
        </div>

        <div class="form-group">
            <label for="Preco">Preço (R$)</label>
            <input type="number" step="0.01" class="form-control" name="Preco"
                   placeholder="Ex: 45.90"
                   value="<?= isset($bolo['Preco']) ? $bolo['Preco'] : set_value('Preco') ?>"/>
        </div>

        <div class="form-group">
            <label for="imagem">Imagem</label><br>
            <input type="file" name="imagem"/>
        </div>

        <!-- hidden variável oculta para salvar id -->
        <input type="hidden" name="id" value="<?= isset($bolo['ID_Bolo']) ? $bolo['ID_Bolo'] : '' ?>"/>

        <div class="card my-3">
            <div class="card-footer text-left">
                <input type="submit" name="submit" class="btn btn-success" value="Salvar"/>
                <a href="javascript:history.back()" class="btn btn-secondary">Voltar</a>
            </div>
        </div>
    </form>
</div>
