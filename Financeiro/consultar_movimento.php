<?php

require_once '../DAO/MovimentoDAO.php';

$tipo = '';

$dao = new MovimentoDAO();

if (isset($_POST['btnPesquisar'])) {
    $tipo = $_POST['tipo'];
    $dtInicial = $_POST['dtInicial'];
    $dtFinal = $_POST['dtFinal'];

    $movs = $dao->FiltrarMovimento($tipo, $dtInicial, $dtFinal);

    if (count($movs) == 0) {
        $ret = -5;
    }
} else if (isset($_POST['btnExcluir'])) {
    $idMov = $_POST['idMov'];
    $idConta = $_POST['idConta'];
    $tipo = $_POST['tipo'];
    $valor = $_POST['valor'];

    $ret = $dao->ExcluirMovimento($idMov, $idConta, $valor, $tipo);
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
                        <h2>Consultar Movimento</h2>
                        <h5>Consulte todos os movimentos em um determinado período</h5>
                    </div>
                </div>
                <!-- /. ROW  -->
                <hr />
                <form action="consultar_movimento.php" method="post">
                    <div class="form-group">
                        <label>Tipo de movimento</label>
                        <select class="form-control" name="tipo">
                            <option value="0">TODOS</option>
                            <option value="1" <?= $tipo == 1 ? 'selected' : '' ?>>Entrada</option>
                            <option value="2" <?= $tipo == 2 ? 'selected' : '' ?>>Saída</option>
                        </select>
                    </div>

                    <div class="row">
                        <div class="form-group col-md-6">
                            <label>Data inicial</label>
                            <input type="date" class="form-control" name="dtInicial" id="dtInicial" value="<?= isset($dtInicial) ? $dtInicial : '' ?>" />
                        </div>
                        <div class="form-group col-md-6">
                            <label>Data final</label>
                            <input type="date" class="form-control" name="dtFinal" id="dtFinal" value="<?= isset($dtFinal) ? $dtFinal : '' ?>" />
                        </div>
                    </div>

                    <div style="text-align: center;margin-top:10px auto 10px auto"> <!-- TOP (EM CIMA) - RIGHT (direito) - BOTTON (abaixo) - LEFT (esquerdo) -->

                        <button type="submit" class="btn btn-info" name="btnPesquisar" onclick="return validarConsultaPeriodo()">Pesquisar</button>
                    </div>
                </form>

                <?php if (isset($movs) && count($movs) > 0) { ?>
                    <div class="row">
                        <div class="col-md-12">
                            <!-- Advanced Tables -->
                            <div class="panel panel-default">
                                <div class="panel-heading">
                                    Resultado Encontrado
                                </div>
                                <div class="panel-body">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-bordered table-hover" id="dataTables-example">
                                            <thead>
                                                <tr>
                                                    <th>Data</th>
                                                    <th>Tipo</th>
                                                    <th>Categoria</th>
                                                    <th>Empresa</th>
                                                    <th>Conta</th>
                                                    <th>Valor</th>
                                                    <th>Observação</th>
                                                    <th>Ação</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $total = 0;
                                                for ($i = 0; $i < count($movs); $i++) {

                                                    $valor_movimento = $movs[$i]['valor_movimento'];
                                                    $tipo_movimento = $movs[$i]['tipo_movimento'];

                                                    if ($tipo_movimento == 1) {
                                                        $total = $total + $valor_movimento;
                                                    } else {
                                                        $total = $total - $valor_movimento;
                                                    }


                                                ?>
                                                    <tr class="odd gradeX">
                                                        <td><?= $movs[$i]['data_movimento'] ?></td>
                                                        <td><?= $movs[$i]['tipo_movimento'] == 1 ? 'Entrada' : 'Saída' ?></td>
                                                        <td><?= $movs[$i]['nome_categoria'] ?></td>
                                                        <td><?= $movs[$i]['nome_empresa'] ?></td>
                                                        <td>Banco: <?= $movs[$i]['banco_conta'] ?> Ag. <?= $movs[$i]['agencia_conta'] ?> | Num. Conta: <?= $movs[$i]['numero_conta'] ?></td>
                                                        <td>R$ <?= number_format($movs[$i]['valor_movimento'], 2, ',', '.') ?></td>
                                                        <td><?= $movs[$i]['obs_movimento'] ?></td>
                                                        <td>
                                                            <!-- Abre a modal  data-target tem que ser o mesmo que o id da modal-->
                                                            <button type="button" class="btn btn-danger btn-xs" data-toggle="modal" data-target="#modalExcluir<?= $i ?>">Excluir</button>
                                                            <form method="post">
                                                                <input type="hidden" name="idMov" value="<?= $movs[$i]['id_movimento'] ?>">
                                                                <input type="hidden" name="idConta" value="<?= $movs[$i]['id_conta'] ?>">
                                                                <input type="hidden" name="tipo" value="<?= $movs[$i]['tipo_movimento'] ?>">
                                                                <input type="hidden" name="valor" value="<?= $movs[$i]['valor_movimento'] ?>">
                                                                <div class="modal fade" id="modalExcluir<?= $i ?>" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                                                    <div class="modal-dialog">
                                                                        <div class="modal-content">
                                                                            <div class="modal-header">
                                                                                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                                                                <h4 class="modal-title" id="myModalLabel">Confirmação de exclusão:</h4>
                                                                            </div>
                                                                            <div class="modal-body">
                                                                                <p><b>Deseja realmente excluir o movimento:</b></p>
                                                                                <span><b>Data movimento:</b> <?= $movs[$i]['data_movimento'] ?></span><br>
                                                                                <span><b>Tipo movimento:</b> <?= $movs[$i]['tipo_movimento'] == 1 ? 'Entrada' : 'Saída' ?></span><br>
                                                                                <span><b>Categotria:</b> <?= $movs[$i]['nome_categoria'] ?></span><br>
                                                                                <span><b>Empresa:</b> <?= $movs[$i]['nome_empresa'] ?></span><br>
                                                                                <span><b>Banco:</b> <?= $movs[$i]['banco_conta'] ?> <b>Ag.</b> <?= $movs[$i]['agencia_conta'] ?> | <b>Num. Conta:</b> <?= $movs[$i]['numero_conta'] ?></span><br>
                                                                                <span><b>Valor:</b> R$ <?= number_format($movs[$i]['valor_movimento'], 2, ',', '.') ?></span>
                                                                            </div>
                                                                            <div class="modal-footer">
                                                                                <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                                                                <button class="btn btn-danger" name="btnExcluir">Sim</button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </form>
                                                            <!-- Encerra a modal -->
                                                        </td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                        <div style="text-align: center;">
                                            <p style="font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;background-color:beige"><b>Total Consolidado: <span style="color:<?= $total < 0 ? 'red' : 'green' ?>">R$ <?= number_format($total, 2, ',', '.') ?></span></b></p>
                                        </div>
                                    </div>
                                    <!--End Advanced Tables -->
                                </div>
                            </div>
                        <?php } ?>
                        </div>
                        <!-- /. PAGE INNER  -->
                    </div>
                    <!-- /. PAGE WRAPPER  -->
            </div>
</body>

</html>