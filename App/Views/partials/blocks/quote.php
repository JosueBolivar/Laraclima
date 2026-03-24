    <!-- Quote Start -->
    <div class="container-fluid py-5 wow fadeInUp" data-wow-delay="0.1s">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-7">
                    <div class="section-title position-relative pb-3 mb-5">
                        <h5 class="fw-bold text-primary text-uppercase">Solicita Tu Cotización</h5>
                        <h1 class="mb-0">¿Necesitas Orientación o Una Cotización Gratis? Contáctanos!</h1>
                    </div>
                    <div class="row gx-3">
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.2s">
                            <h5 class="mb-4"><i class="fa fa-reply text-primary me-3"></i>Respondemos dentro de 24 horas</h5>
                        </div>
                        <div class="col-sm-6 wow zoomIn" data-wow-delay="0.4s">
                            <h5 class="mb-4"><i class="fa fa-phone-alt text-primary me-3"></i>Llámanos, estamos atentos</h5>
                        </div>
                    </div>
                    <p class="mb-4">Nos encantaría saber de ti. Ya sea que quieras obtener más información sobre nuestros productos o servicios, o tengas alguna duda, estamos aquí para ayudarte. Rellena el formulario y nos pondremos en contacto contigo lo antes posible. ¡Tu satisfacción es nuestra prioridad!</p>
                    <div class="d-flex align-items-center mt-2 wow zoomIn" data-wow-delay="0.6s">
                        <div class="bg-primary d-flex align-items-center justify-content-center rounded" style="width: 60px; height: 60px;">
                            <i class="fa fa-phone-alt text-white"></i>
                        </div>
                        <div class="ps-4">
                            <h5 class="mb-2">Lláma, contestaremos cualquier consulta</h5>
                            <h4 class="text-primary mb-0"><?= TELEFONO1 .'<br/>'. TELEFONO2 ?></h4>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="bg-primary rounded h-100 d-flex align-items-center p-5 wow zoomIn" data-wow-delay="0.9s">
                        <form action="<?= URL_PATH ?>/page/requierequote" method="post">
                            <div class="row g-3">
                                <div class="col-xl-12">
                                    <input type="text" name="nombre" required class="form-control bg-light border-0" placeholder="Tu Nombre" style="height: 55px;">
                                </div>
                                <div class="col-12">
                                    <input type="email" name="email" required class="form-control bg-light border-0" placeholder="Tu Email" style="height: 55px;">
                                </div>
                                <div class="col-12">
                                    <select name="servicio" required class="form-select bg-light border-0" style="height: 55px;">
                                        <option selected>Selecciona Un Servicio</option>
                                        <option value="Instalacion Equipo Split/Multisplit">Instalacion Equipo Split/Multisplit</option>
                                        <option value="Mantencion General De Equipos Split Muro">Mantención General De Equipos Split Muro</option>
                                        <option value="Mantenimiento De Equipos Ductos">Mantenimiento De Equipos Ductos</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <textarea name="mensaje" required class="form-control bg-light border-0" rows="3" placeholder="Mensaje"></textarea>
                                </div>
                                <div class="col-12">
                                    <button class="btn btn-dark w-100 py-3" type="submit">Solicitar Cotización</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Quote End -->