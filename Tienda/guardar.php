<?php
function guardar($n,$c,$p1,$p2){
    $conn = new mysqli("localhost", "root", "", "tiendalm");

    if($conn){
        #echo"conectado";
        $sql="INSERT INTO `usuarios` (`Id`, `Nombre`, `Correo`, `pwd`, `status`) VALUES (NULL, '$n', '$c', '$p1', NULL);";
        $r = mysqli_query($conn,$sql);
        echo $r;
    }else{
        echo"Error al conectar";
    }


}

guardar($_POST["txtNombre"], $_POST["txtCorreo"] ,  $_POST["txtPwd"] ,  $_POST["txtPwd2"]);

?>