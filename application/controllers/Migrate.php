<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * CLI migration helper for tenant databases.
 *
 * Usage: php index.php migrate tenants
 */
class Migrate extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // only allow CLI
        if (!$this->input->is_cli_request()) {
            show_error('This controller may only be accessed via the CLI');
        }
        $this->load->model('Tenant_model');
        $this->load->database('master');
    }

    /**
     * Run tenant migrations.
     * Assumes migrations are stored under application/migrations/tenant/
     */
    public function tenants()
    {
        $tenants = $this->Tenant_model->get_all();
        foreach ($tenants as $tenant) {
            echo "Migrating tenant {$tenant->name} ({$tenant->db_name})\n";
            $conf = $this->db->config;
            $conf['database'] = $tenant->db_name;
            $db = $this->load->database($conf, TRUE);
            // you could call $this->load->library('migration', ['migration_path' => APPPATH.'migrations/tenant/', 'db' => $db]);
            // or execute raw SQL here
            // example: $db->query("ALTER TABLE ...");
        }
    }
}
