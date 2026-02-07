<?php
require "../config/Conexion.php";
class Pago{

public function __construct(){

}

public function insertar($idcliente,$idusuario,$tipo_comprobante,$serie_comprobante,$num_comprobante,$fecha,$iva,$modoP,$emisor,$referencia,$total_compra,$articulo,$tipoc,$des,$cant,$uni,$bst,$nof,$cantb,$cantd,$fecMp,$receptor,$tasa){
	$sql="INSERT INTO pago (idcliente,idtasa,iduser,comprob,serie,numero,modalidad,emisor,referencia,iva,totalpago,fecha,status,created_at) VALUES ('$idcliente','$tasa','$idusuario','$tipo_comprobante','$serie_comprobante','$num_comprobante','$modoP[0]','$emisor[0]','$referencia[0]','$iva','$total_compra','$fecha','Aceptado',NOW())";

	 $idpagonew=ejecutarConsulta_retornarID($sql);
	if (1 < count($modoP)){
	 $num_elementosp=1;
	 $sw=true;
	 while ($num_elementosp < count($modoP)) {
		$sql_detalle="INSERT INTO modopago (idpago,modalidad,emisor,receptor,referencia,cantidad,tasa,status,fecha,created_at) VALUES('$idpagonew','$modoP[$num_elementosp]','$emisor[$num_elementosp]','$receptor[$num_elementosp]','$referencia[$num_elementosp]','$cantd[$num_elementosp]','$tasa','Pagado','$fecMp[$num_elementosp]',NOW())";
		ejecutarConsulta($sql_detalle);
	    $num_elementosp=$num_elementosp+1;
	 }
	 }

	 $num_elementos=0;
	 $sw=true;

	 while ($num_elementos < count($articulo)) {
		$pre= $cant[$num_elementos]*$uni[$num_elementos];
		$sql_detalle="INSERT INTO datallepago (idpago,id,descripcion,cantidad,unit,precio,op,fecha,status) VALUES('$idpagonew','$articulo[$num_elementos]','$des[$num_elementos]','$cant[$num_elementos]','$uni[$num_elementos]','$pre','$tipoc[$num_elementos]','$fecha','Pagado')";

		ejecutarConsulta($sql_detalle) or $sw=false;
       $sql="UPDATE nofpago SET status='Pagado' WHERE idnof='$nof[$num_elementos]'";
	   ejecutarConsulta($sql);
	   $num_elementos=$num_elementos+1;
	 }


	 return $idpagonew;
}

public function anular($idpago){
	$sql="UPDATE pago SET status='Anulado' WHERE idpago='$idpago'";
	ejecutarConsulta($sql);
	$sql="UPDATE datallepago SET status='Anulado' WHERE idpago='$idpago'";
	return ejecutarConsulta($sql);

}

public function aceptado($idpago){
	$sql="UPDATE pago SET status='Aceptado' WHERE idpago='$idpago'";
	return ejecutarConsulta($sql);
}


public function mostrar($idpago){
	$sql="SELECT p.*,c.*,DATE_FORMAT(p.fecha, '%Y-%m-%d') as fec,m.* FROM pago p, persona c,modopago m WHERE p.idcliente=c.idpersona and c.tipo_persona='Cliente' and p.idpago=m.idpago and p.idpago='$idpago'";
	return ejecutarConsultaSimpleFila($sql);
}


public function factura($idpago){
	$sql="SELECT p.*,c.* FROM pago p, persona c WHERE p.idcliente=c.idpersona and c.tipo_persona='Cliente' and p.idpago='$idpago'";
	return ejecutarConsultaSimpleFila($sql);
}

public function detallefactura($idpago){
	$sql="SELECT p.*,DATE_FORMAT(p.fecha, '%b %Y') as fec FROM datallepago p WHERE p.idpago='$idpago'";
	return ejecutarConsulta($sql);
}


public function getnotif($dia,$mes,$y){
	$sql="INSERT INTO nofpago (idcontrato,dia,mes,ano,status,created_at)
	SELECT c.idcontrato,'$dia','$mes','$y','Pendiente',NOW()
	FROM contrato c
	WHERE c.status='1'
	AND NOT EXISTS (SELECT 1 FROM nofpago n WHERE n.idcontrato=c.idcontrato AND n.mes='$mes' AND n.ano='$y')";
	return ejecutarConsulta($sql);
}

public function listar(){
	$sql="SELECT i.idingreso,DATE(i.fecha_hora) as fecha,i.idproveedor,p.nombre as proveedor,u.idusuario,u.nombre as usuario, i.tipo_comprobante,i.serie_comprobante,i.num_comprobante,i.total_compra,i.impuesto,i.estado FROM pago i INNER JOIN persona p ON i.idproveedor=p.idpersona INNER JOIN usuario u ON i.idusuario=u.idusuario ORDER BY i.idpago DESC";

	$sql="SELECT p.idpago,c.nombre,p.modalidad,p.fecha,p.totalpago,p.status FROM pago p, persona c WHERE p.idcliente=c.idpersona and c.tipo_persona='Cliente' ORDER BY p.idpago DESC";

	return ejecutarConsulta($sql);
}

}

 ?>
