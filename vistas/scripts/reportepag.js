var tabla;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false);
   listar();
   $("#divreg").show();

   $("#formulario").on("submit",function(e){
	guardaryeditar(e);
   });

   //cargamos los items al select cliente
   $.post("../ajax/pago.php?op=selectCliente", function(r){
	$("#idcliente").html(r);
	$('#idcliente').selectpicker('refresh');
    $("#idcliente").val("");
	$("#idcliente").selectpicker('refresh');
   });

}

//funcion limpiar
function limpiar(){
	$("#idcliente").val("");
	$("#idcliente").selectpicker('refresh');
	$("#fecha").val("");
	$("#num_comprobante").val("");
	$("#serie_comprobante").val("");
    var num_comprobante = document.getElementById("num_comprobante");
    var serie_comprobante = document.getElementById("serie_comprobante");
    serie_comprobante.disabled=true;
	num_comprobante.disabled=true;

	$("#total").val("");
	$("#total_compra").val("");
	$(".filas").remove();
	$(".filasmp").remove();
	 total=0;
	 totalmp=0;
     totalart=0;

	 $("#divbanco").hide();
	 $("#divExt").hide();
	 $("#divUsdt").hide();
	 $("#divref").hide();
	 $("#diviva").hide();
	 $("#divReceptor").hide();
	 $("#divReceptor2").hide();
	 $("#divReceptor3").hide();

	//obtenemos la fecha actual
	var now = new Date();
	var day =("0"+now.getDate()).slice(-2);
	var month=("0"+(now.getMonth()+1)).slice(-2);
	var today=now.getFullYear()+"-"+(month)+"-"+(day);
	$("#fecha").val(today);
    $("#tipoC").val("Recibo");
	$("#tipoC").selectpicker('refresh');
    $("#modoP").val("Recibo");
	$("#modoP").selectpicker('refresh');
	$("#btnnuevo").hide();
    $("#btnImprimir").hide();
	$("#btnAgregarArt").show();
	$("#btnAgregarArt2").show();
    $("#btnAgregarPag").show();
	$("#btnAgregarABO").show();

	calcularTotales();

}

function limpiar2(){

	$("#fecha").val("");
	$("#tipo_comprobante").val("");
	$("#num_comprobante").val("");
	$("#serie_comprobante").val("");

	$("#total_compra").val("");
	$(".filas").remove();

	 $("#divbanco").hide();
	 $("#divExt").hide();
	 $("#divUsdt").hide();
	 $("#divref").hide();
	 $("#diviva").hide();
	//obtenemos la fecha actual
	//var now = new Date();
	//var day =("0"+now.getDate()).slice(-2);
	//var month=("0"+(now.getMonth()+1)).slice(-2);
	//var today=now.getFullYear()+"-"+(month)+"-"+(day);
	$("#fecha").val(today);

	//marcamos el primer tipo_documento
	$("#tipoC").val("Recibo");
	$("#tipoC").selectpicker('refresh');

}

//funcion mostrar formulario
function mostrarform(flag){

  // limpiar();

	if(flag){

		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		//$("#btnGuardar").prop("disabled",false);
		$("#btnagregar").hide();
		//listarContratos();

		$("#btnImprimir").hide();
		$("#btnCancelar").show();
		detalles=0;
		detallesp=0;
		$("#btnAgregarArt").show();
		$("#btnAgregarArt2").show();


	}else{
				$("#listadoregistros").show();
		$("#formularioregistros").hide();
		$("#btnagregar").show();
	}
}

//cancelar form
function cancelarform(){
	limpiar();
	mostrarform(false);
	  listar();
}

//funcion listar
function listar(){
	tabla=$('#tbllistado').dataTable({
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [
                  'copyHtml5',
                  'excelHtml5',
                  'csvHtml5',
                  'pdf'
		],
		"ajax":
		{
			url:'../ajax/pago.php?op=listar',
			type: "get",
			dataType : "json",
			error:function(e){
				console.log(e.responseText);
			     alert(e.responseText);
			}
		},
		"bDestroy":true,
		"iDisplayLength":5,//paginacion
		"order":[[0,"desc"]]//ordenar (columna, orden)
	}).DataTable();
}

