<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Compured Perú</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head> 
<body>

<x-tienda-header />


<!-- BANNER -->
<section class="banner">
    <img src="{{ asset('img/banner.jpg') }}" alt="Banner">
</section>

<!-- MARCAS -->
<section class="marcas">
    <img src="{{ asset('img/marca1.jpg') }}">
    <img src="{{ asset('img/marca2.jpg') }}">
    <img src="{{ asset('img/marca3.jpg') }}">
    <img src="{{ asset('img/marca4.jpg') }}">
    <img src="{{ asset('img/marca5.jpg') }}">
</section>

<!-- LINEA -->
<div class="linea"></div>

<!-- CONTENIDO -->
<section class="contenido">

    <div class="categorias">
        <h3>Categorías</h3>
        <ul>
            <li><a href="{{ route('categoria', 'Accesorio') }}">Accesorios</a></li>
            <li><a href="{{ route('categoria', 'Computadora') }}">Computadoras</a></li>
            <li><a href="{{ route('categoria', 'Laptop') }}">Laptops</a></li>
            <li><a href="{{ route('categoria', 'Redes') }}">Redes / Conectividad</a></li>
            <li><a href="{{ route('categoria', 'Case') }}">Case</a></li>
            <li><a href="{{ route('categoria', 'Fuente') }}">Fuentes para Case</a></li>
            <li><a href="{{ route('categoria', 'Cooler') }}">Coolers/CPU - Refrigeración Líq.</a></li>
            <li><a href="{{ route('categoria', 'Procesador') }}">CPU - Procesadores</a></li>
            <li><a href="{{ route('categoria', 'Disco Duro Externo') }}">Discos Duros Externos</a></li>
            <li><a href="{{ route('categoria', 'Disco Duro Interno') }}">Discos Duros Internos</a></li>
            <li><a href="{{ route('categoria', 'Disco Solido') }}">Discos Sólidos Internos</a></li>
            <li><a href="{{ route('categoria', 'Impresora') }}">Impresoras</a></li>
            <li><a href="{{ route('categoria', 'Memoria Flash') }}">Memorias Flash</a></li>
            <li><a href="{{ route('categoria', 'Memoria RAM') }}">Memorias RAM</a></li>
            <li><a href="{{ route('categoria', 'Monitor') }}">Monitores</a></li>
            <li><a href="{{ route('categoria', 'Placa Madre') }}">Motherboards / Placas Madre</a></li>
            <li><a href="{{ route('categoria', 'Mouse') }}">Mouse</a></li>
            <li><a href="{{ route('categoria', 'Mutigrabador') }}">Mutigrabadores DVD/Blu Ray</a></li>
            <li><a href="{{ route('categoria', 'Suministro Impresora') }}">Suministros para Impresoras</a></li>
            <li><a href="{{ route('categoria', 'Tablet') }}">Tablets</a></li>
            <li><a href="{{ route('categoria', 'Tarjeta Video') }}">Tarjetas de Video</a></li>
            <li><a href="{{ route('categoria', 'Teclado') }}">Teclados</a></li>
            <li><a href="{{ route('categoria', 'UPS') }}">UPS, Estabilizadores</a></li>
        </ul>
    </div>

    <div class="contenido-derecha">
        <h3 class="seccion-titulo">Los más valorados</h3>

        <div class="grid-valorados">
            @forelse($destacados as $producto)
            <div class="card-valorado">
                <a href="{{ route('producto', $producto->id) }}" class="card-valorado-img">
                    <img src="{{ asset('img/' . $producto->imagen) }}" alt="{{ $producto->nombre }}">
                </a>
                <div class="card-valorado-info">
                    <a href="{{ route('producto', $producto->id) }}" class="nombre-valorado">{{ $producto->nombre }}</a>
                    <p class="precio-valorado">S/ {{ $producto->precio }}</p>
                    <div class="card-iconos">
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
            </div>
            @empty
                <p>No hay productos destacados aún.</p>
            @endforelse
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

</section>

<x-tienda-footer />

<script src="{{ asset('js/carrito.js') }}"></script>

</body>
</html>