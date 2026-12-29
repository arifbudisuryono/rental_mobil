<?php 

class Transaksi extends Admin_Controller{

    public function index(){
        $data['transaksi'] = $this->db->query("SELECT * FROM transaksi tr,
        mobil mb,customer cs WHERE tr.id_mobil = mb.id_mobil
        AND tr.id_customer = cs.id_customer")->result();
        $this->load->view('admin/templetes/menu');
        $this->load->view('admin/data_transaksi', $data);
        $this->load->view('admin/templetes/footer');
    }

    public function pembayaran($id){
        $data['pembayaran'] = $this->db->get_where('transaksi', array('id_rental' => $id))->result();
        $this->load->view('admin/templetes/menu');
        $this->load->view('admin/konfirmasi_pembayaran', $data);
        $this->load->view('admin/templetes/footer');
    }

    public function cek_pembayaran(){
        $id_rental = $this->input->post('id_rental');
        $data = array(
            'status_pembayaran' => $this->input->post('status_pembayaran') ? '1' : '0',
        );

        $this->db->update('transaksi', $data, array('id_rental' => $id_rental));
        redirect('administrator/transaksi');
    }

    public function download_pembayaran($id_rental){
        $this->load->helper('download');
        $transaksi = $this->db->get_where('transaksi', array('id_rental' => $id_rental))->row();
        if (!$transaksi || empty($transaksi->bukti_pembayaran)) {
            show_404();
        }
        force_download('assets/images/bukti_pembayaran/'.basename($transaksi->bukti_pembayaran), NULL);
    }

    public function transaksi_selesai($id){
        $data['transaksi'] = $this->db->get_where('transaksi', array('id_rental' => $id))->result();
        $this->load->view('admin/templetes/menu');
        $this->load->view('admin/transaksi_selesai', $data);
        $this->load->view('admin/templetes/footer');
    }

    public function transaksi_selesai_aksi(){
        $id_rental = $this->input->post('id_rental');
        $transaksi = $this->db->get_where('transaksi', array('id_rental' => $id_rental))->row();
        if (!$transaksi) {
            show_404();
        }

        $status_pengembalian = $this->input->post('status_pengembalian');
        $data = array(
            'status_rental'         => $this->input->post('status_rental'),
            'status_pengembalian'   => $status_pengembalian,
        );
        if ($this->input->post('tgl_pengembalian')) {
            $data['tgl_pengembalian'] = $this->input->post('tgl_pengembalian');
        }
        $this->db->update('transaksi', $data, array('id_rental' => $id_rental));

        // Mobil baru tersedia lagi setelah benar-benar kembali
        if ($status_pengembalian == 'Kembali') {
            $this->db->update('mobil', array('status_mobil' => '1'), array('id_mobil' => $transaksi->id_mobil));
        }

        $this->session->set_flashdata('pesan','<div class="alert alert-success
        alert-dismissible fade show" role="alert">
        Transaksi Berhasil Di Update.
        <button type="button" class="close" data-dismiss="alert"
        aria-label="Close">
        <span aria-hidden="true">&times</span>
        </button>
        </div>');
        redirect('administrator/transaksi');
    }

    public function transaksi_batal($id_rental){
        $transaksi = $this->db->get_where('transaksi', array('id_rental' => $id_rental))->row();
        if (!$transaksi || $transaksi->status_rental == 'Selesai') {
            show_404();
        }
        $this->db->update('mobil', array('status_mobil' => '1'), array('id_mobil' => $transaksi->id_mobil));
        redirect('administrator/transaksi');
    }

}
?>