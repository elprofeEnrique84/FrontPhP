<!DOCTYPE html>
<html>
  <head>
    <!-- jQuery 2.2.3 -->
    <!-- <script src="<?php echo site_url('resources/js/jquery-2.2.3.min.js');?>"></script> -->
    <!-- <script src="<?php echo site_url('resources/js/jquery.jqplot.min.js');?>"></script> -->
    <!-- <link rel="stylesheet" href="<?php echo site_url('resources/css/jquery.jqplot.css');?>"> -->
    <script src="<?php echo site_url('resources/js/highcharts.js');?>"></script>
    <script src="<?php echo site_url('resources/js/series-label.js');?>"></script>
    <script src="<?php echo site_url('resources/js/exporting.js');?>"></script>
    <script src="<?php echo site_url('resources/js/export-data.js');?>"></script>
    <script src="<?php echo site_url('resources/js/accessibility.js');?>"></script>
    <style type="text/css">
      .highcharts-figure,
      .highcharts-data-table table {
      min-width: 360px;
      max-width: 800px;
      margin: 1em auto;
      }
      .highcharts-data-table table {
      font-family: Verdana, sans-serif;
      border-collapse: collapse;
      border: 1px solid #ebebeb;
      margin: 10px auto;
      text-align: center;
      width: 100%;
      max-width: 500px;
      }
      .highcharts-data-table caption {
      padding: 1em 0;
      font-size: 1.2em;
      color: #555;
      }
      .highcharts-data-table th {
      font-weight: 600;
      padding: 0.5em;
      }
      .highcharts-data-table td,
      .highcharts-data-table th,
      .highcharts-data-table caption {
      padding: 0.5em;
      }
      .highcharts-data-table thead tr,
      .highcharts-data-table tr:nth-child(even) {
      background: #f8f8f8;
      }
      .highcharts-data-table tr:hover {
      background: #f1f7ff;
      }
    </style>
  </head>
  <body>
    <meta charset="UTF-8">
    <div class="row">
      <div class="col-md-12">
        <div class="box">
          <div class="box-body">
            <?php foreach($resumen_mantencion_2 as $r){ ?>
            <?php } ?>
            <div class="box-header">
              <h3> <img src="<?php echo site_url('resources/img/Imagen 1.png');?>" width="15" height="15">  INFORME DE AVANCE:  <?php echo $r['nombre_mantencion']; ?> </h3>
            </div>
            <table class="table table-striped" cellspacing="1" cellpadding="1" border="0" bordercolor="white">
              <tbody>
                <tr style="background-color:#85a4ca">
                  <td style="color:white; text-align: center;border-right-color: white;border-right-style: solid;border-right-width: thin;">
                    <h3><strong><span style="font-size: 12pt; border-left: white;">MOVIMIENTO REAL TURNO</span></strong></h3>
                  </td>
                  <td style="color:white; text-align: center;border-right-color: white;border-right-style: solid;border-right-width: thin;">
                    <p>
                    <h3><strong><span style="font-size: 12pt;">MOVIMIENTO REAL ACUMULADO</strong></h3>
                    </p>
                  </td>
                  <td style="color:white; text-align: center;border-right-color: white;border-right-style: solid;border-right-width: thin;">
                    <p>
                    <h3>
                    <strong><span style="font-size: 12pt;">AVANCE PORCENTUAL REAL MANTENIMIENTO</strong></p>
                  </td>
                  <td style="color:white; text-align: center;border-right-color: white;border-right-width: thin;background-color: #367fa9;" colspan="2">
                    <p>
                    <h3>
                    <strong><span style="font-size: 12pt;">PROYECCI&OacuteN DE TERMINO DE MANTENIMIENTO</strong></p>
                  </td>
                </tr>
                <tr style="background-color:#85a4ca">
                  <td style="height: 34px;color:white; text-align: center;border-right-color: white;border-right-style: solid;border-right-width: thin;border-top: 1px solid transparent;">
                    <p><span style="color:white; font-size: 10pt;"><strong>HASTA ESTE MOMENTO</strong></span></p>
                  </td>
                  <td style="color:white; height: 34px;color:white; text-align: center;border-right-color: white;border-right-style: solid;border-right-width: thin;border-top: 1px solid transparent;"><span style="font-size: 10pt;"><strong>HASTA ESTE MOMENTO</strong></span></td>
                  <td style="color:white; height: 34px;color:white; text-align: center;border-right-color: white;border-right-style: solid;border-right-width: thin;border-top: 1px solid transparent;"><span style="font-size: 10pt;"><strong>HASTA ESTE MOMENTO</strong></span></td>
                  <td style="color:white; text-align: center; height: 34px;background-color: #367fa9;border-top: 1px solid transparent;">
                    <p><strong>FECHA</p>
                  </td>
                  <td style="color:white; text-align: center; height: 34px;background-color: #367fa9;border-top: 1px solid transparent;">
                    <p><strong>HORA</strong></p>
                  </td>
                </tr>
                <?php foreach($ultimo_turno as $u){ ?>
                <?php } ?>
                <tr style="background-color:#85a4ca">
                  <td style="color:white; width: 10%; height: 30px; color:white; text-align: center;border-right-color: white;border-right-style: solid;border-right-width: thin;border-top: 1px solid transparent;">
                    <strong>
                      <h2><?php if(!empty($u['total_movimientos_turno_real'])) {echo $u['total_movimientos_turno_real'];} else { echo 0;}?></h2>
                    </strong>
                  </td>
                  <td style="color:white; width: 10%; height: 30px;color:white; text-align: center;border-right-color: white;border-right-style: solid;border-right-width: thin;border-top: 1px solid transparent;">
                    <strong>
                      <h2><?php echo $r['total_movimientos_reales']; ?></h2>
                    </strong>
                  </td>
                  <td style="color:white;width: 10%; height: 30px;color:white; text-align: center;border-right-color: white;border-right-style: solid;border-right-width: thin;border-top: 1px solid transparent;">
                    <span style="font-size: 12pt;">
                      <strong>
                        <h2><?php echo 100 * $r['porcentaje_avance']; ?>%</h2>
                      </strong>
                    </span>
                  </td>
                  <td style="color:white;width: 10%; text-align: center; height: 30px;background-color: #367fa9;border-top: 1px solid transparent;">
                    <span style="font-size: 12pt;">
                      <strong>
                        <h2><?php echo $r['fecha_termino_proyeccion']; ?></h2>
                      </strong>
                    </span>
                  </td>
                  <td style="color:white;width: 10%; text-align: center; height: 30px;background-color: #367fa9;border-top: 1px solid transparent;">
                    <strong>
                      <h2><?php echo $r['hora_termino_proyeccion']; ?></h2>
                    </strong>
                  </td>
                </tr>
                <tr style="height: 51px;background-color:#85a4ca">
                  <td style="color:white; width: 24.2656%; text-align: center; height: 51px;border-right-color: white;border-right-style: solid;border-right-width: thin;border-top: 1px solid transparent;">Proyecci&oacuten Final Turno: <strong><?php if(!empty($u['total_movimientos_turno_planificado'])) {echo $u['total_movimientos_turno_planificado'];} else { echo 0;}?></strong></td>
                  <td style="color:white; width: 24.1568%; text-align: center; height: 51px;border-right-color: white;border-right-style: solid;border-right-width: thin;border-top: 1px solid transparent;">Proyecci&oacuten Final Turno Acumulado:<strong>&nbsp; 
                    <?php if(isset($u['total_acumulado_turno_planificado'])) echo $u['total_acumulado_turno_planificado']; else echo '0'; ?> &nbsp;</strong></td>
                  <td style="color:white; width: 22.8679%; text-align: center; height: 51px;border-right-color: white;border-right-style: solid;border-right-width: thin;border-top: 1px solid transparent;">Avance Porcentual Proyectado:<strong>&nbsp; 
                    <?php if(isset($u['total_avance_acumulado_planificado'])) echo 100 * $u['total_avance_acumulado_planificado']; else echo '0'; ?> %</strong></td>
                  <td style="color:white; width: 16.1481%; text-align: center; height: 51px;;background-color: #367fa9;border-top: 1px solid transparent;"><span style="font-size: 10pt;">Proyecci&oacuten Programada:</span>&nbsp;</td>
                  <td style="color:white; width: 8.19616%; text-align: center; height: 51px;;background-color: #367fa9;border-top: 1px solid transparent;">
                    <p><strong><?php echo $r['fecha_termino']; ?>  &nbsp;&nbsp;&nbsp; <?php echo $r['hora_termino']; ?> </strong><strong></strong></p>
                  </td>
                </tr>
              </tbody>
            </table>
            <p></p>
            <figure class="highcharts-figure">
              <div id="container"></div>
            </figure>
            <h3 style="background-color:#dbd25d;color:white"  class="box-title">DESMONTAJE</h3>
            <table class="table table-striped">
              <tr style="background-color:#85a4ca">
                <th style="color:white">PIEZAS</th>
                <th style="color:white">PIEZAS POR MOLINO</th>
                <th style="color:white">PIEZAS POR DESMONTAR</th>
                <th style="color:white">PIEZAS DESMONTADAS</th>
                <th style="color:white">POR DESMONTAR</th>
                <th style="color:white">% AVANCE</th>
              </tr>
              <?php
                $suma = 0; 
                $suma_t = 0; 
                $suma_a = 0;
                $suma_y = 0; 
                $suma_p = 0; 
                
                foreach($resumen_componente_desmontaje as $a){ 
                
                  $suma = $suma + $a['cantidad_piezas_desmontar'];
                  $suma_t = $suma_t + $a['piezas_por_molino'];
                  $suma_a = $suma_a + $a['piezas_desmontadas_real'];
                  $suma_y = $suma_y + $a['cantidad_piezas_desmontar']-$a['piezas_desmontadas_real'];
                  $suma_p = $suma_p + 100 * $a['porcentaje_des_montaje']/count($resumen_componente_desmontaje);
                
                  ?>
              <tr>
                <td><?php echo $a['nombre_pieza_fictisia']; ?></td>
                <td><?php echo $a['piezas_por_molino']; ?></td>
                <td><?php echo $a['cantidad_piezas_desmontar']; ?></td>
                <td><?php echo $a['piezas_desmontadas_real']; ?></td>
                <td><?php echo $a['cantidad_piezas_desmontar']-$a['piezas_desmontadas_real']; ?></td>
                <td><?php echo 100 * $a['porcentaje_des_montaje']; ?> %</td>
              </tr>
              <?php } ?>
              <tr>
                <th></th>
                <th><?php echo $suma_t; ?></th>
                <th><?php echo $suma; ?></th>
                <th><?php echo $suma_a; ?></th>
                <th><?php echo $suma_y; ?></th>
                <th><?php echo Round($suma_p,2) ; ?> % </th>
              </tr>
            </table>
            <h3 style="background-color:#85a4ca;color:white"  class="box-title">MONTAJE</h3>
            <table class="table table-striped">
              <tr style="background-color:#85a4ca">
                <th style="color:white">PIEZAS</th>
                <th style="color:white">PIEZAS POR MOLINO</th>
                <th style="color:white">PIEZAS POR MONTAR</th>
                <th style="color:white">PIEZAS MONTADAS</th>
                <th style="color:white">POR MONTAR</th>
                <th style="color:white">% AVANCE</th>
              </tr>
              <?php  
                $suma = 0; 
                $suma_t = 0; 
                $suma_a = 0; 
                $suma_y = 0; 
                $suma_p = 0;  
                
                foreach($resumen_componente_montaje as $a){ 
                
                 $suma = $suma + $a['cantidad_piezas_montar'];
                 $suma_t = $suma_t + $a['piezas_montadas_real']; 
                 $suma_a = $suma_a + $a['piezas_por_molino']; 
                 $suma_y = $suma_y + $a['cantidad_piezas_montar']-$a['piezas_montadas_real'];
                 $suma_p = $suma_p + 100 * $a['porcentaje_montaje']/count($resumen_componente_montaje);
                
                 ?>
              <tr>
                <td><?php echo $a['nombre_pieza_fictisia']; ?></td>
                <td><?php echo $a['piezas_por_molino']; ?></td>
                <td><?php echo $a['cantidad_piezas_montar']; ?></td>
                <td><?php echo $a['piezas_montadas_real']; ?></td>
                <td><?php echo $a['cantidad_piezas_montar']-$a['piezas_montadas_real']; ?></td>
                <td><?php echo 100 * $a['porcentaje_montaje']; ?> %</td>
              </tr>
              <?php } ?>
              <tr>
                <th></th>
                <th><?php echo $suma_a; ?></th>
                <th><?php echo $suma; ?></th>
                <th><?php echo $suma_t; ?></th>
                <th><?php echo $suma_y; ?></th>
                <th><?php echo round($suma_p,2); ?>%</th>
              </tr>
            </table>
            <h3 style="background-color:#003C77;color:white" class="box-title">RESUMEN</h3>
            <table class="table table-striped">
              <tr style="background-color:#85a4ca">
                <th style="color:white">TURNO</th>
                <th style="color:white">MOVIMIENTOS PLANIFICADOS</th>
                <th style="color:white">MOVIMIENTOS ACUMULADOS PLAN</th>
                <th style="color:white">MOVIMIENTOS REAL</th>
                <th style="color:white">ACUMULADOS REAL</th>
                <th style="color:white">BOTADO REAL</th>
                <th style="color:white">MONTADO REAL</th>
              </tr>
              <?php $suma = 0; $suma_t = 0; $suma_b = 0; $suma_m = 0;foreach($resumen_turno_completo as $aux){    
                $suma = $suma + $aux['total_movimientos_turno_planificado'];
                $suma_b = $suma_b + $aux['cantidad_piezas_desmontar_real'];
                $suma_m = $suma_m + $aux['cantidad_piezas_montar_real'];
                $suma_t = $suma_t + $aux['total_movimientos_turno_real'];  ?>
              <tr>
                <td><?php echo $aux['Id_turno']; ?></td>
                <td><?php echo $aux['total_movimientos_turno_planificado']; ?></td>
                <td><?php echo $suma; ?></td>
                <td><?php echo $aux['total_movimientos_turno_real']; ?></td>
                <td><?php echo $suma_t; ?></td>
                <td><?php echo $aux['cantidad_piezas_desmontar_real']; ?></td>
                <td><?php echo $aux['cantidad_piezas_montar_real']; ?></td>
              </tr>
              <?php } ?>
              <tr>
                <th></th>
                <th><?php echo $suma; ?></th>
                <th><?php echo $suma; ?></th>
                <th><?php echo $suma_t; ?></th>
                <th><?php echo $suma_t; ?></th>
                <th><?php echo $suma_b; ?></th>
                <th><?php echo $suma_m; ?></th>
              </tr>
            </table>
            <h3 style="background-color:#003C77;color:white" class="box-title">DETALLE DE REGISTRO DE AVANCE</h3>
            <table class="table">
              <tr style="background-color:#85a4ca">
                <th style="color:white">TURNO</th>
                <th style="color:white">ACTIVIDAD</th>
                <th style="color:white">HORA INICIO</th>
                <th style="color:white">HORA TERMINO</th>
                <th style="color:white">HORAS ACTIVIDAD</th>
                <th style="color:white">CATEGORIA</th>
                <th style="color:white">COMENTARIO</th>
                <th style="color:white">PIEZA</th>
                <th style="color:white">BOTADA</th>
                <th style="color:white">MONTAJE</th>
                <th></th>
              </tr>
              <?php 
                $suma_hora = 0; 
                $suma_min = 0;
                $nombre_actividad_cont = 0;
                $nombre_actividad = "";

                $color_cont = 0; 
                $color_back = ''; 
                $color='background-color: #f9f9f9';

                foreach($resumen_avance as $p){
                     // $suma_hora = $suma_hora + $p['horas_actividad_minutos'];
                     if($nombre_actividad_cont == 0){
                         $tiempo = explode(":", $p['horas_actividad']);
                         $suma_hora = $tiempo[0];
                         $suma_min = $tiempo[1];
                         $nombre_actividad_cont = 1;
                         $nombre_actividad = $p['Id_Turno'].$p['nombre_actividad'];
                     } elseif ($nombre_actividad != $p['Id_Turno'].$p['nombre_actividad']) {
                         $tiempo = explode(":", $p['horas_actividad']);
                         $suma_hora += $tiempo[0];
                         $suma_min += $tiempo[1];
                         $nombre_actividad = $p['Id_Turno'].$p['nombre_actividad'];
                     } else {
                         $nombre_actividad = $p['Id_Turno'].$p['nombre_actividad'];
                     } 


                     if($color_cont == 0){
                        $color_cont = 1; 
                        $color_back = $p['nombre_actividad'].$p['hora_trabajo'].$p['hora_fin'].$p['nombre_categoria']; 
                     } elseif ($color_back == ($p['nombre_actividad'].$p['hora_trabajo'].$p['hora_fin'].$p['nombre_categoria'])) {
                        $color_back = $p['nombre_actividad'].$p['hora_trabajo'].$p['hora_fin'].$p['nombre_categoria']; 
                     } else {
                        $color = ($color == 'background-color: #f9f9f9') ? 'background-color: #ffffff' : 'background-color: #f9f9f9';
                        $color_back = $p['nombre_actividad'].$p['hora_trabajo'].$p['hora_fin'].$p['nombre_categoria']; 
                     }

                 ?>
              <tr>
                <td style="<?php echo $color; ?>"><?php echo $p['Id_Turno']; ?></td>
                <td style="<?php echo $color; ?>"><?php echo $p['nombre_actividad']; ?></td>
                <td style="<?php echo $color; ?>"><?php echo $p['hora_trabajo']; ?></td>
                <td style="<?php echo $color; ?>"><?php echo $p['hora_fin']; ?></td>
                <td style="<?php echo $color; ?>"><?php echo $p['horas_actividad']; ?></td>
                <td style="<?php echo $color; ?>"><?php echo $p['nombre_categoria']; ?></td>
                <td style="<?php echo $color; ?>"><?php echo $p['comentario_trabajo']; ?></td>
                <td style="<?php echo $color; ?>"><?php echo $p['Pieza']; ?></td>
                <td style="<?php echo $color; ?>"><?php echo $p['botada']; ?></td>
                <td style="<?php echo $color; ?>"><?php echo $p['montaje']; ?></td>
                <td style="<?php echo $color; ?>">
                  <a href="<?php echo site_url('bitacora_mantencion/edit/'.$id_mantencion_faena.'/'.$p['Id_folio']); ?>" class="btn btn-info btn-xs"><span class="fa fa-pencil"></span> Edit</a> 
                  <a onclick="javascript:deleteConfirm('<?php echo base_url().'bitacora_mantencion/remove_dashboard/'.$id_mantencion_faena.'/'.$p['Id_folio'];?>');"
                    class="btn btn-danger btn-xs"><span class="fa fa-trash"></span> Delete</a>
                </td>
              </tr>
              <?php } ?>
              <tr>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th colspan="2"><?php 
                  $suma_hora += (($suma_min / 60) >= 1) ? intdiv($suma_min , 60) : 0;
                  $suma_min = $suma_min % 60;
                  
                  echo 'TOTAL HORAS ACTIVIDAD '. $suma_hora.' Horas '.$suma_min.' Minutos '; ?></th>
                
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
              </tr>
            </table>
            <div class="pull-right">
              <?php echo $this->pagination->create_links(); ?>                    
            </div>
          </div>
        </div>
      </div>
    </div>
    <script type="text/javascript">
      Highcharts.chart('container', {
          chart: {
              type: 'line'
          },
          title: {
              text: '<h2>Avance Cambio de Revestimientos</h2>'
          },
          subtitle: {
              text: 'Source: Registro de Avance Faena'
          },
          xAxis: {
              categories: ['Inicio: <?php echo $u['hora_minima_proyecto']; ?>','Turno 1', 'Turno 2', 'Turno 3', 'Turno 4', 'Turno 5', 'Turno 6', 'Turno 7', 'Turno 8','Turno 9','Turno 10','Turno 11','Turno 12','Turno 13','Turno 14','Turno 15','Turno 16','Turno 17','Turno 18','Turno 19','Turno 20']
          },
          yAxis: {
      
              labels: {
                  format: '{value}%',
                  style: {
                      color: Highcharts.getOptions().colors[1]
                      
                  }
              },
              
              title: {
                  text: ''
              }
          },
          plotOptions: {
              line: {
                  dataLabels: {
                      enabled: true
                  },
                  enableMouseTracking: false
              }
          },
          series: [{
              name: '% Avance Plan',
              data: <?php echo $resumen_turno2; ?>,
              color: '#FF7F00'
          }, {
              name: '% Avance Real',
              data: <?php echo $resumen_turno; ?>,
              color: '#094293'
          }]
      });
    </script>
  </body>
</html>