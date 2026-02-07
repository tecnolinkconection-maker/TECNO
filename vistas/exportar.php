<?php
set_time_limit(300);
require_once('../public/plugins/xsl/php-excel-reader/excel_reader.php');
require_once('../public/plugins/xsl/SpreadsheetReader.php');

$fechaIMP="";
$reg=0;
$se="";
$actualSemana = round(date("W"));
//echo $actualSemana;
$se=$actualSemana-1;
//echo $se;
if (isset($_POST["import"]))
{
//$allowedFileType=['application/vnd.ms-excel','text/xls','text/xlsx','application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'];
$allowedFileType = array("application/vnd.ms-excel", "text/xls", "text/xlsx", "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");

  if(in_array($_FILES["file"]["type"],$allowedFileType)){

        $targetPath = 'storage/biometrico/'.$_FILES['file']['name'];
        move_uploaded_file($_FILES['file']['tmp_name'], $targetPath);

        $Reader = new SpreadsheetReader($targetPath);

        $sheetCount = count($Reader->sheets());
        for($i=0;$i<$sheetCount;$i++)
        {

            $Reader->ChangeSheet($i);
            foreach ($Reader as $Row)
            {
			 if ($Row[1]!="Nº de Usuario"){
                 $reg2=$emp->adddatoBio($Row[1],$Row[3],$Row[4]);
				 $fechaIMP=$Row[3];
				 $se=round(date('W',strtotime($fechaIMP)));
				 /*if ($Row[1]=="9"){
				    echo $fechaIMP."//";
				 }*/
				  if ($reg2==1){
				  $reg=$reg + 1;
				  }
				 }
			 }

         }
  }
  else
  {
        $type = "error";
        $message = "El archivo enviado es invalido. Por favor vuelva a intentarlo";
  }
}
?>

<div id="ficha_Asis" title=""> </div>

