 <?php
if (strlen(session_id())<1)
  session_start();

$d=date("d");
$m=date("m");
$y=date("Y");
// generar montos pendientes
if ($d>=5){
require_once "../modelos/pago.php";
$not=new Pago();
$rspta=$not->getnotif($d,$m,$y);
}

  ?>
 <!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Tecnolink | Inicio</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <!-- Bootstrap 3.3.7 -->
  <link rel="stylesheet" href="../public/css/bootstrap.min.css">
  <!-- Font Awesome -->

  <link rel="stylesheet" href="../public/css/font-awesome.min.css">

  <link rel="stylesheet" href="../public/css/AdminLTE.min.css">
  <link rel="stylesheet" href="../public/css/_all-skins.min.css">
  <!-- Morris chart --><!-- Daterange picker -->
 <link href="../public/img/favicon.png" rel="icon">
<!-- DATATABLES-->
<link rel="stylesheet" href="../public/datatables/jquery.dataTables.min.css">
<link rel="stylesheet" href="../public/datatables/buttons.dataTables.min.css">
<link rel="stylesheet" href="../public/datatables/responsive.dataTables.min.css">
<link rel="stylesheet" href="../public/css/bootstrap-select.min.css">

</head>
<body class="hold-transition skin-blue sidebar-mini">
<div class="wrapper">

  <header class="main-header">
    <!-- Logo -->
    <a href="escritorio.php" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><img src="../public/img/favicon.png" alt="" width="20" height="20" class="img-fluid"></span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><img src="../public/img/logo.png" alt="" width="120" height="50" class="img-fluid"></span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top">
      <!-- Sidebar toggle button-->
      <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
        <span class="sr-only">NAVEGACIÓM</span>
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">

          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <img src="../files/usuarios/<?php echo $_SESSION['imagen']; ?>" class="user-image" alt="User Image">
              <span class="hidden-xs"><?php echo $_SESSION['nombre']; ?></span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                <img src="../files/usuarios/<?php echo $_SESSION['imagen']; ?>" class="img-circle" alt="User Image">

                <p>
                  <small>MARZO 2022</small>
                </p>
              </li>
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-left">
                  <a href="#" class="btn btn-default btn-flat">Perfil</a>
                </div>
                <div class="pull-right">
                  <a href="../ajax/usuario.php?op=salir" class="btn btn-default btn-flat">Salir</a>
                </div>
              </li>
            </ul>
          </li>
          <!-- Control Sidebar Toggle Button -->

        </ul>
      </div>
    </nav>
  </header>
  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->

      <!-- /.search form -->
      <!-- sidebar menu: : style can be found in sidebar.less -->
      <ul class="sidebar-menu" data-widget="tree">

<br>
       <?php
if ($_SESSION['escritorio']==1) {
  echo ' <li><a href="escritorio.php"><i class="fa fa-home (alias)"></i> <span>INICIO</span></a>
        </li>';
}
        ?>

        <?php
if ($_SESSION['almacen']==1) {
  echo ' <li class="treeview">
          <a href="#">
            <i class="fa fa-users"></i> <span>CLIENTES</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="cliente.php"><i class="fa fa-hand-o-right"></i>REGISTRAR</a></li>

			<li><a href="planes.php"><i class="fa fa-hand-o-right"></i>PLANES</a></li>
            <li><a href="contrato.php"><i class="fa fa-hand-o-right"></i>CONTRATOS</a></li>
			<li><a href="pago.php"><i class="fa fa-hand-o-right"></i>PAGOS</a></li>
			<li><a href="pago.php"><i class="fa fa-hand-o-right"></i>DEUDA MIGUEL</a></li>

			<li><a href="exportar.php"><i class="fa fa-hand-o-right"></i>REPORTES</a></li>
          </ul>
        </li>';
}
        ?>
        <?php

if ($_SESSION['almacen']==1) {
  echo ' <li class="treeview">
          <a href="#">
            <i class="fa fa-building-o"></i><span>INSTALACION</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="reginst.php"><i class="fa fa-hand-o-right"></i>REGISTRAR</a></li>
			<li><a href="fact.php"><i class="fa fa-hand-o-right"></i>FACTIBILIDAD</a></li>

          </ul>
        </li>';
}
        ?>
        <?php
