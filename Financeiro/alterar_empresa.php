<?php

require_once '../DAO/EmpresaDAO.php';

$dao = new EmpresaDAO();

if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {
    $idEmpresa = $_GET['cod'];

    $dados = $dao->DetalharEmpresa($idEmpresa);

    if (count($dados) == 0) {
        header('location:consultar_empresa.php');
        exit;
    }
} else if (isset($_POST['btnSalvar'])) {
    $idEmpresa = $_POST['cod'];
    $nome = $_POST['nome'];
    $telefone = trim($_POST['tel']);
    $endereco = trim($_POST['end']);

    $ret = $dao->AlterarEmpresa($nome, $telefone, $endereco, $idEmpresa);

    header('location:consultar_empresa.php?ret=' . $ret);
    exit;

} else if (isset($_POST['btnExcluir'])) {
    $idEmpresa = $_POST['cod'];

    $ret = $dao->ExcluirEmpresa($idEmpresa);

    header('location:consultar_empresa.php?ret=' . $ret);
    exit;
    
} else {
    header('location:consultar_empresa.php');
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
        include_once '_menu.php';
        ?>

        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <?php include_once '_msg.php' ?>
                        <h2>Alterar Empresa</h2>
                        <h5>Aqui você poderá alterar suas empresas</h5>
                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="alterar_empresa.php" method="post">
                    <input type="hidden" name="cod" value="<?= $dados[0]['id_empresa'] ?>">
                    <div class="form-group">
                        <label>Nome da empresa*</label>
                        <input class="form-control" name="nome" id="nome" value="<?= $dados[0]['nome_empresa'] ?>" placeholder="Digite o nome da empresa" />
                    </div>
                    <div class="form-group">
                        <label>Telefone</label>
                        <input class="form-control" name="tel" value="<?= $dados[0]['telefone_empresa'] ?>" placeholder="Digite o telefone (opcional)" />
                    </div>
                    <div class="form-group">
                        <label>Endereço</label>
                        <input class="form-control" name="end" value="<?= $dados[0]['endereco_empresa'] ?>" placeholder="Digite o endereço (opcional)" />
                    </div>
                    <button type="submit" class="btn btn-success" name="btnSalvar" onclick="return validarEmpresa()">Gravar</button>
                    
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
                                    <span>Deseja realmente excluir a empresa: <b><?= $dados[0]['nome_empresa'] ?>?</b> </span>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                    <button class="btn btn-danger" name="btnExcluir">Sim</button>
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