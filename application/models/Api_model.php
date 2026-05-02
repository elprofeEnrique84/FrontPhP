<?php

class Api_model extends CI_Model
{

  public function login_user($email, $pass)
  {
    $this->db->select('*');
    $this->db->from('usuario');
    $this->db->where("email_usuario", $email);
    $this->db->where("password", $pass);

    if ($query = $this->db->get()) {
      return $query->row_array();
    } else {
      return false;
    }
  } 



  
  function get_all_actividad_count()
  {
    $this->db->from('actividad');
    return $this->db->count_all_results();
  }


  function get_all_actividad( )
  {
    return $this->db->get('actividad')->result_array();
  }

  

}
