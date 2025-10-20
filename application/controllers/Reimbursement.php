<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Reimbursement extends MY_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('Reimbursement_model', 'reimbursement_model');
		$this->load->library('session');
	}

	public function create()
	{
		$user_id = $this->session->user_id;
		$category_id = $this->input->post('category_id');
		$amount = floatval($this->input->post('amount'));
		$submitted_at = $this->input->post('submitted_at');
		$title = $this->input->post('title');

		$cat = $this->db->get_where('categories', ['id' => $category_id])->row();
		$limit = floatval($cat->limit_per_month);

		$month = date('Y-m', strtotime($submitted_at));
		$total = $this->db->select_sum('amount')
			->where('user_id', $user_id)
			->where('category_id', $category_id)
			->where("DATE_FORMAT(submitted_at,'%Y-%m') = '$month'")
			->get('reimbursements')
			->row()
			->amount ?? 0;

		if ($total + $amount > $limit) {
			$this->output
				->set_status_header(422)
				->set_output(json_encode(['error' => "Pengajuan melebihi limit bulan ini"]));
			return;
		}

		if (!empty($_FILES['file']['name'])) {
			$config['upload_path'] = './uploads/';
			$config['allowed_types'] = 'pdf|jpg|jpeg';
			$config['max_size'] = 2048;
			$this->load->library('upload', $config);

			if (!$this->upload->do_upload('file')) {
				$this->output
					->set_status_header(400)
					->set_output(json_encode(['error' => $this->upload->display_errors()]));
				return;
			}
			$fileData = $this->upload->data();
			$file_name = $fileData['file_name'];
		}

		$data = [
			'user_id' => $this->input->post('user_id') ?? $this->session->user_id,
			'title' => $this->input->post('title'),
			'description' => $this->input->post('description'),
			'amount' => floatval($this->input->post('amount')),
			'category_id' => $this->input->post('category_id'),
			'submitted_at' => $this->input->post('submitted_at'),
			'file' => $file_name ?? null,
			'status' => 'submitted',
			'created_at' => date('Y-m-d H:i:s')
		];
		$this->db->insert('reimbursements', $data);
		$insert_id = $this->db->insert_id();

		$this->load->model('Log_model');
		$this->Log_model->insert_log(
			'Pengajuan Baru',
			"User ID {$user_id} membuat pengajuan baru #{$insert_id} untuk kategori '{$cat->name}' dengan jumlah Rp " . number_format($amount, 0, ',', '.'),
			$user_id
		);

		$this->load->model('Email_queue_model');
		$to = "manager@example.com";
		$subject = "Pengajuan Reimbursement Baru";
		$message = "
		<h3>Ada pengajuan baru!</h3>
		<p><strong>Judul:</strong> {$title}</p>
		<p><strong>Jumlah:</strong> Rp " . number_format($amount, 0, ',', '.') . "</p>
		<p><strong>Kategori:</strong> {$cat->name}</p>
		<p><strong>Tanggal:</strong> {$submitted_at}</p>
		";

		$this->Email_queue_model->add_to_queue($to, $subject, $message);

		$this->output
			->set_status_header(201)
			->set_output(json_encode(['message' => 'Reimbursement berhasil diajukan']));
	}

	//get all reimbursements (admin/manager only)
	public function getAll()
	{
		if ($this->session->role === 'employee') {
			show_error('Unauthorized', 403);
		}
		$result = $this->reimbursement_model->get_all();
		$this->output->set_content_type('application/json')
			->set_output(json_encode($result));
	}

	//get reimbursements by user
	public function getByUser($user_id = null)
	{
		$user_id = $user_id ?? $this->session->userdata('user_id');

		if (!$user_id) {
			return $this->output
				->set_content_type('application/json')
				->set_status_header(401)
				->set_output(json_encode(['error' => 'User not logged in']));
		}

		$result = $this->reimbursement_model->getByUser($user_id);

		return $this->output
			->set_content_type('application/json')
			->set_status_header(200)
			->set_output(json_encode($result));
	}

	//get reimbursement by ID
	public function getById($id)
	{
		$result = $this->reimbursement_model->get($id);

		if (!$result) {
			return $this->output
				->set_content_type('application/json')
				->set_status_header(404)
				->set_output(json_encode(['error' => 'Reimbursement not found']));
		}

		if (!empty($result->file)) {
			$result->file_url = base_url("uploads/" . $result->file);
		}

		return $this->output
			->set_content_type('application/json')
			->set_status_header(200)
			->set_output(json_encode($result));
	}

	//filter reimbursements
	public function filter()
	{
		$month = $this->input->get('month');
		$category_id = $this->input->get('category_id');
		$user_id = $this->session->userdata('user_id');

		$this->db->where('user_id', $user_id);

		if ($month) {
			$this->db->where("DATE_FORMAT(submitted_at, '%Y-%m') =", $month);
		}

		if ($category_id) {
			$this->db->where('category_id', $category_id);
		}

		$result = $this->db->get('reimbursements')->result();

		return $this->output
			->set_content_type('application/json')
			->set_status_header(200)
			->set_output(json_encode($result));
	}

	//approve reimbursement
	public function approve($id)
	{

		if ($this->session->role !== 'manager') {
			show_error('Unauthorized', 403);
		}

		$data = [
			'status' => 'approved',
			'approved_at' => date('Y-m-d H:i:s')
		];

		$this->reimbursement_model->update($id, $data);


		$this->load->model('Log_model');
		$this->Log_model->insert_log(
			'Approve Pengajuan',
			"Manager ID {$this->session->user_id} menyetujui pengajuan #{$id}",
			$this->session->user_id
		);

		$this->output
			->set_content_type('application/json')
			->set_status_header(200)
			->set_output(json_encode(['message' => 'Pengajuan berhasil disetujui']));
	}

	//reject reimbursement
	public function reject($id)
	{

		if ($this->session->role !== 'manager') {
			show_error('Unauthorized', 403);
		}

		$data = [
			'status' => 'rejected',
			'approved_at' => date('Y-m-d H:i:s')
		];

		$this->reimbursement_model->update($id, $data);

		$this->load->model('Log_model');
		$this->Log_model->insert_log(
			'Reject Pengajuan',
			"Manager ID {$this->session->user_id} menolak pengajuan #{$id}",
			$this->session->user_id
		);

		$this->output
			->set_content_type('application/json')
			->set_status_header(200)
			->set_output(json_encode(['message' => 'Pengajuan berhasil ditolak']));
	}

	//soft delete reimbursement
	public function delete($id)
	{
		$this->reimbursement_model->soft_delete($id);

		$this->output
			->set_content_type('application/json')
			->set_status_header(200)
			->set_output(json_encode(['message' => 'Reimbursement berhasil dihapus']));
	}
}
