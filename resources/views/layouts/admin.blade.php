
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Admin | STUNTOVIA</title>

    <script>
        (function () {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.setAttribute('data-theme', savedTheme);
        })();
    </script>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/theme.css') }}">
</head>

<body>

<div class="admin-layout">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">

        <!-- LOGO -->
        <div class="sidebar-brand d-flex align-items-center gap-2 mb-4">
            <img
                src="{{ asset('images/logo-stuntovia.jpeg') }}"
                alt="Logo STUNTOVIA"
                width="45"
                height="45"
                style="object-fit: contain;"
            >

            <div>
                <h5 class="mb-0">STUNTOVIA</h5>
                <small class="text-secondary">Administrator Panel</small>
            </div>
        </div>

        <!-- NAVIGASI -->
        <ul class="nav flex-column">

            <li class="nav-item mb-2">
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                   href="{{ route('admin.dashboard') }}">
                    📊 Dashboard
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                   href="{{ route('admin.users.index') }}">
                    👥 Data Pengguna
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.children.*') ? 'active' : '' }}"
    href="{{ route('admin.children.index') }}">
    👶 Data Anak
</a>
            </li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.monitorings.*') ? 'active' : '' }}"
   href="{{ route('admin.monitorings.index') }}">
    📏 Data Pemantauan
</a>
            </li>

            <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.results.*') ? 'active' : '' }}"
       href="{{ route('admin.results.index') }}">
        📈 Hasil Pemeriksaan
    </a>
</li>

            <li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.educations.*') ? 'active' : '' }}"
       href="{{ route('admin.educations.index') }}">
        💡 Edukasi Stunting
    </a>
</li>

<li class="nav-item">
    <a class="nav-link {{ request()->routeIs('admin.narrative-templates.*') ? 'active' : '' }}"
       href="{{ route('admin.narrative-templates.index') }}">
        📝 Template Narasi
    </a>
</li>

            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.reports.*') ? 'active' : '' }}"
                   href="{{ route('admin.reports.index') }}">
                    📑 Laporan
                </a>
            </li>

            <!-- LOGOUT -->
            <li class="nav-item mt-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit"
                            class="btn btn-sm btn-outline-light w-100">
                        ↪ Logout
                    </button>
                </form>
            </li>

        </ul>
    </aside>

    <!-- KONTEN UTAMA -->
    <main class="admin-content">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')

    </main>

</div>

<script>
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });

    function toggleTheme() {
        const current =
            document.documentElement.getAttribute('data-theme') || 'light';

        const next = current === 'dark' ? 'light' : 'dark';

        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('theme', next);
    }
</script>

</body>
</html>
