<?php
function e($v){return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8');}
function moneda($v){return '$'.number_format((float)$v,0,',','.').' COP';}
function usuario_actual(){return !empty($_SESSION['usuario_id']);}
function es_admin(){return usuario_actual() && ($_SESSION['usuario_rol']??'')==='admin';}
function exigir_admin(){if(!es_admin()){header('Location: '.BASE_URL.'/usuario/iniciar_sesion.php');exit;}}
function imagen_url($v){return $v ? BASE_URL.'/imagenes/productos/'.rawurlencode(basename($v)) : BASE_URL.'/imagenes/producto.svg';}
