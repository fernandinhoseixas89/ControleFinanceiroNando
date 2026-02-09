<?php

class UtilDAO
{

    private static function IniciarSessão()
    {
        if (isset($_SESSION))
            session_start();
    }

    public static function CriarSessão($cod, $nome)
    {

        self::IniciarSessão();
        $_SESSION['cod'] = $cod;
        $_SESSION['nome'] = $nome;
    }

    public static function AtualizarSessao($novo_nome) {
        
    }
    // retorna do BD o id do usuario
    public static function CodigoLogado()
    {
        self::IniciarSessão();
        return $_SESSION['cod'];
    }

    public static function NomeLogado(){
        self::IniciarSessão();
        return $_SESSION['nome'];
    }

    public static function Deslogar()
    {
        self::IniciarSessão();
        unset($_SESSION['cod']);
         unset($_SESSION['nome']);

        header('location:login.php');
        exit;
    }

    public static function VerificarLogado()
    {
        self::IniciarSessão();

        if (!isset($_SESSION['cod']) || $_SESSION['cdo'] == '') {
            header('location:login.php');
            exit;
        }
    }

    public static function MostrarArray($array)
    {
        echo '<pre>';
        print_r($array);
        echo '</pre>';
    }
}
