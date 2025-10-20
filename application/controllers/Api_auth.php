<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Api_auth extends MY_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->model('User_model');
		$this->load->library('session');
	}

	//login method
	public function login()
	{
		$raw_input = json_decode($this->input->raw_input_stream, true);
		if ($raw_input) {
			$_POST = $raw_input;
		}

		$this->load->library('form_validation');
		$this->form_validation->set_rules('username', 'Username', 'required');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() == FALSE) {
			return $this->output
				->set_content_type('application/json')
				->set_status_header(400)
				->set_output(json_encode(['error' => strip_tags(validation_errors())]));
		}

		$username = $this->input->post('username');
		$password = $this->input->post('password');

		$user = $this->User_model->get_by_username($username);

		if ($user && password_verify($password, $user->password)) {
			$this->session->set_userdata([
				'user_id' => $user->id,
				'username' => $user->username,
				'role' => $user->role
			]);
			return $this->output
				->set_content_type('application/json')
				->set_output(json_encode([
					'message' => 'Login successful',
					'user' => [
						'id' => $user->id,
						'username' => $user->username,
						'role' => $user->role
					]
				]));
		} else {
			return $this->output
				->set_content_type('application/json')
				->set_status_header(401)
				->set_output(json_encode(['error' => 'Invalid credentials']));
		}
	}

	//logout method
	public function logout()
	{
		$this->session->unset_userdata('user_id');
		return $this->output
			->set_content_type('application/json')
			->set_output(json_encode(['message' => 'Logout successful']));
	}
}