function listarContratos(){
	var cod = document.getElementById("idcliente").value;
    //alert(cod);
 if (cod != ""){
 tabla=$('#tblarticulos').dataTable({
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [

		],
		"ajax":
		{

			url:'../ajax/pago.php?op=listarContratos&v='+cod,
			type: "get",
			dataType : "json",
			error:function(e){
				console.log(e.responseText);
			   // alert(e.responseText);
			}
		},
		"bDestroy":true,
		"iDisplayLength":5,//paginacion
		"order":[[0,"desc"]]//ordenar (columna, orden)
	}).DataTable();
}else{
		//alert("error al ingresar el detalle, revisar las datos del articulo ");
}
}

function listarContratos2(){
	var cod = document.getElementById("idcliente").value;
 if (cod != ""){
 tabla=$('#tblarticulos').dataTable({
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [

		],
		"ajax":
		{

			url:'../ajax/pago.php?op=listarContratos2&v='+cod,
			type: "get",
			dataType : "json",
			error:function(e){
				console.log(e.responseText);
			   alert(e.responseText);
			}
		},
		"bDestroy":true,
		"iDisplayLength":5,//paginacion
		"order":[[0,"desc"]]//ordenar (columna, orden)
	}).DataTable();
}else{
		//alert("error al ingresar el detalle, revisar las datos del articulo ");
}
}


function listarArticulos(){
	var cod = document.getElementById("idcliente").value;
 if (cod != ""){
 tabla=$('#tblarticulos2').dataTable({
		"aProcessing": true,//activamos el procedimiento del datatable
		"aServerSide": true,//paginacion y filrado realizados por el server
		dom: 'Bfrtip',//definimos los elementos del control de la tabla
		buttons: [

		],
		"ajax":
		{

			url:'../ajax/pago.php?op=listarArticulo&v='+cod,
			type: "get",
			dataType : "json",
			error:function(e){
				console.log(e.responseText);
			}
		},
		"bDestroy":true,
		"iDisplayLength":5,//paginacion
		"order":[[0,"desc"]]//ordenar (columna, orden)
	}).DataTable();
}else{

		//alert("error al ingresar el detalle, revisar las datos del articulo ");
}
}
//funcion para guardaryeditar
function guardaryeditar(e){
     e.preventDefault();//no se activara la accion predeterminada
     var mod = document.getElementById("emisor").value;
     calcularTotales();
	 //$("#btnGuardar").prop("disabled",true);
     var formData=new FormData($("#formulario")[0]);
     $.ajax({
	url: "../ajax/pago.php?op=guardaryeditar&em="+mod,
	type: "POST",
	data: formData,
	contentType: false,
	processData: false,
	success: function(datos){
	if (datos=="0"){
		tex="No se pudo registrar los datos";
		}else{
		tex="Datos registrados correctamente";
		$("#idpago").val(datos);
		$("#btnAgregarArt").hide();
		$("#btnAgregarArt2").hide();
		$("#btnAgregarPag").hide();
	    $("#btnAgregarABO").hide();
		$("#btnGuardar").hide();
		$("#btnImprimir").show();
		$("#btnnuevo").show();
		}
		bootbox.alert(tex);

		//mostrarform(false);
	//listar();
	}
     });
     //limpiar();
}

function nuevo(){
	limpiar();
}

function mostrar(idpago){
	$.post("../ajax/pago.php?op=mostrar",{idpago : idpago},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true);
            $("#idpago").val(idpago);
			$("#idcliente").val(data.idcliente);
			$("#idcliente").selectpicker('refresh');
			$("#tipoC").val(data.comprob);
			$("#tipoC").selectpicker('refresh');
				//alert(data.serie_comprobante);
			$("#modoP").val(data.modalidad);
			if (data.modalidad != "Efectivo"){
			    modoPago();
				$("#emisor").val(data.emisor);
			    $("#emisor").selectpicker('refresh');
				$("#referencia").val(data.referencia);

			}
			$("#modoP").selectpicker('refresh');


			$("#serie_comprobante").val(data.serie);
			$("#num_comprobante").val(data.numero);
			$("#fecha").val(data.fec);
			$("#iva").val(data.iva);
			$("#idpago").val(data.idpago);

			//ocultar y mostrar los botones
			$("#btnGuardar").hide();
			$("#btnImprimir").show();
			$("#btnCancelar").show();
			$("#btnAgregarArt").hide();
			$("#btnAgregarArt2").hide();
			$("#btnAgregarPag").hide();
			$("#btnAgregarABO").hide();
		});
	$.post("../ajax/pago.php?op=listarDetalle&id="+idpago,function(r){
		$("#detalles").html(r);
	});

}


