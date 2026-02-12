<?php
require('conexion.php'); 
$nom=$_REQUEST["txtnom"];
$foto=$_FILES["foto"]["name"];
$ruta=$_FILES["foto"]["tmp_name"];
$destino="fotos/".$foto;
copy($ruta,$destino);
$sql="insert into foto (nombre,foto) values('$nom','$destino')";
$mysqli->query($sql);
header("Location: index.php");
?>
