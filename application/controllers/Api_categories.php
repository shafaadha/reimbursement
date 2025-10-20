<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api_categories extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Category_model');
	}

	//get all categories
	public function index()
	{
		$categories = $this->Category_model->all();
		$this->output
			->set_content_type('application/json')
			->set_output(json_encode($categories));
	}
}
