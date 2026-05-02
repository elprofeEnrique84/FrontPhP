<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
               <img src="<?php echo site_url('resources/img/molino.jpg');?>" width="30" height="30" alt="Equipo"> <h3 class="box-title">Listado de Equipo </h3> 
            </div>
            <?php echo form_open('mantencion_faena/equipoproyecto'); ?>
            <div class="box-body">  

            	<?php  
            	$comparador = ""; 

            	foreach($all_equipo as $key=>$value) {
            	   if($key == 0 ) {  ?>  <h3 class="box-title"><?php echo $value['nombre_equipo']; ?> </h3> 

                   </br> <?php } ?> 

				   <?php if($key != 0 && $comparador != $value['ubicacion_equipo'] ) {  ?> </table>  <?php } ?> 

            	   <?php if($comparador != $value['ubicacion_equipo'] ) { ?> 
            
            		<h4 class="box-title"><?php echo $value['ubicacion_equipo']; $comparador = $value['ubicacion_equipo']; ?> </h4> 

            		<table class="table table-striped">
                    <tr>  
						<th>Seleccionar</th>
                        <th>Componente</th>
						<th>Desmontar</th>
						<th>Seleccionar</th>
						<th>Componente</th>
						<th>Montaje</th>
                    </tr> 
                    <tr>  
                        <td><input type='checkbox' id="checkd_<?php echo $value['id_componente_pieza_equipo']; ?>" name="checkd_<?php echo $value['id_componente_pieza_equipo']; ?>" /></td> 
						<td><input type='text' class="form-control" id="componented_<?php echo $value['id_componente_pieza_equipo']; ?>" name="componented_<?php echo $value['id_componente_pieza_equipo']; ?>" value="<?php echo $value['nombre_componente']; ?>" /></td>
						<td><input type='text' class="form-control" id="cantidadd_<?php echo $value['id_componente_pieza_equipo']; ?>" name="cantidadd_<?php echo $value['id_componente_pieza_equipo']; ?>" value="0" /></td>
						
                        <td><input type='checkbox' id="checkm_<?php echo $value['id_componente_pieza_equipo']; ?>" name="checkm_<?php echo $value['id_componente_pieza_equipo']; ?>" /></td> 
						<td><input type='text' class="form-control" id="componentem<?php echo $value['id_componente_pieza_equipo']; ?>" name="componentem_<?php echo $value['id_componente_pieza_equipo']; ?>" value="<?php echo $value['nombre_componente']; ?>" /></td>

						<td><input type='text' class="form-control" id="cantidadm_<?php echo $value['id_componente_pieza_equipo']; ?>" name="cantidadm_<?php echo $value['id_componente_pieza_equipo']; ?>" value="0" /></td> 
                    </tr>

    		 	<?php } else { ?> 
                     <tr>  
                        <td><input type='checkbox' id="checkd_<?php echo $value['id_componente_pieza_equipo']; ?>" name="checkd_<?php echo $value['id_componente_pieza_equipo']; ?>" /></td> 
                        <td><input type='text' class="form-control" id="componented_<?php echo $value['id_componente_pieza_equipo']; ?>" name="componented_<?php echo $value['id_componente_pieza_equipo']; ?>" value="<?php echo $value['nombre_componente']; ?>" /></td>
                        <td><input type='text' class="form-control" id="cantidadd_<?php echo $value['id_componente_pieza_equipo']; ?>" name="cantidadd_<?php echo $value['id_componente_pieza_equipo']; ?>" value="0" /></td>
                        
                        <td><input type='checkbox' id="checkm_<?php echo $value['id_componente_pieza_equipo']; ?>" name="checkm_<?php echo $value['id_componente_pieza_equipo']; ?>" /></td> 
                        <td><input type='text' class="form-control" id="componentem<?php echo $value['id_componente_pieza_equipo']; ?>" name="componentem_<?php echo $value['id_componente_pieza_equipo']; ?>" value="<?php echo $value['nombre_componente']; ?>" /></td>

                        <td><input type='text' class="form-control" id="cantidadm_<?php echo $value['id_componente_pieza_equipo']; ?>" name="cantidadm_<?php echo $value['id_componente_pieza_equipo']; ?>" value="0" /></td> 
                    </tr>

    		 	<?php } } ?>

    		 	</table> 
            </div>
            <div class="box-footer">
                <input type='hidden' id="id_equipo" name="id_equipo" value="<?php echo $paramsAddProyecto['id_equipo']; ?>" /> 
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-arrow-right"></i> Siguente
                </button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
