var tabla;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false);
   listar();
      $("#divreg").show();


   $("#formulario").on("submit",function(e){
	guardaryeditar(e);
   })

   //cargamos los items al celect categoria
}

//funcion limpiar
function limpiar(){
	$("#plan").val("");
	$("#velP").val("");
	$("#precio").val("");
}

//funcion mostrar formulario
function mostrarform(flag){
	limpiar();
	if(flag){
		$("#listadoregistros").hide();
		$("#formularioregistros").show();
		$("#btnGuardar").prop("disabled",false);
		$("#btnagregar").hide();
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
			url:'../ajax/planes.php?op=listar',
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
}
//funcion para guardaryeditar
function guardaryeditar(e){
     e.preventDefault();//no se activara la accion predeterminada
     $("#btnGuardar").prop("disabled",true);
     var formData=new FormData($("#formulario")[0]);

     $.ajax({
	url: "../ajax/planes.php?op=guardaryeditar",
	type: "POST",
	data: formData,
	contentType: false,
	processData: false,

	success: function(datos){
		bootbox.alert(datos);
		mostrarform(false);
		tabla.ajax.reload();
	}
     });

     limpiar();
}

function mostrar(idplan){
	$.post("../ajax/planes.php?op=mostrar",{idplan: idplan},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true);
			alert(data);
			$("#plan").val(data.Nplan);
			$("#velP").val(data.velocidad);
		    $("#precio").val(data.precio);
		})
}


//funcion para desactivar
function desactivar(idplan){
bootbox.confirm("¿Esta seguro de desactivar este dato?", function(result){
		if (result) {
			$.post("../ajax/planes.php?op=desactivar", {idplan : idplan}, function(e){
				bootbox.alert(e);
				tabla.ajax.reload();
			});
		}
	})
}

function activar(idplan){
	bootbox.confirm("¿Esta seguro de activar este dato?" , function(result){
		if (result) {
			$.post("../ajax/planes.php?op=activar" , {idplan : idplan}, function(e){
				bootbox.alert(e);
				tabla.ajax.reload();
			});
		}
	})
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


function generarbarcode(){
	codigo=$("#codigo").val();
	JsBarcode("#barcode",codigo);
	$("#print").show();

}

function imprimir(){
	$("#print").printArea();
}

init();