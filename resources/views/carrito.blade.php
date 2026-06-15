<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Carrito — Compured Perú</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<x-tienda-header />

<!-- BOTÓN VOLVER -->
<div class="volver">
    <a href="{{ route('inicio') }}">
        ← Seguir comprando
    </a>
</div>

<!-- CONTENIDO -->
<section class="carrito-container">

    <h2>Carrito de compras</h2>

    <div id="lista-carrito"></div>

    <h3 id="total"></h3>

    <div class="acciones-carrito">
        <button onclick="vaciarCarrito()">
            <i class="fas fa-trash"></i> Vaciar carrito
        </button>
        <a href="#" onclick="finalizarWhatsApp()" class="btn-finalizar-ws">
            <i class="fab fa-whatsapp"></i> Finalizar por WhatsApp
        </a>
    </div>

</section>

<a href="https://wa.me/960900386" class="whatsapp" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>

<script src="{{ asset('js/carrito.js') }}"></script>
<script>
    mostrarCarrito();
    mostrarTotal();

    function finalizarWhatsApp() {
        if (carrito.length === 0) {
            alert('El carrito está vacío');
            return;
        }

        let mensaje = 'Hola, quiero realizar el siguiente pedido:\n\n';
        carrito.forEach(p => {
            mensaje += `- ${p.nombre} x${p.cantidad} = S/ ${(p.precio * p.cantidad).toFixed(2)}\n`;
        });

        let total = carrito.reduce((sum, p) => sum + p.precio * p.cantidad, 0);
        mensaje += `\nTotal: S/ ${total.toFixed(2)}`;

        window.open('https://wa.me/960900386?text=' + encodeURIComponent(mensaje), '_blank');
    }
</script>

</body>
</html>