<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>GLPI TicketPro</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            color: white;
        }

        /* NAVBAR */
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
        }

        .logo {
            font-size: 20px;
            font-weight: 600;
        }

        .nav-links a {
            margin-left: 20px;
            text-decoration: none;
            color: #cbd5f5;
            transition: 0.3s;
        }

        .nav-links a:hover {
            color: white;
        }

        /* HERO */
        .hero {
            height: 80vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            flex-direction: column;
        }

        .hero h1 {
            font-size: 60px;
            margin-bottom: 15px;
        }

        .hero span {
            color: #38bdf8;
        }

        .hero p {
            color: #94a3b8;
            font-size: 18px;
            margin-bottom: 30px;
        }

        /* BOTONES */
        .buttons {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 12px 25px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-size: 15px;
            transition: 0.3s;
        }

        .btn-primary {
            background: #38bdf8;
            color: black;
        }

        .btn-primary:hover {
            background: #0ea5e9;
        }

        .btn-secondary {
            background: transparent;
            border: 1px solid #38bdf8;
            color: #38bdf8;
        }

        .btn-secondary:hover {
            background: #38bdf8;
            color: black;
        }

        /* FOOTER */
        .footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <div class="navbar">
        <div class="logo">GLPI TicketPro</div>
        <div class="nav-links">
            <a href="#">Inicio</a>
            <a href="#">Tickets</a>
            <a href="#">Login</a>
        </div>
    </div>

    <!-- HERO -->
    <div class="hero">
        <h1>Bienvenido a <span>GLPI</span></h1>
        <p>Sistema moderno de gestión de tickets para soporte técnico</p>

        <div class="buttons">
            <button class="btn btn-primary">Crear Ticket</button>
            <button class="btn btn-secondary">Iniciar Sesión</button>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        © 2026 GLPI TicketPro - Todos los derechos reservados
    </div>

</body>
</html>