<?php require_once __DIR__.'/../php/funciones.php'; ?>
<header class="header"><a class="brand" href="<?= BASE_URL ?>/index.php"><img src="<?= BASE_URL ?>/imagenes/logo.svg" alt="MaxiStore"></a>
<button class="toggle" id="toggle" aria-label="Abrir menú"><i class="bi bi-list"></i></button>
<nav id="nav"><a href="<?= BASE_URL ?>/index.php">Inicio</a><a href="<?= BASE_URL ?>/php/catalogo.php">Productos</a><a href="<?= BASE_URL ?>/php/carrito.php">Carrito (<?= array_sum($_SESSION['carrito']??[]) ?>)</a>
<?php if(usuario_actual()): ?><a href="<?= BASE_URL ?>/usuario/perfil.php">Mi perfil</a><?php if(es_admin()): ?><a href="<?= BASE_URL ?>/admin/index.php">Administración</a><?php endif; ?><a href="<?= BASE_URL ?>/usuario/cerrar_sesion.php">Salir</a><?php else: ?><a href="<?= BASE_URL ?>/usuario/iniciar_sesion.php">Iniciar sesión</a><a class="register" href="<?= BASE_URL ?>/usuario/crear_cuenta.php">Crear cuenta</a><?php endif; ?></nav></header>
