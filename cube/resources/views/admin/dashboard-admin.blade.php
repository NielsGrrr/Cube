<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin CUBE</title>
    @vite(['resources/css/app.css'])
</head>

<body>

    <div class="admin-layout">

        {{-- Sidebar --}}
        <aside class="admin-sidebar" style="background-color: #f3f4f6;">
            <div class="admin-logo">CUBE ADMIN</div>

            <a href="{{ url('/admin') }}" class="admin-link {{ Request::is('*admin') ? 'active' : '' }}">Dashboard</a>
            <a href="{{ url('/admin/velos') }}"
                class="admin-link {{ Request::is('*admin/velos') ? 'active' : '' }}">Vélos</a>
            <a href="{{ url('/admin/accessoires') }}"
                class="admin-link {{ Request::is('*admin/accessoires') ? 'active' : '' }}">Accessoires</a>
            <a href="{{ url('/client/list') }}"
                class="admin-link {{ Request::is('*client/list') ? 'active' : '' }}">Clients</a>

            <div>
                <a href="{{ url('/') }}" class="admin-link" style="background: #f3f4f6; color: black;">
                    ← Retour au site
                </a>
            </div>
        </aside>

        <main class="admin-main">
            @yield('admin-main')
        </main>

    </div>

</body>

</html>