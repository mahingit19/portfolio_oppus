<?php

class Service extends Model
{
    protected $table = 'services';

    public function getActive()
    {
        return $this->db->query(
            "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY sort_order ASC"
        )->findAll();
    }
}
