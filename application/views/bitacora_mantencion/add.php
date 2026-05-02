<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Agregar Bitacora Mantencion </h3>
            </div>
            <?php echo form_open('bitacora_mantencion/add'); ?>
          	<div class="box-body">
          		<div class="row clearfix">
					<div class="col-md-6">
						<label for="id_configequipo_mantencion" class="control-label">Config Equipo Mantencion</label>
						<div class="form-group">
							<select name="id_configequipo_mantencion" class="form-control">
								<option value="">select config_equipo_mantencion</option>
								<?php 
								foreach($all_config_equipo_mantencion as $config_equipo_mantencion)
								{
									$selected = ($config_equipo_mantencion['Id_configequipo_mantencion'] == $this->input->post('id_configequipo_mantencion')) ? ' selected="selected"' : "";

									echo '<option value="'.$config_equipo_mantencion['Id_configequipo_mantencion'].'" '.$selected.'>'.$config_equipo_mantencion['nombre_pieza_fictisia'].'</option>';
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
							<select name="id_actividad" class="form-control">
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
						<label for="idconfig_turno_mantencion" class="control-label">Config Turno Mantencion</label>
						<div class="form-group">
							<select name="idconfig_turno_mantencion" class="form-control">
								<option value="">select config_turno_mantencion</option>
								<?php 
								foreach($all_config_turno_mantencion as $config_turno_mantencion)
								{
									$selected = ($config_turno_mantencion['idConfig_turno_Mantencion'] == $this->input->post('idconfig_turno_mantencion')) ? ' selected="selected"' : "";

									echo '<option value="'.$config_turno_mantencion['idConfig_turno_Mantencion'].'" '.$selected.'>'.$config_turno_mantencion['cantidad_movimientos_porturno'].'</option>';
								} 
								?>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<label for="fecha_proceso" class="control-label"><span class="text-danger">*</span>Fecha Proceso</label>
						<div class="form-group">
							<input type="text" name="fecha_proceso" value="<?php echo $this->input->post('fecha_proceso'); ?>" class="has-datetimepicker form-control" id="fecha_proceso" />
							<span class="text-danger"><?php echo form_error('fecha_proceso');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="fecha_trabajo" class="control-label"><span class="text-danger">*</span>Fecha Trabajo</label>
						<div class="form-group">
							<input type="text" name="fecha_trabajo" value="<?php echo $this->input->post('fecha_trabajo'); ?>" class="has-datepicker form-control" id="fecha_trabajo" />
							<span class="text-danger"><?php echo form_error('fecha_trabajo');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="hora_trabajo" class="control-label"><span class="text-danger">*</span>Hora Trabajo</label>
						<div class="form-group">
							<input type="text" name="hora_trabajo" value="<?php echo $this->input->post('hora_trabajo'); ?>" class="form-control" id="hora_trabajo" />
							<span class="text-danger"><?php echo form_error('hora_trabajo');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cantidad_piezas_desmontar_real" class="control-label">Cantidad Piezas Desmontar Real</label>
						<div class="form-group">
							<input type="text" name="cantidad_piezas_desmontar_real" value="<?php echo $this->input->post('cantidad_piezas_desmontar_real'); ?>" class="form-control" id="cantidad_piezas_desmontar_real" />
							<span class="text-danger"><?php echo form_error('cantidad_piezas_desmontar_real');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cantidad_piezas_montar_real" class="control-label">Cantidad Piezas Montar Real</label>
						<div class="form-group">
							<input type="text" name="cantidad_piezas_montar_real" value="<?php echo $this->input->post('cantidad_piezas_montar_real'); ?>" class="form-control" id="cantidad_piezas_montar_real" />
							<span class="text-danger"><?php echo form_error('cantidad_piezas_montar_real');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="comentario_trabajo" class="control-label"><span class="text-danger">*</span>Comentario Trabajo</label>
						<div class="form-group">
							<textarea name="comentario_trabajo" class="form-control" id="comentario_trabajo"><?php echo $this->input->post('comentario_trabajo'); ?></textarea>
							<span class="text-danger"><?php echo form_error('comentario_trabajo');?></span>
						</div>
					</div>
				</div>
			</div>
          	<div class="box-footer">
            	<button type="submit" class="btn btn-success">
            		<i class="fa fa-check"></i> Guardar
            	</button>
          	</div>
            <?php echo form_close(); ?>
      	</div>
    </div>
</div>