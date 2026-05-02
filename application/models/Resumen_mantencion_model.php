<?php

class Resumen_mantencion_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get resumen_mantencion by id_mantencion_faena
     */
    function get_resumen_mantencion($id_mantencion_faena)
    {
        return $this->db->get_where('resumen_mantencion',array('id_mantencion_faena'=>$id_mantencion_faena))->row_array();
    }
    
    /*
     * Get all resumen_mantencion count
     */
    function get_all_resumen_mantencion_count()
    {
        $this->db->from('resumen_mantencion');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all resumen_mantencion
     */
    function get_all_resumen_mantencion($params = array())
    {
        $this->db->order_by('id_mantencion_faena', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('resumen_mantencion')->result_array();
    }
        
    /*
     * function to add new resumen_mantencion
     */
    function add_resumen_mantencion($params)
    {
        $this->db->insert('resumen_mantencion',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update resumen_mantencion
     */
    function update_resumen_mantencion($id_mantencion_faena,$params)
    {
        $this->db->where('id_mantencion_faena',$id_mantencion_faena);
        return $this->db->update('resumen_mantencion',$params);
    }
    
    /*
     * function to delete resumen_mantencion
     */
    function delete_resumen_mantencion($id_mantencion_faena)
    {
        return $this->db->delete('resumen_mantencion',array('id_mantencion_faena'=>$id_mantencion_faena));
    }
    
    
     function get_all_view_mantencion($id_mantencion_faena)
    {
       
        $select = "Select
                    distinct mf.id_mantencion,
                    mf.nombre_mantencion,
                    c.nombre_cliente, 
                    mf.fecha_inicio ,
                    DATE_FORMAT(mf.fecha_termino, '%d-%m-%Y') as fecha_termino ,
                    mf.hora_termino,
                    DATE_FORMAT(mf.fecha_termino_proyeccion, '%d-%m-%Y') as fecha_termino_proyeccion,
                    mf.hora_termino_proyeccion,
                    mf.fecha_inicio - mf.fecha_termino as duracion_dias,
                    ifnull(Sum(if(bm.cantidad_piezas_desmontar_real=-1,0,bm.cantidad_piezas_desmontar_real)),0) as piezas_desmontadas_real,
                    ifnull(Sum(if(bm.cantidad_piezas_montar_real=-1,0,bm.cantidad_piezas_montar_real)),0) piezas_montadas_real,
                    ifnull(aux.cantidad_piezas_desmontar,0) as piezas_desmontadas_planificadas ,
                    ifnull(aux.cantidad_montar,0) as piezas_montadas_planificadas,
                    ifnull(aux.cantidad_piezas_desmontar + aux.cantidad_montar,0) As total_movimientos_planificados,
                    ifnull(Sum(if(bm.cantidad_piezas_desmontar_real=-1,0,bm.cantidad_piezas_desmontar_real)) + Sum(if(bm.cantidad_piezas_montar_real=-1,0,bm.cantidad_piezas_montar_real)),0) As total_movimientos_reales,
                    ifnull((Sum(if(bm.cantidad_piezas_desmontar_real=-1,0,bm.cantidad_piezas_desmontar_real)) + Sum(if(bm.cantidad_piezas_montar_real=-1,0,bm.cantidad_piezas_montar_real)))/ (aux.cantidad_piezas_desmontar + aux.cantidad_montar),0) as porcentaje_avance,
                    ifnull(((Sum(if(bm.cantidad_piezas_desmontar_real=-1,0,bm.cantidad_piezas_desmontar_real)) + Sum(if(bm.cantidad_piezas_montar_real=-1,0,bm.cantidad_piezas_montar_real)))/ (aux.cantidad_piezas_desmontar + aux.cantidad_montar) - 1 ) * -1,0) as porcentaje_faltante  
                FROM bitacora_mantencion bm , 
                        mantencion_faena mf ,
                        config_equipo_mantencion cem , 
                        equipo e,
                        usuario u,
                        cliente c,
                        (Select  
               				cem.id_mantencion,
               				SUM(if(cantidad_piezas_desmontar=-1,0,cantidad_piezas_desmontar)) as cantidad_piezas_desmontar ,
               				SUM(if(cantidad_piezas_montar=-1,0,cantidad_piezas_montar)) as cantidad_montar
               
               from config_equipo_mantencion cem
               group by cem.id_mantencion) aux
                        
                Where cem.Id_configequipo_mantencion = bm.id_configequipo_mantencion 
                And e.id_equipo  = cem.Id_equipo
                And mf.id_mantencion = cem.id_mantencion
                And aux.id_mantencion = mf.id_mantencion
                And u.id_usuario = mf.id_usuario 
                And c.id_cliente = u.id_cliente
                And mf.habilitado = 1  
                And mf.id_mantencion = ".$id_mantencion_faena ;
           
        
        
        $query = $this->db->query($select);

        return $query->result_array(); 
    }
    
    
    // 
    
     function get_all_view_mantencion_componentes_desmontaje($id_mantencion_faena)
    {
       
        $select = "Select  
                    cp.nombre_componente,
                    cem.nombre_pieza_fictisia,
                    cp.cantidad_piezas As piezas_por_molino ,
                    cem.cantidad_piezas_desmontar,
                    ifnull(`total_por_tipo`(cem.id_mantencion, 'B',cem.id_configequipo_mantencion),0) As piezas_desmontadas_real,
                    ifnull(`total_por_tipo`(cem.id_mantencion, 'B',cem.id_configequipo_mantencion),0) / cem.cantidad_piezas_desmontar As porcentaje_des_montaje
                    From config_equipo_mantencion cem, 
	                     componente_piezaequipo cp 
                    Where cp.id_componente_pieza_equipo  =  cem.id_componente_pieza_equipo 
                    And cem.cantidad_piezas_desmontar not in (-1)
                    And cem.id_mantencion=  " . $id_mantencion_faena ;
        
        $query = $this->db->query($select);

        return $query->result_array(); 
    }
    
    
         function get_all_view_mantencion_componentes_montaje($id_mantencion_faena)
    {
       
        $select = "Select  
                    cp.nombre_componente,
                    cem.nombre_pieza_fictisia,
                    cp.cantidad_piezas As piezas_por_molino ,
                    cem.cantidad_piezas_montar,
                    ifnull(`total_por_tipo`(cem.id_mantencion, 'M',cem.id_configequipo_mantencion),0) As piezas_montadas_real,
                    ifnull(`total_por_tipo`(cem.id_mantencion, 'M',cem.id_configequipo_mantencion),0) / cem.cantidad_piezas_montar As porcentaje_montaje
                    From config_equipo_mantencion cem, 
	                     componente_piezaequipo cp 
                    Where cp.id_componente_pieza_equipo  =  cem.id_componente_pieza_equipo 
                    And cem.cantidad_piezas_montar not in (-1)
                    And cem.id_mantencion= " . $id_mantencion_faena ;
        
        $query = $this->db->query($select);

        return $query->result_array(); 
    }
    
    
    
          function get_all_view_mantencion_componentes($id_mantencion_faena)
    {
       
        $select = "Select
                    cp.nombre_componente,
                    cem.nombre_pieza_fictisia,
                    cp.cantidad_piezas piezas_por_molino,
                    cem.cantidad_piezas_desmontar,
                    Sum(bm.cantidad_piezas_desmontar_real) piezas_desmontadas_real,
                    Sum(bm.cantidad_piezas_desmontar_real) / cem.cantidad_piezas_desmontar as porcentaje_des_montaje,
                    cem.cantidad_piezas_montar,
                    Sum(bm.cantidad_piezas_montar_real) piezas_montadas_real,
                    Sum(bm.cantidad_piezas_montar_real) / cem.cantidad_piezas_montar as porcentaje_montaje
                    FROM    bitacora_mantencion bm , 
                            mantencion_faena mf ,
                            config_equipo_mantencion cem , 
                            componente_piezaequipo cp ,
                            equipo e,
                            usuario u,
                            cliente c 
                Where cem.Id_configequipo_mantencion = bm.id_configequipo_mantencion 
                And cp.id_componente_pieza_equipo = cem.id_componente_pieza_equipo 
                And e.id_equipo  = cem.Id_equipo
                And mf.id_mantencion = cem.id_mantencion
                And u.id_usuario = mf.id_usuario 
                And c.id_cliente = u.id_cliente
                And cp.idubicacion_equipo In (1,2,3)
                And cem.cantidad_piezas_desmontar not in (-1)
                And mf.habilitado = 1  
                And mf.id_mantencion = " . $id_mantencion_faena.
                " Group by mf.id_mantencion,
                    mf.nombre_mantencion,
                    cem.cantidad_piezas_desmontar,
                    cem.cantidad_piezas_montar ,
                    cp.nombre_componente,cp.cantidad_piezas" ;
        
        $query = $this->db->query($select);

        return $query->result_array(); 
    }
    
      function get_all_view_mantencion_turnos($id_mantencion_faena)
    {
       
        $select = "select 0 as Id_turno, 0 as total_movimientos_turno_planificado, 0 as total_mantencion, 0 as porcentaje_total_r union all 
        Select 
         ctm.Id_turno,
        ifnull(aux.total_movimientos_turno_real,0) as total_movimientos_turno_real,
        ifnull(`total_mantencion`(ctm.id_mantencion, 'R'),0) AS total_mantencion,
        aux.total_movimientos_turno_real  / `total_mantencion`(ctm.id_mantencion, 'P') * 100 as porcentaje_total_r
       From config_turno_mantencion ctm
       Inner Join (Select 
				                    bm.idconfig_turno_mantencion As Id_turno,
				                    cem.id_mantencion,
				                    Sum(if(bm.cantidad_piezas_desmontar_real=-1,0,bm.cantidad_piezas_desmontar_real)) + Sum(if(bm.cantidad_piezas_montar_real=-1,0,bm.cantidad_piezas_montar_real)) As total_movimientos_turno_real
		                            From bitacora_mantencion bm,
       			                    mantencion_faena mf,
       			                    config_equipo_mantencion cem 
  			            Where mf.habilitado = 1 and cem.id_configequipo_mantencion = bm.id_configequipo_mantencion 
  			            And cem.id_mantencion  = mf.id_mantencion 
  			            Group By bm.idconfig_turno_mantencion ,cem.id_mantencion) aux
  			            On  aux.id_mantencion = ctm.id_mantencion And aux.id_turno = ctm.idconfig_turno_mantencion 
                        Where ctm.id_mantencion = " . $id_mantencion_faena.
                        " Group By ctm.id_mantencion,ctm.Id_turno Order By 1 Asc";
        
         $query = $this->db->query($select);
        
        $records = $query->result_array();
        
        
        $data = [];
        
        $suma = 0;
        
        foreach($records as $row) {
            
         $suma = $suma + $row['porcentaje_total_r'];    
         $data[] = round($suma,0);
        

    
         }
         
        return json_encode($data);
     
    }
    
    /*Calculo de Grafico Planificado Curva S - 21-01-2022*/
    function get_all_view_mantencion_turnos2($id_mantencion_faena)
    {
       
        $select = "select 0 as Id_turno, 0 as total_movimientos_turno_planificado, 0 as total_mantencion, 0 as porcentaje_total union all
                   Select 
                    ctm.Id_turno, 
                    ifnull(sum(ctm.cantidad_movimientos_porturno),0) As total_movimientos_turno_planificado ,
                    ifnull(`total_mantencion`(ctm.id_mantencion, 'P'),0) AS total_mantencion,
                    ifnull(ctm.cantidad_movimientos_porturno / `total_mantencion`(ctm.id_mantencion, 'P') * 100,0) as porcentaje_total
                    from 	  config_turno_mantencion ctm 
                    where ctm.id_mantencion = ". $id_mantencion_faena.
                    " Group By ctm.id_mantencion,ctm.Id_turno Order By 1 Asc";
        
        $query = $this->db->query($select);
        
        $records = $query->result_array();
        
        
        $data = [];
        
        $suma = 0;
        
        foreach($records as $row) {
            
        $suma = $suma + $row['porcentaje_total'];    
            
        $data[] = round($suma,0) ;
         }
         
        return json_encode($data);
     

    }
    
     function get_all_view_mantencion_turnos_completo($id_mantencion_faena)
    {
       
        $select = "Select 
                    ctm.Id_turno,
                    ifnull(ctm.cantidad_movimientos_porturno,0) As total_movimientos_turno_planificado,
                    ifnull(aux.total_movimientos_turno_real,0) as total_movimientos_turno_real,
                    cantidad_piezas_desmontar_real,
                    cantidad_piezas_montar_real
                    From config_turno_mantencion ctm
                        Left Join (Select 
				                    bm.idconfig_turno_mantencion As Id_turno,
				                    cem.id_mantencion,
				                    Sum(if(cantidad_piezas_desmontar_real=-1,0,cantidad_piezas_desmontar_real)) + Sum(if(cantidad_piezas_montar_real=-1,0,cantidad_piezas_montar_real)) As total_movimientos_turno_real,
				                    Sum(if(cantidad_piezas_desmontar_real=-1,0,cantidad_piezas_desmontar_real)) As cantidad_piezas_desmontar_real,
		                            Sum(if(cantidad_piezas_montar_real=-1,0,cantidad_piezas_montar_real)) As cantidad_piezas_montar_real
		                            From bitacora_mantencion bm,
       			                    mantencion_faena mf,
       			                    config_equipo_mantencion cem 
  			            Where mf.habilitado = 1 and cem.id_configequipo_mantencion = bm.id_configequipo_mantencion 
  			            And cem.id_mantencion  = mf.id_mantencion 
  			            Group By bm.idconfig_turno_mantencion ,cem.id_mantencion) aux
  			            On  aux.id_mantencion = ctm.id_mantencion And aux.id_turno = ctm.idconfig_turno_mantencion 
                        Where ctm.id_mantencion = " . $id_mantencion_faena.
                        " Group By ctm.id_mantencion,ctm.Id_turno Order By 1 Asc";
        
        $query = $this->db->query($select);
        
        return $query->result_array(); 


    }
    
    function get_all_view_mantencion_detalle_avance ($id_mantencion_faena)
    {
       
        $select = "Select Distinct
                        bm.Id_folio,
                        ctm.Id_Turno As Id_Turno,
                        act.nombre_actividad ,
                        bm.fecha_trabajo,
                        bm.hora_trabajo ,
                        bm.hora_fin,
                        IF(TIMEDIFF( bm.hora_fin, bm.hora_trabajo ) < 0, TIME_FORMAT(0 - TIMEDIFF(date_format(concat('2020-01-01 ', bm.hora_trabajo), '%Y-%m-%d %H:%i:%s'), date_format(concat('2020-01-02 ', bm.hora_fin), '%Y-%m-%d %H:%i:%s')), '%T'), TIMEDIFF(bm.hora_fin, bm.hora_trabajo )) As horas_actividad,
                        IF(TIMEDIFF( bm.hora_fin, bm.hora_trabajo ) < 0,TIME_FORMAT(0-TIMEDIFF( bm.hora_fin, bm.hora_trabajo ),'%T'),TIMEDIFF( bm.hora_fin, bm.hora_trabajo )) As horas_actividad_old,
                        MINUTE(TIMEDIFF(bm.hora_fin, bm.hora_trabajo)) As horas_actividad_minutos,
                        cat.nombre_categoria,
                        bm.comentario_trabajo,
                        cem.nombre_pieza_fictisia as Pieza, 
                        if(bm.cantidad_piezas_desmontar_real=-1,0,bm.cantidad_piezas_desmontar_real) as botada,
                        if(bm.cantidad_piezas_montar_real=-1,0,bm.cantidad_piezas_montar_real) as montaje
                        FROM    bitacora_mantencion bm , 
                                mantencion_faena mf ,
                                config_equipo_mantencion cem , 
                                config_turno_mantencion ctm ,
                                componente_piezaequipo cp ,
                                equipo e,
                                usuario u,
                                cliente c ,
                                actividad act,
                                categoria cat
                Where mf.habilitado = 1 and cem.Id_configequipo_mantencion = bm.id_configequipo_mantencion 
                And cp.id_componente_pieza_equipo = cem.id_componente_pieza_equipo
                And ctm.idconfig_turno_Mantencion  = bm.idconfig_turno_mantencion
                And e.id_equipo  = cem.Id_equipo
                And mf.id_mantencion = cem.id_mantencion
                And act.id_actividad = bm.id_actividad 
                And cat.id_categoria = bm.id_categoria 
                And u.id_usuario = mf.id_usuario 
                And c.id_cliente = u.id_cliente
                And bm.cantidad_piezas_desmontar_real != -1 and bm.cantidad_piezas_desmontar_real != 0
                And mf.id_mantencion = " . $id_mantencion_faena.
                
                " Union all
                
                Select Distinct
                        bm.Id_folio,
                        ctm.Id_Turno As Id_Turno,
                        act.nombre_actividad ,
                        bm.fecha_trabajo,
                        bm.hora_trabajo ,
                        bm.hora_fin,
                        IF(TIMEDIFF( bm.hora_fin, bm.hora_trabajo ) < 0, TIME_FORMAT(0 - TIMEDIFF(date_format(concat('2020-01-01 ', bm.hora_trabajo), '%Y-%m-%d %H:%i:%s'), date_format(concat('2020-01-02 ', bm.hora_fin), '%Y-%m-%d %H:%i:%s')), '%T'), TIMEDIFF(bm.hora_fin, bm.hora_trabajo )) As horas_actividad,
                        IF(TIMEDIFF( bm.hora_fin, bm.hora_trabajo ) < 0,TIME_FORMAT(0-TIMEDIFF( bm.hora_fin, bm.hora_trabajo ),'%T'),TIMEDIFF( bm.hora_fin, bm.hora_trabajo )) As horas_actividad_old,
                        MINUTE(TIMEDIFF(bm.hora_fin, bm.hora_trabajo)) As horas_actividad_minutos,
                        cat.nombre_categoria,
                        bm.comentario_trabajo,
                        cem.nombre_pieza_fictisia as Pieza, 
                        if(bm.cantidad_piezas_desmontar_real=-1,0,bm.cantidad_piezas_desmontar_real) as botada,
                        if(bm.cantidad_piezas_montar_real=-1,0,bm.cantidad_piezas_montar_real) as montaje
                        FROM    bitacora_mantencion bm , 
                                mantencion_faena mf ,
                                config_equipo_mantencion cem , 
                                config_turno_mantencion ctm ,
                                componente_piezaequipo cp ,
                                equipo e,
                                usuario u,
                                cliente c ,
                                actividad act,
                                categoria cat
                Where cem.Id_configequipo_mantencion = bm.id_configequipo_mantencion 
                And cp.id_componente_pieza_equipo = cem.id_componente_pieza_equipo
                And ctm.idconfig_turno_Mantencion  = bm.idconfig_turno_mantencion
                And e.id_equipo  = cem.Id_equipo
                And mf.id_mantencion = cem.id_mantencion
                And act.id_actividad = bm.id_actividad 
                And cat.id_categoria = bm.id_categoria 
                And u.id_usuario = mf.id_usuario 
                And c.id_cliente = u.id_cliente
                And bm.cantidad_piezas_montar_real != -1 and bm.cantidad_piezas_montar_real != 0
                And mf.habilitado = 1  
                And mf.id_mantencion = " . $id_mantencion_faena.
                
                " Union all
                
                Select Distinct
                        bm.Id_folio,
                        ctm.Id_Turno As Id_Turno,
                        act.nombre_actividad ,
                        bm.fecha_trabajo,
                        bm.hora_trabajo ,
                        bm.hora_fin,
                        IF(TIMEDIFF( bm.hora_fin, bm.hora_trabajo ) < 0, TIME_FORMAT(0 - TIMEDIFF(date_format(concat('2020-01-01 ', bm.hora_trabajo), '%Y-%m-%d %H:%i:%s'), date_format(concat('2020-01-02 ', bm.hora_fin), '%Y-%m-%d %H:%i:%s')), '%T'), TIMEDIFF(bm.hora_fin, bm.hora_trabajo )) As horas_actividad,
                        IF(TIMEDIFF( bm.hora_fin, bm.hora_trabajo ) < 0,TIME_FORMAT(0-TIMEDIFF( bm.hora_fin, bm.hora_trabajo ),'%T'),TIMEDIFF( bm.hora_fin, bm.hora_trabajo )) As horas_actividad_old,
                        MINUTE(TIMEDIFF(bm.hora_fin, bm.hora_trabajo)) As horas_actividad_minutos,
                        cat.nombre_categoria,
                        bm.comentario_trabajo,
                        'Actividades de Gestión' as Pieza, 
                        if(bm.cantidad_piezas_desmontar_real=-1,0,bm.cantidad_piezas_desmontar_real) as botada,
                        if(bm.cantidad_piezas_montar_real=-1,0,bm.cantidad_piezas_montar_real) as montaje
                        FROM    bitacora_mantencion bm , 
                                mantencion_faena mf ,
                                config_equipo_mantencion cem , 
                                config_turno_mantencion ctm ,
                                componente_piezaequipo cp ,
                                equipo e,
                                usuario u,
                                cliente c ,
                                actividad act,
                                categoria cat
                Where cem.Id_configequipo_mantencion = bm.id_configequipo_mantencion 
                And cp.id_componente_pieza_equipo = cem.id_componente_pieza_equipo
                And ctm.idconfig_turno_Mantencion  = bm.idconfig_turno_mantencion
                And e.id_equipo  = cem.Id_equipo
                And mf.id_mantencion = cem.id_mantencion
                And act.id_actividad = bm.id_actividad 
                And cat.id_categoria = bm.id_categoria 
                And u.id_usuario = mf.id_usuario 
                And c.id_cliente = u.id_cliente
                And act.id_actividad not in (107,110)
                And mf.habilitado = 1
                And mf.id_mantencion = " . $id_mantencion_faena.
                
                " Order By 2,1,5 asc";
        
        $query = $this->db->query($select);
        
        return $query->result_array(); 


    }
    
    
    function get_all_view_mantencion_detalle_excel ($id_mantencion_faena)
    {
       
        $select = "Select 
                    bm.id_folio as id_registro_avance,
                    mf.nombre_mantencion ,
                    mf.fecha_inicio,
                    mf.fecha_termino ,
                    ctm.Id_Turno As Id_Turno,
                    act.nombre_actividad ,
                    bm.fecha_proceso as fecha_ingreso_avance,
                    bm.hora_trabajo ,
                    bm.hora_fin,
                    TIMEDIFF(bm.hora_fin, bm.hora_trabajo) As horas_actividad,
                    f2.nombre_faena ,
                    e.nombre_equipo ,
                    cp.nombre_componente As nombre_real,
                    cem.nombre_pieza_fictisia ,
                    cat.nombre_categoria,
                    bm.comentario_trabajo,
                    if(bm.cantidad_piezas_desmontar_real=-1,0,bm.cantidad_piezas_desmontar_real) as cantidad_piezas_desmontar_real ,
                    if(bm.cantidad_piezas_montar_real=-1,0,bm.cantidad_piezas_montar_real) as cantidad_piezas_desmontar_real
                        FROM    bitacora_mantencion bm , 
                                mantencion_faena mf ,
                                config_equipo_mantencion cem , 
                                config_turno_mantencion ctm ,
                                componente_piezaequipo cp ,
                                equipo e,
                                usuario u,
                                cliente c ,
                                actividad act,
                                categoria cat,
                                faena f2 
                Where cem.Id_configequipo_mantencion = bm.id_configequipo_mantencion 
                And cp.id_componente_pieza_equipo = cem.id_componente_pieza_equipo
                And ctm.idconfig_turno_Mantencion  = bm.idconfig_turno_mantencion
                And e.id_equipo  = cem.Id_equipo
                And mf.id_mantencion = cem.id_mantencion
                And act.id_actividad = bm.id_actividad 
                And cat.id_categoria = bm.id_categoria 
                And u.id_usuario = mf.id_usuario 
                And c.id_cliente = u.id_cliente
                And f2.id_faena  = mf.id_faena 
                And mf.habilitado = 1 
                And mf.id_mantencion = " . $id_mantencion_faena.
                " Order By 1 Desc";
        
        $query = $this->db->query($select);
        
        return $query->result_array(); 


    }
    
    
        function get_all_view_ultimo_turno ($id_mantencion_faena)
    {
       
        $select = "Select 
                    Distinct ctm.Id_turno,
                    ifnull(ctm.cantidad_movimientos_porturno,0) As total_movimientos_turno_planificado,
                    ifnull(aux.total_movimientos_turno_real,0) As total_movimientos_turno_real,
                    aux2.Minima_Hora_Trabajo,
                    total_hora_inicio (ctm.id_mantencion) As hora_minima_proyecto,
                    ifnull(total_ultimo_turno (ctm.id_mantencion, 'A' ,ctm.Id_turno),0) As total_acumulado_turno_planificado,
                    ifnull(total_ultimo_turno (ctm.id_mantencion, 'A' ,ctm.Id_turno) / total_mantencion (ctm.id_mantencion, 'P'),0) As total_avance_acumulado_planificado
                    From config_turno_mantencion ctm
                        Left Join (Select 
				                    bm.idconfig_turno_mantencion As Id_turno,
				                    cem.id_mantencion,
				                    Sum(if(cantidad_piezas_desmontar_real=-1,0,cantidad_piezas_desmontar_real)) + Sum(if(cantidad_piezas_montar_real=-1,0,cantidad_piezas_montar_real)) As total_movimientos_turno_real
		                            From bitacora_mantencion bm,
       			                    mantencion_faena mf,
       			                    config_equipo_mantencion cem 
  			            Where mf.habilitado = 1 and cem.id_configequipo_mantencion = bm.id_configequipo_mantencion 
  			            And cem.id_mantencion  = mf.id_mantencion 
  			            Group By bm.idconfig_turno_mantencion ,cem.id_mantencion) aux
  			            On  aux.id_mantencion = ctm.id_mantencion And aux.id_turno = ctm.idconfig_turno_mantencion 
                        
  			            Inner Join (Select 
				                    Max(bm.idconfig_turno_mantencion) As Id_turno, min(bm.hora_trabajo) as Minima_Hora_Trabajo, cem.id_mantencion From bitacora_mantencion bm,
       			                    mantencion_faena mf,
       			                    config_equipo_mantencion cem 
  			            Where mf.habilitado = 1 and cem.id_configequipo_mantencion = bm.id_configequipo_mantencion 
  			            And cem.id_mantencion  = mf.id_mantencion
  			            Group By cem.id_mantencion) aux2
  			            on aux2.id_mantencion = ctm.id_mantencion And aux2.id_turno = ctm.idconfig_turno_mantencion
  			            Where ctm.id_mantencion = " . $id_mantencion_faena.
                        " Group By ctm.id_mantencion,ctm.Id_turno Order By 1 Asc";

        $query = $this->db->query($select);
        
        return $query->result_array(); 

    }
    
}
