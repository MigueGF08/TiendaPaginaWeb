<?php
function valida($c, $pwd){
    $conn = new mysqli("localhost", "root", "", "tiendalm");

    if($conn){
        $sql="SELECT COUNT(*) as cantidad FROM `usuarios` WHERE Correo='$c' and pwd='$pwd';";
        $r = $conn->query($sql);
        $filas=$r->fetch_assoc();
        $existe = $filas["cantidad"];
    }else{
        echo"error";
    }

    return $existe;

}
if(isset($_POST["txtCorreo"])){
    if (valida($_POST["txtCorreo"],$_POST["txtPwd"])){
        header("Location: principal.php");
    }else{
        echo"Datos de acceso incorrecto";
    }
}
?>