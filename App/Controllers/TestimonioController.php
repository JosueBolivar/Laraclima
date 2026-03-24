<?php
    require_once(__DIR__ . '/../Models/Testimonio.php');
    class TestimonioController extends Controller 
    {
        private $testimonioModel;
        public function __construct(PDO $coneccion) {
            $this->testimonioModel = new Testimonio($coneccion);
        }

        public function home(){
            $this->render('testimonio',[], 'site');
        }

        public function new(){
            $this->render('testimonioNew',[], 'site');
        }

        public function table(){
            $res = new Result();

            // Página actual (por defecto 1)
            $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

            // Seguridad básica
            if ($page < 1) {
                $page = 1;
            }

            // Registros por página
            $perPage = 5;
            $testimonios = $this->testimonioModel->paginate($page, $perPage);

            $res->success = true;
            $res->result = $testimonios;

            echo json_encode($res);                    
        }
    }    
?>