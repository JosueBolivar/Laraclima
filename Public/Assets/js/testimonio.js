let currentPage = 1;

async function testimonioList(page = 1) {
  currentPage = parseInt(page);

  var rutaController = URL_PATH + "/testimonio/table/?page=" + currentPage;

  //alert(rutaController);
  const response = await fetch(rutaController);

  const responseData = await response.json();

  //console.log("API:", responseData);

  if (!responseData.success) return;

  const container = document.getElementById("testimonioContainer");
  container.innerHTML = "";

  // 🟢 Testimonios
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
    container.insertAdjacentHTML(
      "beforeend",
      `<div class="testimonial-item bg-light my-4">
        <div class="d-flex align-items-center border-bottom pt-5 pb-4 px-5">
          <img class="img-fluid rounded" src="${URL_PATH}/${item.tes_img_contacto_empresa}" style="width: 40%; height: 20%;">            
          <div class="ps-4">
            <h4 class="text-primary mb-1">${item.tes_contacto_empresa}</h4>
            <small class="text-uppercase">${item.tes_cargo_contacto_empresa}</small>
          </div>
       </div>
       <div class="pt-4 pb-5 px-5">
          ${item.tes_comentario}
       </div>
      </div>`,
    );
  });

  const $carousel = $(".testimonial-carousel");

  if ($carousel.hasClass("owl-loaded")) {
    $carousel.owlCarousel("destroy");
  }
  $carousel.owlCarousel({
    autoplay: true,
    smartSpeed: 1500,
    dots: true,
    loop: true,
    center: true,
    responsive: {
      0: { items: 1 },
      576: { items: 1 },
      768: { items: 2 },
      992: { items: 3 },
    },
  });
}

document.addEventListener("DOMContentLoaded", () => {
  testimonioList(1);
});
