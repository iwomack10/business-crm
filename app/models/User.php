<?php
class User extends Model {
    protected $table = 'users';

    public function create($data) {
        $sql = "INSERT INTO users (email, password_hash, full_name, role) 
                VALUES (:email, :password_hash, :full_name, :role)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            'email' => $data['email'],
            'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
            'full_name' => $data['full_name'],
            'role' => $data['role'] ?? 'user'
        ]);
    }

    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function validateLogin($email, $password) {
        $user = $this->findByEmail($email);
        if ($user && password_verify($password, $user->password_hash)) {
            return $user;
        }
        return false;
    }
}
