<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Email_worker extends CI_Controller
{
	public function process_queue()
	{
		$this->load->model('Email_queue_model');
		$this->load->library('email');


		$emails = $this->Email_queue_model->get_pending_emails(5);

		foreach ($emails as $email) {
			$this->email->from('noreply@company.com', 'Reimbursement System');
			$this->email->to($email->to_email);
			$this->email->subject($email->subject);
			$this->email->message($email->message);

			if ($this->email->send()) {
				$this->Email_queue_model->delete_from_queue($email->id);
				echo "Email ID {$email->id} terkirim.<br>";
			} else {
				echo "Gagal kirim email ID {$email->id}.<br>";
			}
		}

		if (empty($emails)) {
			echo "Tidak ada email dalam queue.";
		}
	}
}
