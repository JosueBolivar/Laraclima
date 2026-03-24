let currentPage = 1;
let currentFilter = "";

let visiblePages = 3;
let start = 0;
let end = 0;

async function productoList(page = 1, filtro = "") {
  currentPage = parseInt(page);
  if (currentFilter == "Marca:Todas") {
    currentFilter = "";
  }

  var rutaController =
    URL_PATH +
    "/producto/tableFilter/?page=" +
    currentPage +
    "&filter=" +
    currentFilter;

  //alert(rutaController);
  const response = await fetch(
    //URL_PATH + "/producto/table/?page=" + currentPage,
    rutaController,
  );

  const responseData = await response.json();

  //console.log("API:", responseData); // 🔍 DEBUG

  if (!responseData.success) return;

  const container = document.getElementById("productosContainer");
  container.innerHTML = "";

  // 🟢 Productos
  if (!responseData.result.data || responseData.result.data.length === 0) {
    container.innerHTML = `
    <div class="col-12">
      <div class="alert alert-light border text-center py-5 wow fadeIn">
        <i class="bi bi-box-seam fs-1 text-muted mb-3 d-block"></i>
        <h5 class="fw-bold mb-2">No encontramos productos</h5>
        <p class="text-muted mb-0">
          No hay productos disponibles con los filtros seleccionados.
        </p>
      </div>
    </div>
  `;
    return;
  }

  responseData.result.data.forEach((item, index) => {
    // Cada 2 productos cambia el delay
    const delay = Math.floor(index / 2) % 2 === 0 ? "0.1s" : "0.6s";

    container.insertAdjacentHTML(
      "beforeend",
      `<div class="col-md-6 animate-product">
        <div class="blog-item bg-light rounded overflow-hidden">
          <div class="blog-img position-relative overflow-hidden">            
            <img class="img-fluid" src="${URL_PATH}/${item.prod_img}" alt="${item.prod_id}">            
            <a class="position-absolute top-0 start-0 bg-primary text-white rounded-end mt-5 py-2 px-4" href="#">${item.prod_marca}</a>
            <a class="position-absolute bottom-0 end-0 small fw-semibold mb-3 me-3 text-danger" href="#">
              Imagen referencial
            </a>
          </div>
          <div class="p-4">
            <h4 class="mb-3">${item.prod_nombre}</h4>            
            <div class="d-flex mb-3">
                <small class="me-3"><i class="fas fa-tags text-primary me-2"></i>${item.prod_marca}</small>
                <small class="me-3"><i class="fas fa-ruler-combined text-primary me-2"></i>${item.prod_metraje}</small>
            </div>            
            <p>${item.prod_descripcion_corta}</p>
            <a class="text-uppercase" href="${URL_PATH}/producto/detalle/?id=${item.prod_id}">
              Detalle <i class="bi bi-arrow-right"></i>
            </a>
          </div>
        </div>
      </div>`,
    );
  });

  // 🟢 Paginación (MISMA ROW)
  container.insertAdjacentHTML(
    "beforeend",
    `<div class="col-12 mt-4">
      <nav aria-label="Page navigation">
        <div class="d-flex justify-content-center mb-3">
          <ul class="pagination pagination-lg m-0 justify-content-center" id="pagination"></ul>
        </div>
      </nav>
    </div>`,
  );

  renderPagination(responseData.result.pages, responseData.result.page);

  document
    .getElementById("productosContainer")
    .scrollIntoView({ behavior: "smooth" });

  setTimeout(() => {
    const container = document.getElementById("productosContainer");
    if (container) {
      const offset = container.offsetTop - 80; // margen superior
      window.scrollTo({
        top: offset,
        behavior: "instant",
      });
    }
  }, 50);
}

function renderPagination(totalPages, currentPage) {
  start = Math.max(1, currentPage - Math.floor(visiblePages / 2));
  end = Math.min(totalPages, start + visiblePages - 1);

  if (end > totalPages) {
    end = totalPages;
    start = Math.max(1, end - visiblePages + 1);
  }

  const pagination = document.getElementById("pagination");
  if (!pagination) return;

  pagination.innerHTML = "";

  //<a class="page-link" href="#" data-page="${currentPage - 1}">
  pagination.innerHTML += `
    <li class="page-item ${currentPage <= 1 ? "disabled" : ""}">
      <a class="page-link" href="javascript:void(0)" data-page="${currentPage - 1}">
        <i class="bi bi-arrow-left"></i>
      </a>
    </li>
  `;

  for (let i = start; i <= end; i++) {
    pagination.innerHTML += `
      <li class="page-item ${i === currentPage ? "active" : ""}">
        <a class="page-link" href="javascript:void(0)" data-page="${i}">${i}</a>
      </li>
    `;
  }

  pagination.innerHTML += `
    <li class="page-item ${currentPage === totalPages ? "disabled" : ""}">
      <a class="page-link" href="javascript:void(0)" data-page="${currentPage + 1}">
        <i class="bi bi-arrow-right"></i>
      </a>
    </li>
  `;
}

function renderFiltros(filtro) {
  const idFiltro = document.getElementById("filtros");
  if (!idFiltro) return;
}

document.addEventListener("click", function (e) {
  const link = e.target.closest("a.filtro");
  if (!link) return;

  e.preventDefault();

  const filtro = link.dataset.filter;
  if (filtro) {
    currentFilter = filtro;
    productoList(1, currentFilter);
  }
});

document.addEventListener("click", function (e) {
  const link = e.target.closest("#pagination a");
  if (!link) return;

  e.preventDefault();
  const page = parseInt(link.dataset.page);

  if (!isNaN(page) && page >= 1 && page !== currentPage) {
    productoList(page, currentFilter);
  }
});

document.addEventListener("DOMContentLoaded", () => {
  // Evita restauración automática del navegador
  if ("scrollRestoration" in history) {
    history.scrollRestoration = "manual";
  }

  // Forzar posición inicial arriba
  window.scrollTo(0, 0);

  productoList(1);
});
