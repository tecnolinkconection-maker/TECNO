<?php
require_once "../modelos/pago.php";
if (strlen(session_id())<1)
	session_start();

$pago=new Pago();

$idpago=isset($_POST["idpago"])? limpiarCadena($_POST["idpago"]):"";
$idcliente=isset($_POST["idcliente"])? limpiarCadena($_POST["idcliente"]):"";
$idusuario=$_SESSION["idusuario"];
$fecha=isset($_POST["fecha"])? limpiarCadena($_POST["fecha"]):"";

$tipo_comprobante=isset($_POST["tipoC"])? limpiarCadena($_POST["tipoC"]):"";
$serie_comprobante=isset($_POST["serie_comprobante"])? limpiarCadena($_POST["serie_comprobante"]):"";
$num_comprobante=isset($_POST["num_comprobante"])? limpiarCadena($_POST["num_comprobante"]):"";
$iva=isset($_POST["iva"])? limpiarCadena($_POST["iva"]):"";
$modoP=isset($_POST["modoP"])? limpiarCadena($_POST["modoP"]):"";
$emisor=isset($_GET["em"])? limpiarCadena($_GET["em"]):"";
$referencia=isset($_POST["referencia"])? limpiarCadena($_POST["referencia"]):"";
$total_compra=isset($_POST["total_compra"])? limpiarCadena($_POST["total_compra"]):"";
$tasa=isset($_POST["tasa"])? limpiarCadena($_POST["tasa"]):"";

$cod=isset($_GET["v"])? limpiarCadena($_GET["v"]):"";


switch ($_GET["op"]) {
	case 'guardaryeditar':
	if (empty($idpago)) {
		$rspta=$pago->insertar($idcliente,$idusuario,$tipo_comprobante,$serie_comprobante,$num_comprobante,$fecha,$iva,$_POST["modp"],$_POST["emisor"],$_POST["ref"],$total_compra,$_POST["idart"],$_POST["tipC"],$_POST["des"],$_POST["cant"],$_POST["uni"],$_POST["bst"],$_POST["nof"],$_POST["cant"],$_POST["cantd"],$_POST["fech"],$_POST["receptor"],$tasa);
		echo $rspta ? "".$rspta : "0";
	}else{

	}
		break;


	case 'anular':
		$rspta=$pago->anular($idpago);
		echo $rspta ? "Ingreso anulado correctamente" : "No se pudo anular el ingreso";
		break;

	case 'mostrar':
		$rspta=$pago->mostrar($idpago);
		echo json_encode($rspta);
		break;

	case 'listarDetalle':
		//recibimos el idingreso
		$id=$_GET['id'];
		$rspta=$pago->detallefactura($id);
		$total=0;
		echo ' <thead style="background-color:#A9D0F5">
        <th>Opciones</th>
        <th>ID</th>
        <th>DESCRIPCION</th>
        <th>CANTIDAD</th>
        <th>UNITARIO</th>
        <th>PRECIO</th>
        <th>SUBTOTAL</th>
     </thead>';
		while ($reg=$rspta->fetch_object()) {
			echo '<tr class="filas">
			<td></td>
			<td>'.$reg->id.'</td>
			<td>'.$reg->descripcion.'</td>
			<td>'.$reg->cantidad.'</td>
			<td>'.$reg->unit.'</td>
			<td>'.$reg->unit*$reg->cantidad.'</td>
			<td>'.$reg->unit*$reg->cantidad.'</td>
			<td></td>
			</tr>';
			$total=$total+($reg->unit*$reg->cantidad);
		}
		echo '<tfoot>
         <th>TOTAL</th>
         <th></th>
         <th></th>
         <th></th>
         <th></th>
		 <th></th>
         <th><h4 id="total">'.$total.'bs</h4><input type="hidden" name="total_compra" id="total_compra"></th>
       </tfoot>';
		break;

    case 'listar':
		$rspta=$pago->listar();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>($reg->status=='Aceptado')?'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->idpago.')"><i class="fa fa-eye"></i></button>'.'<button class="btn btn-primary btn-xs" onclick="imprimir('.$reg->idpago.')"><i class="fa fa-print"></i></button>'.' '.'<button class="btn btn-danger btn-xs" onclick="anular('.$reg->idpago.')"><i class="fa fa-close"></i></button>':'<button class="btn btn-warning btn-xs" onclick="mostrar('.$reg->idpago.')"><i class="fa fa-eye"></i></button>',
            "1"=>$reg->idpago,
            "2"=>$reg->nombre,
            "3"=>$reg->modalidad,
            "4"=>$reg->totalpago,
            "5"=>$reg->fecha,
            "6"=>($reg->status=='Aceptado')?'<span class="label bg-green">Aceptado</span>':'<span class="label bg-red">Anulado</span>'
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

			case 'listarContratos':
			require_once "../modelos/contrato.php";
			$contrato=new Contrato();
			$rspta=$contrato->listarActivos($cod);
		    $data=Array();
		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>'<button class="btn btn-warning" onclick="agregarDetalle('.$reg->idcontrato.',\''.$reg->Nplan.'\','.$reg->velocidad.','.$reg->precio.','.$reg->idnof.',1)"><span class="fa fa-plus"></span></button>',
            "1"=>$reg->idcontrato,
			"2"=>$reg->Nplan,
            "3"=>$reg->velocidad." Mb",
            "4"=>$reg->precio." $",
			"5"=>$reg->mes."-".$reg->ano,
            "6"=>'<span class="label bg-red">Pendiente</span>'
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data);
		echo json_encode($results);

				break;
		case 'listarContratos2':
			require_once "../modelos/contrato.php";
			$contrato=new Contrato();
			$rspta=$contrato->listarActivos2($cod);
		    $data=Array();
		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>'<button class="btn btn-warning" onclick="agregarDetalle('.$reg->idcontrato.',\''.$reg->Nplan.'\','.$reg->velocidad.','.$reg->precio.',0,1)"><span class="fa fa-plus"></span></button>',
            "1"=>$reg->idcontrato,
			"2"=>$reg->Nplan,
            "3"=>$reg->velocidad." Mb",
            "4"=>$reg->precio." $",
			"5"=>'<input type="date" name="fechA"  id="fechA" value="">',
            "6"=>""
              );
		}
		$results=array(
             "sEcho"=>1,//info para datatables
             "iTotalRecords"=>count($data),//enviamos el total de registros al datatable
             "iTotalDisplayRecords"=>count($data),//enviamos el total de registros a visualizar
             "aaData"=>$data);
		echo json_encode($results);

		break;
		case 'listarArticulo':
		require_once "../modelos/Articulo.php";
		$articulo=new Articulo();
		$rspta=$articulo->listarActivos();
		$data=Array();

		while ($reg=$rspta->fetch_object()) {
			$data[]=array(
            "0"=>'<button class="btn btn-warning" onclick="agregarDetalle('.$reg->idarticulo.',\''.$reg->nombre.'\',0,0,0,2)"><span class="fa fa-plus"></span></button>',
            "1"=>$reg->nombre,
            "2"=>$reg->categoria,
            "3"=>$reg->codigo,
            "4"=>$reg->stock,
            "5"=>"<img src='../files/articulos/".$reg->imagen."' height='50px' width='50px'>"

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