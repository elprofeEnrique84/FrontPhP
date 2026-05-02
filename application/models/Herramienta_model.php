<?php

class Herramienta_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get herramienta by id_herramienta
     */
    function get_herramienta($id_herramienta)
    {
        return $this->db->get_where('herramienta',array('id_herramienta'=>$id_herramienta))->row_array();
    }
    
    /*
     * Get all herramienta count
     */
    function get_all_herramienta_count()
    {
        $this->db->from('herramienta');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all herramienta
     */
    function get_all_herramienta($params = array())
    {
        $this->db->order_by('id_herramienta', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('herramienta')->result_array();
    }
        
    /*
     * function to add new herramienta
     */
    function add_herramienta($params)
    {
        $this->db->insert('herramienta',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update herramienta
     */
    function update_herramienta($id_herramienta,$params)
    {
        $this->db->where('id_herramienta',$id_herramienta);
        return $this->db->update('herramienta',$params);
    }
    
    /*
     * function to delete herramienta
     */
    function delete_herramienta($id_herramienta)
    {
        return $this->db->delete('herramienta',array('id_herramienta'=>$id_herramienta));
    }
}
