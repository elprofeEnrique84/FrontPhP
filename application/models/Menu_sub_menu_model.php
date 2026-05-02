<?php

class Menu_sub_menu_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get menu_sub_menu by id_menu
     */
    function get_menu_sub_menu($id_menu)
    {
        return $this->db->get_where('menu_sub_menu',array('id_menu'=>$id_menu))->row_array();
    }
    
    /*
     * Get all menu_sub_menu count
     */
    function get_all_menu_sub_menu_count()
    {
        $this->db->from('menu_sub_menu');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all menu_sub_menu
     */
    function get_all_menu_sub_menu($params = array())
    {
        $this->db->order_by('id_menu', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('menu_sub_menu')->result_array();
    }
        
    /*
     * function to add new menu_sub_menu
     */
    function add_menu_sub_menu($params)
    {
        $this->db->insert('menu_sub_menu',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update menu_sub_menu
     */
    function update_menu_sub_menu($id_menu,$params)
    {
        $this->db->where('id_menu',$id_menu);
        return $this->db->update('menu_sub_menu',$params);
    }
    
    /*
     * function to delete menu_sub_menu
     */
    function delete_menu_sub_menu($id_menu)
    {
        return $this->db->delete('menu_sub_menu',array('id_menu'=>$id_menu));
    }
}
