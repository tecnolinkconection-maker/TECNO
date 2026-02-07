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
    <section class="content">

      <!-- Default box -->
      <div class="row">
        <div class="col-md-12">
      <div class="box">
<div class="box-header with-border">
  <h1 class="box-title">Caja de Distribucion <button class="btn btn-primary" onclick="mostrarform(true)" id="btnagregar"><i class="fa fa-plus-circle"></i>Agregar</button></h1>
  <div class="box-tools pull-right">

  </div>
</div>
<!--box-header-->
<!--centro-->

<div class="panel-body table-responsive" id="listadoregistros">
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th>Opciones</th>
      <th>ID Master</th>
      <th>ID Caja</th>
      <th>Capacidad</th>
      <th>Nivel</th>
      <th>Hilos D</th>
      <th>Hilos U</th>
    </thead>
    <tbody>
    </tbody>
    <tfoot>
      <th>Opciones</th>
      <th>ID Master</th>
      <th>ID Caja</th>
      <th>Capacidad</th>
      <th>Nivel</th>
      <th>Hilos D</th>
      <th>Hilos U</th>
    </tfoot>
  </table>
</div>
<div class="panel-body" id="formularioregistros">
  <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <input class="form-control" type="hidden" name="idcaja1" id="idcaja1">
      <label for="">Id Master(*):</label>
      <select name="idmaster" id="idmaster" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Id Caja de Distribucion</label>
      <input class="form-control" type="text" name="idcajas" id="idcajas" maxlength="70" placeholder="cajas de distribucion">
    </div>
     <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Capacidad</label>
      <input class="form-control" type="text" name="capacidad" id="capacidad" maxlength="70" placeholder="Nivel">
    </div>

     <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Nivel</label>
      <input class="form-control" type="text" name="nivel" id="nivel" maxlength="70" placeholder="Nivel">
    </div>

    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Hilos Disponibles</label>
      <input class="form-control" type="text" name="hd" id="hd" maxlength="70" placeholder="Numero de Hilos ">
    </div>
      <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Hilos Usados</label>
      <input class="form-control" type="text" name="hu" id="hu" maxlength="70" placeholder="Numero de Hilos">
    </div>
      <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Ubicacion</label>
      <input class="form-control" type="text" name="ubi" id="ubi" maxlength="70" placeholder="coordenas en gogle maps">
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
 <script src="scripts/cajasdis.js"></script>

 <?php
}

ob_end_flush();
  ?>