//funcion para desactivar
function anular(idpago){
	bootbox.confirm("¿Esta seguro de desactivar este dato?", function(result){
		if (result) {
			$.post("../ajax/pago.php?op=anular", {idpago : idpago}, function(e){
				bootbox.alert(e);
				tabla.ajax.reload();
			});
		}
	})
}

//declaramos variables necesarias para trabajar con las compras y sus detalles
var impuesto=16;
var cont=0;
var detalles=0;
var contp=0;
var totalmp=0;
var totalart=0;
var detallesp=0;

$("#btnGuardar").hide();
//$("#tipo_comprobante").change(marcarImpuesto);

/*function marcarImpuesto(){
	var tipo_comprobante=$("#tipo_comprobante option:selected").text();
	if (tipo_comprobante=='Factura') {
		$("#impuesto").val(impuesto);
	}else{
		$("#impuesto").val("0");
	}
}*/
function agregarDetalleAr(idarticulo,articulo){
	var cantidad=1;
	var precio_compra=1;
	var precio_venta=1;

	if (idarticulo!="") {
		var subtotal=cantidad*precio_compra;
		var fila='<tr class="filas" id="fila'+cont+'">'+
        '<td><button type="button" class="btn btn-danger" onclick="eliminarDetalle('+cont+')">X</button></td>'+
        '<td><input type="hidden" name="idarticulo[]" value="'+idarticulo+'">'+idarticulo+'</td>'+
        '<td><input type="hidden" name="art[]" id="art[]" value="'+articulo+'">'+articulo+'</td>'+
		'<td><input type="number" name="cantidad[]" id="cantidad[]" value="'+cantidad+'"></td>'+
        '<td><input type="number" name="precio_compra[]" id="cantidad[]" value="'+1+'"></td>'+
        '<td><input type="number" name="precio_venta[]" value="'+precio_venta+'"></td>'+
        '<td><span id="subtotal'+cont+'" name="subtotal">'+subtotal+'</span></td>'+
        '<td><button type="button" onclick="modificarSubtotales()" class="btn btn-info"><i class="fa fa-refresh"></i></button></td>'+
		'</tr>';
		cont++;
		detalles++;-
		$('#detalles').append(fila);
		modificarSubtotales();

	}else{
		alert("error al ingresar el detalle, revisar las datos del articulo ");
	}
}

