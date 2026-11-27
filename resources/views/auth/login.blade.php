
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | Café BLCK CO</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #171411;
            color: #fff;
        }

        .login-container {
            width: 90%;
            max-width: 420px;
            background: #27211d;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 35px #0008;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            color: #d6a66a;
            font-size: 30px;
            letter-spacing: 3px;
        }

        .logo p {
            color: #b9aaa0;
            margin-top: 8px;
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #e6d8ca;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #55483e;
            border-radius: 8px;
            background: #171411;
            color: white;
            outline: none;
        }

        input:focus {
            border-color: #d6a66a;
        }

        .remember {
            margin-bottom: 20px;
            color: #e6d8ca;
            font-size: 14px;
        }

        .remember label {
            display: flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }

        .remember input {
            width: auto;
            margin: 0;
            accent-color: #b9824b;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #b9824b;
            color: #171411;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #d6a66a;
        }

        .error {
            background: #642f2f;
            color: #ffdada;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .footer {
            text-align: center;
            color: #a99a8e;
            font-size: 12px;
            margin-top: 25px;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="logo">
            <h1>CAFÉ BLCK CO</h1>
            <p>Sistema de gestión comercial</p>
        </div>

        <h2>Iniciar sesión</h2>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Correo electrónico</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Ingrese su correo"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Ingrese su contraseña"
                    required
                >
            </div>

            <div class="remember">
                <label>
                    <input
                        type="checkbox"
                        name="recordar"
                        value="1"
                    >
                    Mantener sesión iniciada
                </label>
            </div>

            <button type="submit">Ingresar</button>

        </form>

        <div class="footer">
            © 2026 Café BLCK CO - Todos los derechos reservados
        </div>

    </div>

</body>
</html>
