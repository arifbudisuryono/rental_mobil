<?php

class Transaksi extends Customer_Controller {

    // Transaksi milik customer yang sedang login
    private function transaksi_saya($id_rental){
        return $this->db->get_where('transaksi', array(
            'id_rental'   => $id_rental,
            'id_customer' => $this->session->userdata('id_customer'),
        ))->row();
    }


    public function index(){
        $customer = $this->session->userdata('id_customer');
        $data['transaksi'] = $this->db->query("SELECT * FROM transaksi tr,
        mobil mb,customer cs WHERE tr.id_mobil = mb.id_mobil
        AND tr.id_customer = cs.id_customer 
        AND cs.id_customer = ? ORDER BY id_rental DESC", array($customer))->result();
        $this->load->view('customer/template/header');
        $this->load->view('customer/transaksi', $data);
        $this->load->view('customer/template/footer');
    }

    public function pembayaran($id){
        if (!$this->transaksi_saya($id)) {
            show_404();
        }
        $data['transaksi'] = $this->db->query("SELECT * FROM transaksi tr,
        mobil mb,customer cs WHERE tr.id_mobil = mb.id_mobil
        AND tr.id_customer = cs.id_customer 
        AND tr.id_rental = ?", array($id))->result();
        $this->load->view('customer/template/header');
        $this->load->view('customer/pembayaran', $data);
        $this->load->view('customer/template/footer');
    }

    public function pembayaran_aksi(){
        $transaksi = $this->transaksi_saya($this->input->post('id_rental'));
        if (!$transaksi || $transaksi->status_pembayaran == '1') {
            show_404();
        }

        $config['upload_path']          = 'assets/images/bukti_pembayaran';
        $config['allowed_types']        = 'pdf|jpg|jpeg|png|tiff';
        $this->load->library('upload', $config);
        if (!$this->upload->do_upload('bukti_pembayaran')) {
            $this->session->set_flashdata('pesan','<div class="alert alert-danger
            alert-dismissible fade show" role="alert">
            Bukti Pembayaran Gagal Di Upload. Gunakan file pdf, jpg, png atau tiff.
            <button type="button" class="close" data-dismiss="alert"
            aria-label="Close">
            <span aria-hidden="true">&times</span>
            </button>
            </div>');
            redirect('customer/transaksi');
        }

        $data = array(
            'bukti_pembayaran'  => $this->upload->data('file_name'),
            'status_pembayaran' => '0',
        );
        $this->db->update('transaksi', $data, array('id_rental' => $transaksi->id_rental));
        $this->session->set_flashdata('pesan','<div class="alert alert-success
        alert-dismissible fade show" role="alert">
        Bukti Pembayaran Anda Berhasil Di Upload!.
        <button type="button" class="close" data-dismiss="alert"
        aria-label="Close">
        <span aria-hidden="true">&times</span>
        </button>
        </div>');
        redirect('customer/transaksi');
    }

    public function batal_transaksi($id_rental){
        $transaksi = $this->transaksi_saya($id_rental);
        if (!$transaksi || $transaksi->status_rental != 'Belum Selesai') {
            show_404();
        }

        $this->db->update('mobil', array('status_mobil' => '1'), array('id_mobil' => $transaksi->id_mobil));
        $this->db->delete('transaksi', array('id_rental' => $transaksi->id_rental));
        $this->session->set_flashdata('pesan','<div class="alert alert-success
        alert-dismissible fade show" role="alert">
        Transaksi Berhasil Dibatalkan.
        <button type="button" class="close" data-dismiss="alert"
        aria-label="Close">
        <span aria-hidden="true">&times</span>
        </button>
        </div>');
        redirect('customer/transaksi');
    }

}
