<?php

class Planta_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get planta by id_planta
     */
    function get_planta($id_tipo_planta)
    {
        return $this->db->get_where('tipo_planta',array('id_tipo_planta'=>$id_tipo_planta))->row_array();
    }
    
    /*
     * Get all planta count
     */
    function get_all_planta_count()
    {
        $this->db->from('tipo_planta');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all planta
     */
    function get_all_planta($params = array())
    {
        $this->db->order_by('id_tipo_planta', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('tipo_planta')->result_array();
    }
        
    /*
     * function to add new planta
     */
    function add_planta($params)
    {
        $this->db->insert('tipo_planta',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update planta
     */
    function update_planta($id_tipo_planta,$params)
    {
        $this->db->where('id_tipo_planta',$id_tipo_planta);
        return $this->db->update('tipo_planta',$params);
    }
    
    /*
     * function to delete planta
     */
    function delete_planta($id_planta)
    {
        return $this->db->delete('tipo_planta',array('id_tipo_planta'=>$id_planta));
    }
}
