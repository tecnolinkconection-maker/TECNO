<?php
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Plan{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($plan,$velocidad,$precio){
	$sql="INSERT INTO plan (Nplan,velocidad,precio,status)
	 VALUES ('$plan','$velocidad','$precio','1')";
	return ejecutarConsulta($sql);
}

public function editar($idplan,$plan,$velocidad,$precio){
	$sql="UPDATE plan SET Nplan='$plan',velocidad='$velocidad',precio='$precio' WHERE idplan='$idplan'";
	return ejecutarConsulta($sql);
}
public function desactivar($idplan){
	$sql="UPDATE plan SET status='0' WHERE idplan='$idplan'";
	return ejecutarConsulta($sql);
}
public function activar($idplan){
	$sql="UPDATE plan SET status='1' WHERE idplan='$idplan'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($idplan){
	$sql="SELECT * FROM plan WHERE idplan='$idplan'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listar(){
	$sql="SELECT idplan,Nplan,velocidad,precio,status FROM plan WHERE 1";
	return ejecutarConsulta($sql);
}

//listar registros activos
public function listarActivos(){
	$sql="SELECT idplan,Nplan,precio FROM plan WHERE status='1'";
	return ejecutarConsulta($sql);
}

public function select(){
	$sql="SELECT * FROM plan WHERE status=1";
	return ejecutarConsulta($sql);
}


}
 ?>
