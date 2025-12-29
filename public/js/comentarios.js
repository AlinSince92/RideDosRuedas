document.addEventListener("submit", function (e) {
  if (e.target.classList.contains("form-comentario-moto")) {
    e.preventDefault();
    const form = e.target;
    const id_moto = form.getAttribute("data-id-moto");
    const comentario = form.querySelector("textarea").value;

    fetch('comentarios/guardar_comentario_moto.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: 'id_moto=' + encodeURIComponent(id_moto) + '&comentario=' + encodeURIComponent(comentario)
    })
    .then(res => res.text())
    .then(data => {
      if (data === "ok") {
        // Recargar comentarios.
        fetch('comentarios/ver_comentarios_moto.php?id_moto=' + id_moto)
          .then(res => res.text())
          .then(html => form.parentElement.innerHTML = html);
      } else {
        alert("Error al enviar comentario");
      }
    });
  }
});