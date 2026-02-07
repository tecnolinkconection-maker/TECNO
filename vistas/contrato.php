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
  <h1 class="box-title">Contrato <button class="btn btn-primary" onclick="mostrarform(true)" id="btnagregar"><i class="fa fa-plus-circle"></i>Agregar</button></h1>
  <div class="box-tools pull-right">

  </div>
</div>
<!--box-header-->
<!--centro-->

<div class="panel-body table-responsive" id="listadoregistros">
  <table id="tbllistado" class="table table-striped table-bordered table-condensed table-hover">
    <thead>
      <th>Opciones</th>
      <th>Numero</th>
      <th>Cliente</th>
      <th>Plan</th>
      <th>Nodo</th>
      <th>Fecha</th>
      <th>Estado</th>
    </thead>
    <tbody>
    </tbody>
  </table>
</div>
<div class="panel-body" id="formularioregistros">
  <form action="" name="formulario" id="formulario" method="POST">
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Cliente(*):</label>
      <input type="hidden" name="idcontrato" id="idcontrato">
      <select name="idcliente" id="idcliente" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Plan(*):</label>
      <select name="idplan" id="idplan" class="form-control selectpicker" data-Live-search="true" required></select>
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Fecha de Corte</label>
      <input class="form-control" type="date" name="fecha" id="fecha" maxlength="20" placeholder="Fecha de expedición">
    </div>
    <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Zona de Acceso</label>
	   <select name="zona" id="zona" placeholder="Zona de acceso" class="form-control selectpicker" data-Live-search="true" required>
	   <option value='tcy linea 1'>Tocuyo linea 1</option>
	   <option value='tcy linea 2'>Tocuyo linea 2</option>
	   <option value='tcy sector 2'>Tocuyo sector 2</option>
	   <option value='Boca 1'>Boca 1</option>
	   <option value='Boca 2'>Boca 2</option>
	   <option value='Boca Mangle'>Boca Mangle</option>
	    <option value='Antenas Limon'>Antenas Limon</option>
	   </select>

    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Mac Onu</label>
      <input class="form-control" type="text" name="maconu" id="maconu" maxlength="50" placeholder="Mac de la ONU">
    </div>
        <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Mac Routers</label>
      <input class="form-control" type="text" name="macrou" id="macrou" maxlength="50" placeholder="Mac Routers">
    </div>

	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Routers</label>
      <input class="form-control" type="text" name="routers" id="routers" maxlength="50" placeholder="Modelo Routers ">
    </div>
        <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">IP Routers</label>
      <input class="form-control" type="text" name="iprou" id="iprou" maxlength="50" placeholder="Ip del Routers">
    </div>
	<div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Numero NAP</label>
      <input class="form-control" type="number" minlength="2" maxlength="100" name="numeronap" id="numeronap" placeholder="Ingrese numero de caja nap ">
    </div>
        <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Puerto </label>
      <input class="form-control" type="number" minlength="2" maxlength="100" name="puerto" id="puerto" placeholder="Ingrese puerto del Cliente">
    </div>

    <div class="form-group col-lg-12 col-md-12 col-sm-12 col-xs-12">
      <button class="btn btn-primary" type="submit" id="btnGuardar"><i class="fa fa-save"></i>  Guardar</button>
      <button class="btn btn-danger" onclick="cancelarform()" type="button"><i class="fa fa-arrow-circle-left"></i> Cancelar</button>
    </div>
  </form>
      <iframe width="100%" height="400" frameborder="0" scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?width=100%25&amp;height=400&amp;hl=en&amp;q=Tocuyo%20de%20la%20Costa%20Falcon+(tocuyo)&amp;t=k&amp;z=15&amp;ie=UTF8&amp;iwloc=B&amp;output=embed"></iframe></div>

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
 <script src="scripts/contrato2.js"></script>

 <?php
}

ob_end_flush();
  ?>