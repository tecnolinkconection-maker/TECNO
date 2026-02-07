<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{

require 'header.php';

require_once "../modelos/tasa.php";
$tas=new Tasa();
$rspta=$tas->tasaHoy();
	while ($reg=$rspta->fetch_object()) {
				$T=$reg->tasa;
				$idT=$reg->idtasa;
	}

if ($_SESSION['compras']==1) {

 ?>

 <div class="content-wrapper">
    <!-- Main content -->
    <section class="content" id="divreg" style="display:none">

      <!-- Default box -->
      <div class="row">
        <div class="col-md-12">
      <div class="box">
<div class="box-header with-border">
  <h1 class="box-title">CIERRE DIARIO</h1>
  <div class="box-tools pull-right">

  </div>
</div>
<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th>Opciones</th>
      <th>FECHA</th>
      <th>TOTAL BS</th>
      <th>TOTAL $</th>
      <th>TOTAL USDT</th>
      <th>TOTAL EGRESO</th>
      <th>ESTATUS</th>
    </thead>
    <tbody>
    </tbody>
    <tfoot>
      <th>Opciones</th>
      <th>FECHA</th>
      <th>TOTAL BS</th>
      <th>TOTAL $</th>
      <th>TOTAL USDT</th>
      <th>TOTAL EGRESO</th>
      <th>ESTATUS</th>
    </tfoot>
  </table>
</div>
<div class="panel-body">
<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
  <div class="small-box bg-aqua">
    <div class="inner">
      <h4 style="font-size: 17px;">
        <strong>S/. <?php echo $totalc; ?> </strong>
      </h4>
      <p>MENSUALIDADES</p>
    </div>
    <div class="icon">
      <i class="ion ion-bag"></i>
    </div>
    <a href="ingreso.php" class="small-box-footer">RECURRENTE<i class="fa fa-arrow-circle-right"></i></a>
  </div>
</div>
<div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
  <div class="small-box bg-green">
    <div class="inner">
      <h4 style="font-size: 17px;">
        <strong>S/. <?php echo $totalv; ?> </strong>
      </h4>
      <p>iNSTALACIONES</p>
    </div>
    <div class="icon">
      <i class="ion ion-bag"></i>
    </div>
    <a href="venta.php" class="small-box-footer">ORDENES DE SERVICIO <i class="fa fa-arrow-circle-right"></i></a>
  </div>
</div>
</div>
<div class="panel-body">
<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
  <div class="box box-primary">
    <div class="box-header with-border">
      Mensualidades de los ultimos 10 dias
    </div>
    <div class="box-body">
      <canvas id="compras" width="400" height="300"></canvas>
    </div>
  </div>
</div>
<div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
  <div class="box box-primary">
    <div class="box-header with-border">
      Instalaciones de los ultimos 12 meses
    </div>
    <div class="box-body">
      <canvas id="ventas" width="400" height="300"></canvas>
    </div>
  </div>
</div>
</div>
<!--fin centro-->


<div class="panel-body" style="height: 400px;" id="formularioregistros">
  <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-8 col-md-8 col-xs-12">
      <label for="">Cliente(*):</label>
      <input class="form-control" type="hidden" name="idpago" id="idpago">
      <input class="form-control" type="hidden" name="idtasa" id="idtasa" value="<?php echo idT; ?>">
      <select name="idcliente" id="idcliente" onchange="limpiar2()" class="form-control selectpicker" data-live-search="true" required>
        <option selected="selected" value="">Seleccione</option>

      </select>
    </div>
      <div class="form-group col-lg-4 col-md-4 col-xs-12">
      <label for="">Fecha(*): </label>
      <input class="form-control" type="date" name="fecha" id="fecha" required>
    </div>
     <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Tipo Comprobante(*): </label>
     <select name="tipoC" id="tipoC" onchange="cargaiva()" class="form-control selectpicker" required>
       <option selected="selected" value="">Seleccione</option>
       <option value="Recibo">Recibo</option>
       <option value="Factura">Factura</option>
     </select>
    </div>
     <div class="form-group col-lg-2 col-md-2 col-xs-6">
      <label for="">Serie: </label>
      <input class="form-control" type="text" name="serie_comprobante" disabled="disabled" id="serie_comprobante" maxlength="7" placeholder="Serie">
    </div>
     <div class="form-group col-lg-2 col-md-2 col-xs-6">
      <label for="">Número: </label>
      <input class="form-control" type="text" name="num_comprobante" disabled="disabled" id="num_comprobante" maxlength="10" placeholder="Número" required>
    </div>
    <div class="form-group col-lg-2 col-md-2 col-xs-6" id="diviva" style="display:none" >
      <label for="">Iva: </label>
      <input class="form-control" type="text" name="iva" id="iva"  maxlength="10" value="16" placeholder="iva" required>
    </div>

     <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Modalidad de Pago(*): </label>
     <select name="modoP" id="modoP" onchange="modoPago()" class="form-control selectpicker" required>
       <option selected="selected" value="">Seleccione</option>
       <option  value="Efectivo">Efectivo</option>
       <option  value="Trasferencia Bs">Trasferencia BS</option>
       <option  value="Trasferencia USDT">Trasferencia USDT</option>
       <option  value="Trasferencia Ext">Trasferencia Cuenta Extranjera</option>
     </select>
    </div>

<div class="form-group col-lg-6 col-md-6 col-xs-12" id="divbanco" style="display:none">
      <label for="">Emisor(*): </label>
     <select name="emisor" id="emisor" class="form-control selectpicker" >
<option selected="selected" value="">Seleccione</option>
<option value="1">Banco de Venezuela	</option>
<option value="2">Banco Venezolano de Crédito</option>
<option value="3">Banco Mercantil	   </option>
<option value="4">BBVA Provincial</option>
<option value="5">Bancaribe	 </option>
<option value="6">Banco Exterior	</option>
<option value="7">B.O.D.	      </option>
<option value="8">Banco Caroní	</option>
<option value="9">Banesco	        </option>
<option value="10">Banco Sofitasa	</option>
<option value="11">Banco Plaza	    </option>
<option value="12">Bangente	    </option>
<option value="13">BFC Banco Fondo Común	</option>
<option value="14">100% Banco	</option>
<option value="15">DELSUR Banco Universal	</option>
<option value="16">Banco Del Tesoro	</option>
<option value="17">Banco Agrícola de Venezuela	</option>
<option value="18">Bancrecer	   </option>
<option value="19">Mi Banco	   </option>
<option value="20">Banco Activo	</option>
<option value="21">Bancamiga	    </option>
<option value="22">Banco Internacional    </option>
<option value="23">Banplus	 </option>
<option value="24">Banco Bicentenario del Pueblo</option>
<option value="25">Banfanb	  </option>
<option value="26">Citibank	</option>
<option value="27">Banco Nacional de Crédito (BNC)	</option>
<option value="28">Instituto Municipal de Crédito bhb</option>
     </select>
      </div>

    <div class="form-group col-lg-6 col-md-6 col-xs-12" id="divUsdt" style="display:none">
      <label for="">Emisor(*): </label>
     <select name="emisor" id="emisor" class="form-control selectpicker" >
<option selected="selected" value="">Seleccione</option>
<option  value="Binance">Binance</option>
<option value="Uphold">Uphold</option>
<option value="Reverse">Reverse</option>
     </select>
    </div>

<div class="form-group col-lg-6 col-md-6 col-xs-12" id="divExt" style="display:none">
      <label for="">Emisor(*): </label>
     <select name="emisor" id="emisor" class="form-control selectpicker">
<option selected="selected" value="">Seleccione</option>
<option value="Zelle">Zelle</option>
<option value="Paypal">Paypal</option>
<option value="otro">otro	   </option>
     </select>
    </div>

     <div class="form-group col-lg-6 col-md-6 col-xs-12" id="divref" style="display:none">
      <label for="">Referencia: </label>
      <input class="form-control" type="text" name="referencia" id="referencia" maxlength="70" placeholder="Numero de Referencia">
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Tasa de Cambio: </label>
      <input class="form-control" type="text" name="tasa" id="tasa" maxlength="70" value="<?php echo $T ?>"  disabled="disabled" placeholder="Tasa de Cambio">
    </div>
    <div class="form-group col-lg-3 col-md-3 col-sm-6 col-xs-12">
     <a data-toggle="modal" href="#myModal">
       <button id="btnAgregarArt" type="button" onclick="listarContratos()" class="btn btn-primary"><span class="fa fa-plus"></span>Agregar Pago</button>
     </a>
    </div>
    <div class="form-group col-lg-3 col-md-3 col-sm-6 col-xs-12">
     <a data-toggle="modal" href="#myModal2">
       <button id="btnAgregarArt2" type="button" onclick="listarArticulos()" class="btn btn-success"><span class="fa fa-plus"></span>Agregar Articulo</button>
     </a>
    </div>

<div class="form-group col-lg-12 col-md-12 col-xs-12">
     <table id="detalles" class="table table-striped table-bordered table-condensed table-hover">
       <thead style="background-color:#A9D0F5">
        <th></th>
        <th>ID</th>
        <th>DESCRIPCION</th>
        <th>CANTIDAD</th>
        <th>UNITARIO</th>
        <th>PRECIO</th>
        <th>SUBTOTAL</th>
       </thead>
        <tfoot>
         <th>TOTAL</th>
         <th></th>
         <th></th>
         <th></th>
         <th></th>
         <th></th>
         <th><h4 id="total"></h4><input type="hidden" name="total_compra" id="total_compra"></th>
       </tfoot>
       <tbody>
       </tbody>
     </table>
    </div>
    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
 <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i>Guardar</button>
 <button class="btn btn-primary" onclick="nuevo()" type="button" id="btnnuevo"><i class="fa fa-print"></i>Nuevo</button>
      <button class="btn btn-success" onclick="imprimir(0)" type="button" id="btnImprimir"><i class="fa fa-print"></i>Imprimir</button>
      <button class="btn btn-danger" onclick="cancelarform()" type="button" id="btnCancelar"><i class="fa fa-arrow-circle-left"></i>Cancelar</button>
    </div>
  </form>
</div>
<!--fin centro-->
      </div>
      </div>
      </div>
      <!-- /.box -->

    </section>
    <!-- /.content -->
  </div>

  <!--Modal-->
  <div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title">Seleccione Contrato</h4>
        </div>
        <div class="modal-body">
          <table id="tblarticulos" class="table table-striped table-bordered table-condensed table-hover">
            <thead>
              <th></th>
              <th>Contrato</th>
              <th >Plan Contratado</th>
              <th>Velocidad</th>
              <th>Precio </th>
              <th>Mensualidad </th>
              <th>Status</th>
            </thead>
            <tbody>

            </tbody>
            <tfoot>
            <th></th>
              <th>Contrato</th>
              <th>Plan Contratado</th>
              <th>Velocidad</th>
              <th>Precio </th>
              <th>Mensualidad </th>
              <th>Status</th>
              </tfoot>
          </table>
        </div>
        <div class="modal-footer">
          <button class="btn btn-default" type="button" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <!-- fin Modal-->

  <!--Modal-->
  <div class="modal fade" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title">Seleccione Articulo</h4>
        </div>
        <div class="modal-body">
          <table id="tblarticulos2" class="table table-striped table-bordered table-condensed table-hover">
            <thead>
              <th></th>
              <th>ID</th>
              <th >Descripcion</th>
              <th>Cantidad</th>
              <th>Precio </th>
              <th>Status</th>
            </thead>
            <tbody>

            </tbody>
            <tfoot>
            <th></th>
              <th>ID</th>
              <th >Descripcion</th>
              <th>Cantidad</th>
              <th>Precio </th>
              <th>Status</th>
              </tfoot>
          </table>
        </div>
        <div class="modal-footer">
          <button class="btn btn-default" type="button" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>


<?php
}else{
 require 'noacceso.php';
}

require 'footer.php';
 ?>
 <script src="scripts/cierred.js"></script>

  <script>
var ctx = document.getElementById("compras").getContext('2d');
var compras = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [<?php echo $fechasc ?>],
        datasets: [{
            label: '# Mensualidad S/. de los últimos 10 dias',
            data: [<?php echo $totalesc ?>],
            backgroundColor: [
                'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)',
                 'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)'
            ],
            borderColor: [
                'rgba(255,99,132,1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(255,99,132,1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero:true
                }
            }]
        }
    }
});
var ctx = document.getElementById("ventas").getContext('2d');
var ventas = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [<?php echo $fechasv ?>],
        datasets: [{
            label: '# Instalaciones en S/. de los últimos 12 meses',
            data: [<?php echo $totalesv ?>],
            backgroundColor: [
                'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)',
                 'rgba(255, 99, 132, 0.2)',
                'rgba(54, 162, 235, 0.2)',
                'rgba(255, 206, 86, 0.2)',
                'rgba(75, 192, 192, 0.2)',
                 'rgba(153, 102, 255, 0.2)',
                'rgba(255, 159, 64, 0.2)'
            ],
            borderColor: [
                'rgba(255,99,132,1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)',
                'rgba(255,99,132,1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
                'rgba(255, 159, 64, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero:true
                }
            }]
        }
    }
});
</script>

 <?php
}

ob_end_flush();
  ?>
