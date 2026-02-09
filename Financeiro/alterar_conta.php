<?php

require_once '../DAO/ContaDAO.php';

$dao = new ContaDAO();

if (isset($_GET['cod']) && is_numeric($_GET['cod'])) {

    $idconta = $_GET['cod'];

    $dados = $dao->DetalharConta($idconta);

    if (count($dados) == 0) {
        header('location:consultar_conta.php');
        exit;
    }
} else if (isset($_POST['btnSalvar'])) {
    $idconta = $_POST['cod'];
    $banco = $_POST['banco'];
    $agencia = $_POST['agencia'];
    $numero = $_POST['numero'];
    $saldo = $_POST['saldo'];

    $ret = $dao->AlterarConta($banco, $agencia, $numero, $saldo, $idconta);

    header('location:consultar_conta.php?ret=' . $ret);
    exit;
} else if (isset($_POST['btnExcluir'])) {
    $idconta = $_POST['cod'];

    $ret = $dao->ExcluirConta($idconta);

    header('location:consultar_conta.php?ret=' . $ret);
    exit;
} else {

    header('location:consultar_conta.php');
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
                        <h2>Alterar Conta</h2>
                        <h5>Aqui você poderá alterar suas contas</h5>
                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="alterar_conta.php" method="post">
                    <input type="hidden" name="cod" value="<?= $dados[0]['id_conta'] ?>">
                    <div class="form-group">
                        <label>Nome do banco</label>
                        <input class="form-control" name="banco" id="banco" value="<?= $dados[0]['banco_conta'] ?>" placeholder="Digite o nome do banco" />
                    </div>
                    <div class="form-group">
                        <label>Agência</label>
                        <input class="form-control" name="agencia" id="agencia" value="<?= $dados[0]['agencia_conta'] ?>" placeholder="Digite a agência" />
                    </div>
                    <div class="form-group">
                        <label>Número da conta</label>
                        <input class="form-control" name="numero" id="numero" value="<?= $dados[0]['numero_conta'] ?>" placeholder="Digite o número da conta" />
                    </div>
                    <div class="form-group">
                        <label>Saldo</label>
                        <input class="form-control" name="saldo" id="saldo" value="<?= $dados[0]['saldo_conta'] ?>" placeholder="Digite o saldo" />
                    </div>
                    <button type="submit" class="btn btn-success" name="btnSalvar" onclick="return validarConta()">Gravar</button>

                    <!-- Abre a modal  data-target tem que ser o mesmo que o id da modal-->
                    <button type="button" class="btn btn-danger" data-toggle="modal" data-target="#modalExcluir">Excluir</button>
                    <div class="modal fade" id="modalExcluir" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h4 class="modal-title" id="myModalLabel">Confirmação de exclusão:</h4>
                                </div>
                                <div class="modal-body">
                                    <span>Deseja realmente excluir a conta:</span>
                                    <p><b>Bnaco: <?= $dados[0]['banco_conta'] ?> / Agência: <?= $dados[0]['agencia_conta'] ?> - Número: <?= $dados[0]['numero_conta'] ?> ?</b></p>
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