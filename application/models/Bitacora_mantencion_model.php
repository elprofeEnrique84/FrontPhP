<?php

class Bitacora_mantencion_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get bitacora_mantencion by id_folio
     */
    function get_bitacora_mantencion($id_folio)
    {
        return $this->db->get_where('bitacora_mantencion',array('id_folio'=>$id_folio))->row_array();
    }
    
    /*
     * Get all bitacora_mantencion count
     */
    function get_all_bitacora_mantencion_count()
    {
        $this->db->from('bitacora_mantencion');
        return $this->db->count_all_results();
    }

    function get_hora_fin_bitacora_mantencion($id_mantencion)
    {  
        $this->db->select_max('hora_fin');
        $this->db->from('bitacora_mantencion');
        //$this->db->where('id_mantencion='.$id_mantencion); 
        $this->db->where('id_mantencion='.$id_mantencion.' and fecha_trabajo=(select max(fecha_trabajo) from bitacora_mantencion where id_mantencion='.$id_mantencion.')'); 
        //$this->db->having('max(fecha_trabajo)');
        $this->db->limit(1);
        $query = $this->db->get();
        $fila = $query->row();
        return $fila->hora_fin;
   
    } 
        
    /*                    
     * Get all bitacora_mantencion
     */
    function get_all_bitacora_mantencion($params = array())
    {
        $this->db->order_by('id_folio', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        
        $this->db->select('bm.id_folio,
                                cem.nombre_pieza_fictisia as id_configequipo_mantencion,
                                r.nombre_responsable as id_responsable,
                                a.nombre_actividad as id_actividad,
                                ctn.cantidad_movimientos_porturno as idconfig_turno_mantencion,
                                bm.fecha_proceso,
                                bm.fecha_trabajo,
                                cem.id_mantencion,
                                mf.nombre_mantencion,
                                bm.hora_trabajo,
                                bm.comentario_trabajo,
                                bm.cantidad_piezas_desmontar_real,
                                bm.cantidad_piezas_montar_real');
                                
        $this->db->from('bitacora_mantencion bm, config_equipo_mantencion cem, responsable r, actividad a, config_turno_mantencion ctn, mantencion_faena mf'); 
        $this->db->where('bm.id_configequipo_mantencion=cem.id_configequipo_mantencion and bm.id_responsable=r.id_responsable and bm.id_actividad=a.id_actividad and bm.idconfig_turno_mantencion=ctn.idconfig_turno_mantencion and mf.id_mantencion = cem.id_mantencion');
        
        $query = $this->db->get();
        return $query->result_array(); 
    }
        
    /*
     * function to add new bitacora_mantencion
     */
    function add_bitacora_mantencion($params)
    {
        $this->db->insert('bitacora_mantencion',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update bitacora_mantencion
     */
    function update_bitacora_mantencion($id_folio,$params)
    {
        $this->db->where('id_folio',$id_folio);
        return $this->db->update('bitacora_mantencion',$params);
    }
    
    /*
     * function to delete bitacora_mantencion
     */
    function delete_bitacora_mantencion($id_folio)
    {
        return $this->db->delete('bitacora_mantencion',array('id_folio'=>$id_folio));
    }
}
