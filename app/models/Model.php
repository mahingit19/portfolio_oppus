<?php

class Model
{
    protected $db;
    protected $table;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll($orderBy = 'id DESC', $status = null)
    {
        $sql = "SELECT * FROM {$this->table}";
        $params = [];
        if ($status) {
            $sql .= " WHERE status = ?";
            $params[] = $status;
        }
        $sql .= " ORDER BY {$orderBy}";
        return $this->db->query($sql, $params)->findAll();
    }

    public function findById($id)
    {
        return $this->db->query(
            "SELECT * FROM {$this->table} WHERE id = ?",
        [$id]
        )->find();
    }

    public function findBySlug($slug)
    {
        return $this->db->query(
            "SELECT * FROM {$this->table} WHERE slug = ?",
        [$slug]
        )->find();
    }

    public function create($data)
    {
        $columns = implode(', ', array_keys($data));
        $placeholders = implode(', ', array_fill(0, count($data), '?'));
        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $this->db->query($sql, array_values($data));
        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $setClause = implode(' = ?, ', array_keys($data)) . ' = ?';
        $sql = "UPDATE {$this->table} SET {$setClause} WHERE id = ?";
        $values = array_values($data);
        $values[] = $id;
        return $this->db->query($sql, $values)->rowCount();
    }

    public function delete($id)
    {
        return $this->db->query(
            "DELETE FROM {$this->table} WHERE id = ?",
        [$id]
        )->rowCount();
    }

    public function count($conditions = '')
    {
        $sql = "SELECT COUNT(*) as total FROM {$this->table}";
        if ($conditions) {
            $sql .= " WHERE {$conditions}";
        }
        return $this->db->query($sql)->find()->total;
    }

    public function findWhere($column, $value, $orderBy = 'id DESC')
    {
        return $this->db->query(
            "SELECT * FROM {$this->table} WHERE {$column} = ? ORDER BY {$orderBy}",
        [$value]
        )->findAll();
    }

    public function findOneWhere($column, $value)
    {
        return $this->db->query(
            "SELECT * FROM {$this->table} WHERE {$column} = ?",
        [$value]
        )->find();
    }
}
