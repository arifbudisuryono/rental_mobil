<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Halaman yang hanya boleh dibuka admin yang sudah login
class Admin_Controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('id_admin')) {
            $this->session->set_flashdata('info', 'Silahkan login terlebih dahulu');
            redirect('admin');
        }
    }
}

// Halaman yang hanya boleh dibuka customer yang sudah login
class Customer_Controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('id_customer')) {
            $this->session->set_flashdata('info', 'Silahkan login terlebih dahulu');
            redirect('logs');
        }
    }
}
