<header style="background: #fff; color: #1e6a94;">
    <div class="sitebar"
        style="display: flex; align-items: center; justify-content: space-between; padding: 0.75rem 1rem;">
        <a href="{{ url('/') }}"
            style="color: #1e6a94; text-decoration: none;">
            <h1 style="font-size: 1.2rem; letter-spacing: 1px; margin: 0;">
                Apoio do Consumidor
            </h1>
        </a>
        <nav aria-label="principal">
            @guest
                <a class="btn" href="{{ route('login') }}"
                    style="text-decoration: none; font-weight: 600; min-width: 0; border: 1px solid gray;">
                    Entrar
                </a>
                <a class="btn secondary" href="{{ route('cadastro') }}"
                    style="text-decoration: none; font-weight: 600; min-width: 0; border: 0px solid gray; background-color:#1e6a94; color: #fff">
                    Cadastrar
                </a>
            @else
                <a class="btn" href="{{ route('dashboard') }}"
                    style="text-decoration: none; font-weight: 600; min-width: 0; border: 0px solid gray; background-color:#1e6a94; color: #fff">
                    Minha conta
                </a>
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn secondary"
                        style="text-decoration: none; font-weight: 600; min-width: 0; background:none; border:none; cursor:pointer;">
                        Sair
                    </button>
                </form>
            @endguest
        </nav>
    </div>
</header>