<div class="row">
	<div class="col-md-12">

     <table align="center" cellpadding="0" cellspacing="0" border="0" class="fondo_formulario" id="formulario_ventana">
      <tbody>
	    <tr>
	      <td width="793" class="titulo_formulario">Registrar asistencia</td>
	      </tr>
	    <tr>
	      <td>
          <div class="outer-container">
          <form action="exportar.php" method="post"
            name="frmExcelImport" id="frmExcelImport" enctype="multipart/form-data">
            <div>
                <label>Elija Archivo Excel</label> <input type="file" name="file"
                    id="file" accept=".xls,.xlsx">
                <button type="submit" id="submit" name="import"
                    class="btn-submit">Importar Registros</button>



        </form>
         </div>
     <div id="response" class="<?php if(!empty($type)) { echo $type . " display-block"; } ?>"><?php if(!empty($message)) { echo $message; } ?></div></td>
       </tr>
	    <tr>
	      <td align="center" id="div_registros"><table width="95%" cellpadding="0" cellspacing="0" border="0" id="gridOEN" align="center">
	        <tbody><tr>
	          <td >
	            <table width="100%" height="54" border="0" align="left">
	              <tbody>
	                <tr>
	                  <th colspan="9" > <label for="inputEmail1">Campos de Bùsqueda:</label> </th>
	                  </tr>
	                <tr>
	                  <th width="15%" align="center" ><label for="inputEmail1">Fecha</label></th>
	                  <th width="15%" align="center" ><label for="inputEmail1">Semana</label></th>
	                  <th width="15%" align="center" ><label for="inputEmail1">Ficha</label></th>
                    <th width="17%" align="center"><label for="inputEmail1">Cedula</label></th>
	                <th width="24%" align="center"><label for="inputEmail1">Nombre </label></th>
	                <th width="19%" align="center"><label for="inputEmail1">Departamento </label></th>
	                <th width="20%" align="center"><label for="inputEmail1">Cargo</label></th>
	                <th width="5%" align="center"><label for="inputEmail1">Todos</label></th>
	                </tr>
	                <tr class="busqueda">
	                  <td width="15%" align="center"><input type="date" name="fechabus" id="fechabus" size="20" maxlength="100" /></td>
	                  <td width="15%" align="center"><input type="text" name="semanab" id="semanab" size="20" maxlength="100" onkeypress="return AceptarNro(event);" /></td>
	                  <td width="15%" align="center"><input type="text" name="fichabus" id="fichabus" size="20" maxlength="100" onkeypress="return AceptarNro(event);" /></td>
	                  <td width="17%"align="center"><input type="text" name="cedulabus" id="cedulabus" size="20" maxlength="100" onkeypress="return AceptarNro(event);" /></td>
                      <td width="24%"align="center"><input type="text" name="nombrebus" id="nombrebus" size="20" maxlength="100" > </td>
	                  <td width="19%" align="center"><select name="departamento2" id="departamento2"  style="width:150px;" >
	                    <option value="" >..::Seleccione::..</option>
	                    <option value="Administracion">Administracion</option>
	                    <option value="Confeccion">Confeccion</option>
	                    <option value="Control de Calidad">Control de Calidad</option>
	                    <option value="Corte">Corte</option>
	                    <option value="Diseno Grafico">Diseno Grafico</option>
                        <option value="Empaque">Empaque</option>
                        <option value="Estampado">Estampado</option>
	                    <option value="Mantenimento">Mantenimento</option>
	                    <option value="Seguridad">Seguridad</option>
                        <option value="Sistema">Sistema</option>
	                    </select></td>
	                  <td width="20%" align="center"><select name="cargo2" id="cargo2"  style="width:150px;" >
	                    <option value="">..::Seleccione::..</option>
                        <option value="Gerente">Gerente</option>
	                    <option value="Sub Gerente">Sub Gerente</option>
	                    <option value="Analista">Analista</option>
                        <option value="Asistente">Asistente</option>
                        <option value="Contador(a)">Contador(a)</option>
	                    <option value="Supervisor(a)">Supervisor(a)</option>
	                    <option value="Operador">Operador(a)</option>
	                    <option value="Cortador">Cortador(a)</option>
	                    <option value="Estampado">Costurero(a)</option>
	                    <option value="Ayudante General">Ayudante General</option>
	                    </select></td>
	                  <td align="center"><img src="imagenes/lupa.jpg" width="20" height="19" title="Buscar" onclick="buscar_dato(1,'Asistencia')">
	                    </td>
	                  </tr>
	                </tbody></table>
	            </td>
	          </tr>
	          <tr>
	            <td id="registrosOEN">
	              <table width="100%" cellpadding="0" cellspacing="0" border="0" align="center">
	                <tbody>
                       <?php
		        //$prodConf2 = ConfData::getAllP2();
		        //foreach($prodConf2 as $prodC2){
				//echo $prodC2->nro_orden;
				//}
				$op="";
				$fic="";
				$ci="";
				$nom="";
				$dep="";
				$car="";
				$fec="";
                $sem="";
				if ($reg > 0){
				 $emp->registrarAsis($fechaIMP,$se);
				 //$empleados = EmpData::getAllasiste($fechaIMP);
				}
				if(isset($_GET['op'])){
				$op=$_GET['op'];
		        $fic=$_GET['fic'];
				$ci=$_GET['ci'];
				$dep=$_GET['dep'];
				$car=$_GET['car'];
				$nom=$_GET['nom'];
				$fec=$_GET['fec'];
                $sem=$_GET['sem'];
				if($op==1){
				$empleados = EmpData::getAllasisteBUS($op,$fec,$sem,$fic,$ci,$nom,$dep,$car);
				}
				if($op==2){
				$pr = EmpData::deleteDato($op,$fec,$sem,$fic,$ci,$nom,$dep,$car);
				$empleados = EmpData::getasisteT(2,$se,"","","");
			    }
				}else{
				$empleados = EmpData::getasisteT(2,$se,"","","");
			    }
				if (! empty($pr)) {
                        $type2 = "error";
                        $message2 = "Registro Eliminado correctamente. Ficha :".$fic."->     Cedula:".$ci."->  Nombre:".$nom."->  Cargo:".$car;
                    }else{
				if(count($empleados)<=0){
				 $type2 = "error";
                    $message2 = "Sin Registros";
				}else{
					$type2 = "success";
                    $message2 = "Resultado Busqueda";
					}
					}
				?>
				 <tr>
				   <td colspan="9" >
                   <div id="response" class="<?php if(!empty($type2)) { echo $type2 . " display-block"; } ?> display-block" align="center" onclick="buscar_dato(1,'Asistencia')"><?php if(!empty($message2)) { echo $message2; } ?></div>
                   </td>
				   </tr>
                       <tr>
                         <th ><label for="inputEmail2">Fecha</label></th>
                         <th ><label for="inputEmail2">Semana</label></th>
                         <th ><label for="inputEmail2">Ficha</label></th>
                         <th ><label for="inputEmail2">Cedula</label></th>
                         <th ><label for="inputEmail2">Nombre</label></th>
                         <th ><label for="inputEmail2">Departamento</label></th>
                         <th ><label for="inputEmail2">Asistencia</label></th>
                         <th >&nbsp;</th>
                       </tr>
		<?php
	if(count($empleados)>0){
	foreach($empleados as $empc){
	//$empl=EmpData::getAllasisteBn($empc->semana,$empc->ficha,$empc->cedula,$empc->departamento);
 //$empc->asi=count($empl);
 //echo count($empl);
			?>

                       <tr>
                         <td width="16%" onClick="ficha_Asis('<?php echo $empc->ficha; ?>','<?php echo $empc->ano;?>','<?php echo $empc->semana;?>');" ><?php echo $empc->ano;?></td>
                         <td width="8%" onClick="ficha_Asis('<?php echo $empc->ficha; ?>','<?php echo $empc->ano;?>','<?php echo $empc->semana;?>');"><?php echo $empc->semana;?></td>
                         <td width="9%" onClick="ficha_Asis('<?php echo $empc->ficha; ?>','<?php echo $empc->ano;?>','<?php echo $empc->semana;?>');"><?php echo $empc->ficha;?></td>
	                  <td width="8%" onClick="ficha_Asis('<?php echo $empc->ficha; ?>','<?php echo $empc->ano;?>','<?php echo $empc->semana;?>');"><?php echo $empc->cedula; ?></td>
	                  <td width="25%" onClick="ficha_Asis('<?php echo $empc->ficha; ?>','<?php echo $empc->ano;?>','<?php echo $empc->semana;?>');"><?php echo $empc->name." ".$empc->lastname; ?></td>
                      <td width="13%" onClick="ficha_Asis('<?php echo $empc->ficha; ?>','<?php echo $empc->ano;?>','<?php echo $empc->semana;?>');"><?php echo $empc->departamento; ?></td>
                      <td width="9%" onClick="ficha_Asis('<?php echo $empc->ficha; ?>','<?php echo $empc->ano;?>','<?php echo $empc->semana;?>');"><?php echo $empc->asi;  ?></td>
	                  <td width="4%" align="center">
                      <table cellpadding="0" cellspacing="0" align="center">
	                    <tbody><tr>
	                      <td width="47" align="center" class="opc"><img src="imagenes/borrar.png" onClick="eliminar_dato('Asistencia','<?php echo "".$empc->ficha;?>','<?php echo "".$empc->cedula;?>','<?php echo "".$empc->name;?>','<?php echo "".$empc->departamento;?>','<?php echo "".$empc->cargo;?>');"></td>
	                      </tr>
	                      </tbody></table>

                              <?php } }else{
			// no hay usuarios
		}      ?>
	                    </td>
	                  </tr>

                            </tbody>
                             </table>
                </tbody></table>
	              </td>
	            </tr>
	          <tr>
	            <td>&nbsp;</td>
	            </tr>
	          </tbody></table>
        </form>
  </div>
</div>
