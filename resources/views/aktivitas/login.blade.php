<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* General Setup for Centering */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #fdf6f9; /* Background sangat terang */
            color: #333;
            display: flex; 
            align-items: center; /* Centering vertikal */
            justify-content: center; /* Centering horizontal */
            min-height: 100vh;
        }

        /* Login Card Styling */
        .login-card {
            width: 100%;
            max-width: 400px; /* Lebar maksimum card */
            background: white;
            padding: 30px; 
            border-radius: 20px; /* Sudut membulat */
            /* Shadow dengan sedikit nuansa pink */
            box-shadow: 0 10px 30px rgba(255, 111, 145, 0.2); 
            text-align: center;
        }

        .login-card h2 {
            color: #ff6f91; /* Warna pink accent */
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 25px;
        }

        /* Form Elements Styling */
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }

        .form-label {
            display: block;
            color: #444;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid #fad0c4; /* Border warna coral lembut */
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s;
            background-color: #fff0f5; /* Background input sangat lembut */
        }

        .form-input:focus {
            outline: none;
            border-color: #ff6f91; /* Border pink saat fokus */
            box-shadow: 0 0 0 3px rgba(255, 111, 145, 0.3); /* Ring shadow pink */
            background-color: white;
        }
        
        /* Remember Me Checkbox */
        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
            justify-content: flex-start;
        }
        .remember-me label {
            margin-left: 8px;
            font-size: 14px;
            color: #666;
        }

        /* Login Button Styling */
        .login-button {
            width: 100%;
            padding: 12px;
            /* Gradien pink/coral */
            background: linear-gradient(90deg, #ff9a9e, #ff6f91); 
            color: white;
            font-weight: bold;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            /* Shadow pada tombol */
            box-shadow: 0 5px 15px rgba(255, 111, 145, 0.4); 
        }

        .login-button:hover {
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: 0 7px 20px rgba(255, 111, 145, 0.5);
        }

        /* Styling Pesan Error (Opsional) */
        .alert-error {
            background-color: #fcebeb;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
            text-align: left;
        }
    </style>
</head>
<body>

    <div class="login-card"> 
        <h2>Login Admin</h2>

        @if ($errors->any())
            <div class="alert-error" role="alert">
                <p>{{ $errors->first() }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}"> 
            @csrf

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input 
                    type="email" 
                    id="email" 
                    name="email" 
                    class="form-input" 
                    value="{{ old('email') }}" 
                    placeholder="Masukkan email"
                    required 
                    autocomplete="email" 
                    autofocus
                >
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password</label>
                <input 
                    type="password" 
                    id="password" 
                    name="password" 
                    class="form-input" 
                    placeholder="********"
                    required 
                    autocomplete="current-password"
                >
            </div>

            <div class="remember-me">
                <input type="checkbox" name="remember" id="remember" style="margin-right: 5px;">
                <label for="remember">Remember Me</label>
            </div>

            <div class="form-group" style="margin-bottom: 0;">
                <button 
                    type="submit" 
                    class="login-button"
                >
                    Login
                </button>
            </div>
        </form>
    </div>

</body>
</html>