<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $categoria }} — Compured Perú</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<x-tienda-header />

<!-- BREADCRUMB -->
<div class="breadcrumb">
    <a href="{{ route('inicio') }}">Home</a> »
    <span>{{ $categoria }}</span>
</div>

<!-- CONTENIDO CATEGORÍA -->
<div class="cat-wrapper">

    <!-- SIDEBAR -->
    <aside class="cat-sidebar">
        <div class="cat-sidebar-titulo">Filtrar resultados por</div>
        <ul class="cat-sidebar-lista">
            <li><a href="{{ route('categoria', 'Accesorio') }}"       class="{{ $categoria == 'Accesorio'            ? 'activo' : '' }}">Accesorios</a></li>
            <li><a href="{{ route('categoria', 'Computadora') }}"     class="{{ $categoria == 'Computadora'          ? 'activo' : '' }}">Computadoras</a></li>
            <li><a href="{{ route('categoria', 'Laptop') }}"          class="{{ $categoria == 'Laptop'               ? 'activo' : '' }}">Laptops</a></li>
            <li><a href="{{ route('categoria', 'Redes') }}"           class="{{ $categoria == 'Redes'                ? 'activo' : '' }}">Redes / Conectividad</a></li>
            <li><a href="{{ route('categoria', 'Case') }}"            class="{{ $categoria == 'Case'                 ? 'activo' : '' }}">Case</a></li>
            <li><a href="{{ route('categoria', 'Fuente') }}"          class="{{ $categoria == 'Fuente'               ? 'activo' : '' }}">Fuentes para Case</a></li>
            <li><a href="{{ route('categoria', 'Cooler') }}"          class="{{ $categoria == 'Cooler'               ? 'activo' : '' }}">Coolers/CPU - Refrigeración Líq.</a></li>
            <li><a href="{{ route('categoria', 'Procesador') }}"      class="{{ $categoria == 'Procesador'           ? 'activo' : '' }}">CPU - Procesadores</a></li>
            <li><a href="{{ route('categoria', 'Disco Duro Externo') }}" class="{{ $categoria == 'Disco Duro Externo' ? 'activo' : '' }}">Discos Duros Externos</a></li>
            <li><a href="{{ route('categoria', 'Disco Duro Interno') }}" class="{{ $categoria == 'Disco Duro Interno' ? 'activo' : '' }}">Discos Duros Internos</a></li>
            <li><a href="{{ route('categoria', 'Disco Solido') }}"    class="{{ $categoria == 'Disco Solido'         ? 'activo' : '' }}">Discos Sólidos Internos</a></li>
            <li><a href="{{ route('categoria', 'Impresora') }}"       class="{{ $categoria == 'Impresora'            ? 'activo' : '' }}">Impresoras</a></li>
            <li><a href="{{ route('categoria', 'Memoria Flash') }}"   class="{{ $categoria == 'Memoria Flash'        ? 'activo' : '' }}">Memorias Flash</a></li>
            <li><a href="{{ route('categoria', 'Memoria RAM') }}"     class="{{ $categoria == 'Memoria RAM'          ? 'activo' : '' }}">Memorias RAM</a></li>
            <li><a href="{{ route('categoria', 'Monitor') }}"         class="{{ $categoria == 'Monitor'              ? 'activo' : '' }}">Monitores</a></li>
            <li><a href="{{ route('categoria', 'Placa Madre') }}"     class="{{ $categoria == 'Placa Madre'          ? 'activo' : '' }}">Motherboards / Placas Madre</a></li>
            <li><a href="{{ route('categoria', 'Mouse') }}"           class="{{ $categoria == 'Mouse'                ? 'activo' : '' }}">Mouse</a></li>
            <li><a href="{{ route('categoria', 'Mutigrabador') }}"    class="{{ $categoria == 'Mutigrabador'         ? 'activo' : '' }}">Mutigrabadores DVD/Blu Ray</a></li>
            <li><a href="{{ route('categoria', 'Suministro Impresora') }}" class="{{ $categoria == 'Suministro Impresora' ? 'activo' : '' }}">Suministros para Impresoras</a></li>
            <li><a href="{{ route('categoria', 'Tablet') }}"          class="{{ $categoria == 'Tablet'               ? 'activo' : '' }}">Tablets</a></li>
            <li><a href="{{ route('categoria', 'Tarjeta Video') }}"   class="{{ $categoria == 'Tarjeta Video'        ? 'activo' : '' }}">Tarjetas de Video</a></li>
            <li><a href="{{ route('categoria', 'Teclado') }}"         class="{{ $categoria == 'Teclado'              ? 'activo' : '' }}">Teclados</a></li>
            <li><a href="{{ route('categoria', 'UPS') }}"             class="{{ $categoria == 'UPS'                  ? 'activo' : '' }}">UPS, Estabilizadores</a></li>
        </ul>
    </aside>

    <!-- PRODUCTOS -->
    <div class="cat-contenido">

        <div class="cat-header">
            <h1 class="cat-titulo">{{ $categoria }}</h1>
            <div class="cat-ordenar">
                <label>Ordenar por:</label>
                <select onchange="ordenar(this.value)">
                    <option value="precio_asc">El precio más bajo</option>
                    <option value="precio_desc">El precio más alto</option>
                    <option value="nombre">Nombre</option>
                </select>
            </div>
        </div>

        <div class="cat-grid">
            @forelse($productos as $producto)
            <div class="cat-card">
                <a href="{{ route('producto', $producto->id) }}" class="cat-card-img">
                    @if($producto->imagen)
                        <img src="{{ asset('img/' . $producto->imagen) }}" alt="{{ $producto->nombre }}">
                    @else
                        <img src="{{ asset('img/logo.png') }}" alt="Sin imagen">
                    @endif
                </a>
                <div class="cat-card-info">
                    <a href="{{ route('producto', $producto->id) }}" class="cat-card-nombre">{{ $producto->nombre }}</a>
                    <p class="cat-card-precio">S/ {{ $producto->precio }}</p>
                    <div class="cat-card-estrellas">★★★★☆</div>
                </div>
                <div class="cat-card-overlay">
                    <button class="icono-btn" title="Agregar al carrito" onclick="agregarCarrito('{{ $producto->nombre }}', {{ $producto->precio }}, '{{ $producto->imagen }}')">
                            <i class="fas fa-cart-plus"></i>
                        </button>
                        <button class="icono-btn" title="Vista rápida" onclick="vistaRapida('{{ $producto->nombre }}', {{ $producto->precio }}, '{{ $producto->imagen }}', '{{ addslashes($producto->descripcion) }}', {{ $producto->id }})">
                            <i class="fas fa-eye"></i>
                        </button>
                        <a href="https://wa.me/960900386" class="icono-btn" target="_blank">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                </div>
            </div>
            @empty
                <p class="cat-vacio">No hay productos en esta categoría.</p>
            @endforelse
        </div>

    </div>

