    <!-- Navbar -->
    <div class="container-fluid position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-dark px-5 py-3 py-lg-0">
            <a href="<?= URL_PATH ?>/page/home" class="navbar-brand p-0">
                <!--<h1 class="m-0">LARACLIMA</h1>-->
                <!--<h1 class="m-0"><i class="fa fa-user-tie me-2"></i>LARACLIMA</h1>-->
                <img class="logo" src="<?= URL_PATH ?>/Assets/images/logo.png" alt="logo">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0">
                    <a href="<?= URL_PATH ?>/page/home" class="nav-item nav-link <?php if ($activo == "home") echo 'active'; ?>">Home</a>
                    <a href="<?= URL_PATH ?>/page/about" class="nav-item nav-link <?php if ($activo == "about") echo 'active'; ?>">Nosotros</a>
                    <a href="<?= URL_PATH ?>/page/services" class="nav-item nav-link <?php if ($activo == "services") echo 'active'; ?>">Servicios</a>
                    <a href="<?= URL_PATH ?>/page/products" class="nav-item nav-link <?php if ($activo == "products") echo 'active'; ?>">Productos</a>
                    <a href="<?= URL_PATH ?>/page/contact" class="nav-item nav-link <?php if ($activo == "contact") echo 'active'; ?>">Contacto</a>
                </div>
                <butaton type="button" class="btn text-primary ms-3" data-bs-toggle="modal" data-bs-target="#searchModal"><i class="fa fa-search"></i></butaton>
                <a href="<?= URL_PATH ?>/page/quote" class="btn btn-primary py-2 px-4 ms-3">Cotiza con nosotros</a>
            </div>
        </nav>


    </div>
    <!-- Navbar -->