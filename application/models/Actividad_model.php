<?php

class Actividad_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get actividad by id_actividad
     */
    function get_actividad($id_actividad)
    {
        return $this->db->get_where('actividad',array('id_actividad'=>$id_actividad))->row_array();
    }
    
    /*
     * Get all actividad count
     */
    function get_all_actividad_count()
    {
        $this->db->from('actividad');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all actividad
     */
    function get_all_actividad($params = array())
    {
        $this->db->order_by('nombre_actividad', 'Asc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('actividad')->result_array();
    }
        
    /*
     * function to add new actividad
     */
    function add_actividad($params)
    {
        $this->db->insert('actividad',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update actividad
     */
    function update_actividad($id_actividad,$params)
    {
        $this->db->where('id_actividad',$id_actividad);
        return $this->db->update('actividad',$params);
    }
    
    /*
     * function to delete actividad
     */
    function delete_actividad($id_actividad)
    {
        return $this->db->delete('actividad',array('id_actividad'=>$id_actividad));
    }
}
