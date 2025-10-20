<?php defined('BASEPATH') or exit('No direct script access allowed');
class Reimbursement_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}


	public function create($data)
	{
		$this->db->insert('reimbursements', $data);
		return $this->db->insert_id();
	}


	public function getByUser($user_id)
	{
		return $this->db->where('user_id', $user_id)->where('is_deleted', '0')
			->get('reimbursements')
			->result();
	}

	public function get_all()
	{
		return $this->db->get('reimbursements')->result();
	}


	public function get($id)
	{
		return $this->db->get_where('reimbursements', ['id' => $id])->row();
	}


	public function update($id, $data)
	{
		return $this->db->where('id', $id)->update('reimbursements', $data);
	}


	public function sum_user_category_month($user_id, $category_id, $year, $month)
	{
		$start = "$year-$month-01 00:00:00";
		$end = date('Y-m-t 23:59:59', strtotime($start));
		$this->db->select('COALESCE(SUM(amount),0) as total');
		$this->db->from('reimbursements');
		$this->db->where('user_id', $user_id);
		$this->db->where('category_id', $category_id);
		$this->db->where('submitted_at >=', $start);
		$this->db->where('submitted_at <=', $end);
		$row = $this->db->get()->row();
		return $row ? (float)$row->total : 0.0;
	}

	public function soft_delete($id)
	{
		return $this->db->where('id', $id)
			->update('reimbursements', ['deleted_at' => date('Y-m-d H:i:s'), 'is_deleted' => '1']);
	}
}
