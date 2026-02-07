<?php
//activamos almacenamiento en el buffer
ob_start();
session_start();
if (!isset($_SESSION['nombre'])) {
  header("Location: login.html");
}else{

require 'header.php';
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
  <h1 class="box-title">Registrar Pago <button class="btn btn-primary" onclick="mostrarform(true)"><i class="fa fa-plus-circle"></i>Agregar</button></h1>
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
<div class="panel-body" id="formularioregistros">
 <form action="" name="formulario" id="formulario" method="POST">
   <div class="form-group col-lg-4 col-md-4 col-xs-12">
      <label for="">Cliente(*):</label>
      <input class="form-control" type="hidden" name="idpago" id="idpago">
      <select name="idcliente" id="idcliente" onchange="limpiar2()" class="form-control selectpicker" data-live-search="true" required>
        <option selected="selected" value="">Seleccione</option>

      </select>
    </div>

      <div class="form-group col-lg-4 col-md-4 col-xs-12">
      <label for="">Fecha(*): </label>
      <input class="form-control" type="date" name="fecha" id="fecha" required>
    </div>


    <div class="form-group col-lg-4 col-md-4 col-xs-12">
      <label for="">Tasa de Cambio: </label>
      <input class="form-control" type="text" name="tasa" id="tasa" maxlength="70" value="<?php echo $T ?>"  placeholder="Tasa de Cambio">
    </div>

     <div class="form-group col-lg-4 col-md-3 col-xs-12">
      <label for="">Tipo Comprobante(*): </label>
     <select name="tipoC" id="tipoC" onchange="cargaiva()" class="form-control selectpicker" required>
       <option selected="selected" value="">Seleccione</option>
       <option value="Recibo">Recibo</option>
       <option value="Factura">Factura</option>
     </select>
    </div>
     <div class="form-group col-lg-4 col-md-4 col-xs-6">
      <label for="">Serie: </label>
      <input class="form-control" type="text" name="serie_comprobante" disabled="disabled" id="serie_comprobante" maxlength="7" placeholder="Serie">
    </div>
     <div class="form-group col-lg-4 col-md-4 col-xs-6">
      <label for="">Número: </label>
      <input class="form-control" type="text" name="num_comprobante" disabled="disabled" id="num_comprobante" maxlength="10" placeholder="Número" required>
    </div>
    <div class="form-group col-lg-4 col-md-4 col-xs-6" id="diviva" >
      <label for="">Iva: </label>
      <input class="form-control" type="text" name="iva" id="iva"  maxlength="10" value="16" placeholder="iva" required>
    </div>

    <div class="form-group col-lg-2 col-md-2 col-xs-6">
     <a data-toggle="modal" href="#myModalP">
       <button id="btnAgregarPag" type="button" onclick="modop()" class="btn btn-primary"><span class="fa fa-plus"></span> PAGO</button>
     </a>

    </div>

    <div class="form-group col-lg-2 col-md-2 col-xs-6">
     <a data-toggle="modal" href="#myModal">
       <button id="btnAgregarArt" type="button" onclick="listarContratos()" class="btn btn-danger"><span class="fa fa-plus"></span> DEUDA</button>
     </a>

    </div>


    <div class="form-group col-lg-2 col-md-2 col-xs-6">
     <a data-toggle="modal" href="#myModal">
       <button id="btnAgregarABO" type="button" onclick="listarContratos2()" class="btn btn-warning"><span class="fa fa-plus"></span>ABONO</button>
     </a>

    </div>

    <div class="form-group col-lg-2 col-md-2 col-xs-6 ">
     <a data-toggle="modal" href="#myModal2">
       <button id="btnAgregarArt2" type="button" onclick="listarArticulos()" class="btn btn-success"><span class="fa fa-plus"></span> ARTICULO</button>
     </a>

    </div>


 <div class="form-group col-lg-12 col-md-12 col-xs-12 table-responsive">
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
  <div class="modal fade" id="myModalP" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
          <h4 class="modal-title">Seleccione Metodo de Pago</h4>
        </div>
        <div class="modal-body">
          <form action="" name="formulario2" id="formulario" method="POST">

     <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Modalidad de Pago(*): </label>
     <select name="modoP" id="modoP" onchange="modoPago()" class="form-control selectpicker" required>
       <option selected="selected" value="">Seleccione</option>
       <option  value="Efectivo">Efectivo</option>
       <option  value="Trasferencia Bs">Trasferencia BS</option>
       <option  value="Pago Movil">Pago Movil</option>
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

    <div class="form-group col-lg-6 col-md-6 col-xs-12" id="divReceptor" style="display:none">
      <label for="">Receptor(*): </label>
     <select name="receptor" id="receptor" class="form-control selectpicker" >
<option selected="selected" value="">Seleccione</option>
<option  value="Juridica" selected="selected">Juridica</option>
<option value="PersonalMV">Personal Miguel</option>
<option value="PersonalMa">Personal Mariana</option>
<option value="PersonalEsbanesco">Banesco Personal Esteban</option>
<option value="PersonalEsVzla">Venezuela Personal Esteban</option>
     </select>
    </div>


    <div class="form-group col-lg-6 col-md-6 col-xs-12" id="divUsdt" style="display:none">
      <label for="">Emisor(*): </label>
     <select name="emisor2" id="emisor2" class="form-control selectpicker" >
<option selected="selected" value="">Seleccione</option>
<option  value="Binance">Binance</option>
<option value="Uphold">Uphold</option>
<option value="Reverse">Reverse</option>
     </select>
    </div>

    <div class="form-group col-lg-6 col-md-6 col-xs-12" id="divReceptor2" style="display:none">
      <label for="">Receptor(*): </label>
     <select name="receptor2" id="receptor2" class="form-control selectpicker" >
<option value="">Seleccione</option>
<option value="Juridica" >Juridica</option>
<option value="PersonalMa" selected="selected">Personal Mariana</option>
<option value="PersonalEs">Personal Esteban</option>
     </select>
    </div>

<div class="form-group col-lg-6 col-md-6 col-xs-12" id="divExt" style="display:none">
      <label for="">Emisor(*): </label>
     <select name="emisor3" id="emisor3" class="form-control selectpicker">
<option selected="selected" value="">Seleccione</option>
<option value="Zelle">Zelle</option>
<option value="Paypal">Paypal</option>
<option value="otro">otro	   </option>
     </select>
    </div>

       <div class="form-group col-lg-6 col-md-6 col-xs-12" id="divReceptor3" style="display:none">
      <label for="">Receptor(*): </label>
     <select name="receptor3" id="receptor3" class="form-control selectpicker" >
<option value="">Seleccione</option>
<option value="PersonalM" selected="selected" >Personal Miguel</option>
     </select>
    </div>

     <div class="form-group col-lg-6 col-md-6 col-xs-12" id="divref" style="display:none">
      <label for="">Referencia: </label>
      <input class="form-control" type="text" name="referencia" id="referencia" maxlength="70" placeholder="Numero de Referencia">
    </div>
   <div class="form-group col-lg-6 col-md-6 col-xs-12">
      <label for="">Cantidad: </label>
      <input class="form-control" type="num" name="cantidad" id="cantidad" maxlength="70" placeholder="Cantidad en $">
    </div>
    <div class="form-group col-lg-4 col-md-4 col-xs-12">
      <label for="">Fecha: </label>
      <input class="form-control" type="date" name="fechaP" id="fechaP" required>
    </div>

  </form>
             </div>
        <div class="modal-footer">
           <button class="btn btn-primary" type="button" onclick="agregarpago()" data-dismiss="modal">Agregar</button>
          <button class="btn btn-default" type="button" data-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <!-- fin Modal-->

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
require 'footer.php'
 ?>
 <script src="../public/js/JsBarcode.all.min.js"></script>
 <script src="../public/js/jquery.PrintArea.js"></script>
 <script src="scripts/reportepag.js"></script>

 <?php
}

ob_end_flush();
  ?>