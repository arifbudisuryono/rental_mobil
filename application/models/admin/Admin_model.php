<?php

class Admin_model extends CI_Model {

    public function prosesLogin($email,$password) {
        $this->load->helper('password');
        $query = $this->db->get_where('admin', array('email' => $email));

        foreach($query->result() as $row) {
            if (!cek_password($password, $row->password)) {
                continue;
            }
            if (password_masih_md5($row->password)) {
                $this->db->update('admin',
                    array('password' => password_hash($password, PASSWORD_DEFAULT)),
                    array('id_admin' => $row->id_admin));
            }
            $sess = array(
                'id_admin'      => $row->id_admin,
                'nama_admin'    => $row->nama_admin,
                'email'         => $row->email,
                'foto'          => $row->foto,
            );
            $this->session->sess_regenerate(TRUE);
            $this->session->set_userdata($sess);
            redirect('administrator/Dashboard');
        }

        $this->session->set_flashdata('info', 'Silahkan periksa kembali email dan password anda');
        redirect('Admin');
    }

}
