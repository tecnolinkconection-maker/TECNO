var tabla;

//funcion que se ejecuta al inicio
function init(){
   mostrarform(false);
   listar();

   $("#formulario").on("submit",function(e){
	guardaryeditar(e);
   })

   //cargamos los items al celect categoria
   $.post("../ajax/cajasdis.php?op=selectMaster", function(r){
	$("#idmaster").html(r);
	$("#idmaster").selectpicker('refresh');
   });


}

//funcion limpiar
function limpiar(){
	$("#idmaster").val("");
	$("#idcaja1").val("");
	$("#idcajas").val("");
	$("#capacidad").val("");
	$("#nivel").val("");
	$("#hd").val("");
	$("#hu").val("");
	//$("#print").hide();
	$("#ubi").val("");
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
	//alert("listar2");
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
			url:'../ajax/cajasdis.php?op=listar',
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
	url: "../ajax/cajasdis.php?op=guardaryeditar",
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

function mostrar(idcaja){

	$.post("../ajax/cajasdis.php?op=mostrar",{idcaja1 : idcaja},
		function(data,status)
		{
			data=JSON.parse(data);
			mostrarform(true);
            $("#idcaja1").val(idcaja);
			$("#idmaster").val(data.idmaster);
			$("#idmaster").selectpicker('refresh');
			$("#idcajas").val(data.idcaja);
			$("#capacidad").val(data.capacidad);
			$("#nivel").val(data.nivel);
			$("#hd").val(data.hd);
			$("#hu").val(data.hu);
			$("#ubi").val(data.ubi);
			//$("#imagenmuestra").show();
			//$("#imagenmuestra").attr("src","../files/articulos/"+data.imagen);
			//$("#imagenactual").val(data.imagen);
			//$("#idarticulo").val(data.idarticulo);
			//generarbarcode();
		})
}


//funcion para desactivar
function desactivar(idcaja){
	bootbox.confirm("¿Esta seguro de desactivar este dato?", function(result){
		if (result) {
			$.post("../ajax/cajasdis.php?op=desactivar", {idcaja1 : idcaja}, function(e){
				bootbox.alert(e);
				tabla.ajax.reload();
			});
		}
	})
}

function activar(idcaja){
	bootbox.confirm("¿Esta seguro de activar este dato?" , function(result){
		if (result) {
			$.post("../ajax/cajasdis.php?op=activar" , {idcaja1 : idcaja}, function(e){
				bootbox.alert(e);
				tabla.ajax.reload();
			});
		}
	})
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