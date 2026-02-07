<?php
require_once "../modelos/cajasdis.php";

$caja=new Cajas();

$idmaster=isset($_POST["idmaster"])? limpiarCadena($_POST["idmaster"]):"";
$idcaja2=isset($_POST["idcajas"])? limpiarCadena($_POST["idcajas"]):"";
$idcaja1=isset($_POST["idcaja1"])? limpiarCadena($_POST["idcaja1"]):"";
$capacidad=isset($_POST["capacidad"])? limpiarCadena($_POST["capacidad"]):"";
$nivel=isset($_POST["nivel"])? limpiarCadena($_POST["nivel"]):"";
$hd=isset($_POST["hd"])? limpiarCadena($_POST["hd"]):"";
$hu=isset($_POST["hu"])? limpiarCadena($_POST["hu"]):"";
$ubi=isset($_POST["ubi"])? limpiarCadena($_POST["ubi"]):"";


switch ($_GET["op"]) {
	case 'guardaryeditar':
	if ((empty($idcaja1))) {
		$rspta=$caja->insertar($idmaster,$idcaja2,$capacidad,$nivel,$hd,$hu,$ubi);
		echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
	}else{
         $rspta=$caja->editar($idmaster,$idcaja2,$capacidad,$nivel,$hd,$hu,$ubi);
		echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
	}
		break;


	case 'desactivar':
		$rspta=$caja->desactivar($idcaja1);
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	case 'activar':
		$rspta=$caja->activar($idcaja1);
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
		break;

	case 'mostrar':
		$rspta=$caja->mostrar($idcaja1);
		echo json_encode($rspta);
		break;

    case 'listar':
		$rspta=$caja->listar();
		$data=Array();
		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>($reg->status)?'<button class="btn btn-warning btn-xs" onclick="mostrar('."'".$reg->idcaja."'".')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-danger btn-xs" onclick="desactivar('."'".$reg->idcaja."'".')"><i class="fa fa-close"></i></button>':'<button class="btn btn-warning btn-xs" onclick="mostrar('."'".$reg->idcaja."'".')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-primary btn-xs" onclick="activar('."'".$reg->idcaja."'".')"><i class="fa fa-check"></i></button>',
            "1"=>$reg->idmaster,
            "2"=>$reg->idcaja,
            "3"=>$reg->capacidad,
            "4"=>$reg->nivel,
            "5"=>$reg->hd,
			"6"=>$reg->hu,
			"7"=>$reg->ubi,
            "8"=>($reg->status)?'<span class="label bg-green">Activado</span>':'<span class="label bg-red">Desactivado</span>'
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data);
		echo json_encode($results);
		break;

		case 'selectMaster':
			require_once "../modelos/master.php";
			$master=new Master();
			$rspta=$master->selectM();
			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->idmaster.'>'.$reg->idmaster.'</option>';
			}
			break;

		case 'generar':
			echo "asdd";
			break;

}
 ?>