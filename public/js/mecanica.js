/*FUNCION DE FILTRADO DE LAS CATEGORIAS*/
function filterCards(event, category) {
    const cards = document.querySelectorAll('.card');
    const buttons = document.querySelectorAll('.filtros button');

    //BIENVENIDA DESAPARECE AL SELECCIONAR FILTRO
    const bienvenida = document.getElementById("bienvenida");
    if (bienvenida) {
        bienvenida.style.display = "none";
    }

    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');

    //MOSTRAR, OCULTAR CAJAS
    cards.forEach(card => {
        card.style.display = card.classList.contains(category) ? 'block' : 'none';
    });
}

/*ARRAY BUSQUEDAS DE ARRAYS CATEGORIA
Contenido agrupado por categorias, que a su vez agrupan los productos con imagen*/
const busquedas = {
    frenos: [
        { nombre: 'pastillas freno moto', imagen: 'https://scdn.autodoc.de/catalog/categories/300x300/43004.png' },
        { nombre: 'disco freno moto', imagen: 'https://scdn.autodoc.de/catalog/categories/300x300/43003.png' },
        { nombre: 'latiguillos moto', imagen: 'https://scdn.autodoc.de/catalog/categories/300x300/43008.png' },
        { nombre: 'pinza freno moto', imagen: 'https://scdn.autodoc.de/catalog/categories/300x300/43005.png' }
    ],
    aceite: [
        { nombre: 'aceite moto 10w40', imagen: 'https://scdn.autodoc.de/catalog/categories/300x300/43231.png' },
        { nombre: 'filtro de aceite moto', imagen: 'https://scdn.autodoc.de/catalog/categories/300x300/43062.png' },
        { nombre: 'juego cambio aceite moto', imagen: 'https://m.media-amazon.com/images/I/714Uhge+bnL._AC_UL320_.jpg' },
        { nombre: 'bomba de aceite moto', imagen: 'https://m.media-amazon.com/images/I/61ChPvb2I9L._AC_UL320_.jpg' }
    ],
    refrigerante: [
        { nombre: 'refrigerante moto', imagen: 'https://m.media-amazon.com/images/I/81xtZz7ENpL._AC_UL320_.jpg' },
        { nombre: 'tubo radiador moto', imagen: 'https://m.media-amazon.com/images/I/51TOXn-XfRL._AC_UL320_.jpg' },
        { nombre: 'kit cambio refrigerante', imagen: 'https://m.media-amazon.com/images/I/61quU09jczL._AC_UL320_.jpg' },
        { nombre: 'ventilador radiador moto', imagen: 'https://m.media-amazon.com/images/I/61NrFlLX77L._AC_UL320_.jpg' }
    ],
    transmision: [
        { nombre: 'lubricante cadena moto', imagen: 'https://m.media-amazon.com/images/I/61WcY1KxQJL._AC_UL320_.jpg' },
        { nombre: 'limpiador cadena moto', imagen: 'https://m.media-amazon.com/images/I/51SDJ+PtuQL._AC_UL320_.jpg' },
        { nombre: 'kit transmisión moto', imagen: 'https://m.media-amazon.com/images/I/61C1D78xvGL._AC_UL320_.jpg' },
        { nombre: 'maneta embrague moto', imagen: 'https://m.media-amazon.com/images/I/61VKN2eQA-L._AC_UL320_.jpg' }
    ],
    suspension: [
        { nombre: 'amortiguadores moto', imagen: 'https://m.media-amazon.com/images/I/61OuEKM6snL._AC_UL320_.jpg' },
        { nombre: 'aceite horquilla moto', imagen: 'https://m.media-amazon.com/images/I/51U+iugbyEL._AC_UL320_.jpg' },
        { nombre: 'retenes horquilla moto', imagen: 'https://m.media-amazon.com/images/I/61Ro7froaML._AC_UL320_.jpg' },
        { nombre: 'kit horquilla moto', imagen: 'https://m.media-amazon.com/images/I/71jxBZuoM1L._AC_UL320_.jpg' }
    ],
    ruedas: [
        { nombre: 'neumáticos moto', imagen: 'https://m.media-amazon.com/images/I/61t51ed9JJL._AC_UL320_.jpg' },
        { nombre: 'llantas moto', imagen: 'https://m.media-amazon.com/images/I/71tIMJ1XBqL._AC_UL320_.jpg' },
        { nombre: 'equilibradora ruedas moto', imagen: 'https://m.media-amazon.com/images/I/617qWtntEdL._AC_UL320_.jpg' },
        { nombre: 'cámaras aire moto', imagen: 'https://m.media-amazon.com/images/I/81ouVUcTVYL._AC_UL320_.jpg' }
    ],
    direccion: [
        { nombre: 'manillar moto', imagen: 'https://m.media-amazon.com/images/I/51eNrd-JgoL._AC_UL320_.jpg' },
        { nombre: 'amortiguador direccion moto', imagen: 'https://m.media-amazon.com/images/I/41neXz6KXRL._AC_UL320_.jpg' },
        { nombre: 'cojinetes direccion moto', imagen: 'https://m.media-amazon.com/images/I/61qWfDxk6SL._AC_UL320_.jpg' },
        { nombre: 'elevador manillar moto', imagen: 'https://m.media-amazon.com/images/I/51WZMZ0--gL._AC_UL320_.jpg' }
    ],
    combustion: [
        { nombre: 'silencioso escape moto', imagen: 'https://i.ebayimg.com/images/g/1fkAAOSweZllC-96/s-l500.webp' },
        { nombre: 'colector escape moto', imagen: 'https://i.ebayimg.com/images/g/XboAAOSwF15nDjNN/s-l500.webp' },
        { nombre: 'filtro aire moto', imagen: 'https://i.ebayimg.com/images/g/UfQAAOSw5MFkEK6p/s-l500.webp' },
        { nombre: 'kit admisión moto', imagen: 'https://i.ebayimg.com/images/g/VxsAAOSw7nJdfMro/s-l500.webp' }
    ],
    electrica: [
        { nombre: 'batería moto', imagen: 'https://i.ebayimg.com/images/g/hwAAAOSwEp5mZxLh/s-l500.webp' },
        { nombre: 'alternador moto', imagen: 'https://i.ebayimg.com/images/g/VPcAAOSwemdeWAw-/s-l500.webp' },
        { nombre: 'bobina encendido moto', imagen: 'https://i.ebayimg.com/images/g/7K8AAOSwT9ln1LGU/s-l500.webp' },
        { nombre: 'bujias moto', imagen: 'https://i.ebayimg.com/images/g/nz8AAeSw2QFn3U8D/s-l500.webp' }
    ],
};

