<?php

class Faena_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get faena by id_faena
     */
    function get_faena($id_faena)
    {
        return $this->db->get_where('faena',array('id_faena'=>$id_faena))->row_array();
    }
    
    /*
     * Get all faena count
     */
    function get_all_faena_count()
    {
        $this->db->from('faena');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all faena
     */
    function get_all_faena($params = array())
    {
        $this->db->order_by('id_faena', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('faena')->result_array();
    }
        
    /*
     * function to add new faena
     */
    function add_faena($params)
    {
        $this->db->insert('faena',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update faena
     */
    function update_faena($id_faena,$params)
    {
        $this->db->where('id_faena',$id_faena);
        return $this->db->update('faena',$params);
    }
    
    /*
     * function to delete faena
     */
    function delete_faena($id_faena)
    {
        return $this->db->delete('faena',array('id_faena'=>$id_faena));
    }
}
