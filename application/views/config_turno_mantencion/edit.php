<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Config Turno Mantención  </h3>
            </div>
			<?php echo form_open('config_turno_mantencion/edit/'.$config_turno_mantencion['idconfig_turno_Mantencion']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="id_mantencion" class="control-label">Mantencion Faena</label>
						<div class="form-group">
							<select name="id_mantencion" class="form-control">
								<option value="">select mantencion_faena</option>
								<?php 
								foreach($all_mantencion_faena as $mantencion_faena)
								{
									$selected = ($mantencion_faena['id_mantencion'] == $config_turno_mantencion['id_mantencion']) ? ' selected="selected"' : "";

									echo '<option value="'.$mantencion_faena['id_mantencion'].'" '.$selected.'>'.$mantencion_faena['nombre_mantencion'].'</option>';
								} 
								?>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<label for="Id_turno" class="control-label">Turno</label>
						<div class="form-group">
							<select name="Id_turno" class="form-control">
								<option value="">select turno</option>
								<?php 
								foreach($all_turno as $turno)
								{
									$selected = ($turno['id_turno'] == $config_turno_mantencion['Id_turno']) ? ' selected="selected"' : "";

									echo '<option value="'.$turno['id_turno'].'" '.$selected.'>'.$turno['nombre_turno'].'</option>';
								} 
								?>
							</select>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cantidad_movimientos_porturno" class="control-label"><span class="text-danger">*</span>Cantidad Movimientos Por turno</label>
						<div class="form-group">
							<input type="text" name="cantidad_movimientos_porturno" value="<?php echo ($this->input->post('cantidad_movimientos_porturno') ? $this->input->post('cantidad_movimientos_porturno') : $config_turno_mantencion['cantidad_movimientos_porturno']); ?>" class="form-control" id="cantidad_movimientos_porturno" />
							<span class="text-danger"><?php echo form_error('cantidad_movimientos_porturno');?></span>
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