function agregarDetalle(id,descripcion,cantidad,precio,nof,op){
	var canti=1;
	var pre=1;
	var precio_venta=1;
    var tasa = document.getElementById("tasa").value;
    var tiC = document.getElementById("tipoC").value;
	if (id!="" && tasa!="") {
		var bs =0;
		var bsimp=0;
		if (op == 1){
		bs = tasa*precio;
		var uni = precio/cantidad;
		var unitario = tasa*uni;
		var unidad=Number.parseFloat(unitario).toFixed(2);
	    bsimp=Number.parseFloat(bs).toFixed(2);
		var subtotal=cantidad*unidad;
		var fila='<tr class="filas" id="fila'+cont+'">'+
        '<td><button type="button" class="btn btn-danger" onclick="eliminarDetalle('+cont+')">X</button></td>'+
        '<td><input type="hidden" name="idart[]" id="idart[]" value="'+id+'">'+id+'</td>'+
		'<td><input type="hidden" name="tipC[]" id="tipC[]" value="'+op+'">'+
		'<input type="hidden" name="nof[]" id="nof[]" value="'+nof+'">'+
		'<input type="hidden" name="des[]"  id="des[]" value="'+descripcion+'">'+descripcion+'</td>'+
        '<td><input type="number" name="cant[]" id="cant[]" value="'+cantidad+'" readonly></td>'+
	    '<td><input type="number" name="uni[]"  id="uni[]" value="'+unidad+'" readonly></td>'+
        '<td><input type="number" name="bst[]"  id="bst[]" value="'+bsimp+'" readonly></td>'+
		'<td><span id="subtotal'+cont+'" name="subtotal">'+bsimp+'</span></td>'+
	    '<td><button type="button" onclick="modificarSubtotales()" class="btn btn-info"><i class="fa fa-refresh"></i></button></td>'+
		'</tr>';
		modificarSubtotales();
		}else{
		if (op == 2){
		var bsimp=canti*pre;
		//alert(canti+" "+pre);
		var fila='<tr class="filas" id="fila'+cont+'">'+
        '<td><button type="button" class="btn btn-danger" onclick="eliminarDetalle('+cont+')">X</button></td>'+
        '<td><input type="hidden" name="idart[]" id="idart[]" value="'+id+'">'+id+'</td>'+
		'<input type="hidden" name="nof[]" id="nof[]" value="'+nof+'">'+
		'<td><input type="hidden" name="tipC[]" id="tipC[]" value="'+op+'">'+
		'<input type="hidden" name="des[]" id="des[]" value="'+descripcion+'">'+descripcion+'</td>'+
        '<td><input type="number" name="cant[]"  id="cant[]" value="'+canti+'"></td>'+
	    '<td><input type="number" name="uni[]"  id="uni[]" value="'+pre+'"></td>'+
        '<td><input type="number" name="bst[]"  id="bst[]" value="'+bsimp+'"></td>'+
		'<td><span id="subtotal'+cont+'" name="subtotal">'+bsimp+'</span></td>'+
	    '<td><button type="button" onclick="modificarSubtotales2()" class="btn btn-info"><i class="fa fa-refresh"></i></button></td>'+
		'</tr>';
		modificarSubtotales2();
		}

		}
		cont++;
		detalles++;
		$('#detalles').append(fila);
		calcularTotales();

	}else{
		alert("Error al ingresar el detalle, revisar las datos");
	}
}

function modificarSubtotales(){
	var cant=document.getElementsByName("cant[]");
	var prec=document.getElementsByName("bst[]");
	var sub=document.getElementsByName("subtotal");
	for (var i = 0; i < prec.length; i++) {
		var inpP=prec[i];
		var inpS=sub[i];
		inpS.value=inpP.value;
		document.getElementsByName("subtotal")[i].innerHTML=inpP.value;
	}

	calcularTotales();
}

function modificarSubtotales2(){
	var cant=document.getElementsByName("cant[]");
	var prec=document.getElementsByName("uni[]");
	var sub=document.getElementsByName("subtotal");
	for (var i = 0; i < prec.length; i++) {
		var inpC=cant[i];
		var inpP=prec[i];
		var inpS=sub[i];
		inpS.value=inpC.value*inpP.value;
	    //document.getElementsByName("cant").value=inpS.value;
		document.getElementsByName("subtotal")[i].innerHTML=inpS.value;
       }
	calcularTotales();
}


function calcularTotales(){
	var sub = document.getElementsByName("subtotal");
	total=0;
	//alert(sub);
	for (var i = 0; i < sub.length; i++) {
		total += parseFloat(document.getElementsByName("subtotal")[i].value);
	}
	//totalart+=parseInt(total, 10);
	$("#total").html(total+"Bs");
	$("#total_compra").val(total);
	evaluar();
}

function modoPago(){
 var mod = document.getElementById("modoP").value;
	 $("#divbanco").hide();
	 $("#divExt").hide();
	 $("#divUsdt").hide();
	 $("#divref").hide();
	 $("#divReceptor").hide();
	 $("#divReceptor2").hide();
	 $("#divReceptor3").hide();

	if (mod == "Trasferencia Bs" ){
     $("#divbanco").show();
	 $("#divref").show();
	 $("#divReceptor").show();

	}

	if (mod == "Pago Movil" ){
     $("#divbanco").show();
	 $("#divref").show();
	 $("#divReceptor").show();

	}

	if (mod == "Trasferencia Ext"){
     $("#divExt").show();
	 $("#divref").show();
	 $("#divReceptor3").show();

	}

	if (mod == "Trasferencia USDT"){
     $("#divUsdt").show();
	 $("#divref").show();
	 $("#divReceptor2").show();

	}
}

