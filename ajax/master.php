<?php
require_once "../modelos/master.php";

$mast=new Master();

$idmaster=isset($_POST["idmastern"])? limpiarCadena($_POST["idmastern"]):"";
$nh=isset($_POST["num_hilos"])? limpiarCadena($_POST["num_hilos"]):"";
$nhd=isset($_POST["num_disponibles"])? limpiarCadena($_POST["num_disponibles"]):"";
$cajas=isset($_POST["cajas"])? limpiarCadena($_POST["cajas"]):"";
$ubi=isset($_POST["ubicacion"])? limpiarCadena($_POST["ubicacion"]):"";

switch ($_GET["op"]) {
	case 'guardaryeditar':
	if (empty($$idmaster)) {
		$rspta=$mast->insertar($idmaster,$nh,$nhd,$cajas,$ubi);
		echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
	}else{
         $rspta=$mast->editar($idmaster,$nh,$nhd,$cajas,$ubi);
		echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
	}
		break;


	case 'eliminar':
		$rspta=$mast->eliminar($idmaster);
		echo $rspta ? "Datos eliminados correctamente" : "No se pudo eliminar los datos";
		break;

	case 'mostrar':
		$rspta=$mast->mostrar($idmaster);
		echo json_encode($rspta);
		break;

    case 'listarp':
		$rspta=$mast->listarp();
		$data=Array();
		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->idmaster.')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-danger btn-xs" onclick="eliminar('.$reg->idmaster.')"><i class="fa fa-trash"></i></button>',
            "1"=>$reg->idmaster,
            "2"=>$reg->nh,
            "3"=>$reg->nhd,
            "4"=>$reg->cajas,
            "5"=>$reg->ubi
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data);
		echo json_encode($results);
		break;

		case 'listarc':
		$rspta=$mast->listarc();
		$data=Array();
		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->idmaster.')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-danger btn-xs" onclick="eliminar('.$reg->idmaster.')"><i class="fa fa-trash"></i></button>',
            "1"=>$reg->idmaster,
            "2"=>$reg->nh,
            "3"=>$reg->nhd,
            "4"=>$reg->cajas,
            "5"=>$reg->ubi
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