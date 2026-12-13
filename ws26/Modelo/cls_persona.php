<?php
require_once 'cls_conexion.php';

class cls_persona
{
    public function loggin($usu, $cla)
    {
        $conex = new cls_conexion();
        $conex = $conex->conectar();
        $sentencia = sprintf(
            "SELECT * from persona where ci_persona='%s' and clave_persona='%s'",
            mysqli_real_escape_string($conex, $usu),
            mysqli_real_escape_string($conex, $cla)
        );
        $rs = mysqli_query($conex, $sentencia);
        return $rs;
    }

    public function insert($cedula, $nombre, $apellido, $clave, $correo)
    {
        $conex = new cls_conexion();
        $conex = $conex->conectar();
        $sentencia = sprintf(
            "INSERT INTO persona (ci_persona, nom_persona, ape_persona, clave_persona, correo_persona) values('%s','%s','%s','%s','%s')",
            mysqli_real_escape_string($conex, $cedula),
            mysqli_real_escape_string($conex, $nombre),
            mysqli_real_escape_string($conex, $apellido),
            mysqli_real_escape_string($conex, $clave),
            mysqli_real_escape_string($conex, $correo)
        );
        $rs = mysqli_query($conex, $sentencia);
        return $rs;
    }

    public function actualizar($nombre, $apellido, $correo, $clave, $cod_persona)
    {
        $conex = new cls_conexion();
        $conex = $conex->conectar();
        $sentencia = sprintf(
            "UPDATE persona set nom_persona='%s', ape_persona='%s', correo_persona='%s', clave_persona='%s' WHERE cod_persona='%s'",
            mysqli_real_escape_string($conex, $nombre),
            mysqli_real_escape_string($conex, $apellido),
            mysqli_real_escape_string($conex, $correo),
            mysqli_real_escape_string($conex, $clave),
            mysqli_real_escape_string($conex, $cod_persona)
        );
        $rs = mysqli_query($conex, $sentencia);
        return $rs;
    }

    public function eliminar($cod_persona)
    {
        $conex = new cls_conexion();
        $conex = $conex->conectar();
        $sentencia = sprintf(
            "DELETE FROM persona WHERE cod_persona='%s'",
            mysqli_real_escape_string($conex, $cod_persona)
        );
        $rs = mysqli_query($conex, $sentencia);
        return $rs;
    }

    public function vcedula($cedula)
    {
        $conex = new cls_conexion();
        $conex = $conex->conectar();
        $sentencia = sprintf(
            "SELECT * FROM persona WHERE ci_persona='%s'",
            mysqli_real_escape_string($conex, $cedula)
        );
        $rs = mysqli_query($conex, $sentencia);
        return $rs;
    }
}
?>
