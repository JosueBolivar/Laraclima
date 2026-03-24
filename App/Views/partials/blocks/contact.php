    <!-- Contact Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="section-title text-center position-relative pb-3 mb-5 mx-auto" style="max-width: 600px;">
                <h5 class="fw-bold text-primary text-uppercase">Contáctanos</h5>
                <h1 class="mb-0">Si Tienes algún requerimiento, Siéntete Libre De Contactarnos</h1>
            </div>
            <div class="row g-5 mb-5">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center wow fadeIn" data-wow-delay="0.1s">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                            <i class="fa fa-phone-alt text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="mb-2">Llama para cualquier consulta</h5>
                            <h4 class="text-primary mb-0"><?= TELEFONO1 .'<br/>'. TELEFONO2 ?></h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="d-flex align-items-center wow fadeIn" data-wow-delay="0.4s">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                            <i class="fa fa-envelope-open text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="mb-2">Escríbenos para cotizar gratis</h5>
                            <h4 class="text-primary mb-0">contacto@laraclima.cl</h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="d-flex align-items-center wow fadeIn" data-wow-delay="0.8s">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                            <i class="fa fa-map-marker-alt text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="mb-2">Visita nuestras oficinas</h5>
                            <h4 class="text-primary mb-0"><?= DIRECCION_LARACLIMA ?></h4>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row g-5">
                <div class="col-lg-6 wow slideInUp" data-wow-delay="0.3s">
                    <form action="<?= URL_PATH ?>/page/sendmail" method="post">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <input type="text" name="nombre" required  class="form-control border-0 bg-light px-4" placeholder="Tu Nombre" style="height: 55px;">
                            </div>
                            <div class="col-md-6">
                                <input type="email" name="email" required class="form-control border-0 bg-light px-4" placeholder="Tu Email" style="height: 55px;">
                            </div>
                            <div class="col-12">
                                <input type="text" name="asunto" required class="form-control border-0 bg-light px-4" placeholder="Asunto" style="height: 55px;">
                            </div>
                            <div class="col-12">
                                <textarea name="mensaje" required class="form-control border-0 bg-light px-4 py-3" rows="4" placeholder="Mensaje"></textarea>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary w-100 py-3" type="submit">Enviar Mensaje</button>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-6 wow slideInUp" data-wow-delay="0.6s">
                    <iframe class="position-relative rounded w-100 h-100"
                        src="https://www.google.com/maps/embed/v1/place?key=AIzaSyDyUqqRojacGFckWxilT2hhMxiJcqdkZeg&q=<?= DIRECCION_LARACLIMA ?>"
                        frameborder="0" style="min-height: 350px; border:0;" allowfullscreen="" aria-hidden="false"
                        tabindex="0"></iframe>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->