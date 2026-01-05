<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="{{ route('dashboard') }}" class="brand-link text-center">
        <span class="brand-text fw-bold">Procurement</span>
    </a>

    <div class="sidebar">
        <nav class="mt-3">
            <ul class="nav nav-pills nav-sidebar flex-column">

                <!-- Dashboard -->
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link active">
                        <i class="nav-icon bi bi-speedometer2"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <!-- Employee -->
                <li class="nav-header">EMPLOYEE</li>

                <li class="nav-item">
                    <a href="{{ route('purchase_requests.index') }}" class="nav-link">
                        <i class="nav-icon bi bi-file-text"></i>
                        <p>Mes demandes</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('purchase_requests.create') }}" class="nav-link">
                        <i class="nav-icon bi bi-plus-circle"></i>
                        <p>Nouvelle demande</p>
                    </a>
                </li>

                <!-- Admin -->
                @if(auth()->user()->role === 'admin')
                <li class="nav-header">ADMIN</li>

                <li class="nav-item">
                    <a href="{{ route('users.index') }}" class="nav-link">
                        <i class="nav-icon bi bi-people"></i>
                        <p>Utilisateurs</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('suppliers.index') }}" class="nav-link">
                        <i class="nav-icon bi bi-truck"></i>
                        <p>Fournisseurs</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('products.index') }}" class="nav-link">
                        <i class="nav-icon bi bi-box"></i>
                        <p>Produits</p>
                    </a>
                </li>
                @endif

            </ul>
        </nav>
    </div>
</aside>