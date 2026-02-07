<?php
//incluir la conexion de base de datos
require "../config/Conexion.php";
class Contrato{


	//implementamos nuestro constructor
public function __construct(){

}

//metodo insertar regiustro
public function insertar($idcliente,$idplan,$fecha,$zona,$maconu,$macrou,$routers,$iprou,$numeronap,$puerto){
	$sql="INSERT INTO contrato (idcliente,idplan,fechaC,zona,maconu,macrou,modelorou,iprou,numeronap,puerto,status,created_at)
	 VALUES ('$idcliente','$idplan','$fecha','$zona','$maconu','$macrou','$routers','$iprou','$numeronap','$puerto','1',NOW())";
	return ejecutarConsulta($sql);
}

public function editar($idcontrato,$idcliente,$idplan,$fecha,$zona,$maconu,$macrou,$routers,$iprou,$numeronap,$puerto){
	$sql="UPDATE contrato SET idcliente='$idcliente',idplan='$idplan', fechaC='$fecha',zona='$zona',maconu='$maconu' ,macrou='$macrou',modelorou='$routers',iprou='$iprou',numeronap='$numeronap',puerto='$puerto'
	WHERE idcontrato='$idcontrato'";
	return ejecutarConsulta($sql);
}
public function desactivar($idcontrato){
	$sql="UPDATE contrato SET status='0' WHERE idcontrato='$idcontrato'";
	return ejecutarConsulta($sql);
}
public function activar($idcontrato){
	$sql="UPDATE contrato SET status='1' WHERE idcontrato='$idcontrato'";
	return ejecutarConsulta($sql);
}

//metodo para mostrar registros
public function mostrar($idcontrato){
	$sql="SELECT * FROM contrato WHERE idcontrato='$idcontrato'";
	return ejecutarConsultaSimpleFila($sql);
}

//listar registros
public function listar(){
	$sql="SELECT * FROM contrato WHERE 1";
	$sql="SELECT a.idcontrato,c.nombre,p.Nplan,a.fechaC,a.zona,a.status FROM contrato a, persona c,plan p WHERE a.idcliente=c.idpersona and a.idplan=p.idplan and c.tipo_persona='Cliente'";
	return ejecutarConsulta($sql);
}

public function listarActivos($cod){
	$sql="SELECT * FROM contrato WHERE 1";
	$sql="SELECT a.idcontrato,c.nombre,p.Nplan,a.fecha,p.velocidad,p.precio,a.nodo,n.status,n.dia,n.mes,n.ano,n.idnof FROM contrato a, persona c,plan p,nofpago n WHERE a.idcliente=c.idpersona and a.idplan=p.idplan and a.idcontrato=n.idcontrato and c.tipo_persona='Cliente' and a.idcliente='$cod' and n.status='Pendiente'";
	return ejecutarConsulta($sql);
}

public function listarActivos2($cod){
	$sql="SELECT a.idcontrato,c.nombre,p.Nplan,a.fecha,p.velocidad,p.precio,a.nodo,p.status FROM contrato a, persona c,plan p WHERE a.idcliente=c.idpersona and a.idplan=p.idplan and c.tipo_persona='Cliente' and a.idcliente='$cod'";
	return ejecutarConsulta($sql);
}

}
 ?>
