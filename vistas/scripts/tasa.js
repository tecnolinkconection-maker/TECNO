var tabla;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false);

   listar();
      $("#divreg").show();

   $("#formulario").on("submit",function(e){
	guardaryeditar(e);
   })



}

//funcion limpiar
function limpiar(){
	$("#tipotasa").val("");
	$("#tasa").val("");
	$("#fecha").val("");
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
	alert("listar2");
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
			url:'../ajax/tasa.php?op=listar',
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
//funcion para guardaryeditar
function guardaryeditar(e){
     e.preventDefault();//no se activara la accion predeterminada
	 $("#btnGuardar").prop("disabled",true);
     var formData=new FormData($("#formulario")[0]);
     $.ajax({
	url: "../ajax/tasa.php?op=guardaryeditar",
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

function mostrar(idtasa){

	$.post("../ajax/tasa.php?op=mostrar",{idcaja1 : idcaja},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true);
            $("#tipotasa").val(data.tipotasa);
			$("#tipotasa").selectpicker('refresh');
			$("#tasa").val(data.tasa);
			$("#fecha").val(data.fecha);
		})
}


//funcion para desactivar
function desactivar(idtasa){
	bootbox.confirm("¿Esta seguro de desactivar este dato?", function(result){
		if (result) {
			$.post("../ajax/tasa.php?op=desactivar", {idtasa : idtasa}, function(e){
				bootbox.alert(e);
				tabla.ajax.reload();
			});
		}
	})
}

function activar(idtasa){
	bootbox.confirm("¿Esta seguro de activar este dato?" , function(result){
		if (result) {
			$.post("../ajax/tasa.php?op=activar" , {idtasa : idtasa}, function(e){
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