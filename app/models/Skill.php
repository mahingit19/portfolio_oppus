<?php

class Skill extends Model
{
    protected $table = 'skills';

    public function getActive()
    {
        return $this->db->query(
            "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY sort_order ASC"
        )->findAll();
    }

    public function getByCategory()
    {
        $skills = $this->getActive();
        $grouped = [];
        foreach ($skills as $skill) {
            $grouped[$skill->category][] = $skill;
        }
        return $grouped;
    }
}
