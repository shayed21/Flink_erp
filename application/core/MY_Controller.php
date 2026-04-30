<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 * Base controller for the application.  All application controllers should
 * extend this class instead of CI_Controller so that tenant database loading
 * and common helpers are available.
 */
class MY_Controller extends CI_Controller
{
    /** @var CI_DB_query_builder|null */
    protected $tdb;

    public function __construct()
    {
        parent::__construct();

        // load the master connection (this is the default)
        $this->load->database('master');
        $this->load->library('session');

        // ensure the tenants table exists so we can record new signups
        $this->ensure_tenants_table();

        // if the session contains an active tenant, connect to it now
        if ($this->session->has_userdata('tenant_db')) {
            $this->loadTenantDatabase($this->session->userdata('tenant_db'));
        }
    }

    /**
     * Load a tenant-specific database connection.
     *
     * @param string $db_name Name of the tenant database
     * @return void
     */
    protected function loadTenantDatabase($db_name)
    {
        // copy the current connection parameters and replace the database
        $params = $this->db->conn_id;
        // If using the mysqli driver, conn_id is a mysqli object, so we'll
        // rebuild config from the database group instead.
        $conf = $this->db->config;
        $conf['database'] = $db_name;

        // load and retain the tenant connection
        $this->tdb = $this->load->database($conf, TRUE);

        // for backwards compatibility we point $this->db at the tenant
        $this->db = $this->tdb;
    }

    /**
     * Ensure the master database has a `tenants` table.  Called from
     * the constructor so controllers can safely rely on it existing.
     */
    protected function ensure_tenants_table()
    {
        $this->load->dbforge();
        if (! $this->db->table_exists('tenants')) {
            $fields = array(
                'id'         => array('type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE, 'auto_increment' => TRUE),
                'name'       => array('type' => 'VARCHAR', 'constraint' => 255),
                'compid'     => array('type' => 'INT', 'constraint' => 11, 'unsigned' => TRUE),
                'db_name'    => array('type' => 'VARCHAR', 'constraint' => 255),
                'created_at' => array('type' => 'DATETIME'),
            );
            $this->dbforge->add_field($fields);
            $this->dbforge->add_key('id', TRUE);
            $this->dbforge->create_table('tenants', TRUE);
        }
    }

    /**
     * Convenience accessor for the tenant DB connection; falls back to master
     * if no tenant is loaded.
     *
     * @return CI_DB_query_builder
     */
    public function get_tenant_db()
    {
        return $this->tdb ?: $this->db;
    }
}
