<?php

class Project extends Model
{
    protected $table = 'projects';

    public function getFeatured()
    {
        return $this->db->query(
            "SELECT * FROM {$this->table} WHERE is_featured = 1 AND status = 'active' ORDER BY sort_order ASC"
        )->findAll();
    }

    public function getActive()
    {
        return $this->db->query(
            "SELECT * FROM {$this->table} WHERE status = 'active' ORDER BY sort_order ASC"
        )->findAll();
    }

    public function generateSlug($title, $excludeId = null)
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        $originalSlug = $slug;
        $count = 1;

        while (true) {
            $sql = "SELECT id FROM {$this->table} WHERE slug = ?";
            $params = [$slug];
            if ($excludeId) {
                $sql .= " AND id != ?";
                $params[] = $excludeId;
            }
            $existing = $this->db->query($sql, $params)->find();
            if (!$existing)
                break;
            $slug = $originalSlug . '-' . $count++;
        }

        return $slug;
    }
}
