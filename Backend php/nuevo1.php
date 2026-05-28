<?php 

$paracorreo              = "";
$titulo                  = "test correo";
$mensaje                 = "hola admin";
$tucorreo                = "";

if(mail($paracorreo,$titulo,$mensaje,$tucorreo))
{
	echo "Correo enviado";	
}else
{
	echo "Error";
}


?>