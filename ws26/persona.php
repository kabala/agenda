<?php
require_once 'Modelo/cls_persona.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Credentials:true');
header('Access-Control-Allow-Methods: PUT,GET,POST,DELETE,OPTIONS');
header('Access-Control-Allow-Headers: Origin, Content-Type, Authorization, Accept, X-Requested-With, x-xsrf-token');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$post = json_decode(file_get_contents('php://input'), true);

if (!$post || !isset($post['accion'])) {
    exit(0);
}

if ($post['accion'] == 'vcedula') {
    $persona = new cls_persona();
    $rs = $persona->vcedula($post['cedula']);
    if ($rs && mysqli_num_rows($rs) > 0) {
        $respuesta = json_encode(array("mensaje" => "La cedula ya existe", "estado" => true));
    } else {
        $respuesta = json_encode(array("mensaje" => "no existe la cedula", "estado" => false));
    }
    echo $respuesta;
}

if ($post['accion'] == 'loggin') {
    $persona = new cls_persona();
    $rs = $persona->loggin($post['usuario'], $post['clave']);
    if (mysqli_num_rows($rs) > 0) {
        $row = mysqli_fetch_assoc($rs);
        $respuesta = json_encode(array("estado" => true, "codigo" => $row['cod_persona']));
    } else {
        $respuesta = json_encode(array("estado" => false, "mensaje" => "Usuario o clave incorrecto"));
    }
    echo $respuesta;
}

if ($post['accion'] == 'crear') {
    $persona = new cls_persona();
    $rs = $persona->insert($post['cedula'], $post['nombre'], $post['apellido'], $post['clave'], $post['correo']);
    if ($rs) {
        $respuesta = json_encode(array("estado" => true, "mensaje" => "Registro guardado"));
    } else {
        $respuesta = json_encode(array("estado" => false, "mensaje" => "Error al guardar"));
    }
    echo $respuesta;
}
?>
