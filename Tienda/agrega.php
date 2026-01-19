<?php
function agregar($n,$p,$img){
    $conn = new mysqli("localhost", "root", "", "tiendalm");

    if($conn){
        $sql="INSERT INTO `productos` (`Id`, `Nombre`, `precio`, `foto`) VALUES (NULL, '$n', '$p', '$img');";
        $r = mysqli_query($conn,$sql);
        //echo $r;
    }else{
        echo"error";
    }

}
agregar($_POST["nombreP"], $_POST["precioP"] ,  $_POST["imgP"]);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="./css/styles.css">
</head>
<body>
    <form action="agrega.php" method="post" name="agregaP" id="agregaP">

    <legend>agregar producto</legend>
    <input type="text" name="nombreP" id ="nombreP" value=""placeholder="Nombre del producto">
    <input type="text" name="precioP" id="precioP" value=""placeholder="Precio">
    <input type="text" name="imgP" id="imgP" value=""placeholder="Imagen">

    <button type="submit">Submit</button>
    </form>
    
</body>
</html>