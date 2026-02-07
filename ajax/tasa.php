<?php
require_once "../modelos/tasa.php";

$Ctasa=new Tasa();

$idtasa=isset($_POST["idtasa"])? limpiarCadena($_POST["idtasa"]):"";
$tipotasa=isset($_POST["tipotasa"])? limpiarCadena($_POST["tipotasa"]):"";
$tasa=isset($_POST["tasa"])? limpiarCadena($_POST["tasa"]):"";
$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";

switch ($_GET["op"]) {
	case 'guardaryeditar':
	if ((empty($idtasa))) {
		$rspta=$Ctasa->insertar($tipotasa,$tasa,$fecha);
		echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
	}else{
         $rspta=$Ctasa->editar($idtasa,$tipotasa,$tasa,$fecha);
		echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
	}
		break;


	case 'desactivar':
		$rspta=$Ctasa->desactivar($idtasa);
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	case 'activar':
		$rspta=$Ctasa->activar($idtasa);
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
		break;

	case 'mostrar':
		$rspta=$Ctasa->mostrar($idcaja1);
		echo json_encode($rspta);
		break;

    case 'listar':
		$rspta=$Ctasa->listar();
		$data=Array();
		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>($reg->status)?'<button class="btn btn-warning btn-xs" onclick="mostrar('."'".$reg->idtasa."'".')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-danger btn-xs" onclick="desactivar('."'".$reg->idtasa."'".')"><i class="fa fa-close"></i></button>':'<button class="btn btn-warning btn-xs" onclick="mostrar('."'".$reg->idtasa."'".')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-primary btn-xs" onclick="activar('."'".$reg->idtasa."'".')"><i class="fa fa-check"></i></button>',
            "1"=>$reg->tipotasa,
            "2"=>$reg->tasa,
            "3"=>$reg->fecha,
            "4"=>($reg->status)?'<span class="label bg-green">Activado</span>':'<span class="label bg-red">Desactivado</span>'
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data);
		echo json_encode($results);
		break;

}
 ?>