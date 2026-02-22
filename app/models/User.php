<?php

class User extends Model
{
    protected $table = 'users';

    public function findByEmail($email)
    {
        return $this->db->query(
            "SELECT * FROM {$this->table} WHERE email = ?",
        [$email]
        )->find();
    }

    public function authenticate($email, $password)
    {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }

    public function updatePassword($id, $newPassword)
    {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        return $this->update($id, ['password' => $hash]);
    }
}
