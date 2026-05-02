<?php

class Ubicacion_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get equipo by id_equipo
     */
    function get_ubicacion($idubicacion_equipo)
    {
        return $this->db->get_where('ubicacion_equipo',array('idubicacion_equipo'=>$idubicacion_equipo))->row_array();
    }
    
    /*
     * Get all equipo count
     */
    function get_all_ubicacion_count()
    {
        $this->db->from('ubicacion_equipo');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all equipo
     */
    function get_all_ubicacion($params = array())
    {
        $this->db->order_by('idubicacion_equipo', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('ubicacion_equipo')->result_array();
    }
        
    /*
     * function to add new equipo
     */
    function add_ubicacion($params)
    {
        $this->db->insert('ubicacion_equipo',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update equipo
     */
    function update_ubicacion($id_equipo,$params)
    {
        $this->db->where('idubicacion_equipo',$idubicacion_equipo);
        return $this->db->update('ubicacion_equipo',$params);
    }
    
    /*
     * function to delete equipo
     */
    function delete_ubicacion($idubicacion_equipo)
    {
        return $this->db->delete('ubicacion_equipo',array('id_equipo'=>$id_equipo));
    }
}