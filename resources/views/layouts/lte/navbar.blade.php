<nav class="app-header navbar navbar-expand bg-body">
    <ul class="navbar-nav ms-auto">

        @php
            $user = session('user');
            $role = session('role')->{'NAMA ROLE'} ?? null;
        @endphp

        <li class="nav-item d-flex align-items-center me-3 text-dark fw-bold">
            ({{ $role ?? 'No Role' }})
        </li>

    </ul>
</nav>
