<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{

	public function __construct()
	{
		parent::__construct();
	}

	public function get_by_username($username)
	{
		return $this->db->get_where('users', ['username' => $username])->row();
	}

	public function verify_password($password, $hash)
	{
		return password_verify($password, $hash);
	}

	public function get_all()
	{
		return $this->db->get('users')->result();
	}
}
