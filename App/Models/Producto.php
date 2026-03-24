<?php
class Producto extends Orm {
    public function __construct(PDO $conexion)
    {
        parent::__construct('prod_id', 'productos', $conexion);
    }
}
?>