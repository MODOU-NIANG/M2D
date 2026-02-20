<ul class="nav flex-column text-white">

    <li class="nav-item">
        <a href="{{ route('dashboard') }}"
           class="nav-link text-white {{ request()->routeIs('dashboard') ? 'active bg-primary' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i>
            Dashboard
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('vehicule.index') }}"
           class="nav-link text-white {{ request()->routeIs('vehicule.*') ? 'active bg-primary' : '' }}">
            <i class="bi bi-car-front me-2"></i>
            Véhicules
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('client.index') }}"
           class="nav-link text-white {{ request()->routeIs('client.*') ? 'active bg-primary' : '' }}">
            <i class="bi bi-people me-2"></i>
            Clients
        </a>
    </li>

    <li class="nav-item">
        <a href="{{ route('location.index') }}"
           class="nav-link text-white {{ request()->routeIs('location.*') ? 'active bg-primary' : '' }}">
            <i class="bi bi-receipt me-2"></i>
            Locations
        </a>
    </li>

</ul>
