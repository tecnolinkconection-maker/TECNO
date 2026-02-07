<?php
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Cajas{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($idmaster,$idcaja,$capacidad,$nivel,$hd,$hu,$ubi){
	$sql="INSERT INTO fcaja (idcaja,idmaster,capacidad,nivel,hd,hu,ubi,status)
	 VALUES ('$idcaja','$idmaster','$capacidad','$nivel','$hd','$hu','$ubi','1')";
	return ejecutarConsulta($sql);
}

public function editar($idmaster,$idcaja,$capacidad,$nivel,$hd,$hu,$ubi){
	$sql="UPDATE fcaja SET idcaja='$idcaja',idmaster='$idmaster', capacidad='$capacidad',nivel='$nivel',hd='$hd',hu='$hu',ubi='$ubi'
	WHERE idcaja='$idcaja'";
	return ejecutarConsulta($sql);
}
public function desactivar($idcaja){
	$sql="UPDATE fcaja SET status='0' WHERE idcaja='$idcaja'";
	return ejecutarConsulta($sql);
}
public function activar($idcaja){
	$sql="UPDATE fcaja SET status='1' WHERE idcaja='$idcaja'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($idcaja){
	$sql="SELECT * FROM fcaja WHERE idcaja='$idcaja'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listar(){
	$sql="SELECT * FROM fcaja WHERE 1";
	return ejecutarConsulta($sql);
}

//listar registros activos
public function listarActivos(){
	$sql="SELECT * FROM fcaja WHERE status='1'";
	return ejecutarConsulta($sql);
}
}
 ?>
