<?php
require_once '../DAO/CategoriaDAO.php';

$dao = new CategoriaDAO();

if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {
    $idCategoria = trim($_GET['cod']);

    $dados = $dao->DetalharCategoria($idCategoria);

    if (count($dados) == 0) {
        header('location:consultar_categoria.php');
        exit;
    }
    // UtilDAO::MostrarArray($dados);
} else if (isset($_POST['btnSalvar'])) {
    $idCategoria = $_POST['cod'];
    $nomeCategoria = $_POST['nome'];


    $ret = $dao->AlterarCategoria($nomeCategoria, $idCategoria);

    header('location:consultar_categoria.php?ret=' . $ret);
    exit;
} else if (isset($_POST['btnExcluir'])) {
    $idCategoria = $_POST['cod'];

    $ret = $dao->ExcluirCategoria($idCategoria);

    header('location:consultar_categoria.php?ret=' . $ret);
    exit;
} else {
    header('location:consultar_categoria.php');
    exit;
}

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">

<?php include_once '_head.php' ?>

<body>
    <div id="wrapper">
        <?php
        include_once '_topo.php';
        include_once '_menu.php'
        ?>

        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">

                        <?php include_once '_msg.php' ?>

                        <h2>Alterar Categoria</h2>
                        <h5>Aqui você poderá alterar ou excluir suas categorias</h5>

                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />

                <form action="alterar_categoria.php" method="post">
                    <input type="hidden" name="cod" value="<?= $dados[0]['id_categoria'] ?>">
                    <div class="form-group">
                        <label>Nome da categoria</label>
                        <input class="form-control" name="nome" id="nome" value="<?= $dados[0]['nome_categoria'] ?>" placeholder="Digite o nome da categoria. Exemplo: conta de luz" maxlength="35" />
                    </div>
                    <button type="submit" name="btnSalvar" class="btn btn-success" onclick="return validarCategoria()">Gravar</button>


                    <!-- Abre a modal  data-target tem que ser o mesmo que o id da modal-->
                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modalExcluir">Excluir</button>
                    <div class="modal fade" id="modalExcluir" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h4 class="modal-title" id="myModalLabel">Confirmação de exclusão</h4>
                                </div>
                                <div class="modal-body">
                                    <span>Deseja realmente excluir a categoria: <b><?= $dados[0]['nome_categoria'] ?>?</b> </span>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                    <button class="btn btn-primary" name="btnExcluir">Sim</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Encerra a modal -->
                </form>
            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
</body>

</html>