<?php
class Testimonio extends Orm {
    public function __construct(PDO $conexion)
    {
        parent::__construct('tes_id', 'testimonios', $conexion);
    }
}
?>