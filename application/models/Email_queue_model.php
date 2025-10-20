<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Email_queue_model extends CI_Model
{
	//add email to queue
    public function add_to_queue($to, $subject, $message)
    {
        return $this->db->insert('email_queue', [
            'to_email' => $to,
            'subject' => $subject,
            'message' => $message
        ]);
    }

	//get pending emails
    public function get_pending_emails($limit = 10)
    {
        return $this->db->limit($limit)
                        ->get('email_queue')
                        ->result();
    }

	//delete email from queue
    public function delete_from_queue($id)
    {
        return $this->db->delete('email_queue', ['id' => $id]);
    }
}
