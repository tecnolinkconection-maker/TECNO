<?php
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Tasa{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($tipotasa,$tasa,$fecha){

     $sql="UPDATE ftasa SET status='0' WHERE 1";
	ejecutarConsulta($sql);
	$sql="INSERT INTO ftasa (tipotasa,tasa,fecha,status)
	 VALUES ('$tipotasa','$tasa','$fecha','1')";
	return ejecutarConsulta($sql);
}

public function editar($idtasa,$tipotasa,$tasa,$fecha){
	$sql="UPDATE ftasa SET tipotasa='$tipotasa',tasa='$tasa', fecha='$fecha'
	WHERE idtasa='$idtasa'";
	return ejecutarConsulta($sql);
}
public function desactivar($idtasa){
	$sql="UPDATE ftasa SET status='0' WHERE idtasa='$idtasa'";
	return ejecutarConsulta($sql);
}
public function activar($idtasa){
	$sql="UPDATE ftasa SET status='1' WHERE idtasa='$idtasa'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($idcaja){
	$sql="SELECT * FROM ftasa WHERE idtasa='$idtasa'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listar(){
	$sql="SELECT * FROM ftasa WHERE 1";
	return ejecutarConsulta($sql);
}

//listar registros activos
public function tasaHoy(){
	$sql="SELECT * FROM ftasa WHERE status='1'";
	return ejecutarConsulta($sql);
}
}
 ?>
