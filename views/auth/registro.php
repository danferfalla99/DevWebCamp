<main class="auth">
    <h2 class="auth__heading"><?php echo $titulo ?></h2>
    <p class="auth__texto"> Regístrate en DevWebCamp</p>
    <?php 
    require_once __DIR__ . '/../templates/alertas.php';
    ?>
    <form class="formulario" action="/registro" method="POST">
        <div class="formulario__campo">
            <label class="formulario__label" for="nombre">Nombre:</label>
            <input  
                    type="text"
                    id="nombre"
                    name="nombre"
                    class="formulario__input"
                    placeholder="Tu Nombre"
                    value="<?php echo $usuario->nombre; ?>"
                    >
        </div>
        <div class="formulario__campo">
            <label class="formulario__label" for="apellido">Apellido:</label>
            <input  
                    type="text"
                    id="apellido"
                    name="apellido"
                    class="formulario__input"
                    placeholder="Tu Apellido"
                    value="<?php echo $usuario->apellido; ?>"
                    >
                    
        </div>
        <div class="formulario__campo">
            <label class="formulario__label" for="email">Email:</label>
            <input  
                    type="email"
                    id="email"
                    name="email"
                    class="formulario__input"
                    placeholder="Tu email"
                    value="<?php echo $usuario->email; ?>"
                    >
        </div>
    
    <div class="formulario__campo">
        <label class="formulario__label" for="password">Password:</label>
        <input 
            type="password" 
            id="password" 
            name="password" 
            class="formulario__input" 
            placeholder="Tu password" 
            >
    </div>
    <div class="formulario__campo">
        <label class="formulario__label" for="password2">Repetir Password:</label>
        <input 
            type="password" 
            id="password2" 
            name="password2" 
            class="formulario__input" 
            placeholder="Repite tu password" 
            >
    </div>
    
    <input type="submit" class="formulario__submit" value="Crear Cuenta">
    </form>
    
    <div class="acciones">
        <a href="/login" class="acciones__enlace">¿Ya tiene cuenta? Inicia sesión</a>
        <a href="/olvide" class="acciones__enlace">¿Olvidaste tu contraseña?</a>
    </div>
</main>