<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Registro de Avance Bitacora Mantención </h3>
            </div>
            <?php echo form_open('bitacora_mantencion/registro/'.$id_folio); ?>
          	<div class="box-body">
          		<div class="row clearfix">
					<!-- <div class="col-md-6">
						<label for="id_configequipo_mantencion" class="control-label">Config Equipo Mantencion</label>
						<div class="form-group">
							<select name="id_configequipo_mantencion" class="form-control">
								<option value="">select config_equipo_mantencion</option>
								<?php 
								/*foreach($all_config_equipo_mantencion as $config_equipo_mantencion)
								{
									$selected = ($config_equipo_mantencion['Id_configequipo_mantencion'] == $this->input->post('id_configequipo_mantencion')) ? ' selected="selected"' : "";

									echo '<option value="'.$config_equipo_mantencion['Id_configequipo_mantencion'].'" '.$selected.'>'.$config_equipo_mantencion['nombre_pieza_fictisia'].'</option>';
								} */
								?>
							</select>
						</div>
					</div> --> 
					
					<div class="col-md-6">
						<label for="idconfig_turno_mantencion" class="control-label">Configuración Turno Mantención</label>
						<div class="form-group">
							<select name="idconfig_turno_mantencion" class="form-control">
								<option value="">select config_turno_mantencion</option>
								<?php 
								foreach($all_config_turno_mantencion as $config_turno_mantencion)
								{
									$selected = ($config_turno_mantencion['idconfig_turno_mantencion'] == $this->input->post('idconfig_turno_mantencion')) ? ' selected="selected"' : "";

									echo '<option value="'.$config_turno_mantencion['idconfig_turno_mantencion'].'" '.$selected.'>'.$config_turno_mantencion['turno'].'</option>';
								} 
								?>
							</select>
						</div>
					</div> 
					<div class="col-md-6">
						<label for="id_responsable" class="control-label">Responsable</label>
						<div class="form-group">
							<select name="id_responsable" class="form-control">
								<option value="">select responsable</option>
								<?php 
								foreach($all_responsable as $responsable)
								{
									$selected = ($responsable['id_responsable'] == $this->input->post('id_responsable')) ? ' selected="selected"' : "";

									echo '<option value="'.$responsable['id_responsable'].'" '.$selected.'>'.$responsable['nombre_responsable'].'</option>';
								} 
								?>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<label for="id_actividad" class="control-label">Actividad</label>
						<div class="form-group">
							<select id="id_actividad" name="id_actividad" class="form-control">
								<option value="">select actividad</option>
								<?php 
								foreach($all_actividad as $actividad)
								{
									$selected = ($actividad['id_actividad'] == $this->input->post('id_actividad')) ? ' selected="selected"' : "";

									echo '<option value="'.$actividad['id_actividad'].'" '.$selected.'>'.$actividad['nombre_actividad'].'</option>';
								}
								?>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<label for="id_categoria" class="control-label">Categoria</label>
						<div class="form-group">
							<select name="id_categoria" class="form-control">
								<option value="">select categoria</option>
								<?php 
								foreach($all_categoria as $categoria)
								{
									$selected = ($categoria['id_categoria'] == $this->input->post('id_categoria')) ? ' selected="selected"' : "";

									echo '<option value="'.$categoria['id_categoria'].'" '.$selected.'>'.$categoria['nombre_categoria'].'</option>';
								}
								?>
							</select>
						</div>
					</div>
					<!-- <div class="col-md-6">
						<label for="id_actividad" class="control-label">Herramienta</label>
						<div class="form-group">
							<select name="id_actividad" class="form-control">
								<option value="">select actividad</option>
								<?php 
								/*foreach($all_actividad as $actividad)
								{
									$selected = ($actividad['id_actividad'] == $this->input->post('id_actividad')) ? ' selected="selected"' : "";

									echo '<option value="'.$actividad['id_actividad'].'" '.$selected.'>'.$actividad['nombre_actividad'].'</option>';
								} */
								?>
							</select>
						</div>
					</div> -->
					
					


					<div class="col-md-6">
						<label for="hora_trabajo" class="control-label"><span class="text-danger">*</span>Hora Inicio</label>
						<div class="form-group"> 
							<input type='text' class="form-control" id='hora_trabajo' name="hora_trabajo"  
							value="<?php echo ($this->input->post('hora_trabajo') ? $this->input->post('hora_trabajo') : $bitacora_hora_fin); ?>" />
							<span class="text-danger"><?php echo form_error('hora_trabajo');?></span> 
						</div>
					</div> 

					<div class="col-md-6">
						<label for="hora_fin" class="control-label"><span class="text-danger">*</span>Hora Fin</label>
						<div class="form-group"> 
							<input type='text' class="form-control" id='hora_fin' name="hora_fin"  
							value="<?php echo ($this->input->post('hora_fin') ? $this->input->post('hora_fin') : $bitacora_hora_fin); ?>" />
							<span class="text-danger"><?php echo form_error('hora_fin');?></span> 
				 
						</div>
					</div> 


					<!-- <div class="col-md-6">
						<label for="cantidad_piezas_desmontar_real" class="control-label">Cantidad Piezas Desmontar Real</label>
						<div class="form-group">
							<input type="text" name="cantidad_piezas_desmontar_real" value="<?php //echo $this->input->post('cantidad_piezas_desmontar_real'); ?>" class="form-control" id="cantidad_piezas_desmontar_real" />
							<span class="text-danger"><?php //echo form_error('cantidad_piezas_desmontar_real');?></span>
						</div>
					</div> -->
					<!-- <div class="col-md-6">
						<label for="cantidad_piezas_montar_real" class="control-label">Cantidad Piezas Montar Real</label>
						<div class="form-group">
							<input type="text" name="cantidad_piezas_montar_real" value="<?php //echo $this->input->post('cantidad_piezas_montar_real'); ?>" class="form-control" id="cantidad_piezas_montar_real" />
							<span class="text-danger"><?php //echo form_error('cantidad_piezas_montar_real');?></span>
						</div>
					</div> -->
					<div class="col-md-6">
						<label for="comentario_trabajo" class="control-label"><span class="text-danger">*</span>Comentario Trabajo</label>
						<div class="form-group">
							<textarea name="comentario_trabajo" class="form-control" id="comentario_trabajo"><?php echo $this->input->post('comentario_trabajo'); ?></textarea>
							<span class="text-danger"><?php echo form_error('comentario_trabajo');?></span>
						</div>
					</div>
					
					
				
				</div>
			</div>
			<div id="myDIV" style="display:none;">
				<div class="box-header with-border">
	              	<h3 class="box-title">Registro de Equipos</h3>
	            </div>
	            <div class="box-body"> 
	            	<table class="table table-striped">
	            		<tr>
							<th>Pieza</th>
							<th>Botado</th>
							<th>Montaje</th>
						</tr>
	                <?php
	                	foreach ($all_config_equipo_mantencion as $value) { ?> 
					    <tr>  
	                        <td><?php echo $value['nombre_pieza_fictisia']; ?></td> 
	                        <td>
	                        	<input type='text' id="equipob_<?php echo $value['id_configequipo_mantencion']; ?>" name="equipob_<?php echo$value['id_configequipo_mantencion']; ?>" <?php if ($value['cantidad_piezas_desmontar']== "-1"){ ?> disabled <?php }else{ ?> value="0" <?php } ?>/>
	                        	<input type='hidden' id="equipohb_<?php echo $value['id_configequipo_mantencion']; ?>" name="equipohb_<?php echo$value['id_configequipo_mantencion']; ?>" <?php if ($value['cantidad_piezas_desmontar']== "-1"){ ?> value="-1" <?php }else{ ?> value="0" <?php } ?>/>
	                        </td>
	                        <td>
	                        	<input type='text' id="equipo_<?php echo $value['id_configequipo_mantencion']; ?>" name="equipo_<?php echo$value['id_configequipo_mantencion']; ?>" <?php if ($value['cantidad_piezas_montar']== "-1"){ ?> disabled  <?php }else{ ?> value="0" <?php } ?>/>
	                        	<input type='hidden' id="equipoh_<?php echo $value['id_configequipo_mantencion']; ?>" name="equipoh_<?php echo$value['id_configequipo_mantencion']; ?>" <?php if ($value['cantidad_piezas_montar']== "-1"){ ?> value="-1" <?php }else{ ?> value="0" <?php } ?>/>
	                        </td>
	                    </tr> 
	            	<?php } ?>
	                </table> 
	          	</div>
			</div>
			
          	<div class="box-footer">
            	<button type="submit" class="btn btn-success" onclick="myFunction()">
            		<i class="fa fa-check"></i> Guardar
            	</button>
          	</div>
            <?php echo form_close();?>
      	</div>
    </div>
</div>

<script>
function myFunction() {
  alert("Registro Ingresado Correctamente");
}
</script>