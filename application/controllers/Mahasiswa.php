
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mahasiswa extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Mahasiswa_model');

        // Mengecek status login
        if (!$this->session->userdata('is_logged_in')) {
            redirect('login');
        }
    }

    // Halaman mahasiswa
    public function index()
    {
        $this->load->view('mahasiswa/index');
    }

    // Mengambil data mahasiswa menggunakan AJAX
    public function get_mahasiswa()
    {
        $id = $this->input->get('id');

        $mahasiswa = $this->Mahasiswa_model->get_by_id($id);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($mahasiswa));
    }

    // Memperbarui data mahasiswa menggunakan AJAX
    public function update()
    {
        $id = $this->input->post('id');

        $data = [
            'nim'   => $this->input->post('nim', TRUE),
            'nama'  => $this->input->post('nama', TRUE),
            'email' => $this->input->post('email', TRUE)
        ];

        $berhasil = $this->Mahasiswa_model
            ->update_mahasiswa($id, $data);

        $hasil = [
            'status' => $berhasil,
            'pesan' => $berhasil
                ? 'Data mahasiswa berhasil diperbarui.'
                : 'Data mahasiswa gagal diperbarui.'
        ];

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($hasil));
    }
}
