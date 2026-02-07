<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{
require 'header.php';
if ($_SESSION['ventas']==1) {
 ?>
    <div class="content-wrapper">
    <section class="content">
    <div class="row">
        <div class="col-md-12">
        <div class="box">
         <div class="box-header with-border">
          <h1 class="box-title">Master <button class="btn btn-primary" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i>Agregar</button></h1>
          <div class="box-tools pull-right">
  </div>
</div>
<div class="panel-body table-responsive" id="listadoregistros">
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th>Opciones</th>
      <th>ID Master</th>
      <th>Hilos</th>
      <th>Disponibles</th>
      <th>Cajas</th>
      <th>Ubicacion</th>
      </thead>
    <tbody>
    </tbody>
    <tfoot>
      <th>Opciones</th>
      <th>ID Master</th>
      <th>Hilos</th>
      <th>Disponibles</th>
      <th>Cajas</th>
      <th>Ubicacion</th>
      </tfoot>
  </table>
</div>
<div class="panel-body" style="height: 400px;" id="formularioregistros">
  <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">ID Master</label>
      <input class="form-control" type="hidden" name="idmaster" id="idmaster">
      <input class="form-control" type="text" name="idmastern" id="idmastern" maxlength="100" placeholder="Numero de identificacion Master" required>
    </div>
     <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Hilos</label>
      <input class="form-control" type="text" name="num_hilos" id="num_hilos" maxlength="20" placeholder="Número de Hilos">
    </div>

     <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Disponibles</label>
      <input class="form-control" type="text" name="num_disponibles" id="num_disponibles" maxlength="20" placeholder="Número de Hilos disponibles">
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Cajas</label>
      <input class="form-control" type="text" name="cajas" id="cajas" maxlength="70" placeholder="cajas de distribucion">
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Ubicacion</label>
      <input class="form-control" type="text" name="ubicacion" id="ubicacion" maxlength="200" placeholder="Ubicacion por google maps">
    </div>
     <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i>  Guardar</button>

      <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
    </div>
  </form>
</div>
<!--fin centro-->
      </div>
      </div>
      </div>
    </section>
    <!-- /.content -->
  </div>

<?php
}else{
 require 'noacceso.php';
}
require 'footer.php';
?>
 <script src="scripts/master.js"></script>
 <?php
}

ob_end_flush();
  ?>
