<?php

class Estado_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get estado by id_estado
     */
    function get_estado($id_estado)
    {
        return $this->db->get_where('estado',array('id_estado'=>$id_estado))->row_array();
    }
    
    /*
     * Get all estado count
     */
    function get_all_estado_count()
    {
        $this->db->from('estado');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all estado
     */
    function get_all_estado($params = array())
    {
        $this->db->order_by('id_estado', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('estado')->result_array();
    }
        
    /*
     * function to add new estado
     */
    function add_estado($params)
    {
        $this->db->insert('estado',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update estado
     */
    function update_estado($id_estado,$params)
    {
        $this->db->where('id_estado',$id_estado);
        return $this->db->update('estado',$params);
    }
    
    /*
     * function to delete estado
     */
    function delete_estado($id_estado)
    {
        return $this->db->delete('estado',array('id_estado'=>$id_estado));
    }
}
