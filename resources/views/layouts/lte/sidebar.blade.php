<!--begin::Sidebar-->
<aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">

    <div class="sidebar-brand">
        <a href="#" class="brand-link">
            <img src="{{ asset('assets/img/AdminLTELogo.png') }}" class="brand-image opacity-75 shadow" />
            <span class="brand-text fw-light">
                {{ session('role')->{'NAMA ROLE'} ?? 'Guest' }}
            </span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        <nav class="mt-2">

            @php
                $role = session('role')->{'NAMA ROLE'} ?? null;
            @endphp

            {{-- ================= SUPERADMIN ================= --}}
            @if ($role === 'Superadmin')

            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview">
                
                <li class="nav-item">
                    <a href="{{ route('superadmin.dashboard') }}" class="nav-link">
                        <i class="nav-icon bi bi-speedometer"></i><p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-box-seam-fill"></i>
                        <p>Data Master<i class="nav-arrow bi bi-chevron-right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('superadmin.user.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i><p>Data User</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('superadmin.vendor.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i><p>Data Vendor</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('superadmin.satuan.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i><p>Data Satuan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('superadmin.barang.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i><p>Data Barang</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('superadmin.margin.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i><p>Data Margin</p>
                            </a>
                        </li>

                    </ul>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>Transaksi<i class="nav-arrow bi bi-chevron-right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">

                        <li class="nav-item">
                            <a href="{{ route('superadmin.pengadaan.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i><p>Pengadaan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('superadmin.penerimaan.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i><p>Penerimaan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('superadmin.penjualan.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i><p>Penjualan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('superadmin.retur.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-circle"></i><p>Retur</p>
                            </a>
                        </li>

                    </ul>
                </li>

                <li class="nav-item">
                    <a href="{{ route('superadmin.stok.index') }}" class="nav-link">
                        <i class="nav-icon bi bi-file-earmark"></i><p>Stok</p>
                    </a>
                </li>

            </ul>

            @endif


            {{-- ================= ADMIN ================= --}}
            @if ($role === 'Admin')

            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview">

                <li class="nav-item">
                    <a href="{{ route('adminn.dashboard') }}" class="nav-link">
                        <i class="nav-icon bi bi-speedometer"></i><p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-box-seam-fill"></i>
                        <p>Data Master<i class="nav-arrow bi bi-chevron-right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('adminn.barang.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-box-seam"></i><p>Data Barang</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon bi bi-people-fill"></i>
                        <p>Transaksi<i class="nav-arrow bi bi-chevron-right"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('adminn.penjualan.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-cart4"></i><p>Penjualan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('adminn.pengadaan.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-truck"></i><p>Pengadaan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('adminn.penerimaan.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-clipboard-check"></i><p>Penerimaan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('adminn.retur.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-recycle"></i><p>Retur</p>
                            </a>
                        </li>
                    </ul>
                </li>
                        <li class="nav-item">
                            <a href="{{ route('adminn.stok.index') }}" class="nav-link">
                                <i class="nav-icon bi bi-box"></i><p>Stok</p>
                            </a>
                        </li>


            @endif

            {{-- Logout --}}
            <li class="nav-item p-3">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger w-100 fw-bold">Logout</button>
                </form>
            </li>

        </nav>
    </div>

</aside>
<!--end::Sidebar-->
