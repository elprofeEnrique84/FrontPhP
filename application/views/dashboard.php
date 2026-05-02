<div class="container-fluid">
	<div class="row">
		<div class="col-md-4"> 
			<div class="box">
            <div class="box-header">
               <img src="<?php echo site_url('resources/img/Imagen 1.png');?>" width="15" height="15" alt="Excel"> <h3 class="box-title">Proyectos Atrasados</h3> 
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr style="background-color:#85a4ca">
						<th style="color:white">Id Mantención</th>
						<th style="color:white">Cliente</th>
						<th style="color:white">Faena</th>
						<th style="color:white">Nombre Mantención</th> 
                    </tr>
                    <?php foreach($mantencion_faena_atrasados as $m){ ?>
                    <tr>
						<td><?php echo $m['id_mantencion']; ?></td>
					    <td><?php echo $m['id_usuario']; ?></td>
						<td><?php echo $m['id_faena']; ?></td>
						<td><?php echo $m['nombre_mantencion']; ?></td>
				
                    </tr>
                    <?php } ?>
                </table> 
            </div>
        </div>
		</div>
		<div class="col-md-4">
			
			<div class="box">
            <div class="box-header">
                  <img src="<?php echo site_url('resources/img/Imagen 1.png');?>" class="img-circle" width="17" height="17" alt="Excel"> <h3 class="box-title">Proyectos con Desviación</h3> 
            	
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr style="background-color:#85a4ca">
						<th style="color:white">Id Mantención</th>
						<th style="color:white">Cliente</th>
						<th style="color:white">Faena</th>
						<th style="color:white">Nombre Mantención</th> 
                    </tr>
                    <?php foreach($mantencion_faena_desviados as $m){ ?>
                    <tr>
						<td><?php echo $m['id_mantencion']; ?></td>
					    <td><?php echo $m['id_usuario']; ?></td>
						<td><?php echo $m['id_faena']; ?></td>
						<td><?php echo $m['nombre_mantencion']; ?></td> 
                    </tr>
                    <?php } ?>
                </table>
                 
            </div>
        </div>
		</div>
		<div class="col-md-4">
			<div class="box">
            <div class="box-header">
                			<img src="<?php echo site_url('resources/img/Imagen 1.png');?>" class="img-circle" width="17" height="17" alt="Excel"> <h3 class="box-title">Proyectos en Planificación</h3> 
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr style="background-color:#85a4ca">
						<th style="color:white">Id Mantención</th>
						<th style="color:white">Cliente</th>
						<th style="color:white">Faena</th>
						<th style="color:white">Nombre Mantención</th>
					
                    </tr>
                    <?php foreach($mantencion_faena_planificados as $m){ ?>
                    <tr>
						<td><?php echo $m['id_mantencion']; ?></td>
					    <td><?php echo $m['id_usuario']; ?></td>
						<td><?php echo $m['id_faena']; ?></td>
						<td><?php echo $m['nombre_mantencion']; ?></td> 
                    </tr>
                    <?php } ?>
                </table>
               
            </div>
        </div>
		</div>
		<div class="col-md-12">
			<div class="box">
            <div class="box-header">
            	<img src="<?php echo site_url('resources/img/Imagen 1.png');?>" class="img-circle" width="17" height="17" alt="Excel"> <h3 class="box-title">Proyectos en Ejecución</h3>
            </div>
            <div class="box-body">
                <table class="table table-striped">
                    <tr style="background-color:#85a4ca">
						<th style="color:white">Id Mantención</th>
						<th style="color:white">Cliente</th>
						<th style="color:white">Faena</th>
						<th style="color:white">Nombre Mantención</th> 
						<th> </th>
                    </tr>
                    <?php foreach($mantencion_faena as $m){ ?>
                    <tr>
						<td><?php echo $m['id_mantencion']; ?></td>
					    <td><?php echo $m['id_usuario']; ?></td>
						<td><?php echo $m['id_faena']; ?></td>
						<td><?php echo $m['nombre_mantencion']; ?></td>
					<td>
					    
					      <a href="<?php echo site_url('resumen_mantencion/view/'.$m['id_mantencion']); ?>"> MIRAR AVANCE <img src="<?php echo site_url('resources/img/analytics-icon.png');?>" class="img-circle" width="30" height="30" alt="Excel"></a> </a>

					    
                            <!--<a href="<?php //echo site_url('resumen_mantencion/view/'.$m['id_mantencion']); ?>" class="btn btn-info btn-xs"><span class="fa fa-eye"></span> Visualizar Avance</a> -->

                                  <!--Se agrega condicionante para controlar los registros de avances (Solo perfil Admin y Operador pueden ingresar registrps) -->
                                  
                                  <?php if ($this->session->userdata('id_perfil')==1 || $this->session->userdata('id_perfil')==2) { ?> 
                       
                                    <!--<a href="<?php //echo site_url('bitacora_mantencion/registro/'.$m['id_mantencion']); ?>" class="btn btn-info btn-xs"><span class="fa fa-edit"></span> Registrar Avance</a> -->

					                <a href="<?php echo site_url('bitacora_mantencion/registro/'.$m['id_mantencion']); ?>"> REGISTRO AVANCE <img src="<?php echo site_url('resources/img/process-add-icon.png');?>" class="img-circle" width="30" height="30" alt="Excel"></a> </a>


                        
                                 <?php } else { ?>  
                    
                     
                    <?php } ?>  
                             
                             
                            <a href="<?php echo site_url('resumen_mantencion/extract_files_mantenciones/'.$m['id_mantencion']); ?>"> DESCARGA DETALLE <img src="<?php echo site_url('resources/img/Excel-icon.png');?>" class="img-circle" width="30" height="30" alt="Excel"></a> </a>
                            
                            <!--<a href="<?php //echo site_url('resumen_mantencion/extract_files_mantenciones/'.$m['id_mantencion']); ?>" class="btn btn-info btn-xs"><span class="fa fa-download"></span> Descargar Excel</a>--> 

                        </td>
                    </tr>
                    <?php } ?>
                </table>
               <div class="pull-right"> 
                    <?php echo $this->pagination->create_links(); ?>                    
                </div>    
            </div>
        </div>
		</div>
	</div> 
</div>


 

