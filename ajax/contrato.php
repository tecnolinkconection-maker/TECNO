<?php
require_once "../modelos/contrato.php";

$contrato=new Contrato();

$idcliente=isset($_POST["idcliente"])? limpiarCadena($_POST["idcliente"]):"";
$idplan=isset($_POST["idplan"])? limpiarCadena($_POST["idplan"]):"";
$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";
$zona=isset($_POST["zona"])? limpiarCadena($_POST["zona"]):"";

$maconu=isset($_POST["maconu"])? limpiarCadena($_POST["maconu"]):"";
$macrou=isset($_POST["macrou"])? limpiarCadena($_POST["macrou"]):"";
$routers=isset($_POST["routers"])? limpiarCadena($_POST["routers"]):"";
$iprou=isset($_POST["iprou"])? limpiarCadena($_POST["iprou"]):"";
$numeronap=isset($_POST["numeronap"])? limpiarCadena($_POST["numeronap"]):"";
$puerto=isset($_POST["puerto"])? limpiarCadena($_POST["puerto"]):"";


$idcontrato=isset($_POST["idcontrato"])? limpiarCadena($_POST["idcontrato"]):"";

switch ($_GET["op"]) {
	case 'guardaryeditar':

	if ((empty($idcontrato))) {
		$rspta=$contrato->insertar($idcliente,$idplan,$fecha,$zona,$maconu,$macrou,$routers,$iprou,$numeronap,$puerto);
		echo $rspta ? "Datos registrados correctamente" : "No se pudo registrar los datos";
	}else{
         $rspta=$contrato->editar($idcontrato,$idcliente,$idplan,$fecha,$zona,$maconu,$macrou,$routers,$iprou,$numeronap,$puerto);
		echo $rspta ? "Datos actualizados correctamente" : "No se pudo actualizar los datos";
	}
		break;


	case 'desactivar':
		$rspta=$contrato->desactivar($idcontrato);
		echo $rspta ? "Datos desactivados correctamente" : "No se pudo desactivar los datos";
		break;
	case 'activar':
		$rspta=$contrato->activar($idcontrato);
		echo $rspta ? "Datos activados correctamente" : "No se pudo activar los datos";
		break;

	case 'mostrar':
		$rspta=$contrato->mostrar($idcontrato);
		echo json_encode($rspta);
		break;

    case 'listar':
		$rspta=$contrato->listar();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>($reg->status)?'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->idcontrato.')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-primary btn-xs" onclick="descarga('.$reg->idcontrato.')">'.'<i class="fa fa-download"></i></button>'.' '.'<button class="btn btn-danger btn-xs" onclick="desactivar('.$reg->idcontrato.')">'.'<i class="fa fa-close"></i></button>':'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->idcontrato.')"><i class="fa fa-pencil"></i></button>'.' '.'<button class="btn btn-primary btn-xs" onclick="activar('.$reg->idcontrato.')"><i class="fa fa-check"></i></button>',
            "1"=>$reg->idcontrato,
            "2"=>$reg->nombre,
            "3"=>$reg->Nplan,
            "4"=>$reg->zona,
			"5"=>$reg->fechaC,
            "6"=>($reg->status)?'<span class="label bg-green">Activado</span>':'<span class="label bg-red">Desactivado</span>'
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data);
		echo json_encode($results);
		break;

		case 'selectCliente':
			require_once "../modelos/Persona.php";
			$cli=new Persona();
			$rspta=$cli->select();
			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->idpersona.'>'.$reg->nombre.'</option>';
			}
			break;

		case 'selectplan':
			require_once "../modelos/planes.php";
			$plan=new Plan();

			$rspta=$plan->select();
			while ($reg=$rspta->fetch_object()) {
				echo '<option value=' . $reg->idplan.'>'.$reg->Nplan.'</option>';
			}
			break;

		case 'generar':
			echo "asdd";
			break;

}
 ?>