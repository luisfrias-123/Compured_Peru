<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>{{ $producto->nombre }} — Compured Perú</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<x-tienda-header />

<!-- BREADCRUMB -->
<div class="breadcrumb">
    <a href="{{ route('inicio') }}">Home</a> »
    <a href="{{ route('categoria', $producto->categoria) }}">{{ $producto->categoria }}</a> »
    <span>{{ $producto->nombre }}</span>
</div>

<!-- DETALLE PRODUCTO -->
<section class="detalle-wrapper">

    <div class="detalle-izq">
        <div class="detalle-img-principal">
            <img src="{{ asset('img/' . $producto->imagen) }}" alt="{{ $producto->nombre }}">
        </div>
    </div>

    <div class="detalle-der">
        <h1 class="detalle-nombre">{{ $producto->nombre }}</h1>

        <p class="detalle-stock"><i class="fas fa-check-circle"></i> En stock</p>

        <p class="detalle-precio">S/ {{ $producto->precio }}</p>

        <div class="detalle-cantidad">
            <button type="button" onclick="cambiarCantidad(-1)">−</button>
            <input type="number" id="cantidad" value="1" min="1">
            <button type="button" onclick="cambiarCantidad(1)">+</button>
        </div>

        <div class="detalle-botones">
            <button class="btn-añadir" onclick="agregarAlCarritoConCantidad('{{ $producto->nombre }}', {{ $producto->precio }}, '{{ $producto->imagen }}')">
                <i class="fas fa-cart-plus"></i> Añadir al carrito
            </button>
            <a href="https://wa.me/..." class="btn-whatsapp-producto">
                <i class="fab fa-whatsapp"></i> Atención por WhatsApp
            </a>
        </div>

        <div class="detalle-meta">
            <p><strong>Categoría:</strong> {{ $producto->categoria }}</p>
        </div>
    </div>

    <!-- PRODUCTOS DEL VENDEDOR -->
    <div class="detalle-sidebar">
        <h4>Productos relacionados</h4>
        @foreach($relacionados as $rel)
        <a href="{{ route('producto', $rel->id) }}" class="rel-card">
            <img src="{{ asset('img/' . $rel->imagen) }}" alt="{{ $rel->nombre }}">
            <div>
                <p class="rel-precio">S/ {{ $rel->precio }}</p>
                <p class="rel-nombre">{{ $rel->nombre }}</p>
            </div>
        </a>
        @endforeach
    </div>

</section>

<!-- TABS DESCRIPCIÓN -->
<div class="detalle-tabs">
    <div class="tabs-header">
        <button class="tab-btn activo" onclick="mostrarTab('descripcion', this)">Descripción</button>
    </div>
    <div id="tab-descripcion" class="tab-contenido activo">
        <p>{{ $producto->descripcion }}</p>
    </div>
</div>

<x-tienda-footer />

<script src="{{ asset('js/carrito.js') }}"></script>
<script>
function cambiarCantidad(valor) {
    let input = document.getElementById('cantidad');
    let nueva = parseInt(input.value) + valor;
    if (nueva >= 1) input.value = nueva;
}

function agregarAlCarritoConCantidad(nombre, precio, imagen) {
    let cantidad = parseInt(document.getElementById('cantidad').value);
    for (let i = 0; i < cantidad; i++) {
        agregarCarrito(nombre, precio, imagen);
    }
    alert(cantidad + ' producto(s) agregado(s) al carrito');
}

function mostrarTab(tab, btn) {
    document.querySelectorAll('.tab-contenido').forEach(t => t.classList.remove('activo'));
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('activo'));
    document.getElementById('tab-' + tab).classList.add('activo');
    btn.classList.add('activo');
}
</script>

</body>
</html>