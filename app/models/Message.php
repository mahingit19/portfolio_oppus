<?php

class Message extends Model
{
    protected $table = 'messages';

    public function getUnreadCount()
    {
        return $this->count("is_read = 0");
    }

    public function markAsRead($id)
    {
        return $this->update($id, ['is_read' => 1]);
    }

    public function getAll()
    {
        return $this->db->query(
            "SELECT * FROM {$this->table} ORDER BY created_at DESC"
        )->findAll();
    }
}
