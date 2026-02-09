<?php

if (isset($_GET['ret'])) {
    $ret = $_GET['ret'];
}

if (isset($ret)) {

    switch ($ret) {
        case 0;
            echo '<div class="alert alert-warning">
                    Preencher o(s) campo(s) obrigatório(s)!
                </div>';
            break;

        case 1:
            echo '<div class="alert alert-success">
                    Ação realizada com sucesso!
                  </div>';
            break;

        case -1:
            echo '<div class="alert alert-danger">
                    Ocorreu um erro na operação, tente mais tarde!
                  </div>';
            break;
        case -2:
            echo '<div class="alert alert-danger">
                    A senha deve conter no mínimo 6 caeacteres!
                 </div>';
            break;
        case -3:
            echo '<div class="alert alert-danger">
                    As senhas devem ser iguais!
                 </div>';
            break;
        case -4:
            echo '<div class="alert alert-danger">
                    O registro náo poderá ser excluído, pois está em uso!
                 </div>';
            break;
        case -5:
            echo '<div class="alert alert-info">
                    Não existe resultado para esta busca!
                 </div>';
            break;
        case -6:
            echo '<div class="alert alert-danger">
                    E-mail já cadastrado no sistema. Informe outro e-mail!
                 </div>';
            break;
        case -7:
            echo '<div class="alert alert-danger">
                    Usuário não encontrado!
                 </div>';
            break;


        default:
            echo '<div class="alert alert-danger">
                    Este retorno é desconhecido! Retorno recebido: ' . $ret . '
                 </div>';
            break;
    }
}
