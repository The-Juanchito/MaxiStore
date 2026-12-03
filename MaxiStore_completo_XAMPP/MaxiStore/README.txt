MAXISTORE - INSTALACION EN XAMPP

1. Descomprime la carpeta MaxiStore dentro de C:\xampp\htdocs\
2. Inicia Apache y MySQL en XAMPP.
3. Abre php/config.php y confirma el puerto: 3307 o 3306.
4. Entra a http://localhost/phpmyadmin/ e importa database/maxistore.sql.
5. Abre http://localhost/MaxiStore/
6. Crea una cuenta desde la opción de registro.
7. Si necesitas asignarle permisos de administrador a tu propia cuenta, abre phpMyAdmin, selecciona maxistore y ejecuta esta consulta reemplazando el correo:

   UPDATE usuarios SET rol = 'admin' WHERE correo = 'tu-correo@ejemplo.com';

El carrito funciona con sesiones y el panel permite agregar productos.
Esta versión inicial no incluye todavía pagos PayPal ni carga de imágenes.
Bootstrap Icons necesita internet. Cambia BASE_URL en php/config.php si renombras la carpeta.
