<?php

class Auth_model extends CI_Model {

    public function prosesLogin($username,$password) {
        $this->load->helper('password');
        $query = $this->db->get_where('customer', array('username' => $username));

        foreach($query->result() as $row) {
            if (!cek_password($password, $row->password)) {
                continue;
            }
            if (password_masih_md5($row->password)) {
                $this->db->update('customer',
                    array('password' => password_hash($password, PASSWORD_DEFAULT)),
                    array('id_customer' => $row->id_customer));
            }
            $sess = array(
                'id_customer'   => $row->id_customer,
                'nama_customer' => $row->nama_customer,
                'username'      => $row->username,
                'email'         => $row->email,
                'alamat'        => $row->alamat,
                'jns_kelamin'   => $row->jns_kelamin,
                'no_tlp'        => $row->no_tlp,
                'no_ktp'        => $row->no_ktp,
                'foto'          => $row->foto,
            );
            $this->session->sess_regenerate(TRUE);
            $this->session->set_userdata($sess);
            redirect('customer/Dashboard');
        }

        $this->session->set_flashdata('info', 'Silahkan periksa kembali username dan password anda');
        redirect('logs');
    }

}