</div>

<!-- MODAL VISTA RÁPIDA -->
<div id="modal-rapida" class="modal-overlay" onclick="cerrarModal(event)">
    <div class="modal-contenido">
        <button class="modal-cerrar" onclick="document.getElementById('modal-rapida').style.display='none'">✕</button>
        <div class="modal-body">
            <div class="modal-img">
                <img id="modal-imagen" src="" alt="">
            </div>
            <div class="modal-info">
                <h2 id="modal-nombre"></h2>
                <p class="modal-precio" id="modal-precio"></p>
                <p id="modal-descripcion"></p>
                <div class="modal-botones">
                    <button id="modal-carrito" class="btn-modal-carrito">🛒 Agregar al carrito</button>
                    <a id="modal-ver" href="#" class="btn-modal-ver">Ver producto completo</a>
                </div>
            </div>
        </div>
    </div>
</div>

<x-tienda-footer />

<script src="{{ asset('js/carrito.js') }}"></script>
<script>
function ordenar(valor) {
    let cards = Array.from(document.querySelectorAll('.cat-card'));
    let grid = document.querySelector('.cat-grid');

    cards.sort((a, b) => {
        if (valor === 'precio_asc') {
            return parseFloat(a.querySelector('.cat-card-precio').innerText.replace('S/ ', '')) -
                    parseFloat(b.querySelector('.cat-card-precio').innerText.replace('S/ ', ''));
        } else if (valor === 'precio_desc') {
            return parseFloat(b.querySelector('.cat-card-precio').innerText.replace('S/ ', '')) -
                    parseFloat(a.querySelector('.cat-card-precio').innerText.replace('S/ ', ''));
        } else {
            return a.querySelector('.cat-card-nombre').innerText.localeCompare(
                    b.querySelector('.cat-card-nombre').innerText);
        }
    });

    cards.forEach(card => grid.appendChild(card));
}
</script>

</body>
</html>