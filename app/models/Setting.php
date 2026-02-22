<?php

class Setting extends Model
{
    protected $table = 'settings';

    public function getValue($key)
    {
        $result = $this->db->query(
            "SELECT setting_value FROM {$this->table} WHERE setting_key = ?",
        [$key]
        )->find();
        return $result ? $result->setting_value : '';
    }

    public function setValue($key, $value)
    {
        $existing = $this->db->query(
            "SELECT id FROM {$this->table} WHERE setting_key = ?",
        [$key]
        )->find();

        if ($existing) {
            return $this->db->query(
                "UPDATE {$this->table} SET setting_value = ? WHERE setting_key = ?",
            [$value, $key]
            )->rowCount();
        }
        else {
            return $this->create([
                'setting_key' => $key,
                'setting_value' => $value
            ]);
        }
    }

    public function getAllAsArray()
    {
        $settings = $this->findAll('setting_key ASC');
        $result = [];
        foreach ($settings as $setting) {
            $result[$setting->setting_key] = $setting->setting_value;
        }
        return $result;
    }
}
