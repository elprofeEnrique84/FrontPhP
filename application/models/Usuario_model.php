<?php

class Usuario_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get usuario by id_usuario
     */
    function get_usuario($id_usuario)
    {
        return $this->db->get_where('usuario',array('id_usuario'=>$id_usuario))->row_array();
    }
    
    /*
     * Get all usuario count
     */
    function get_all_usuario_count()
    {
        $this->db->from('usuario');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all usuario
     */
    function get_all_usuario($params = array())
    {
        $this->db->order_by('id_usuario', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        $this->db->select('a.id_usuario,
                                    a.nombre_usuario,
                                    a.fecha_ingreso,
                                    a.email_usuario,
                                    b.id_perfil,
                                    b.nombre_perfil,
                                    c.id_cliente,
                                    c.nombre_cliente,
                                    a.area,
                                    a.mca_habilitada');
        $this->db->from('usuario a , perfil b , cliente c'); 
        $this->db->where('b.id_perfil = a.id_perfil And c.id_cliente = a.id_cliente');
        $query = $this->db->get();
        return $query->result_array(); 

         /*$query = $this->db->query("Select
                                    a.id_usuario,
                                    a.nombre_usuario,
                                    a.fecha_ingreso,
                                    a.email_usuario,
                                    b.id_perfil,
                                    b.nombre_perfil,
                                    c.id_cliente,
                                    c.nombre_cliente,
                                    a.area,
                                    a.mca_habilitada
                                    FROM `usuario` a , perfil b , cliente c
                                    Where b.id_perfil = a.id_perfil
                                    And c.id_cliente = a.id_cliente");
        
        return $query->result_array(); */
    }
        
    /*
     * function to add new usuario
     */
    function add_usuario($params)
    {
        $this->db->insert('usuario',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update usuario
     */
    function update_usuario($id_usuario,$params)
    {
        $this->db->where('id_usuario',$id_usuario);
        return $this->db->update('usuario',$params);
    }
    
    /*
     * function to delete usuario
     */
    function delete_usuario($id_usuario)
    {
        return $this->db->delete('usuario',array('id_usuario'=>$id_usuario));
    }
}
