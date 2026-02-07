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
   $.post("../ajax/contrato.php?op=selectCliente", function(r){
	$("#idcliente").html(r);
	$("#idcliente").selectpicker('refresh');
   });

   $.post("../ajax/contrato.php?op=selectplan", function(r){
	$("#idplan").html(r);
	$("#idplan").selectpicker('refresh');
   });

}

function generarContrato(){
$("#formulario2").attr("action","../ajax/contrato.php?op=generar");

 $("#formulario2").attr("target","div_reporte");

}
//funcion limpiar
function limpiar(){
	$("#idcontrato").val("");
	$("#idcliente").val("");
	$("#idcliente").selectpicker('refresh');
	$("#idplan").val("");
	$("#idplan").selectpicker('refresh');
	$("#fecha").val("");
	$("#zona").val("");
	$("#zona").selectpicker('refresh');
	$("#maconu").val("");
	$("#macrou").val("");
	$("#routers").val("");
	$("#iprou").val("");
	$("#numeronap").val("");
	$("#puerto").val("");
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
			url:'../ajax/contrato.php?op=listar',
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
	url: "../ajax/contrato.php?op=guardaryeditar",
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

function mostrar(idcontrato){
	$.post("../ajax/contrato.php?op=mostrar",{idcontrato : idcontrato},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true);

			$("#idcontrato").val(data.idcontrato);
			$("#idcliente").val(data.idcliente);
			$("#idcliente").selectpicker('refresh');
			$("#idplan").val(data.idplan);
			$("#idplan").selectpicker('refresh');
			$("#fecha").val(data.fechaC);
			$("#zona").val(data.zona);
			$("#zona").selectpicker('refresh');
			$("#maconu").val(data.maconu);
			$("#macrou").val(data.macrou);
			$("#routers").val(data.modelorou);
			$("#iprou").val(data.iprou);
			$("#numeronap").val(data.numeronap);
			$("#puerto").val(data.puerto);
		})
}


//funcion para desactivar
function desactivar(idcontrato){
	bootbox.confirm("¿Esta seguro de desactivar este dato?", function(result){
		if (result) {
			$.post("../ajax/contrato.php?op=desactivar", {idcontrato : idcontrato}, function(e){
				bootbox.alert(e);
				tabla.ajax.reload();
			});
		}
	})
}

function activar(idcontrato){
	bootbox.confirm("¿Esta seguro de activar este dato?" , function(result){
		if (result) {
			$.post("../ajax/contrato.php?op=activar" , {idcontrato : idcontrato}, function(e){
				bootbox.alert(e);
				tabla.ajax.reload();
			});
		}
	})
}


function imprimir(){
	$("#print").printArea();
}

init();
