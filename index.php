<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", Roboto, sans-serif;

            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;

            background: linear-gradient(135deg, #1b1819, #3b262a, #76232f);
            background-size: 250% 250%;
            animation: bgMove 12s ease infinite;
        }

        @keyframes bgMove {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .logo {
            width: 95px;
            margin-bottom: 25px;
            filter: drop-shadow(0px 4px 8px rgba(0,0,0,0.4));
        }

        .login-card {
            width: 380px;
            background: #fafafa;
            padding: 40px;
            border-radius: 16px;

            box-shadow: 0 8px 30px rgba(0,0,0,0.45);
            border: 1px solid #e0e0e0;

            text-align: center;
            color: #1e1e1e;
        }

        .login-card h2 {
            font-size: 27px;
            margin-bottom: 28px;
            font-weight: 600;
            color: #76232f;
        }

        .input-box {
            text-align: left;
            margin-bottom: 18px;
        }

        .input-box label {
            font-size: 14px;
            margin-bottom: 6px;
            display: block;
            color: #333;
        }

        .input-box input {
    		width: 90%;
    		padding: 13px;
    		border: 1px solid #ccc;
    		border-radius: 8px;
    		background: white;
    		font-size: 14px;
    		color: #222;
    		outline: none;
    		margin-left: 0;
    		margin-right: auto;
	  }

        .input-box input:focus {
            border-color: #76232f;
            box-shadow: 0 0 7px rgba(118,35,47,0.35);
        }

        button {
            margin-top: 18px;
            width: 100%;
            padding: 14px;
            background: #76232f;
            border: none;
            border-radius: 8px;

            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.25s ease-in-out;
        }

        button:hover {
            background: #8c2f3e;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.35);
        }

	.error-msg {
    		margin-top: -5px;
    		margin-bottom: 10px;
    		font-size: 13px;
    		color: #a30000;
    		font-weight: 600;
    		text-align: left;
    		width: 90%;
	}


    </style>

</head>

<body>
    <img src="logo.png" class="logo" alt="Logo">

    <div class="login-card">

        <h2>Iniciar Sesión</h2>

        <form action="validacion.php" method="POST">

            <div class="input-box">
                <label for="codusu">Código de Usuario</label>
                <input type="text" name="codusu" id="codusu" value="<?php echo isset($_GET['u']) ? htmlspecialchars($_GET['u']) : ''; ?>" required>
            </div>

            <div class="input-box">
                <label for="clvusu">Contraseña</label>
                <input type="password" name="clvusu" id="clvusu" required>
            </div>

		<?php if (isset($_GET['error'])): ?>
    			<p class="error-msg">Usuario o contraseña incorrectos</p>
		<?php endif; ?>


            <button type="submit">Ingresar</button>

        </form>

    </div>

</body>

</html>