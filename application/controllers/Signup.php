<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Signup extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Tenant_model');
    }

    public function index()
    {
        // simple form, we assume a view exists at application/views/signup.php
        $this->load->view('signup');
    }

    public function register()
    {
        $this->form_validation->set_rules('company_name', 'Company Name', 'required');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() === FALSE) {
            $this->load->view('signup');
            return;
        }

        $info = $this->input->post();
        $slug = url_title($info['company_name'], '_', TRUE);
        $db_name = 'erp_' . $slug;

        // record tenant in master database
        // first create a record in the master company table so we have a compid value
        $company = [
            'compName' => $info['company_name'],
            'compMobile' => $info['mobile'] ?? '',
            'compEmail' => $info['email'],
            'compAddress' => $info['address'] ?? '',
            'status' => 'Active',
            'regby' => 0,
            'regdate' => date('Y-m-d H:i:s'),
        ];
        $this->db->insert('company', $company);
        $compid = $this->db->insert_id();

        $tenant_data = [
            'name' => $info['company_name'],
            'compid' => $compid,
            'db_name' => $db_name,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $this->Tenant_model->create($tenant_data);

        // create new database and initialise schema
        $this->load->dbforge();
        $this->dbforge->create_database($db_name);

        // connect to new database and run initial SQL
        $conf = $this->db->config;
        $conf['database'] = $db_name;
        $newdb = $this->load->database($conf, TRUE);

        // For simplicity assume we have an SQL file with the base schema
        $schema_file = APPPATH . '../schema/initial.sql';
        if (file_exists($schema_file)) {
            $sql = file_get_contents($schema_file);
            $newdb->query($sql);
        }

        // create first user in tenant database
        $newdb->insert('users', [
            'email' => $info['email'],
            'password' => password_hash($info['password'], PASSWORD_BCRYPT),
            'status' => 'Active',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        // also insert a record in the master users table so authentication works
        $this->db->insert('users', [
            'name' => $info['company_name'],
            'email' => $info['email'],
            'password' => $info['password'], // note: existing system stored plain text? use same hashing policy
            'compid' => $compid,
            'status' => 'Active',
            'userrole' => 'admin',
            'regdate' => date('Y-m-d H:i:s'),
        ]);

        // optionally redirect to login
        redirect('login');
    }
}
