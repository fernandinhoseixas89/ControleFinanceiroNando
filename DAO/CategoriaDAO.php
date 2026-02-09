<?php

require_once "Conexao.php";
require_once "UtilDAO.php";

class CategoriaDAO extends Conexao
{
    public function CadastrarCategoria($nome)
    {
        if (trim($nome) == '') {
            return 0;
        }

        // 1° passo: criar uma variavel que recebera o metodo de conexao
        $conexao = parent::retornarConexao();

        // 2° passo: criar uma variavel que recebera o comando SQL
        $comando_sql1 = 'insert into tb_categoria 
                         (nome_categoria, id_usuario) 
                         values (?, ?);';

        // 3° passo: criar obejto que leva o sceipt para o banco de dados
        $sql = new PDOStatement();

        // 4° Passo: Criar um obj que será config. e levado no BD para ser executado
        $sql = $conexao->prepare($comando_sql1);

        // 5° Passo: Colocar dentro do obj $sql a conexão para executar o comando
        $sql->bindValue(1, $nome);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        try {
            $sql->execute();

            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();
            return -1;
        }

        // Continua
    }

    public function ConsultarCategoria()
    {
        $conexao = parent::retornarConexao();

        $comando_sql = 'select id_categoria,
                               nome_categoria
                         from tb_categoria
                        where id_usuario = ? order by nome_categoria ASC';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, UtilDAO::CodigoLogado());

        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        return $sql->fetchAll();
    }

    public function DetalharCategoria($idCategoria)
    {
        $conexao = parent::retornarConexao();
        $comando_sql = 'select id_categoria,
                               nome_categoria
                             from tb_categoria
                            where id_categoria = ?
                              and id_usuario = ?';

        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $idCategoria);
        $sql->bindValue(2, UtilDAO::CodigoLogado());

        $sql->setFetchMode(PDO::FETCH_ASSOC);

        $sql->execute();

        return $sql->fetchAll();
    }

    public function AlterarCategoria($nome, $idCategoria)
    {
        if (trim($nome) == '' || $idCategoria == '') {
            return 0;
        }

        $conexao = parent::retornarConexao();
        $comando_sql = 'update tb_categoria
                           set nome_categoria = ?
                        where id_categoria = ?
                          and id_usuario = ?';
        $sql = new PDOStatement();
        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $nome);
        $sql->bindValue(2, $idCategoria);
        $sql->bindValue(3, UtilDAO::CodigoLogado());

        try {

            $sql->execute();
            return 1;
        } catch (Exception $ex) {
            echo $ex->getMessage();
            return -1;
        }
    }
    public function ExcluirCategoria($idCategoria)
    {

        if ($idCategoria == '') {
            return 0;
        }

        $conexao = parent::retornarConexao();

        $comando_sql = 'delete from tb_categoria
                              where id_categoria = ?
                                and id_usuario = ?';

        $sql = new PDOStatement();

        $sql = $conexao->prepare($comando_sql);

        $sql->bindValue(1, $idCategoria);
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
