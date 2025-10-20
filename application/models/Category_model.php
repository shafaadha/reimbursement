<?php defined('BASEPATH') or exit('No direct script access allowed');
class Category_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	//get all categories
	public function all()
	{
		return $this->db->get('categories')->result();
	}

	//get category by ID
	public function get($id)
	{
		return $this->db->get_where('categories', ['id' => $id])->row();
	}
}
