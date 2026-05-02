<?php

class Perfil_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get perfil by id_perfil
     */
    function get_perfil($id_perfil)
    {
        return $this->db->get_where('perfil',array('id_perfil'=>$id_perfil))->row_array();
    }
    
    /*
     * Get all perfil count
     */
    function get_all_perfil_count()
    {
        $this->db->from('perfil');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all perfil
     */
    function get_all_perfil($params = array())
    {
        $this->db->order_by('id_perfil', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('perfil')->result_array();
    }
        
    /*
     * function to add new perfil
     */
    function add_perfil($params)
    {
        $this->db->insert('perfil',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update perfil
     */
    function update_perfil($id_perfil,$params)
    {
        $this->db->where('id_perfil',$id_perfil);
        return $this->db->update('perfil',$params);
    }
    
    /*
     * function to delete perfil
     */
    function delete_perfil($id_perfil)
    {
        return $this->db->delete('perfil',array('id_perfil'=>$id_perfil));
    }
}