function cargaiva(){
 var mod = document.getElementById("tipoC").value;
	 $("#diviva").hide();
	if (mod == "Factura"){
      $("#diviva").show();
	  serie_comprobante.disabled=false;
	  num_comprobante.disabled=false;
	}

	if (mod == "Recibo"){
	    $("#num_comprobante").val("");
	    $("#serie_comprobante").val("");
	    serie_comprobante.disabled=true;
	    num_comprobante.disabled=true;
		$("#diviva").hide();
	}
}


function evaluar(){
    totalart =document.getElementById("total_compra").value;
	tasa =document.getElementById("tasa").value;
	td=parseFloat(totalart/tasa);
	t=parseInt(td, 10);
	//alert(totalmp+" / "+td);
	if (detalles>0 && detallesp>0 && totalmp == t)
	{
		$("#btnGuardar").show();
		$("#btnImprimir").hide();
		$("#btnnuevo").hide();
	}
	else
	{
		$("#btnGuardar").hide();
		$("#btnImprimir").hide();
		$("#btnnuevo").hide();
		cont=0;
	}
}

function eliminarDetalle(indice){
$("#fila"+indice).remove();
calcularTotales();
detalles=detalles-1;
}

function eliminarDetalle2(indice){
var cod = document.getElementById("cantdh"+indice).value;
totalmp-=parseInt(cod, 10);
calcularTotales();
$("#filamp"+indice).remove();
detallesp=detallesp-1;
}

function agregarpago(){
var cod = document.getElementById("idcliente").value;
if (cod != ""){
modoP = document.getElementById("modoP").value;
fechaP = document.getElementById("fechaP").value;
ref = document.getElementById("referencia").value;
cant = document.getElementById("cantidad").value;
tasa = document.getElementById("tasa").value;
a=cant*tasa;
var cantb=Number.parseFloat(a).toFixed(2);

emisor = document.getElementById("emisor").value;
if (emisor==""){
 emisor = document.getElementById("emisor2").value;
  if (emisor==""){
  emisor = document.getElementById("emisor3").value;
  }
}


receptor = document.getElementById("receptor").value;
if (receptor==""){
 receptor = document.getElementById("receptor2").value;
  if (emisor==""){
  receptor = document.getElementById("receptor3").value;
  }
}
var fila='<tr class="filas" id="filamp'+contp+'">'+
        '<td><button type="button" class="btn btn-danger" onclick="eliminarDetalle2('+contp+')">X</button></td>'+
        '<td><input type="text" name="modp[]"  id="modp[]" value="'+modoP+'" readonly></td>'+
	    '<td><input type="text" name="emisor[]"  id="emisor[]" value="'+emisor+'" readonly></td>'+
		'<td><input type="number" name="ref[]"  id="ref[]" value="'+ref+'" readonly></td>'+
	    '<td><input type="number" name="cant[]"  id="cant[]" value="'+cantb+'" readonly></td>'+
        '<td><input type="number" name="cantd[]"  id="cantd[]" value="'+cant+'" readonly><input type="hidden" name="cantdh" id="cantdh'+contp+'" value="'+cant+'"></td>'+
		'<td><input type="date" name="fech[]"  id="fech[]" value="'+fechaP+'" readonly><input type="hidden" name="receptor[]" id="receptor[]" value="'+receptor+'"></td>'+

		'</tr>';
		contp++;
		detallesp++;
		$('#detallesP').append(fila);
		totalmp+=parseInt(cant, 10);

$("#modoP").val("");
$("#modoP").selectpicker('refresh');
$("#emisor").val("");
$("#emisor").selectpicker('refresh');
$("#emisor2").val("");
$("#emisor2").selectpicker('refresh');
$("#emisor3").val("");
$("#emisor3").selectpicker('refresh');
$("#cantidad").val("");
$("#referencia").val("");
calcularTotales();
 }

}

function imprimir(idpago){
if (idpago ==""){
idpago = document.getElementById("idpago").value;
}
$.ajax({
               url: 'ticket.php?im='+idpago,
               type: 'GET',
               success: function(response){
				 //  alert(response);
                   if(response==1){
                      bootbox.alert('Error Impresion');
                   }else{
					   bootbox.alert('Imprimiendo');

                   }
               }
           });

}

function imprimir2(){

$.ajax({
               url: 'ticket.php',
               type: 'POST',
               success: function(response){
                   if(response==1){
                      bootbox.alert('Error Impresion');
                   }else{
					   bootbox.alert('Imprimiendo');

                   }
               }
           });

}

init();