<div class="row">
    <div class="col-md-12">
        <div class="box">
            <div class="box-header">
                <img src="<?php echo site_url('resources/img/turno.png');?>" width="30" height="30" alt="Registro Avance"> <h3 class="box-title">Turnos Involucrados </h3> 
            </div>
            <?php echo form_open('mantencion_faena/turnoproyecto'); ?>
            <div class="box-body"> 
              <!--  <h4 class="box-title">nombre_mantencion: <?php //echo $paramsAddProyecto['nombre_mantencion']; ?> </h4>   
               <h4 class="box-title">fecha_inicio: <?php //echo $paramsAddProyecto['fecha_inicio']; ?> </h4>  
               <h4 class="box-title">hora_inicio: <?php //echo $paramsAddProyecto['hora_inicio']; ?> </h4>  
               <h4 class="box-title">id_equipo: <?php //echo $paramsAddProyecto['id_equipo']; ?> </h4>  
               <h4 class="box-title">cantidad_turnos: <?php //echo $paramsAddProyecto['cantidad_turnos']; ?> </h4> 

               <h4 class="box-title">paramsAddProyecto: <?php //var_dump($paramsAddProyecto); ?> </h4>  
               <h4 class="box-title">paramsEquipoProyecto: <?php //var_dump($paramsEquipoProyecto); ?> </h4>    -->

               <table class="table table-striped">
                    <tr>  
                        <th colspan="2"><b>Turno</b></th> 
                    </tr>  
                <?php   

                    for ($i = 1; $i <= $paramsAddProyecto['cantidad_turnos']; $i++) { ?>
                    <tr>  
                        <td>Turno <?php echo $i; ?></td>  
                        <td><input type='text' id="turno_<?php echo $i; ?>" name="turno_<?php echo $i; ?>" /></td> 
                    </tr> 
                <?php } ?> 
                </table> 

                
            </div>
            <div class="box-footer">
                <input type='hidden' id="id_equipo" name="id_equipo" value="<?php echo $paramsAddProyecto['id_equipo']; ?>" /> 
                <button type="submit" class="btn btn-success">
                    <i class="fa fa-arrow-right"></i> Finalizar
                </button>
            </div>
            <?php echo form_close(); ?>
        </div>
    </div>
</div>