if ($_SESSION['almacen']==1) {
  echo ' <li class="treeview">
          <a href="#">
            <i class="fa fa-life-ring"></i> <span>SOPORTE</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="articulo.php"><i class="fa fa-circle-o"></i> ORDENES DE TRABAJO</a></li>
            <li><a href="categoria.php"><i class="fa fa-circle-o"></i> FACTIBILIDAD</a></li>
			<li><a href="categoria.php"><i class="fa fa-circle-o"></i> REGISTRO INSTALACION</a></li>
			<li><a href="categoria.php"><i class="fa fa-circle-o"></i> REPORTES</a></li>
          </ul>
        </li>';
}
        ?>

               <?php
if ($_SESSION['almacen']==1) {
  echo ' <li class="treeview">
          <a href="#">
            <i class="fa fa-cubes"></i> <span>ALMACEN</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="articulo.php"><i class="fa fa-circle-o"></i> EQUIPOS</a></li>
            <li><a href="categoria.php"><i class="fa fa-circle-o"></i> CATEGORIA</a></li>
          </ul>
        </li>';
}
        ?>
               <?php
if ($_SESSION['compras']==1) {
  echo ' <li class="treeview">
          <a href="#">
            <i class="fa fa-th"></i> <span>COMPRAS</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="ingreso.php"><i class="fa fa-circle-o"></i> REGISTRAR COMPRA</a></li>
            <li><a href="proveedor.php"><i class="fa fa-circle-o"></i> PROVEEDORES</a></li>
          </ul>
        </li>';
}
        ?>
        <?php
if ($_SESSION['almacen']==1) {
  echo ' <li class="treeview">
          <a href="#">
            <i class="fa fa-life-ring"></i> <span>EGRESO</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="egreso.php"><i class="fa fa-circle-o"></i> REGISTRAR EGRESO</a></li>

          </ul>
        </li>';
}
        ?>

               <?php
/*if ($_SESSION['ventas']==1) {
  echo '<li class="treeview">
          <a href="#">
            <i class="fa fa-shopping-cart"></i> <span>Ventas</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="venta.php"><i class="fa fa-circle-o"></i> ventas</a></li>
            <li><a href="cliente.php"><i class="fa fa-circle-o"></i> clientes</a></li>
          </ul>
        </li>';
}*/
        ?>

                <?php
if ($_SESSION['almacen']==1) {
  echo ' <li class="treeview">
          <a href="#">
            <i class="fa fa-users"></i> <span>Fibra</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="master.php"><i class="fa fa-hand-o-right"></i>MASTER</a></li>
            <li><a href="cajasdis.php"><i class="fa fa-hand-o-right"></i>CAJA DE DISTRIBUCION </a></li>
           </ul>
        </li>';
}
        ?>


                             <?php
if ($_SESSION['acceso']==1) {
  echo '  <li class="treeview">
          <a href="#">
            <i class="fa fa-cogs"></i> <span>AJUSTES</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="usuario.php"><i class="fa fa-circle-o"></i>REGISTRAR USUARIO</a></li>
            <li><a href="permiso.php"><i class="fa fa-circle-o"></i>PERMISO</a></li>
			 <li><a href="tasa.php"><i class="fa fa-circle-o"></i>Tasa de Cambio</a></li>
          </ul>
        </li>';
}
        ?>
                                     <?php
if ($_SESSION['consultac']==1) {
  echo '     <li class="treeview">
          <a href="#">
            <i class="fa fa-address-book"></i> <span>ADMINISTRACION</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="cierred.php"><i class="fa fa-circle-o"></i>CIERRE DIARIO</a></li>
            <li><a href="cierrem.php"><i class="fa fa-circle-o"></i>CIERRE MENSUAL</a></li>
			<li><a href="cierrea.php"><i class="fa fa-circle-o"></i>CIERRE ANUAL</a></li>
			<li><a href="comprasfecha.php"><i class="fa fa-circle-o"></i>COMPRAS POR FECHAS</a></li>
          </ul>
        </li>';
}
        ?>

                                                <?php /*
if ($_SESSION['consultav']==1) {
  echo '<li class="treeview">
          <a href="#">
            <i class="fa fa-bar-chart"></i> <span>Consulta Ventas</span>
            <span class="pull-right-container">
              <i class="fa fa-angle-left pull-right"></i>
            </span>
          </a>
          <ul class="treeview-menu">
            <li><a href="ventasfechacliente.php"><i class="fa fa-circle-o"></i> Consulta Ventas</a></li>

          </ul>
        </li>';
}*/
        ?>


    <!--     <li><a href="#"><i class="fa fa-question-circle"></i> <span>Ayuda</span><small class="label pull-right bg-yellow">PDF</small></a></li>
        <li><a href="#"><i class="fa  fa-exclamation-circle"></i> <span>Ayuda</span><small class="label pull-right bg-yellow">IT</small></a></li>
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>