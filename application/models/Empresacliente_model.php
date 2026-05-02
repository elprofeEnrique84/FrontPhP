<?php

class Empresacliente_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }
    
    /*
     * Get empresacliente by Id_empresacliente
     */
    function get_empresacliente($Id_cliente)
    {
        return $this->db->get_where('cliente',array('Id_cliente'=>$Id_cliente))->row_array();
    }
    
    /*
     * Get all empresacliente count
     */
    function get_all_empresacliente_count()
    {
        $this->db->from('cliente');
        return $this->db->count_all_results();
    }
        
    /*
     * Get all empresacliente
     */
    function get_all_empresacliente($params = array())
    {
        $this->db->order_by('id_cliente', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('cliente')->result_array();
    }
        
    /*
     * function to add new empresacliente
     */
    function add_empresacliente($params)
    {
        $this->db->insert('cliente',$params);
        return $this->db->insert_id();
    }
    
    /*
     * function to update empresacliente
     */
    function update_empresacliente($id_cliente,$params)
    {
        $this->db->where('id_cliente',$id_cliente);
        return $this->db->update('cliente',$params);
    }
    
    /*
     * function to delete empresacliente
     */
    function delete_empresacliente($id_cliente)
    {
        return $this->db->delete('cliente',array('id_cliente'=>$id_cliente));
    }
}
