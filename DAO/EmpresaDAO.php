<?php

require_once 'Conexao.php';
require_once 'UtilDAO.php';

class EmpresaDAO extends Conexao
{
    public function CadastrarEmpresa($nome, $tel, $end)
    {
        if (trim($nome) == '') {
            return 0;
        }

        $conexao = parent::RetornarConexao();

        $comando_sql1 = 'insert into tb_empresa (nome_empresa, telefone_empresa, endereco_empresa, id_usuario) values (?, ?, ?, ?)';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql1);

        $i = 1;
        $sql->bindValue($i++, $nome);
        $sql->bindValue($i++, $tel);
        $sql->bindValue($i++, $end);
        $sql->bindValue($i++, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();

            return -1;
        }
    }

    public function ConsultarEmpresa()
    {
        $conexao = parent::retornarConexao();

        $comando_sql = 'select id_empresa,
								  nome_empresa,
                                  telefone_empresa,
                                  endereco_empresa
						     from tb_empresa
							where id_usuario = ? order by nome_empresa ASC';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, UtilDAO::CodigoLogado());

        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        return $sql->fetchAll();
    }

    public function DetalharEmpresa($idEmpresa)
    {
        $conexao = parent::retornarConexao();

        $comando_sql = 'select id_empresa,
								  nome_empresa,
                                  telefone_empresa,
                                  endereco_empresa
						     from tb_empresa
							where id_empresa = ?
                              and id_usuario = ? order by banco_conta';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $idEmpresa);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        return $sql->fetchAll();
    }

    public function AlterarEmpresa($nome, $tel, $end, $idEmpresa)
    {
        if (trim($nome) == '' || trim($idEmpresa) == '') {
            return 0;
        }

        $conexao = parent::RetornarConexao();

        $comando_sql1 = 'update tb_empresa
                           set  nome_empresa = ?,
							    telefone_empresa = ?,
                                endereco_empresa = ?
						  where id_empresa = ?
                            and id_usuario = ?';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql1);

        $i = 1;
        $sql->bindValue($i++, $nome);
        $sql->bindValue($i++, $tel);
        $sql->bindValue($i++, $end);
        $sql->bindValue($i++, $idEmpresa);
        $sql->bindValue($i++, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();

            return -1;
        }
    }

    public function ExcluirEmpresa($idEmpresa)
    {

        if ($idEmpresa == '') {
            return 0;
        }

        $conexao = parent::retornarConexao();

        $comando_sql = 'delete from tb_empresa
                              where id_empresa = ?
                                and id_usuario = ?';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $idEmpresa);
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
