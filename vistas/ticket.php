<?php

$idpago=$_GET["im"];

require __DIR__ .'/ticket/autoload.php'; use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;


require_once "../modelos/pago.php";
$fact=new Pago();
$rspta=$fact->factura($idpago);
$rspta2=$fact->detallefactura($idpago);
$reg=json_encode($rspta);
$reg2=json_decode($reg);


				$cliente=$reg2->nombre;
				$fecha=$reg2->created_at;
				$doc=$reg2->num_documento;
				$total=$reg2->totalpago;
				$iva=$reg2->iva;

$subtotal=0;


$nombre_impresora = "XP-58";


$connector = new WindowsPrintConnector($nombre_impresora);
$printer = new Printer($connector);

$printer->setJustification(Printer::JUSTIFY_CENTER);

try{
	//$logo = EscposImage::load("tecnoqr.png", false);
    //$printer->bitImage($logo);
}catch(Exception $e){/*No hacemos nada si hay error*/}

$printer->text("\n"."TECNOLINK CONECTION C.A" . "\n");
$printer->text("J-501040273" . "\n");
$printer->text("CC LIMON. MEZZANINA 1. LOCAL 31" . "\n");
$printer->text("Telf: 04243579237/0412-13937274" . "\n");
$printer->text("NO FISCAL" . "\n");
date_default_timezone_set("America/Maracay");
$printer->text(date(" ".$fecha." ") . "\n");
$printer->text("-----------------------------" . "\n");
$printer->setJustification(Printer::JUSTIFY_LEFT);
$printer->text("Informacion del cliente" . "\n");
$printer->text("Cliente:".$cliente."\n");
$printer->text("RIF/C.I:".$doc."\n");
$printer->text("-----------------------------"."\n");
$printer->text("CANT  DESCRIPCION    PRECIO.\n");
$printer->text("-----------------------------"."\n");

/*
	Ahora vamos a imprimir
*/
	/*Alinear a la izquierda para la cantidad y el nombre*/
	$printer->setJustification(Printer::JUSTIFY_LEFT);
	$subtotal=0;
	while ($reg=$rspta2->fetch_object()) {
		 $subtotal=$subtotal+$reg->precio;
		 if ($reg->op == 1){
		 $printer->text("Mensualidad ".$reg->fec.":\n");
		 }else{
		 $printer->text("Articulo  :"."\n");

		 }
		 $printer->text(" ".$reg->cantidad."    ".$reg->descripcion."    ".$reg->precio."bs \n");

	}


/*
	Terminamos de imprimir
	los productos, ahora va el total
*/
$iva=$subtotal*($iva/100);
$total=$subtotal+$iva;
$printer->text("-----------------------------"."\n");
$printer->setJustification(Printer::JUSTIFY_RIGHT);
$printer->text("SUBTOTAL: ".$subtotal."bs\n");
$printer->text("IVA:".$iva."bs\n");
$printer->text("TOTAL:".$total."bs\n");


/*
	Podemos poner también un pie de página
*/
$printer->setJustification(Printer::JUSTIFY_CENTER);
$printer->text("Muchas gracias por preferirnos\n");

$printer->feed(3);

$printer->cut();

$printer->pulse();

$printer->close();
?>