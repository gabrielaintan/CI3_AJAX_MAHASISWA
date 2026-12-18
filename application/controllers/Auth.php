
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth_model');
        $this->load->library('form_validation');
    }

    // HALAMAN UTAMA
    public function index()
    {
        redirect('login');
    }

    // LOGIN
    public function login()
    {
        if ($this->session->userdata('is_logged_in')) {
            redirect('dashboard');
        }

        if ($this->input->method() === 'post') {
            $email = $this->input->post('email', TRUE);
            $password = $this->input->post('password');

            $user = $this->Auth_model->get_by_email($email);

            if ($user && password_verify($password, $user->password)) {

                $this->session->sess_regenerate(TRUE);

                $this->session->set_userdata([
                    'user_id' => $user->id,
                    'user_name' => $user->name,
                    'user_email' => $user->email,
                    'is_logged_in' => TRUE
                ]);

                redirect('dashboard');

            } else {
                $data['error'] = 'Email atau password salah!';
            }
        }

        $this->load->view('auth/login', isset($data) ? $data : []);
    }

    // REGISTER
    public function register()
    {
        if ($this->input->method() === 'post') {

            $this->form_validation->set_rules(
                'name', 'Nama', 'required'
            );

            $this->form_validation->set_rules(
                'email', 'Email',
                'required|valid_email|is_unique[users.email]'
            );

            $this->form_validation->set_rules(
                'password', 'Password',
                'required|min_length[6]'
            );

            if ($this->form_validation->run()) {

                $data = [
                    'name' => $this->input->post('name', TRUE),
                    'email' => $this->input->post('email', TRUE),
                    'password' => password_hash(
                        $this->input->post('password'),
                        PASSWORD_DEFAULT
                    )
                ];

                $this->Auth_model->insert_user($data);

                $this->session->set_flashdata(
                    'success',
                    'Registrasi berhasil! Silakan login.'
                );

                redirect('login');
            }
        }

        $this->load->view('auth/register');
    }

    // FORGOT PASSWORD
    public function forgot_password()
    {
        if ($this->input->method() === 'post') {

            $email = $this->input->post('email', TRUE);
            $user = $this->Auth_model->get_by_email($email);

            if ($user) {

                $token = bin2hex(random_bytes(32));

                $data = [
                    'reset_token' => $token,
                    'reset_expires_at' => date(
                        'Y-m-d H:i:s',
                        strtotime('+1 hour')
                    )
                ];

                $this->db->where('id', $user->id);
                $this->db->update('users', $data);

                $link = site_url('reset-password/' . $token);

                $this->session->set_flashdata(
                    'success',
                    'Silakan klik link berikut untuk mengganti password: 
                    <a href="' . html_escape($link) . '">Reset Password</a>'
                );

            } else {

                $this->session->set_flashdata(
                    'error',
                    'Email tidak ditemukan!'
                );
            }

            redirect('forgot-password');
        }

        $this->load->view('auth/forgot_password');
    }

    // RESET PASSWORD
    public function reset_password($token = NULL)
    {
        if (empty($token)) {
            show_404();
            return;
        }

        $this->db->where('reset_token', $token);
        $this->db->where(
            'reset_expires_at >=',
            date('Y-m-d H:i:s')
        );

        $user = $this->db->get('users')->row();

        if (!$user) {
            show_error(
                'Link reset password tidak valid atau sudah kedaluwarsa.',
                404
            );
            return;
        }

        if ($this->input->method() === 'post') {

            $this->form_validation->set_rules(
                'password',
                'Password Baru',
                'required|min_length[6]'
            );

            if ($this->form_validation->run()) {

                $password = password_hash(
                    $this->input->post('password'),
                    PASSWORD_DEFAULT
                );

                $this->db->where('id', $user->id);
                $this->db->update('users', [
                    'password' => $password,
                    'reset_token' => NULL,
                    'reset_expires_at' => NULL
                ]);

                $this->session->set_flashdata(
                    'success',
                    'Password berhasil diubah! Silakan login.'
                );

                redirect('login');
            }
        }

        $data['token'] = $token;
        $this->load->view('auth/reset_password', $data);
    }

    // LOGOUT
    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}
