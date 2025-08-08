<main class="auth">
    <h2 class="auth__heading"><?php echo $titulo ?></h2>
    <p class="auth__texto">Inicia sesión en DevWebCamp</p>
    <?php 
    require_once __DIR__ . '/../templates/alertas.php';
    ?>
    
    <form class="formulario" action="/login" method="POST">
    <div class="formulario__campo">
    <label class="formulario__label" for="email">Email:</label>
    <input  
            type="email"
            id="email"
            name="email"
            class="formulario__input"
            placeholder="Tu email"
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
    <input type="submit" class="formulario__submit" value="Iniciar sesión">
    </form>
    
    <div class="acciones">
        <a href="/registro" class="acciones__enlace">¿No tienes cuenta? Regístrate</a>
        <a href="/olvide" class="acciones__enlace">¿Olvidaste tu contraseña?</a>
    </div>
</main>