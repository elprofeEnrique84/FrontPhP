<?php

class Config_turno_mantencion_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get config_turno_mantencion by idConfig_turno_Mantencion
     */
    function get_config_turno_mantencion($idConfig_turno_Mantencion)
    {
        return $this->db->get_where('config_turno_mantencion',array('idConfig_turno_Mantencion'=>$idConfig_turno_Mantencion))->row_array();
    }
    
    /*
     * Get all config_turno_mantencion count
     */
    function get_all_config_turno_mantencion_count()
    {
        $this->db->from('config_turno_mantencion');
        return $this->db->count_all_results();
    }


    /*
     * Get all config_turno_mantencion
     */
    function get_all_config_turno_bitacora($id_mantencion)
    {
        /*$this->db->order_by('idConfig_turno_Mantencion', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('config_turno_mantencion')->result_array();*/

        $query = $this->db->query("SELECT idconfig_turno_mantencion, concat('Turno ', id_turno) as turno FROM config_turno_mantencion WHERE id_mantencion = ".$id_mantencion);

        return $query->result_array(); 
    }
        
    /*
     * Get all config_turno_mantencion
     */
    function get_all_config_turno_mantencion($params = array())
    {
        /*$this->db->order_by('idConfig_turno_Mantencion', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('config_turno_mantencion')->result_array();*/

        $query = $this->db->query("select 
            ctm.idConfig_turno_Mantencion,
            m.nombre_mantencion as id_mantencion,
            t.nombre_turno as Id_turno,
            ctm.cantidad_movimientos_porturno
            from config_turno_mantencion ctm, mantencion_faena m, turno t
            where ctm.id_mantencion=m.id_mantencion and ctm.Id_turno=t.Id_turno  
            order by ctm.idConfig_turno_Mantencion desc");

        return $query->result_array(); 
    }
        
    /*
     * function to add new config_turno_mantencion
     */
    function add_config_turno_mantencion($params)
    {
        $this->db->insert('config_turno_mantencion',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update config_turno_mantencion
     */
    function update_config_turno_mantencion($idConfig_turno_Mantencion,$params)
    {
        $this->db->where('idConfig_turno_Mantencion',$idConfig_turno_Mantencion);
        return $this->db->update('config_turno_mantencion',$params);
    }
    
    /*
     * function to delete config_turno_mantencion
     */
    function delete_config_turno_mantencion($idConfig_turno_Mantencion)
    {
        return $this->db->delete('config_turno_mantencion',array('idConfig_turno_Mantencion'=>$idConfig_turno_Mantencion));
    }
}
