<?php 

class Rental extends Customer_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('customer/Mobil_model');
    }

    public function tambah_rental($id_mobil){
            $data['mobil'] = $this->Mobil_model->detail($id_mobil);
            $this->load->view('customer/template/header');
            $this->load->view('customer/tambah_rental', $data);
            $this->load->view('customer/template/footer');
    }

    public function tambah_rental_aksi(){
        $id_mobil = $this->input->post('id_mobil');
        $mobil    = $this->Mobil_model->detail($id_mobil);
        if (!$mobil) {
            show_404();
        }

        // Tandai mobil sebagai disewa hanya kalau masih tersedia
        $this->db->update('mobil', array('status_mobil' => '0'),
            array('id_mobil' => $id_mobil, 'status_mobil' => '1'));
        if ($this->db->affected_rows() == 0) {
            $this->session->set_flashdata('pesan','<div class="alert alert-danger" role="alert">
            Mobil ini sudah di rental.
            </div>');
            redirect('customer/dashboard');
        }

        // Harga dan denda diambil dari data mobil, bukan dari form
        $data = array (
            'id_customer'           => $this->session->userdata('id_customer'),
            'id_mobil'              => $id_mobil,
            'tgl_rental'            => $this->input->post('tgl_rental'),
            'tgl_kembali'           => $this->input->post('tgl_kembali'),
            'denda_mobil'           => $mobil['denda_mobil'],
            'harga_mobil'           => $mobil['harga_mobil'],
            'status_rental'         => 'Belum Selesai',
            'status_pengembalian'   => 'Belum Kembali',
        );
        $this->db->insert('transaksi', $data);

        $this->session->set_flashdata('pesan','<div class="alert alert-success" role="alert">
        Transaksi Berhasil, Silahkan Checkout!
        </div>');
        redirect('customer/dashboard');
    }

}
?>