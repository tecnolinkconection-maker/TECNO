<?php
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Master{


	//implementamos nuestro constructor
public function __construct(){

}


//metodo insertar regiustro
public function insertar($idmaster,$nh,$nhd,$cajas,$ubicacion){
	$sql="INSERT INTO fmaster (idmaster,nh,nhd,cajas,ubi) VALUES ('$idmaster','$nh','$nhd','$cajas','$ubicacion')";
	return ejecutarConsulta($sql);
}



public function editar($idmaster,$nh,$nhd,$cajas,$ubicacion){
	$sql="UPDATE fmaster SET idmaster='$idmaster', nh='$nh',nhd='$nhd',cajas='$cajas',ubi='$ubicacion'
	WHERE idmaster='$idmaster'";
	return ejecutarConsulta($sql);
}
//funcion para eliminar datos
public function eliminar($idmaster){
	$sql="DELETE FROM fmaster WHERE idmaster='$idmaster'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($idmaster){
	$sql="SELECT * FROM fmaster WHERE idmaster='$idmaster'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listarp(){
	$sql="SELECT * FROM persona WHERE tipo_persona='Proveedor'";
	return ejecutarConsulta($sql);
}
public function listarc(){
	$sql="SELECT * FROM fmaster WHERE 1";
	return ejecutarConsulta($sql);
}

public function selectM(){
	$sql="SELECT * FROM fmaster WHERE 1";
	return ejecutarConsulta($sql);
}


public function select(){
	$sql="SELECT * FROM persona WHERE tipo_persona='Cliente'";
	return ejecutarConsulta($sql);
}

}

 ?>
