
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel principal | Café BLCK CO</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f4f0eb;
            color: #30251e;
        }

        header {
            background: #211a16;
            color: white;
            padding: 22px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h1 {
            color: #d6a66a;
            letter-spacing: 2px;
            font-size: 23px;
        }

        .logout button {
            background: #b9824b;
            color: #211a16;
            border: none;
            padding: 10px 18px;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        .logout button:hover {
            background: #d6a66a;
        }

        main {
            padding: 40px;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .welcome p {
            color: #76685e;
        }

        .modules {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 22px;
        }

        .module {
            background: white;
            padding: 25px;
            border-radius: 12px;
            border-left: 5px solid #b9824b;
            box-shadow: 0 4px 12px #0000000d;
        }

        .module h3 {
            margin-bottom: 12px;
            color: #76502f;
        }

        .module p {
            color: #76685e;
            font-size: 14px;
            line-height: 1.5;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #8b7c70;
            font-size: 13px;
        }

        @media (max-width: 600px) {
            header {
                padding: 18px;
                gap: 15px;
                flex-wrap: wrap;
            }

            main {
                padding: 25px 18px;
            }
        }
    </style>
</head>

<body>

    <header>
        <h1>CAFÉ BLCK CO</h1>

        <form class="logout" action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </header>

    <main>

        <section class="welcome">
    <h2>¡Bienvenido al panel principal!</h2>

    <p>
        Hola,
        <strong>{{ auth()->user()->name }}</strong>
    </p>

    <p>
        Rol:
        <strong>{{ auth()->user()->role->nombre }}</strong>
    </p>

    <p>Desde aquí podrás gestionar las actividades de Café BLCK CO.</p>
</section>

        <section class="modules">

            <div class="module">
                <h3>Usuarios</h3>
                <p>Administración de usuarios, roles y permisos del sistema.</p>
            </div>

            <div class="module">
                <h3>Productos</h3>
                <p>Gestión de cafés, bebidas y categorías.</p>
            </div>

            <div class="module">
                <h3>Mesas</h3>
                <p>Organización y control de las mesas del establecimiento.</p>
            </div>

            <div class="module">
                <h3>Pedidos</h3>
                <p>Registro y seguimiento de los pedidos realizados.</p>
            </div>

            <div class="module">
                <h3>Cuentas y pagos</h3>
                <p>Control de cuentas y registro de pagos.</p>
            </div>

            <div class="module">
                <h3>Eventos</h3>
                <p>Administración de eventos del establecimiento.</p>
            </div>

            <div class="module">
                <h3>Ropa</h3>
                <p>Gestión de productos de la línea de ropa.</p>
            </div>

            <div class="module">
                <h3>Ventas y reportes</h3>
                <p>Consulta de ventas e información del negocio.</p>
            </div>

        </section>

    </main>

    <footer>
        © 2026 Café BLCK CO - Sistema de gestión comercial
    </footer>

</body>
</html>
