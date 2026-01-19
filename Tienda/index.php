<?php
/*
if(isset($_POST["txtusuario"])){
    if($_POST["txtusuario"] != "")
    echo"El valor del usuario es: ".$_POST["txtusuario"];
}
*/ 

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
    <header>
    </header>
    <nav>

    </nav>

    <main>
        <fieldset>
        <legend>Iniciar sesión</legend>
        <form action="validar.php" method="post" name="flogin" id="flogin">
            <input type="text" name="txtCorreo" id ="txtCorreo" value=""placeholder="Correo">
            <input type="password" name="txtPwd" id="txtPwd" value=""placeholder="Contrasena">
            <button type="submit">Submit</button>
            <span><a href="registrar.php">registrar</a></span>

        </form>
        </fieldset>
    </main>
    <footer></footer>
    
</body>
</html>