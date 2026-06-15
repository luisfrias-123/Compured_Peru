<!-- FOOTER -->
<footer class="footer">
    <div class="footer-grid">
        <div class="footer-col">
            <h4>Compured Perú</h4>
            <p>eCommerce que vende y promociona productos tecnológicos para toda persona, respaldados por una empresa.</p>
            <div class="footer-redes">
                <a href="https://www.facebook.com/" target="_blank">Facebook</a>
                <a href="https://twitter.com/" target="_blank">Twitter</a>
                <a href="https://wa.me/960900386" target="_blank">WhatsApp</a>
            </div>
        </div>
        <div class="footer-col">
            <h4>Enlaces</h4>
            <ul>
                <li><a href="{{ route('inicio') }}">Home</a></li>
                <li><a href="#">Sobre nosotros</a></li>
                <li><a href="#">Términos y condiciones</a></li>
                <li><a href="#">Contacto</a></li>
            </ul>
        </div>
        <div class="footer-col">
            <h4>Últimas categorías</h4>
            <ul>
                <li><a href="{{ route('categoria', 'Accesorio') }}">Accesorios</a></li>
                <li><a href="{{ route('categoria', 'Computadora') }}">Computadoras</a></li>
                <li><a href="{{ route('categoria', 'Laptop') }}">Laptops</a></li>
                <li><a href="{{ route('categoria', 'Redes') }}">Redes / Conectividad</a></li>
            </ul>
        </div>
    </div>
    <div class="footer-bottom">
        <p>© 2026 Compured Perú — Todos los derechos reservados</p>
    </div>
</footer>

<a href="https://wa.me/960900386" class="whatsapp" target="_blank">
    <i class="fab fa-whatsapp"></i>
</a>
