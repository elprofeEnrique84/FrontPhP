<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Editar Mantención Faena  </h3>
            </div>
			<?php echo form_open('mantencion_faena/edit/'.$mantencion_faena['id_mantencion']); ?>
			<div class="box-body">
				<div class="row clearfix">
					<div class="col-md-6">
						<label for="id_equipo" class="control-label"><span class="text-danger">*</span>Equipo</label>
						<div class="form-group">
							<select name="id_equipo" class="form-control">
								<option value="">select equipo</option>
								<?php 
								foreach($all_equipo as $equipo)
								{
									$selected = ($equipo['id_equipo'] == $mantencion_faena['id_equipo']) ? ' selected="selected"' : "";

									echo '<option value="'.$equipo['id_equipo'].'" '.$selected.'>'.$equipo['nombre_equipo'].'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('id_equipo');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="id_usuario" class="control-label"><span class="text-danger">*</span>Usuario</label>
						<div class="form-group">
							<select name="id_usuario" class="form-control">
								<option value="">select usuario</option>
								<?php 
								foreach($all_usuario as $usuario)
								{
									$selected = ($usuario['id_usuario'] == $mantencion_faena['id_usuario']) ? ' selected="selected"' : "";

									echo '<option value="'.$usuario['id_usuario'].'" '.$selected.'>'.$usuario['nombre_usuario'].'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('id_usuario');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="id_estado" class="control-label"><span class="text-danger">*</span>Estado</label>
						<div class="form-group">
							<select name="id_estado" class="form-control">
								<option value="">select estado</option>
								<?php 
								foreach($all_estado as $estado)
								{
									$selected = ($estado['id_estado'] == $mantencion_faena['id_estado']) ? ' selected="selected"' : "";

									echo '<option value="'.$estado['id_estado'].'" '.$selected.'>'.$estado['nombre_estado'].'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('id_estado');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="id_tipo_planta" class="control-label"><span class="text-danger">*</span>Tipo Planta</label>
						<div class="form-group">
							<select name="id_tipo_planta" class="form-control">
								<option value="">Tipo Planta</option>
								<?php 
								foreach($all_planta as $planta)
								{
									$selected = ($planta['id_tipo_planta'] == $mantencion_faena['id_tipo_planta']) ? ' selected="selected"' : "";

									echo '<option value="'.$planta['id_tipo_planta'].'" '.$selected.'>'.$planta['tipo_planta'].'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('id_tipo_planta');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="id_faena" class="control-label"><span class="text-danger">*</span>Faena</label>
						<div class="form-group">
							<select name="id_faena" class="form-control">
								<option value="">select faena</option>
								<?php 
								foreach($all_faena as $faena)
								{
									$selected = ($faena['id_faena'] == $mantencion_faena['id_faena']) ? ' selected="selected"' : "";

									echo '<option value="'.$faena['id_faena'].'" '.$selected.'>'.$faena['nombre_faena'].'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('id_faena');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="nombre_mantencion" class="control-label"><span class="text-danger">*</span>Nombre Mantencion</label>
						<div class="form-group">
							<input type="text" name="nombre_mantencion" value="<?php echo ($this->input->post('nombre_mantencion') ? $this->input->post('nombre_mantencion') : $mantencion_faena['nombre_mantencion']); ?>" class="form-control" id="nombre_mantencion" />
							<span class="text-danger"><?php echo form_error('nombre_mantencion');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="hora_mantencion_inicial" class="control-label"><span class="text-danger">*</span>Hora Mantencion Inicial</label>
						<div class="form-group">
							<input type="text" name="hora_mantencion_inicial" value="<?php echo ($this->input->post('hora_mantencion_inicial') ? $this->input->post('hora_mantencion_inicial') : $mantencion_faena['hora_mantencion_inicial']); ?>" class="form-control" id="hora_mantencion_inicial" />
							<span class="text-danger"><?php echo form_error('hora_mantencion_inicial');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="fecha_inicio" class="control-label"><span class="text-danger">*</span>Fecha Inicio</label>
						<div class="form-group">
							<?php $fecha_inicio= substr($mantencion_faena['fecha_inicio'],8,2).'/'.substr($mantencion_faena['fecha_inicio'],5,2).'/'.substr($mantencion_faena['fecha_inicio'],0,4)  ; ?>
							<input type="text" name="fecha_inicio" value="<?php echo ($this->input->post('fecha_inicio') ? $this->input->post('fecha_inicio') : $fecha_inicio ); ?>" class="has-datepicker form-control" id="fecha_inicio" />
							<span class="text-danger"><?php echo form_error('fecha_inicio');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="hora_inicio" class="control-label"><span class="text-danger">*</span>Hora Inicio</label>
						<div class="form-group">
							<input type="text" name="hora_inicio" value="<?php echo ($this->input->post('hora_inicio') ? $this->input->post('hora_inicio') : substr($mantencion_faena['hora_inicio'],0,5)); ?>" class="form-control" id="hora_inicio" />
							<span class="text-danger"><?php echo form_error('hora_inicio');?></span>
						</div>
					</div>
					
					
					<div class="col-md-6">
						<label for="fecha_termino" class="control-label"><span class="text-danger">*</span>Fecha Termino</label>
						<div class="form-group">
							<?php $fecha_termino= substr($mantencion_faena['fecha_termino'],8,2).'/'.substr($mantencion_faena['fecha_termino'],5,2).'/'.substr($mantencion_faena['fecha_termino'],0,4)  ; ?>
							<input type="text" name="fecha_termino" value="<?php echo ($this->input->post('fecha_termino') ? $this->input->post('fecha_termino') : $fecha_termino); ?>" class="has-datepicker form-control" id="fecha_termino" />
							<span class="text-danger"><?php echo form_error('fecha_termino');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="hora_termino" class="control-label"><span class="text-danger">*</span>Hora Termino</label>
						<div class="form-group">
							<input type="text" name="hora_termino" value="<?php echo ($this->input->post('hora_termino') ? $this->input->post('hora_termino') : substr($mantencion_faena['hora_termino'],0,5)) ; ?>" class="form-control" id="hora_termino" />
							<span class="text-danger"><?php echo form_error('hora_termino');?></span>
						</div>
					</div>
					
					
					<div class="col-md-6">
						<label for="fecha_termino_proyeccion" class="control-label"><span class="text-danger">*</span>Fecha Termino Proyeccion</label>
						<div class="form-group">
							<?php $fecha_termino_proyeccion= substr($mantencion_faena['fecha_termino_proyeccion'],8,2).'/'.substr($mantencion_faena['fecha_termino_proyeccion'],5,2).'/'.substr($mantencion_faena['fecha_termino_proyeccion'],0,4)  ; ?>
							<input type="text" name="fecha_termino_proyeccion" value="<?php echo ($this->input->post('fecha_termino_proyeccion') ? $this->input->post('fecha_termino_proyeccion') : $fecha_termino_proyeccion); ?>" class="has-datepicker form-control" id="fecha_termino" />
							<span class="text-danger"><?php echo form_error('fecha_termino_proyeccion');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="hora_termino_proyeccion" class="control-label"><span class="text-danger">*</span>Hora Termino Proyeccion</label>
						<div class="form-group">
							<input type="text" name="hora_termino_proyeccion" value="<?php echo ($this->input->post('hora_termino_proyeccion') ? $this->input->post('hora_termino_proyeccion') : substr($mantencion_faena['hora_termino_proyeccion'],0,5)); ?>" class="form-control" id="hora_termino" />
							<span class="text-danger"><?php echo form_error('hora_termino_proyeccion');?></span>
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