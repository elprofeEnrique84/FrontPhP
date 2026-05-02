<?php

class Sub_menu_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get sub_menu by id_sub_menu
     */
    function get_sub_menu($id_sub_menu)
    {
        return $this->db->get_where('sub_menu',array('id_sub_menu'=>$id_sub_menu))->row_array();
    }
    
    /*
     * Get all sub_menu count
     */
    function get_all_sub_menu_count()
    {
        $this->db->from('sub_menu');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all sub_menu
     */
    function get_all_sub_menu($params = array())
    {
        $this->db->order_by('id_sub_menu', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('sub_menu')->result_array();
    }
        
    /*
     * function to add new sub_menu
     */
    function add_sub_menu($params)
    {
        $this->db->insert('sub_menu',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update sub_menu
     */
    function update_sub_menu($id_sub_menu,$params)
    {
        $this->db->where('id_sub_menu',$id_sub_menu);
        return $this->db->update('sub_menu',$params);
    }
    
    /*
     * function to delete sub_menu
     */
    function delete_sub_menu($id_sub_menu)
    {
        return $this->db->delete('sub_menu',array('id_sub_menu'=>$id_sub_menu));
    }
}
