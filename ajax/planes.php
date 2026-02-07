<?php
require_once "../modelos/planes.php";

$planes=new Plan();

$idplan=isset($_POST["idplan"])? limpiarCadena($_POST["idplan"]):"";
$plan=isset($_POST["plan"])? limpiarCadena($_POST["plan"]):"";
$velocidad=isset($_POST["velP"])? limpiarCadena($_POST["velP"]):"";
$precio=isset($_POST["precio"])? limpiarCadena($_POST["precio"]):"";

switch ($_GET["op"]) {
	case 'guardaryeditar':

	if (empty($idplan)) {
		$rspta=$planes->insertar($plan,$velocidad,$precio);
		echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
	}else{
         $rspta=$planes->editar($idplan,$plan,$velocidad,$precio);
		echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
	}
		break;


	case 'desactivar':
		$rspta=$planes->desactivar($idplan);
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	case 'activar':
		$rspta=$planes->activar($idplan);
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
		break;

	case 'mostrar':
		$rspta=$planes->mostrar($idplan);
		echo json_encode($rspta);
		break;

    case 'listar':
		$rspta=$planes->listar();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>($reg->status)?'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->idplan.')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-danger btn-xs" onclick="desactivar('.$reg->idplan.')"><i class="fa fa-close"></i></button>':'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->idplan.')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-primary btn-xs" onclick="activar('.$reg->idplan.')"><i class="fa fa-check"></i></button>',
            "1"=>$reg->Nplan,
            "2"=>$reg->velocidad,
            "3"=>$reg->precio,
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