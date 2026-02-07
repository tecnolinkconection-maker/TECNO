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

	$("#total_compra").val("");
	$(".filas").remove();
	$("#total").html("0");

	 $("#divbanco").hide();
	 $("#divExt").hide();
	 $("#divUsdt").hide();
	 $("#divref").hide();
	 $("#diviva").hide();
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

}

function limpiar2(){

	$("#fecha").val("");
	$("#tipo_comprobante").val("");
	$("#num_comprobante").val("");
	$("#serie_comprobante").val("");

	$("#total_compra").val("");
	$(".filas").remove();
	$("#total").html("0");

	 $("#divbanco").hide();
	 $("#divExt").hide();
	 $("#divUsdt").hide();
	 $("#divref").hide();
	 $("#diviva").hide();
	//obtenemos la fecha actual
	var now = new Date();
	var day =("0"+now.getDate()).slice(-2);
	var month=("0"+(now.getMonth()+1)).slice(-2);
	var today=now.getFullYear()+"-"+(month)+"-"+(day);
	$("#fecha").val(today);

	//marcamos el primer tipo_documento
	$("#tipoC").val("Recibo");
	$("#tipoC").selectpicker('refresh');

}

//funcion mostrar formulario
function mostrarform(flag){
	limpiar();
	if(flag){
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		//$("#btnGuardar").prop("disabled",false);
		$("#btnagregar").hide();
		//listarContratos();

		$("#btnImprimir").hide();
		$("#btnCancelar").show();
		detalles=0;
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
     modificarSubtotales();
	 modificarSubtotales2();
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
	    calcularTotales();
       }
}


function calcularTotales(){
	var sub = document.getElementsByName("subtotal");
	var total=0;
	for (var i = 0; i < sub.length; i++) {
		total += parseInt(document.getElementsByName("subtotal")[i].value, 10);
	}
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

	if (mod == "Trasferencia Bs"){
     $("#divbanco").show();
	 $("#divref").show();
	}
	if (mod == "Trasferencia Ext"){
     $("#divExt").show();
	 $("#divref").show();
	}

	if (mod == "Trasferencia USDT"){
     $("#divUsdt").show();
	 $("#divref").show();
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

	if (detalles>0)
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