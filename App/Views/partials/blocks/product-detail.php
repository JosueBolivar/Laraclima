    <!-- Product Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-8">
                    <!-- Product Detail Start -->
                    <input type="hidden" name="" id="id" value = "<?= $parameters['producto']['prod_id'] ?? '0' ?>">
                    <div class="card mb-3 wow slideInUp" data-wow-delay="0.1s"">
                        <img src="<?= URL_PATH.'/'. $parameters['producto']['prod_img'] ?>" class="card-img-top" alt="...">
                        <a class="position-absolute top-0 end-0 small fw-semibold mb-3 me-3 text-danger" href="#">
                        Imagen referencial
                        </a>                        
                        <div class="card-body">
                            <div class="section-title position-relative pb-3 mb-5 card-title">
                                <h4 class="fw-bold text-primary text-uppercase"><?= $parameters['producto']['prod_marca'] ?></h4>
                                <h1 class="mb-0"><?= $parameters['producto']['prod_nombre'] ?></h1>
                            </div>
                            <h5 class="fw-bold text-primary text-uppercase">Descripción</h5>
                            <p class="card-text"><?= $parameters['producto']['prod_descripcion'] ?></p>
                            <p class="card-text"><small class="text-muted"><?= $parameters['producto']['prod_metraje'] ?></small></p>
                        </div>
                    </div>

                    <a href="<?= URL_PATH ?>/page/products" class="btn btn-primary py-3 px-5 mt-3 wow zoomIn" data-wow-delay="0.6s">Ver Más Productos</a>
                    <a href="<?= URL_PATH ?>/page/quote" class="btn btn-success py-3 px-5 mt-3 wow zoomIn" data-wow-delay="0.9s">Pide Tu Cotización</a>                    
                    <!-- Product Detail End -->
                </div>
    
                <!-- Sidebar Start -->
                <div class="col-lg-4">  
   
                    <!-- Search Form Start -->
                    <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <div class="input-group">
                            <input type="text" class="form-control p-3" placeholder="Palabra clave">
                            <button class="btn btn-primary px-4"><i class="bi bi-search"></i></button>
                        </div>
                    </div>
                    <!-- Search Form End -->
    
                    <!-- Category Start -->
                    <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="mb-0">Descargar</h3>
                        </div>
                        <div class="link-animated d-flex flex-column justify-content-start" id="filtros">
                            <?php 
                                if (!empty($parameters['producto']['prod_descargas'])) 
                                {
                                    echo "<a class='h5 fw-semi-bold bg-light rounded py-2 px-3 mb-2 filtro' href='".URL_PATH.'/'.$parameters['producto']['prod_descargas']."' target='_blank'><i class='bi bi-filetype-pdf me-2'></i>Ficha Técnica</a>";
                                } else {
                                    echo "<span class='text-muted'><i class='bi bi-filetype-pdf me-2'></i>Ficha Técnica No Disponible</span>";
                                }
                            ?>                           
                        </div>
                    </div>
                    <!-- Category End -->

                    <!-- Image Start -->
                    <div class="mb-5 wow slideInUp" data-wow-delay="0.1s">
                        <img src="<?= URL_PATH.'/Assets/images/blog-1.jpg'?>" alt="" class="img-fluid rounded">
                    </div>
                    <!-- Image End -->
        
                    <!-- Plain Text Start -->
                    <div class="wow slideInUp" data-wow-delay="0.1s">
                        <div class="section-title section-title-sm position-relative pb-3 mb-4">
                            <h3 class="mb-0">Conversar con un ejecutivo</h3>
                        </div>
                        <div class="bg-light text-center" style="padding: 30px;">
                            <p>¿Necesitas orientación para una mejor elección? Conversemos, uno de nuestros ejecutivos, tomará contacto a la brevedad</p>
                            <a href="<?= URL_PATH ?>/page/contact" class="btn btn-primary py-2 px-4">Contactar</a>
                        </div>
                    </div>
                    <!-- Plain Text End -->
                </div>
                <!-- Sidebar End -->
            </div>
        </div>
    </div>
    <!-- Product End -->