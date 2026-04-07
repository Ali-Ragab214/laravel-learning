<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg" style="background-color: #1a1a1a !important;">
    <div class="container">

        <!-- Logo -->
        <a class="navbar-brand fw-bold text-white" href="/">MyApp</a>

        <!-- Mobile button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navMenu">

            <!-- Left Links -->
            <ul class="navbar-nav me-auto">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('orders.index') }}">Orders</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('orders.create') }}">Create Order</a>
                </li>

            </ul>

            <!-- Right Links (Auth) -->
            <ul class="navbar-nav ms-auto">

                {{-- Guest --}}
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('showLogin') }}">Login</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('showRegister') }}">Register</a>
                    </li>
                @endguest


                {{-- Authenticated --}}
                @auth
                    <li class="nav-item">
                        <span class="nav-link">Hello, {{ auth()->user()->name }}</span>
                    </li>

                    <li class="nav-item">
                        <form method="POST" action="/logout">
                            @csrf
                            <button class="btn btn-danger ms-2">Logout</button>
                        </form>
                    </li>
                @endauth

            </ul>

        </div>
    </div>
</nav>