const contenidoOriginal = {};

//FUNCION BUSQUEDA POR ELEMENTOS DE "busquedas"
function mostrarLinks(button, tipo) {
    const textDiv = button.parentElement;
    const key = tipo + '-' + Math.random();

    if (!contenidoOriginal[key]) {
        contenidoOriginal[key] = textDiv.innerHTML;
    }

    const genericos = (busquedas[tipo] || []).map(item => {
        const url = `https://www.ebay.es/sch/i.html?_nkw=${encodeURIComponent(item.nombre)}`;
        return `
      <div class="product">
        <a href="${url}" target="_blank">
          <img src="${item.imagen}" alt="${item.nombre}" style="max-width: 100px; max-height: 100px; display: block; margin: 0 auto;" />
          <p style="font-size: 0.8em; margin-top: 0.5em; text-align: center;">${item.nombre}</p>
        </a>
      </div>`;
    }).join('');

    textDiv.setAttribute('data-original-key', key);
    textDiv.innerHTML = `
    <p><strong>Explora productos recomendados:</strong></p>
    <form onsubmit="buscarAmazon(event, this)">
      <input type="text" name="q" placeholder="Buscar producto en eBay..." style="padding: 0.5em; width: 100%; margin-bottom: 1em; border-radius: 5px; border: 1px solid #ccc;" />
    </form>
    <div class="product-list" style="display: flex; flex-wrap: wrap; gap: 10px; justify-content: center;">
      ${genericos}
    </div>
    <button onclick="volver('${key}', this)" style="margin-top: 1em;">Volver</button>
  `;
}

//FUNCION VOLVER SIN RECARGAR WEB
function volver(key, btn) {
    const textDiv = btn.parentElement;
    if (contenidoOriginal[key]) {
        textDiv.innerHTML = contenidoOriginal[key];
    }
}
//FUNCION DE BUSQUEDA DIRECTA POR EBAY
function buscarAmazon(event, form) {
    event.preventDefault();
    const query = form.q.value.trim();
    if (query) {
        const amazonUrl = `https://www.ebay.es/sch/i.html?_nkw=${encodeURIComponent(query)}`;
        window.open(amazonUrl, '_blank');
    }
}