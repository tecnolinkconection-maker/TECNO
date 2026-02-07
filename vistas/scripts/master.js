var tabla;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false);
   listar();

   $("#formulario").on("submit",function(e){
	guardaryeditar(e);
   });
}

//funcion limpiar
function limpiar(){

	$("#idmastern").val("");
	$("#num_hilos").val("");
	$("#num_disponibles").val("");
	$("#cajas").val("");
	$("#ubicacion").val("");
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
			url:'../ajax/master.php?op=listarc',
			type: "GET",
			dataType : "json",
			error:function(e){
			console.log(e.responseText);
			 //alert(e.responseText);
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
	url: "../ajax/master.php?op=guardaryeditar",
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

function mostrar(idpersona){
	$.post("../ajax/master.php?op=mostrar",{idpersona : idpersona},
		function(data,status)
		{

			data=JSON.parse(data);
			mostrarform(true);
			$("#idmastern").val(data.nombre);
			$("#num_hilos").val(data.tipo_documento);
			$("#num_disponibles").selectpicker('refresh');
			$("#cajas").val(data.num_documento);
			$("#ubicacion").val(data.direccion);
		})
}


//funcion para desactivar
function eliminar(idmaster){
	bootbox.confirm("¿Esta seguro de eliminar este dato?", function(result){
		if (result) {

			$.post("../ajax/master.php?op=eliminar", {idmaster : idmaster }, function(e){
				bootbox.alert(e);
				tabla.ajax.reload();
			});
		}
	})
}

init();