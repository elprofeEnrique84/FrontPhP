<?php

class Componentepiezaequipo_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get componentepiezaequipo by id_componente_pieza_equipo
     */
    function get_componentepiezaequipo($id_componente_pieza_equipo)
    {
        return $this->db->get_where('componente_piezaequipo',array('id_componente_pieza_equipo'=>$id_componente_pieza_equipo))->row_array();
    }
    
    /*
     * Get all componentepiezaequipo count
     */
    function get_all_componentepiezaequipo_count()
    {
        $this->db->from('componente_piezaequipo');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all componentepiezaequipo
     */
    function get_all_componentepiezaequipo($params = array())
    {
        $this->db->order_by('id_componente_pieza_equipo', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        
        $this->db->select('a.id_componente_pieza_equipo,
                e.id_equipo as id_equipo,
                e.nombre_equipo,
                i.idubicacion_equipo,
                i.ubicacion_equipo,
                a.nombre_componente,
                a.cantidad_piezas');
                
        $this->db->from('componente_piezaequipo a, equipo e , ubicacion_equipo i'); 
        $this->db->where('a.id_equipo=e.id_equipo And i.idubicacion_equipo = a.idubicacion_equipo');

        $query = $this->db->get();
       
        return $query->result_array(); 
    }
        
    /*
     * function to add new componentepiezaequipo
     */
    function add_componentepiezaequipo($params)
    {
        $this->db->insert('componente_piezaequipo',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update componentepiezaequipo
     */
    function update_componentepiezaequipo($id_componente_pieza_equipo,$params)
    {
        $this->db->where('id_componente_pieza_equipo',$id_componente_pieza_equipo);
        return $this->db->update('componente_piezaequipo',$params);
    }
    
    /*
     * function to delete componentepiezaequipo
     */
    function delete_componentepiezaequipo($id_componente_pieza_equipo)
    {
        return $this->db->delete('componente_piezaequipo',array('id_componente_pieza_equipo'=>$id_componente_pieza_equipo));
    }
}
