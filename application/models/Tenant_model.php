<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Tenant_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();

        // make sure the tenants table exists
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
     * Insert a new tenant record.
     *
     * @param array $data
     * @return bool
     */
    public function create(array $data)
    {
        return $this->db->insert('tenants', $data);
    }

    /**
     * Find a tenant by its database name.
     */
    public function get_by_dbname($db_name)
    {
        return $this->db->where('db_name', $db_name)->get('tenants')->row();
    }

    /**
     * Find a tenant by the company id stored in the master users record.
     */
    public function get_by_compid($compid)
    {
        return $this->db->where('compid', $compid)->get('tenants')->row();
    }

    /**
     * Return all tenants.
     */
    public function get_all()
    {
        return $this->db->get('tenants')->result();
    }

    /**
     * Find a tenant by its display name.
     */
    public function get_by_name($name)
    {
        return $this->db->where('name', $name)->get('tenants')->row();
    }
}
