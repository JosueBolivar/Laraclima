<?php
class Database
{
    private $conexion;
    public function __construct()
    {
        $db = "laraclimadb";
        $user = "root";
        $pass = "";

        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ];

        $this->conexion = new PDO("mysql:host=localhost;dbname=$db;charset=utf8", $user, $pass, $options);        
        $this->conexion->exec("SET CHARACTER SET UTF8");
    }

    public function getConnection()
    {
        return $this->conexion;
    }

    public function closeConnection()
    {
        $this->conexion = null;
    }    
}
?>