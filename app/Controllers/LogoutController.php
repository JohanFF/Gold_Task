<?php
// aca se inicia la sesion para destruirla
session_start();
// aca se destruye toda la sesion
session_destroy();
//esto redirige a la ruta publica, que es el index publico
header("Location: ../../public/index.php");
exit();