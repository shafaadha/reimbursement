<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Log_model extends CI_Model {

	//insert log entry
	public function insert_log($action, $description, $user_id) {
		$data = array(
			'action' => $action,
			'description' => $description,
			'user_id' => $user_id,
			'timestamp' => date('Y-m-d H:i:s')
		);
		return $this->db->insert('logs', $data);
	}

}
