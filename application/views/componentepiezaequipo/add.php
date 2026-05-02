<div class="row">
    <div class="col-md-12">
      	<div class="box box-info">
            <div class="box-header with-border">
              	<h3 class="box-title">Agregar Componente Pieza Equipo </h3>
            </div>
            <?php echo form_open('componentepiezaequipo/add'); ?>
          	<div class="box-body">
          		<div class="row clearfix">
					<div class="col-md-6">
						<label for="id_equipo" class="control-label"><span class="text-danger">*</span>Equipo</label>
						<div class="form-group">
							<select name="id_equipo" class="form-control">
								<option value="">Seleccione Equipo</option>
								<?php 
								foreach($all_equipo as $equipo)
								{
									$selected = ($equipo['id_equipo'] == $this->input->post('id_equipo')) ? ' selected="selected"' : "";

									echo '<option value="'.$equipo['id_equipo'].'" '.$selected.'>'.$equipo['nombre_equipo'].'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('id_equipo');?></span>
						</div>
					</div>
					
					<div class="col-md-6">
						<label for="idubicacion_equipo" class="control-label"><span class="text-danger">*</span>Ubicación Dentro del Equipo</label>
						<div class="form-group">
							<select name="idubicacion_equipo" class="form-control">
								<option value="">Seleccione Ubicación</option>
								<?php 
								foreach($all_ubicacion as $ubicacion)
								{
									$selected = ($ubicacion['idubicacion_equipo'] == $this->input->post('idubicacion_equipo')) ? ' selected="selected"' : "";

									echo '<option value="'.$ubicacion['idubicacion_equipo'].'" '.$selected.'>'.$ubicacion['ubicacion_equipo'].'</option>';
								} 
								?>
							</select>
							<span class="text-danger"><?php echo form_error('idubicacion_equipo');?></span>
						</div>
					</div>
					
					
					<div class="col-md-6">
						<label for="nombre_componente" class="control-label"><span class="text-danger">*</span>Nombre Componente</label>
						<div class="form-group">
							<input type="text" name="nombre_componente" value="<?php echo $this->input->post('nombre_componente'); ?>" class="form-control" id="nombre_componente" />
							<span class="text-danger"><?php echo form_error('nombre_componente');?></span>
						</div>
					</div>
					<div class="col-md-6">
						<label for="cantidad_piezas" class="control-label"><span class="text-danger">*</span>Cantidad Piezas (Default)</label>
						<div class="form-group">
							<input type="text" name="cantidad_piezas" value="<?php echo $this->input->post('cantidad_piezas'); ?>" class="form-control" id="cantidad_piezas" />
							<span class="text-danger"><?php echo form_error('cantidad_piezas');?></span>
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