<?php

    define('HOST', 'localhost');
    define('DATABASENAME', 'db_produtos');
    define('USER', 'root');
    define('PASSWORD', 'root');

    class Connect{
        protected $connection;

        function __construct()
        {
            $this->connectDatabase();
        }

        function connectDatabase()
        {
            try
            {
                $this->connection = new PDO('pgsql:host='.HOST.';dbname='.DATABASENAME, USER, PASSWORD);
            }
            catch (PDOException $e)
            {
                echo "Erro! ".$e->getMessage();
                die();
            }
        }
    }

    $testeConnect = new Connect();
?>