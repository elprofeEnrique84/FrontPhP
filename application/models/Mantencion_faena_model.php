<?php

class Mantencion_faena_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get mantencion_faena by id_mantencion
     */
    function get_mantencion_faena($id_mantencion)
    {
        return $this->db->get_where('mantencion_faena',array('id_mantencion'=>$id_mantencion))->row_array();
    }
    
    /*
     * Get all mantencion_faena count
     */
    function get_all_mantencion_faena_count()
    {
        $this->db->from('mantencion_faena');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all mantencion_faena
     */
    function get_all_mantencion_faena($params = array())
    {
        $this->db->order_by('id_mantencion', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
    
        $this->db->select(' mf.id_mantencion,
                            mf.nombre_mantencion,
                            e.nombre_equipo as id_equipo,
                            u.nombre_usuario as id_usuario,
                            es.nombre_estado as id_estado,
                            p.id_tipo_planta as id_planta,
                            p.tipo_planta,
                            f.nombre_faena as id_faena,
                            mf.hora_mantencion_inicial,
                            mf.fecha_inicio,
                            mf.hora_inicio,
                            mf.fecha_termino,
                            mf.hora_termino');
                            
        $this->db->from('mantencion_faena mf , equipo e , usuario u, estado es, tipo_planta p , faena f'); 
        $this->db->where('mf.habilitado = 1 and mf.id_equipo=e.id_equipo and mf.id_usuario=u.id_usuario and mf.id_estado=es.id_estado and mf.id_tipo_planta=p.id_tipo_planta and mf.id_faena=f.id_faena');
        $query = $this->db->get();
        
       return $query->result_array(); 

    }
            
    /*
     * function to add new mantencion_faena
     */
    function add_mantencion_faena($params)
    {
        $this->db->insert('mantencion_faena',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update mantencion_faena
     */
    function update_mantencion_faena($id_mantencion,$params)
    {
        $this->db->where('id_mantencion',$id_mantencion);
        return $this->db->update('mantencion_faena',$params);
    }
    
    /*
     * function to delete mantencion_faena
     */
    function delete_mantencion_faena($id_mantencion)
    {
        //return $this->db->delete('mantencion_faena',array('id_mantencion'=>$id_mantencion));
        $this->db->where('id_mantencion',$id_mantencion);
        $params = array('habilitado' => 0);
        return $this->db->update('mantencion_faena',$params);
    }



    /*
     * Get all get_all_addmantencion_equipo
     */
    function get_all_addmantencion_equipo($id_equipo)
    {
        /*$this->db->order_by('id_mantencion', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('mantencion_faena')->result_array();*/

        $query = $this->db->query("Select e.id_equipo, e.nombre_equipo, ue.idubicacion_equipo, ue.ubicacion_equipo, cp.id_componente_pieza_equipo, cp.nombre_componente FROM equipo e, componente_piezaequipo cp, ubicacion_equipo ue Where e.id_equipo = ".$id_equipo." And e.id_equipo = cp.id_equipo And cp.idubicacion_equipo = ue.idubicacion_equipo order by ue.ubicacion_equipo, cp.nombre_componente");

        return $query->result_array(); 
    }


}
