<!DOCTYPE html>
 <html lang="es">

 <head>
   <meta charset="UTF-8">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Fortnite - Iniciar Sesión</title>

   <!-- Bootstrap -->
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

   <!-- Fuente estilo Fortnite -->
   <link href="https://fonts.googleapis.com/css2?family=Luckiest+Guy&display=swap" rel="stylesheet">

   <style>
     body {
       margin: 0;
       font-family: 'Luckiest Guy', sans-serif;
       color: #fff;
       overflow: hidden;
     }

     /* 🎥 Video de fondo */
     .video-background {
       position: fixed;
       top: 0;
       left: 0;
       width: 100%;
       height: 100%;
       object-fit: cover;
       z-index: -1;
     }

     /* Overlay */
     .overlay {
       position: fixed;
       top: 0;
       left: 0;
       width: 100%;
       height: 100%;
       background: rgba(46, 2, 73, 0.6);
       z-index: -1;
     }

     /* Contenedor del login */
     .login-container {
       height: 100vh;
       display: flex;
       justify-content: center;
       align-items: center;
     }

     .login-box {
       background: rgba(0, 0, 0, 0.6);
       border-radius: 20px;
       padding: 40px;
       width: 350px;
       box-shadow: 0px 0px 20px #FF2E92;
       text-align: center;
     }

     .login-box h1 {
       color: #FFD600;
       margin-bottom: 25px;
       text-shadow: 2px 2px #2E0249;
     }

     .form-control {
       background: #2E0249;
       border: none;
       border-radius: 10px;
       color: #fff;
       font-size: 16px;
       margin-bottom: 15px;
     }

     .form-control:focus {
       outline: none;
       box-shadow: 0px 0px 8px #00BFFF;
     }

     .btn-login {
       background-color: #FF2E92;
       color: #fff;
       border: none;
       border-radius: 12px;
       padding: 12px;
       font-size: 18px;
       width: 100%;
       transition: 0.3s;
       margin-bottom: 10px;
     }

     .btn-login:hover {
       background-color: #FFD600;
       color: #2E0249;
       transform: scale(1.05);
     }

     /* Botón volver */
     .btn-back {
       background-color: #00BFFF;
       color: #fff;
       border: none;
       border-radius: 12px;
       padding: 12px;
       font-size: 16px;
       width: 100%;
       transition: 0.3s;
     }

     .btn-back:hover {
       background-color: #FFD600;
       color: #2E0249;
       transform: scale(1.05);
     }

     .extra-links {
       margin-top: 15px;
       font-size: 14px;
     }

     .extra-links a {
       color: #00BFFF;
       text-decoration: none;
     }

     .extra-links a:hover {
       text-decoration: underline;
     }
   </style>
 </head>

 <body>

   <!-- 🎥 Video de fondo -->
   <video class="video-background" autoplay muted loop playsinline>
     <source src="resources/videos/iniciar.mp4" type="video/mp4">
     Tu navegador no soporta videos HTML5.
   </video>
   <div class="overlay"></div>

   <!-- 📦 Caja de login -->
   <div class="login-container">
     <div class="login-box">
       <h1>Iniciar Sesión</h1>
       <form action="inicio.php" method="post">
         <input type="text" class="form-control" placeholder="Usuario" required name="username">
         <input type="password" class="form-control" placeholder="Contraseña" required name="password">
         <button type="submit" class="btn-login" name="iniciar">Entrar</button>
       </form>

       <!-- Botón volver -->
       <a href="index.html">
         <button type="button" class="btn-back">⬅ Volver al inicio</button>
       </a>

       <div class="extra-links">
         <a href="ingemail.php">¿Olvidaste tu contraseña?</a><br>
         <a href="registrarse.php">Crear una cuenta</a> <br> <br>
         <a href="confirmar.php">Confirmar correo</a><br>
       </div>
     </div>
   </div>


   <!-- Scripts Bootstrap -->
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
 </body>

 </html>