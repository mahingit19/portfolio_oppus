<?php

class Experience extends Model
{
    protected $table = 'experiences';

    public function getActive($type = null)
    {
        $sql = "SELECT * FROM {$this->table} WHERE status = 'active'";
        $params = [];
        if ($type) {
            $sql .= " AND type = ?";
            $params[] = $type;
        }
        $sql .= " ORDER BY sort_order ASC";
        return $this->db->query($sql, $params)->findAll();
    }

    public function getWorkExperience()
    {
        return $this->getActive('work');
    }

    public function getEducation()
    {
        return $this->getActive('education');
    }
}
