<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Usuario</title>
    <style>
      
         body {
        background: radial-gradient(circle, #8250e0 0%, #3a2266 100%);
    }
       h1 {
         font-family: 'Helvetica Neue', Arial, sans-serif;
         color: #444;/
         font-size: 32px;
         font-weight: 250; 
         margin-bottom: 25px;
         letter-spacing: 1px; 
         text-transform: none; 
}
        
        .form-container {
            width: 350px;
            margin: 50px auto;
            padding: 30px;
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            text-align: center;
        }
        
        /* Estilos de los campos y etiquetas */
         label {
             font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
             color: #555; 
            font-weight: 600; 
            display: block;
            margin-top: 15px;
            text-align: left;
}
        
        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: calc(100% - 20px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            margin-top: 5px;
        }

        /* Estilos del botón */
        .btn {
            background-color: #8250e0;
            color: white;
            border: none;
            padding: 12px 20px;
            font-size: 16px;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            margin-top: 20px;
        }
        
        .btn:hover {
            background-color: #6e44b9;
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h1>Crear nuevo usuario</h1>
        <form method="POST" action="/register-user">
            @csrf
            <label for="name">Nombre:</label><br>
            <input type="text" id="name" name="name"><br><br>
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email"><br><br>
            <label for="password">Contraseña:</label><br>
            <input type="password" id="password" name="password"><br><br>
            <button type="submit" class="btn">Registrar</button>
        </form>
    </div>
</body>
</html>