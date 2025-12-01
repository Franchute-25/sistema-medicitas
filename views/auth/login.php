<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | MediCitas</title>
    <link rel="stylesheet" href="../../public/css/main.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>

    <div class="login-container">
        <div class="logo-placeholder">
            <img src="https://cdn-icons-png.flaticon.com/512/3063/3063176.png" alt="Logo Clínica">
        </div>
        
        <h2>Bienvenido</h2>
        <p class="subtitle">Ingresa tus credenciales para acceder</p>

        <form action="../../controllers/LoginController.php" method="POST">
            
            <div class="input-group">
                <label for="email">Correo Electrónico</label>
                <input type="email" id="email" name="email" placeholder="ejemplo@medicitas.com" required>
            </div>

            <div class="input-group">
                <label for="password">Contraseña</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <button type="submit" class="btn-login">
                Ingresar al Sistema <i class="fas fa-arrow-right"></i>
            </button>
        </form>
    </div>

</body>
</html>