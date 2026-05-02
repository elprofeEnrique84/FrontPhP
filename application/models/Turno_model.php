<?php

class Turno_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get turno by id_turno
     */
    function get_turno($id_turno)
    {
        return $this->db->get_where('turno',array('id_turno'=>$id_turno))->row_array();
    }
    
    /*
     * Get all turno count
     */
    function get_all_turno_count()
    {
        $this->db->from('turno');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all turno
     */
    function get_all_turno($params = array())
    {
        $this->db->order_by('id_turno', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('turno')->result_array();
    }
        
    /*
     * function to add new turno
     */
    function add_turno($params)
    {
        $this->db->insert('turno',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update turno
     */
    function update_turno($id_turno,$params)
    {
        $this->db->where('id_turno',$id_turno);
        return $this->db->update('turno',$params);
    }
    
    /*
     * function to delete turno
     */
    function delete_turno($id_turno)
    {
        return $this->db->delete('turno',array('id_turno'=>$id_turno));
    }
}
