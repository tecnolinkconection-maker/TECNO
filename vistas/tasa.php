<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{

require 'header.php';
if ($_SESSION['almacen']==1) {
 ?>
    <div class="content-wrapper">
    <!-- Main content -->
    <section class="content" id="divreg" style="display:none">

      <!-- Default box -->
      <div class="row">
        <div class="col-md-12">
      <div class="box">
<div class="box-header with-border">
  <h1 class="box-title">Tasa de Cambio <button class="btn btn-primary" onclick="mostrarform(true)" id="btnagregar"><i class="fa fa-plus-circle"></i>Agregar</button></h1>
  <div class="box-tools pull-right">

  </div>
</div>
<!--box-header-->
<!--centro-->

<div class="panel-body table-responsive" id="listadoregistros">
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th>Opciones</th>
      <th>Tipo Tasa</th>
      <th>Tasa </th>
      <th>Fecha</th>
      <th>Status</th>
     </thead>
    <tbody>
    </tbody>
    <tfoot>
      <th>Opciones</th>
      <th>Tipo Tasa</th>
      <th>Tasa </th>
      <th>Fecha</th>
      <th>Status</th>
      </tfoot>
  </table>
</div>
<div class="panel-body" id="formularioregistros">
  <form action="" name="formulario" id="formulario" method="POST">

     <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Tipo de Tasa(*): </label>
     <select name="tipotasa" id="tipotasa" class="form-control selectpicker" required>
       <option value="Banco Central">Banco Central</option>
       <option value="Emparalelo">Emparalelo</option>
       </select>
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Tasa</label>
      <input class="form-control" type="num" name="tasa" id="tasa" maxlength="70" placeholder="Tasa de Cambio">
    </div>
     <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Fecha</label>
      <input class="form-control" type="date" name="fecha" id="fecha" maxlength="70" placeholder="Fecha">
    </div>

  <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i>  Guardar</button>
      <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
    </div>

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
<?php
}else{
 require 'noacceso.php';
}
require 'footer.php'
 ?>
 <script src="../public/js/JsBarcode.all.min.js"></script>
 <script src="../public/js/jquery.PrintArea.js"></script>
 <script src="scripts/tasa.js"></script>

 <?php
}

ob_end_flush();
  ?>