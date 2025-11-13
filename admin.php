<?php
session_start();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Administrador</title>

    <style>

        body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", Roboto, sans-serif;
            height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            background: linear-gradient(135deg, #672730, #47161d, #874653);
            background-size: cover;
        }

        .card {
            width: 450px;
            background: #fafafa;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.45);
            text-align: center;
            border: 1px solid #e0e0e0;
        }

        h1 {
            margin-top: 0;
            font-size: 32px;
            color: #76232f;
            font-weight: 700;
        }

        p {
            font-size: 18px;
            color: #333;
            margin-top: 15px;
        }

	.logout-btn {
    		position: absolute;
    		top: 20px;
    		right: 25px;

    		background: #76232f;
    		color: #fff;
    		padding: 10px 18px;
    		font-size: 14px;
    		font-weight: 600;

    		border: 2px solid rgba(255, 255, 255, 0.55);
    		border-radius: 8px;
    		cursor: pointer;

    		transition: 0.25s ease-in-out;
    		text-decoration: none;
	  }

	.logout-btn:hover {
    		background: #8c2f3e;
    		box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    		transform: translateY(-2px);
	  }

    </style>
</head>
<body>

    <div class="card">
        <h1>Bienvenido, Administrador</h1>
        <p>Usted ingresó correctamente con privilegios de <b>Administrador</b>.</p>
    </div>

	<a href="logout.php" class="logout-btn">Cerrar sesión</a>

</body>
</html>