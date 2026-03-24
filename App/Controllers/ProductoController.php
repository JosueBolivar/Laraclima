<?php
    require_once(__DIR__ . '/../Models/Producto.php');
    class ProductoController extends Controller 
    {
        private $productoModel;
        public function __construct(PDO $coneccion) {
            $this->productoModel = new Producto($coneccion);
        }

        public function home(){
            $this->render('producto',[], 'site');
        }

        public function new(){
            $this->render('productoNew',[], 'site');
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
            $productos = $this->productoModel->paginate($page, $perPage);

            $res->success = true;
            $res->result = $productos;

            echo json_encode($res);
        }

        public function tableFilter(){
            $res = new Result();            

            // Página actual (por defecto 1)
            $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

            // Filtro por defecto '' blanco
            $filtro = isset($_GET['filter']) ? $_GET['filter'] : '';

            //para debug --> echo "<h1>".$filtro."<h1/>";

            if (!empty($filtro)) {
                [$campo, $valor] = explode(':', $filtro);
                $campo = "prod_marca";
                $filtro = $campo ."='".$valor."'";
            } else {
                $campo = '';
                $valor = '';
            }            

            // Seguridad básica
            if ($page < 1) {
                $page = 1;
            }

            // Registros por página
            $perPage = 4;
            $productos = $this->productoModel->paginateFilter($page, $perPage, $filtro);

            $res->success = true;
            $res->result = $productos;

            echo json_encode($res);
        }        

        public function edit(){
            $id = $_GET['id'];

            $producto = $this->productoModel->getById($id);
            $this->render('productoNew',[
                'producto' => $producto,
            ], 'site');
        }
        
        public function create(){
            $res = new Result();

            $postData = file_get_contents('php://input');
            $body = json_decode($postData, true);

            $this->productoModel->insert([
                'prod_codigo' => $body['codigo'],
                'prod_descripcion' => $body['descripcion'],
                'prod_precio' => $body['precio'],
                'prod_activo' => '1',
                'prod_marca' => $body['marca'],
                'prod_img' => $body['imagen'],
            ]);

            $res->success = true;
            $res->message = 'El registro fue insertado correctamente';
            $res->redirect = URL_PATH . '/products/home'; // 👈 ruta al home
            echo json_encode($res);
        }
        
        public function update(){
            $res = new Result();

            $postData = file_get_contents('php://input');
            $body = json_decode($postData, true);

            $this->productoModel->updateById($body['id'], [
                'prod_codigo' => $body['codigo'],
                'prod_descripcion' => $body['descripcion'],
                'prod_precio' => $body['precio'],
                'prod_activo' => '1',
                'prod_marca' => $body['marca'],
                'prod_img' => $body['imagen'],
            ]);

            $res->success = true;
            $res->message = 'El registro fue actualizado correctamente';
            $res->redirect = URL_PATH . '/products/home'; // 👈 ruta al home
            echo json_encode($res);            
        }
        
        public function delete(){
            $res = new Result();

            $postData = file_get_contents('php://input');
            $body = json_decode($postData, true);

            $this->productoModel->deleteById($body['id']);

            $res->success = true;
            $res->message = 'El registro fue eliminado correctamente';
            echo json_encode($res);              
        }        

        public function detalle(){
            $id = $_GET['id'];
            $campoId = 'prod_id';

            $producto = $this->productoModel->getById($id, $campoId);
            $this->render('productdetail',[
                'producto' => $producto,
            ], 'site');
        }

        public function fichatecnica(){
            $rutaArchivo = $_GET['rutaarchivo'];
            $this->render('descargaficha',[
                'rutaarchivo' => URL_PATH . $rutaArchivo], 'site');
        }        
        public function validateInput(){
            
        }        
    }
?>