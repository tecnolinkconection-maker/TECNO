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
    <section class="content">

      <!-- Default box -->
      <div class="row">
        <div class="col-md-12">
      <div class="box">
<div class="box-header with-border">
  <h1 class="box-title">Registrar pago<button class="btn btn-primary" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i>Agregar</button></h1>
  <div class="box-tools pull-right">

  </div>
</div>
<!--box-header-->
<!--centro-->
<div class="panel-body table-responsive" id="listadoregistros">
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th>Opciones</th>
      <th>Codigo</th>
      <th>Cliente</th>
      <th>Modalidad</th>
      <th>Total Pago</th>
      <th>Fecha</th>
      <th>Estado</th>
    </thead>
    <tbody>
    </tbody>
    <tfoot>
      <th>Opciones</th>
      <th>Codigo</th>
      <th>Cliente</th>
      <th>Modalidad</th>
      <th>Total Pago</th>
      <th>Fecha</th>
      <th>Estado</th>
    </tfoot>
  </table>
</div>
<div class="panel-body" style="height: 200px;" id="formularioregistros">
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

     <div class="form-group col-lg-2 col-md-2 col-xs-6">
      <label for="">Serie: </label>
      <input class="form-control" type="text" name="serie_comprobante" id="serie_comprobante" maxlength="7" placeholder="Serie">
    </div>
     <div class="form-group col-lg-2 col-md-2 col-xs-6">
      <label for="">Número: </label>
      <input class="form-control" type="text" name="num_comprobante" id="num_comprobante" maxlength="10" placeholder="Número" required>
    </div>

     </select>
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
      <button class="btn btn-success" onclick="imprimir()" type="button" id="btnImprimir"><i class="fa fa-print"></i>Imprimir</button>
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
    <div class="modal-dialog">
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
 <script src="scripts/pago.js"></script>

 <?php
}

ob_end_flush();
  ?>
