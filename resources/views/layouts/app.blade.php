<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Inventori Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            background-color: #f9fafb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .wrapper {
            display: flex;
            min-height: 100vh;
        }
        /* Sidebar */
        .sidebar {
            width: 230px;
            background: #111827;
            color: white;
            padding: 20px 15px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .sidebar h2 {
            color: #fff;
            text-align: center;
            font-size: 1.4rem;
            margin-bottom: 20px;
            letter-spacing: 1px;
        }
        .sidebar ul {
            list-style: none;
            padding-left: 0;
        }
        .sidebar ul li {
            margin: 8px 0;
        }
        .sidebar ul li a {
            display: block;
            text-decoration: none;
            color: #d1d5db;
            padding: 10px 15px;
            border-radius: 8px;
            transition: 0.2s;
        }
        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            background-color: #2563eb;
            color: #fff;
        }
        /* Main content */
        .main-content {
            flex: 1;
            padding: 30px;
        }
        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .topbar h1 {
            font-size: 1.6rem;
            color: #1f2937;
            margin: 0;
        }
        .user-info {
            font-weight: 500;
            color: #374151;
        }
        footer {
            color: #9ca3af;
            font-size: 0.9rem;
            text-align: center;
            padding-top: 20px;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div>
                <h2>📦 Inventori</h2>
                <ul>
                    <li><a href="{{ route('products.index') }}" class="{{ request()->is('products*') ? 'active' : '' }}">🧴 Products</a></li>
                    <li><a href="{{ route('orders.index') }}" class="{{ request()->is('orders*') ? 'active' : '' }}">🛒 Orders</a></li>
                    <li><a href="{{ route('settings.index') }}" class="{{ request()->is('settings*') ? 'active' : '' }}">⚙️ Settings</a></li>
                </ul>
            </div>

            <footer>
                <p>© {{ date('Y') }} Rifki Store</p>
            </footer>
        </div>

        <!-- Main content -->
        <div class="main-content">
            <div class="topbar">
                <h1>@yield('title', 'Dashboard')</h1>
                <div class="user-info">
                    Halo, <b>Muhammad Rifki Ardiansyah 👑</b>
                </div>
            </div>

            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
