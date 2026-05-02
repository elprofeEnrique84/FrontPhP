<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth_model extends CI_Model {
	public function login($user, $pass) {
  
		/*$query = $this->db->query("select u.username,p.id_perfil,p.nombre,
		(select c.nombre from cliente c where c.id_cliente=u.id_cliente) nom_cliente 
		from useradmin u, perfil p 
		where u.habilitado=1 and u.username='".$user."' and u.password='".sha1($pass)."' and u.id_perfil=p.id_perfil limit 1");*/
		 
		$query = $this->db->query("select u.id_usuario,u.id_perfil,p.nombre_perfil,u.nombre_usuario,u.id_cliente, u.area,u.email_usuario
		from usuario u, perfil p 
		where u.mca_habilitada='S' and u.email_usuario='".$user."' and u.password='".$pass."' and u.id_perfil=p.id_perfil limit 1");


		//$query = $this->db->get();

		if ($query->num_rows() == 1) {
			return $query->result();
		} else {
			return false;
		}

	}
}
