<?php

class Config_equipo_mantencion_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get config_equipo_mantencion by Id_configequipo_mantencion
     */
    function get_config_equipo_mantencion($Id_configequipo_mantencion)
    {
        return $this->db->get_where('config_equipo_mantencion',array('Id_configequipo_mantencion'=>$Id_configequipo_mantencion))->row_array();
    }
    
    /*
     * Get all config_equipo_mantencion count
     */
    function get_all_config_equipo_mantencion_count()
    {
        $this->db->from('config_equipo_mantencion');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all config_equipo_mantencion
     */
    function get_all_config_equipo_mantencion($params = array())
    {
        /*$this->db->order_by('Id_configequipo_mantencion', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('config_equipo_mantencion')->result_array();*/

        $query = $this->db->query("select 
            cem.Id_configequipo_mantencion,
            e.nombre_equipo as Id_equipo,
            cpe.nombre_componente as Id_componente_pieza_equipo,
            mf.nombre_mantencion as id_mantencion,
            cem.nombre_pieza_fictisia,
            cem.cantidad_piezas_desmontar,
            cem.cantidad_piezas_montar
            from config_equipo_mantencion cem, equipo e, componente_piezaequipo cpe, mantencion_faena mf
            where cem.Id_equipo=e.Id_equipo and cem.Id_componente_pieza_equipo=cpe.Id_componente_pieza_equipo and cem.id_mantencion=mf.id_mantencion
            order by cem.Id_configequipo_mantencion desc");

        return $query->result_array(); 
    }

    /*
     * Get all config_equipo_mantencion
     */
    function get_all_config_equipo_mantencion_bitacora($id_mantencion)
    {
        /*$this->db->order_by('Id_configequipo_mantencion', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('config_equipo_mantencion')->result_array();*/

        $query = $this->db->query("SELECT id_configequipo_mantencion, nombre_pieza_fictisia, cantidad_piezas_desmontar, cantidad_piezas_montar FROM config_equipo_mantencion WHERE id_mantencion = ".$id_mantencion);

        return $query->result_array(); 
    }
        
    /*
     * function to add new config_equipo_mantencion
     */
    function add_config_equipo_mantencion($params)
    {
        $this->db->insert('config_equipo_mantencion',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update config_equipo_mantencion
     */
    function update_config_equipo_mantencion($Id_configequipo_mantencion,$params)
    {
        $this->db->where('Id_configequipo_mantencion',$Id_configequipo_mantencion);
        return $this->db->update('config_equipo_mantencion',$params);
    }
    
    /*
     * function to delete config_equipo_mantencion
     */
    function delete_config_equipo_mantencion($Id_configequipo_mantencion)
    {
        return $this->db->delete('config_equipo_mantencion',array('Id_configequipo_mantencion'=>$Id_configequipo_mantencion));
    }
}
