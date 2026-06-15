<!-- BARRA SUPERIOR -->
<div class="top-info">
    <div class="top-left"></div>
    <div class="top-right">
        @auth
            <span style="color: white; margin-right: 10px;">
                <i class="fas fa-user"></i> Hola, {{ Auth::user()->name }}
            </span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); this.closest('form').submit();">
                    Cerrar sesión
                </a>
            </form>
        @else
            <a href="{{ route('register') }}">Registrarse</a>
            <span style="margin: 0 5px; color: white">|</span>
            <a href="{{ route('login') }}">Iniciar sesión</a>
        @endauth
    </div>
</div>

<!-- HEADER -->
<header class="topbar">
    <div class="logo">
        <a href="{{ route('inicio') }}">
            <img src="{{ asset('img/logo.png') }}" alt="Logo Compured">
        </a>
    </div>

    <form action="{{ route('buscar') }}" method="GET" class="topbar-search">
        <select name="categoria_filtro">
            <option value="">Categorías</option>
            <option value="Accesorio">Accesorios</option>
            <option value="Computadora">Computadoras</option>
            <option value="Laptop">Laptops</option>
            <option value="Redes">Redes / Conectividad</option>
            <option value="Case">Case</option>
            <option value="Fuente">Fuentes para Case</option>
            <option value="Cooler">Coolers/CPU</option>
            <option value="Procesador">CPU - Procesadores</option>
            <option value="Disco Duro Externo">Discos Duros Externos</option>
            <option value="Disco Duro Interno">Discos Duros Internos</option>
            <option value="Disco Solido">Discos Sólidos</option>
            <option value="Impresora">Impresoras</option>
            <option value="Memoria Flash">Memorias Flash</option>
            <option value="Memoria RAM">Memorias RAM</option>
            <option value="Monitor">Monitores</option>
            <option value="Placa Madre">Placas Madre</option>
            <option value="Mouse">Mouse</option>
            <option value="Tablet">Tablets</option>
            <option value="Tarjeta Video">Tarjetas de Video</option>
            <option value="Teclado">Teclados</option>
            <option value="UPS">UPS</option>
        </select>
        <input type="text" name="buscar" placeholder="Buscar productos...">
        <button type="submit"><i class="fas fa-search"></i></button>
    </form>

    <div class="topbar-icons">
        @auth
            @if(Auth::user()->es_admin)
                <a href="{{ route('admin.productos.index') }}" class="topbar-icon">
                    <span><i class="fas fa-tools"></i></span>
                    <span>Administrar</span>
                </a>
            @endif
        @endauth

        <a href="{{ route('carrito') }}" class="topbar-icon">
            <span><i class="fas fa-shopping-cart"></i></span>
            <span>Carrito</span>
        </a>
        <button onclick="toggleDarkMode()" class="topbar-icon">
            <span><i class="fas fa-moon"></i></span>
            <span>Oscuro</span>
        </button>

        @auth
            <a href="{{ route('profile.edit') }}" class="topbar-icon">
                <span><i class="fas fa-user"></i></span>
                <span>Mi cuenta</span>
            </a>
        @else
            <a href="{{ route('login') }}" class="topbar-icon">
                <span><i class="fas fa-user"></i></span>
                <span>Mi cuenta</span>
            </a>
        @endauth
    </div>
</header>
