<?php

require_once 'Conexao.php';
require_once 'UtilDAO.php';

class ContaDAO extends Conexao
{
    public function CadastrarConta($banco, $agencia, $numero, $saldo)
    {
        if (trim($banco) == '' || trim($agencia) == '' || trim($numero) == '' || trim($saldo) == '')
            return 0;

        $conexao = parent::retornarConexao();

        $comando_sql = 'insert into tb_conta (banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario) values (?, ?, ?, ?, ?)';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $banco);
        $sql->bindValue(2, $agencia);
        $sql->bindValue(3, $numero);
        $sql->bindValue(4, $saldo);
        $sql->bindValue(5, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();

            return -1;
        }
    }

    public function ConsultarConta()
    {
        $conexao = parent::retornarConexao();

        $comando_sql = 'select id_conta,
						       banco_conta,
                               agencia_conta,
                               numero_conta,
                               saldo_conta
						  from tb_conta
						 where id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, UtilDAO::CodigoLogado());

        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        return $sql->fetchAll();
    }

    public function DetalharConta($idconta)
    {
        $conexao = parent::retornarConexao();

        $comando_sql = 'select id_conta,
							   banco_conta,
                               agencia_conta,
                               numero_conta,
                               saldo_conta
						  from tb_conta
						 where id_conta = ?
                           and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $idconta);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        return $sql->fetchAll();
    }

    public function AlterarConta($banco, $agencia, $numero, $saldo, $idconta)
    {
        if (trim($banco) == '' || trim($agencia) == '' || trim($numero) == '' || trim($saldo) == '' || $idconta == '') {
            return 0;
        }

        $conexao = parent::RetornarConexao();

        $comando_sql1 = 'update tb_conta
						    set banco_conta = ?,
                                agencia_conta = ?,
                                numero_conta = ?,
                                saldo_conta = ?
						  where id_conta = ?
						    and id_usuario = ?';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql1);

        $i = 1;
        $sql->bindValue($i++, $banco);
        $sql->bindValue($i++, $agencia);
        $sql->bindValue($i++, $numero);
        $sql->bindValue($i++, $saldo);
        $sql->bindValue($i++, $idconta);
        $sql->bindValue($i++, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();

            return -1;
        }
    }

    public function ExcluirConta($idconta)
    {

        if ($idconta == '') {
            return 0;
        }

        $conexao = parent::retornarConexao();

        $comando_sql = 'delete from tb_conta
                              where id_conta = ?
                                and id_usuario = ?';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $idconta);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();

            return -4;
        }
    }
}
