<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Resumen Mantención </h3>
            </div>
			<?php echo form_open('resumen_mantencion/edit/'.$resumen_mantencion['id_mantencion_faena']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="id_mantencion" class="control-label"><span class="text-danger">*</span>Mantencion Faena</label>
						<div class="form-group">
							<select name="id_mantencion" class="form-control">
								<option value="">select mantencion_faena</option>
								<?php 
								foreach($all_mantencion_faena as $mantencion_faena)
								{
									$selected = ($mantencion_faena['id_mantencion'] == $resumen_mantencion['id_mantencion']) ? ' selected="selected"' : "";

									echo '<option value="'.$mantencion_faena['id_mantencion'].'" '.$selected.'>'.$mantencion_faena['nombre_mantencion'].'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('id_mantencion');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="fecha_inicio" class="control-label"><span class="text-danger">*</span>Fecha Inicio</label>
						<div class="form-group">
							<input type="text" name="fecha_inicio" value="<?php echo ($this->input->post('fecha_inicio') ? $this->input->post('fecha_inicio') : $resumen_mantencion['fecha_inicio']); ?>" class="has-datetimepicker form-control" id="fecha_inicio" />
							<span class="text-danger"><?php echo form_error('fecha_inicio');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="fecha_termino" class="control-label"><span class="text-danger">*</span>Fecha Termino</label>
						<div class="form-group">
							<input type="text" name="fecha_termino" value="<?php echo ($this->input->post('fecha_termino') ? $this->input->post('fecha_termino') : $resumen_mantencion['fecha_termino']); ?>" class="has-datetimepicker form-control" id="fecha_termino" />
							<span class="text-danger"><?php echo form_error('fecha_termino');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="horas_proyecto" class="control-label"><span class="text-danger">*</span>Horas Proyecto</label>
						<div class="form-group">
							<input type="text" name="horas_proyecto" value="<?php echo ($this->input->post('horas_proyecto') ? $this->input->post('horas_proyecto') : $resumen_mantencion['horas_proyecto']); ?>" class="form-control" id="horas_proyecto" />
							<span class="text-danger"><?php echo form_error('horas_proyecto');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="horas_muerta" class="control-label"><span class="text-danger">*</span>Horas Muerta</label>
						<div class="form-group">
							<input type="text" name="horas_muerta" value="<?php echo ($this->input->post('horas_muerta') ? $this->input->post('horas_muerta') : $resumen_mantencion['horas_muerta']); ?>" class="form-control" id="horas_muerta" />
							<span class="text-danger"><?php echo form_error('horas_muerta');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="porcentaje_avance" class="control-label"><span class="text-danger">*</span>Porcentaje Avance</label>
						<div class="form-group">
							<input type="text" name="porcentaje_avance" value="<?php echo ($this->input->post('porcentaje_avance') ? $this->input->post('porcentaje_avance') : $resumen_mantencion['porcentaje_avance']); ?>" class="form-control" id="porcentaje_avance" />
							<span class="text-danger"><?php echo form_error('porcentaje_avance');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="porcentaje_faltante" class="control-label"><span class="text-danger">*</span>Porcentaje Faltante</label>
						<div class="form-group">
							<input type="text" name="porcentaje_faltante" value="<?php echo ($this->input->post('porcentaje_faltante') ? $this->input->post('porcentaje_faltante') : $resumen_mantencion['porcentaje_faltante']); ?>" class="form-control" id="porcentaje_faltante" />
							<span class="text-danger"><?php echo form_error('porcentaje_faltante');?></span>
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