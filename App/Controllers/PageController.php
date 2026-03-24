<?php
    class PageController extends Controller {
        public function __construct(PDO $coneccion) {
            
        }

        public function home(){
            $this->render('home',[],'site');
        }
        public function about(){
            $this->render('about',[],'site');
        }
        public function services(){
            $this->render('services',[],'site');
        }
        public function products(){
            $this->render('products',[],'site');
        }
        public function quote(){
            $this->render('quote',[],'site');
        }
        public function contact(){
            $this->render('contact',[],'site');
        }
        public function sendmail(){
            $this->render('sendmail',[],'site');
        }
        public function requierequote(){
            $this->render('requierequote',[],'site');
        }
        public function testimonials(){
            $this->render('testimonials',[],'site');
        }
    }
?>