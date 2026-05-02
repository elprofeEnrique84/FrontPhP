<?php

class Dashboard_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
    }

    function get_all_mantencion_faena_count()
    {
        $this->db->from('mantencion_faena');
        return $this->db->count_all_results();
    }
    
    function get_all_mantencion_faena_dashboard($params = array(), $id_cliente, $id_perfil )
    {
        $this->db->order_by('mf.id_mantencion', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        
        $this->db->select('mf.id_mantencion,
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
        $this->db->from('mantencion_faena mf, equipo e, usuario u, estado es, tipo_planta p, faena f, cliente c'); 

        if ($this->session->userdata('id_perfil')==1) { 
            $this->db->where('mf.habilitado = 1 and mf.id_equipo=e.id_equipo and mf.id_usuario=u.id_usuario and mf.id_estado=es.id_estado and mf.id_tipo_planta=p.id_tipo_planta and mf.id_faena=f.id_faena
            And c.id_cliente = u.id_cliente 
            And mf.id_estado in (3,4,5,6,7,8,9) ');
        }else{
            $this->db->where('mf.habilitado = 1 and mf.id_equipo=e.id_equipo and mf.id_usuario=u.id_usuario and mf.id_estado=es.id_estado and mf.id_tipo_planta=p.id_tipo_planta and mf.id_faena=f.id_faena
            And c.id_cliente = u.id_cliente 
            And mf.id_estado in (3,4,5,6,7,8,9) And c.id_cliente = '. $id_cliente);
        }   
        
        $query = $this->db->get();
        return $query->result_array(); 

         
        /*$select = "select  
            mf.id_mantencion,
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
            mf.hora_termino
            from mantencion_faena mf, equipo e, usuario u, estado es, tipo_planta p, faena f, cliente c 
            where mf.id_equipo=e.id_equipo and mf.id_usuario=u.id_usuario and mf.id_estado=es.id_estado and mf.id_tipo_planta=p.id_tipo_planta and mf.id_faena=f.id_faena
            And c.id_cliente = u.id_cliente 
            And mf.id_estado in (3,4,5,6,7,8,9) ";
            

        if ($this->session->userdata('id_perfil')==1) { 
            $select .= "order by mf.id_mantencion desc"; 
        }else{
            $select .= "And c.id_cliente = " . $id_cliente . "
            order by mf.id_mantencion desc"; 
        }    
        
        $query = $this->db->query($select);

        return $query->result_array(); */
    }
    
    function get_all_mantencion_faena_dashboard_atrasados($params = array(), $id_cliente, $id_perfil )
    {
        /*$this->db->order_by('id_mantencion', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('mantencion_faena')->result_array();*/
        
        //$id_cliente = $this->session->userdata('id_cliente');
        
        $select = "select  
            mf.id_mantencion,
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
            mf.hora_termino
            from mantencion_faena mf, equipo e, usuario u, estado es, tipo_planta p, faena f, cliente c 
            where mf.habilitado = 1 and mf.id_equipo=e.id_equipo and mf.id_usuario=u.id_usuario and mf.id_estado=es.id_estado and mf.id_tipo_planta=p.id_tipo_planta and mf.id_faena=f.id_faena
            And c.id_cliente = u.id_cliente
            And mf.id_estado in (4,7) ";

        if ($this->session->userdata('id_perfil')==1) { 
            $select .= "order by mf.id_mantencion desc"; 
        }else{
            $select .= "And c.id_cliente = " . $id_cliente . "
            order by mf.id_mantencion desc"; 
        }
        
        $query = $this->db->query($select);

        return $query->result_array(); 
    }
    
    
        function get_all_mantencion_faena_dashboard_desviados($params = array(), $id_cliente, $id_perfil )
    {
        /*$this->db->order_by('id_mantencion', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('mantencion_faena')->result_array();*/
        
        //$id_cliente = $this->session->userdata('id_cliente');
        
        $select = "select  
            mf.id_mantencion,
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
            mf.hora_termino
            from mantencion_faena mf, equipo e, usuario u, estado es, tipo_planta p, faena f, cliente c 
            where mf.habilitado = 1 and mf.id_equipo=e.id_equipo and mf.id_usuario=u.id_usuario and mf.id_estado=es.id_estado and mf.id_tipo_planta=p.id_tipo_planta and mf.id_faena=f.id_faena
            And c.id_cliente = u.id_cliente
            And mf.id_estado in (5) ";

        if ($this->session->userdata('id_perfil')==1) { 
            $select .= "order by mf.id_mantencion desc"; 
        }else{
            $select .= "And c.id_cliente = " . $id_cliente . "
            order by mf.id_mantencion desc"; 
        }
        
        $query = $this->db->query($select);

        return $query->result_array(); 
    }
    
     function get_all_mantencion_faena_dashboard_planificados($params = array(), $id_cliente, $id_perfil )
    {
        /*$this->db->order_by('id_mantencion', 'desc');
        if(isset($params) && !empty($params))
        {
            $this->db->limit($params['limit'], $params['offset']);
        }
        return $this->db->get('mantencion_faena')->result_array();*/
        
        //$id_cliente = $this->session->userdata('id_cliente'); 
        
        $select = "select  
            mf.id_mantencion,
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
            mf.hora_termino
            from mantencion_faena mf, equipo e, usuario u, estado es, tipo_planta p, faena f, cliente c 
            where mf.habilitado = 1 and mf.id_equipo=e.id_equipo and mf.id_usuario=u.id_usuario and mf.id_estado=es.id_estado and mf.id_tipo_planta=p.id_tipo_planta and mf.id_faena=f.id_faena
            And c.id_cliente = u.id_cliente
            And mf.id_estado in (2) "; 

        if ($this->session->userdata('id_perfil')==1) { 
            $select .= "order by mf.id_mantencion desc"; 
        }else{
            $select .= "And c.id_cliente = " . $id_cliente . "
            order by mf.id_mantencion desc"; 
        }
        
        
        $query = $this->db->query($select);

        return $query->result_array(); 
    }
        
 
}
