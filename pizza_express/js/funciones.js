// JavaScript de Fenix Pizza, escrito con jQuery.
// jQuery se carga antes, en pie.php (archivo js/jquery.min.js). Si no cargara, la página sigue funcionando
// con formularios normales, solo que sin estos efectos.

if (window.jQuery) {
jQuery(function ($) {

  // ---------- 1. Agregar al carrito sin salir del menú ----------
  // Los formularios con la clase "form-agregar" se envían con $.ajax (sin recargar la página).
  function actualizarContador(cantidad) {
    // Burbuja del carrito en el menú de arriba
    $("#contadorCarrito").text(cantidad).prop("hidden", cantidad <= 0)
      .removeClass("rebote").width(); // el width() reinicia la animación
    $("#contadorCarrito").addClass("rebote");
  }

  function mostrarAviso(texto) {
    var $aviso = $("#avisoAgregado");
    if (!$aviso.length) {
      $aviso = $("<div>", { id: "avisoAgregado", "class": "aviso-agregado", role: "status" }).appendTo("body");
    }
    $aviso.stop(true, true).text(texto).fadeIn(200).delay(1500).fadeOut(300);
  }

  $(document).on("submit", ".form-agregar", function (ev) {
    ev.preventDefault();
    var $formulario = $(this);
    var $boton = $formulario.find("button");
    $.ajax({
      url: $formulario.attr("action"),
      method: "POST",
      data: $formulario.serialize(),
      dataType: "json",
      headers: { "X-Requested-With": "fetch" }   // carrito.php usa este dato para responder solo la cantidad
    }).done(function (datos) {
      actualizarContador(datos.items);
      mostrarAviso("Agregado al carrito");
      $boton.text("✓ Agregado").prop("disabled", true);
      setTimeout(function () { $boton.text("Agregar").prop("disabled", false); }, 1000);
    }).fail(function () {
      $formulario.get(0).submit();   // si algo falla, se envía el formulario normal
    });
  });

  // ---------- 2. Buscador del menú ----------
  // Escribe una palabra y se muestran solo los productos que la tengan en el nombre o en los ingredientes.
  function normalizar(texto) {
    return texto.normalize("NFD").replace(/[\u0300-\u036f]/g, "").toLowerCase();  // quita acentos y mayúsculas
  }

  $("#buscar").on("input", function () {
    var palabra = normalizar($(this).val().trim());
    var hayResultados = false;

    $(".seccion-menu").each(function () {
      var $seccion = $(this);
      var visibles = 0;
      $seccion.find(".tarjeta-menu").each(function () {
        var coincide = normalizar($(this).text()).indexOf(palabra) !== -1;
        $(this).toggle(coincide);
        if (coincide) { visibles++; }
      });
      $seccion.toggle(visibles > 0);   // se esconde la sección si no tiene ningún producto visible
      if (visibles > 0) { hayResultados = true; }
    });

    $(".chips").toggle(palabra === "");              // los botones de secciones solo se ven sin búsqueda
    $("#sinResultados").toggle(!hayResultados);
  });

  // ---------- 3. Botones de secciones con desplazamiento suave ----------
  $(".chips a").on("click", function (ev) {
    var $destino = $($(this).attr("href"));
    if ($destino.length) {
      ev.preventDefault();
      $("html, body").animate({ scrollTop: $destino.offset().top - 90 }, 500);
    }
  });

  // ---------- 4. Botón para volver arriba ----------
  var $subir = $("<button>", { type: "button", "class": "subir", "aria-label": "Volver arriba", html: "&#8593;" }).hide().appendTo("body");
  $(window).on("scroll", function () {
    if ($(this).scrollTop() > 400) { $subir.fadeIn(200); } else { $subir.fadeOut(200); }
  });
  $subir.on("click", function () { $("html, body").animate({ scrollTop: 0 }, 500); });

  // ---------- 5. Validación del formulario del pedido ----------
  // Se revisan los datos ANTES de enviar. Si algo está mal, se muestra un mensaje arriba del formulario.
  // (El PHP vuelve a validar todo en el servidor, esto solo avisa más rápido.)
  function mostrarError($formulario, texto, $campo) {
    $formulario.prev(".error-js").remove();
    $("<p>", { "class": "mensaje error error-js", text: texto }).hide().insertBefore($formulario).slideDown(150);
    if ($campo) { $campo.focus(); }
  }

  $(document).on("submit", ".form-pedido", function (ev) {
    var $f = $(this);
    var $nombre = $f.find("[name=nombre]"), $telefono = $f.find("[name=telefono]"), $direccion = $f.find("[name=direccion]");
    if ($.trim($nombre.val()) === "") {
      ev.preventDefault(); mostrarError($f, "Escribe tu nombre.", $nombre);
    } else if (!/^[0-9]{10}$/.test($.trim($telefono.val()))) {
      ev.preventDefault(); mostrarError($f, "El teléfono debe tener exactamente 10 números.", $telefono);
    } else if ($.trim($direccion.val()) === "") {
      ev.preventDefault(); mostrarError($f, "Escribe tu dirección de entrega.", $direccion);
    }
  });

});
}
