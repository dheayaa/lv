<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* CSS Kustom untuk Dashboard */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #f4f7f6; /* Light gray background */
            display: flex;
            min-height: 100vh;
            color: #333;
        }
        
        /* Sidebar (Gaya Putih) */
        .sidebar {
            width: 250px;
            background: white;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.05);
            padding: 20px 0;
            display: flex;
            flex-direction: column;
        }

        .sidebar h3 {
            color: #333;
            text-align: center;
            margin-bottom: 30px;
            font-weight: 700;
        }

        .nav-item {
            padding: 12px 25px;
            color: #555;
            text-decoration: none;
            transition: background 0.3s;
            display: block;
            border-left: 3px solid transparent;
        }

        /* Styling Item Navigasi Aktif */
        .nav-item.active {
            background: #fff0f5; /* Light pink background */
            color: #ff6f91; /* Pink accent */
            border-left: 3px solid #ff6f91;
            font-weight: 600;
        }

        .nav-item:hover {
            background: #f0f0f0;
        }

        /* Main Content Area */
        .main-content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        /* Header Bar */
        .header-bar {
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .logout-button {
            padding: 8px 15px;
            background: #ff6f91; /* Pink */
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: opacity 0.3s;
        }

        .logout-button:hover {
            opacity: 0.9;
        }

        /* Dashboard Body */
        .dashboard-body {
            padding: 30px;
        }

        .dashboard-body h1 {
            font-size: 2em;
            color: #333;
            margin-bottom: 5px;
        }

        .dashboard-body p {
            color: #888;
            margin-bottom: 25px;
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <h3>Admin System</h3>
        <a href="{{ route('admin.dashboard') }}" class="nav-item active">Dashboard</a>
        <a href="{{ route('aktivitas.index') }}" class="nav-item">Kelola Aktivitas</a>
        </div>

    <div class="main-content">
        
        <div class="header-bar">
            <div class="user-info">
                <span>Admin User</span>
                @if(Auth::guard('admin')->check())
                    <span style="font-weight: 600; color: #ff6f91;">{{ Auth::guard('admin')->user()->email }}</span>
                @endif
                
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-button">Logout</button>
                </form>
            </div>
        </div>

        <div class="dashboard-body">
            <h1>Dashboard</h1>
            <p>Selamat datang di halaman admin</p>
            
            </div>
    </div>

</body>
</html>