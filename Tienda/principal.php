<?php

function lista(){
    $conn = new mysqli("localhost", "root", "", "tiendalm");

    if($conn){
        #echo"conectado";
        $sql="SELECT * FROM productos";
        $r = mysqli_query($conn,$sql);
        $i = 0;
        $str = "<ul id='listaProductos' class='items'>";
        while($row = mysqli_fetch_assoc($r)){
            $id = $row['Id'];
            $nombre = $row['Nombre'];
            $precio = $row['precio'];
            $foto = $row['foto'];
            $str .="<li><fieldset><img src='./img/".$foto.".jpg"."' style='width: 150px; height: 150px;'><br>";
            $str .="<p>".$nombre."</p>";
            $str .="<p>$".$precio."</p>";
            $str .="<p id='id'style='display:none;'>".$id."</p>";
            $str .="<input type='checkbox' value='".$i."' name='listaProductos[]' id='listaProductos.$i.'></br>";
            $str .="<input name='txtCantidad[]'id='txtCantidad".$i."' value='' type='number' min='0' max='100' step='1'>";
            $str .="<input type='hidden' value='precios[]' name='precios[]'";
            $str .="<button><a href='edita.php' style='text-decoration: none;'>editar</a></button>";
            $str .="</li></fieldset>";
            $i++;
        }
        $str .= "</ul>";
    }else{
        echo"Error al conectar";
    }
    return $str;
    return $i;
}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página Principal</title>
    <link rel="stylesheet" href="./css/styles.css">
</head>
<body>
    <h1>Bienvenidos a la página principal</h1>
    <button><a href="agrega.php" style="text-decoration: none;">Agregrar producto</a></button>
    <form action="carrito.php" method="post" name="carrito" id="carrito">
    <?php echo lista();?>
    <button type="submit">Enviar</button>
    </form>
</body>
</html>
