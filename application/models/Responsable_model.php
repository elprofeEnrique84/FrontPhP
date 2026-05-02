<?php

class Responsable_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get responsable by id_responsable
     */
    function get_responsable($id_responsable)
    {
        return $this->db->get_where('responsable',array('id_responsable'=>$id_responsable))->row_array();
    }
    
    /*
     * Get all responsable count
     */
    function get_all_responsable_count()
    {
        $this->db->from('responsable');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all responsable
     */
    function get_all_responsable($params = array())
    {
        $this->db->order_by('id_responsable', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('responsable')->result_array();
    }
        
    /*
     * function to add new responsable
     */
    function add_responsable($params)
    {
        $this->db->insert('responsable',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update responsable
     */
    function update_responsable($id_responsable,$params)
    {
        $this->db->where('id_responsable',$id_responsable);
        return $this->db->update('responsable',$params);
    }
    
    /*
     * function to delete responsable
     */
    function delete_responsable($id_responsable)
    {
        return $this->db->delete('responsable',array('id_responsable'=>$id_responsable));
    }
}
