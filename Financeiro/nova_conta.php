<?php
require_once '../DAO/ContaDAO.php';

if (isset($_POST['btnGravar'])) {
    $banco = $_POST['banco'];
    $agencia = $_POST['agencia'];
    $numero = $_POST['numero'];
    $saldo = $_POST['saldo'];

    $objdao = new ContaDAO();

    $ret = $objdao->CadastrarConta($banco, $agencia, $numero, $saldo);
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
                        <h2>Nova Conta</h2>
                        <h5>Aqui você poderá cadastrar todas as suas contas</h5>
                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="nova_conta.php" method="post">
                    <div class="form-group">
                        <label>Nome do banco</label>
                        <input class="form-control" name="banco" id="banco" placeholder="Digite o nome do banco" />
                    </div>
                    <div class="form-group">
                        <label>Agência</label>
                        <input class="form-control" name="agencia" id="agencia" placeholder="Digite a agência" />
                    </div>
                    <div class="form-group">
                        <label>Numero da conta</label>
                        <input class="form-control" name="numero" id="numero" placeholder="Digite o numero da conta" />
                    </div>
                    <div class="form-group">
                        <label>Saldo</label>
                        <input class="form-control" name="saldo" id="saldo" placeholder="Digite o saldo" />
                    </div>
                    <button type="submit" name="btnGravar" onclick="return validarConta()" class="btn btn-success">Gravar</button>
                </form>

            </div>
            <!-- /. PAGE INNER  -->
        </div>
        <!-- /. PAGE WRAPPER  -->
    </div>
</body>

</html>