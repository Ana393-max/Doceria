<div class="container">
    <?php if($session->get('logged_in')): ?>
        <p>Bem-vindo(a) à doceria, <?=$session->get('nome')?>! 
            <a href="/Usuario/logout">Sair</a>
        </p>
    <?php endif;?>

    <!-- Carregar conteúdo da tabela Bolos -->
    <a href="<?= base_url('/home/inserir') ?>" class="btn btn-primary">Adicionar Conteúdo</a>

    <?php if (!empty($Doceria)): ?>
        <?php foreach ($Doceria as $bolos_item): ?>
            <div class="card my-5">
                <div class="card-body">
                    <h3><?= $bolos_item['Nome']; ?></h3>
                </div>

                <div class="card-footer">
                    <!-- Saiba mais -->
                    <a href="<?= base_url('home/item/'.$bolos_item['ID_Bolo']); ?>" 
                       class="btn btn-success">Saiba mais</a>

                    <!-- Editar -->
                    <a href="<?= base_url('home/editar/'.$bolos_item['ID_Bolo']); ?>" 
                       class="btn btn-warning">Editar</a>

                    <!-- Excluir -->
                    <a href="<?= base_url('home/excluir/'.$bolos_item['ID_Bolo']); ?>" 
                       class="btn btn-danger">Excluir</a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <h3>Sem Conteúdo</h3>
        <p>Não existe bolo cadastrado.</p>
    <?php endif; ?>
</div>
