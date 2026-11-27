
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Café BLCK CO</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f5f0e8;
            color: #2d211b;
        }

        header {
            background-color: #241914;
            color: white;
            padding: 22px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 25px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 25px;
            font-size: 15px;
        }

        nav a:hover {
            color: #c69b70;
        }

        .principal {
            min-height: 480px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px 20px;
            background: linear-gradient(
                rgba(36, 25, 20, 0.75),
                rgba(36, 25, 20, 0.75)
            );
            color: white;
        }

        .principal h1 {
            font-size: 52px;
            margin-bottom: 20px;
        }

        .principal p {
            font-size: 19px;
            max-width: 600px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .boton {
            background-color: #b98254;
            color: white;
            padding: 14px 28px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
        }

        .boton:hover {
            background-color: #94633e;
        }

        .contenido {
            padding: 65px 10%;
            text-align: center;
        }

        .contenido h2 {
            font-size: 30px;
            margin-bottom: 20px;
        }

        .contenido p {
            font-size: 17px;
            line-height: 1.7;
            max-width: 750px;
            margin: auto;
        }

        footer {
            background-color: #241914;
            color: white;
            text-align: center;
            padding: 22px;
        }

        @media (max-width: 600px) {
            header {
                flex-direction: column;
                gap: 15px;
            }

            nav a {
                margin: 0 8px;
            }

            .principal h1 {
                font-size: 36px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="logo">CAFÉ BLCK CO</div>

        <nav>
            <a href="/">Inicio</a>
            <a href="#nosotros">Nosotros</a>
            <a href="#contacto">Contacto</a>
        </nav>
    </header>

    <main>
        <section class="principal">
            <h1>Bienvenido a Café BLCK CO</h1>

            <p>
                Descubre una experiencia única alrededor del café.
                Calidad, sabor y pasión en cada taza.
            </p>

            <a href="#nosotros" class="boton">
                Conócenos
            </a>
        </section>

        <section class="contenido" id="nosotros">
            <h2>Sobre nosotros</h2>

            <p>
                Café BLCK CO es un espacio dedicado a ofrecer
                una experiencia especial para los amantes del café.
                Nuestro propósito es brindar calidad, buen servicio
                y momentos únicos en cada visita.
            </p>
        </section>
    </main>

    <footer id="contacto">
        <p>© 2026 Café BLCK CO - Todos los derechos reservados.</p>
    </footer>

</body>
</html>
