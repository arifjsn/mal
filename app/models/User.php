<?php
namespace Models;

class User extends Model {
    protected $table = 'users';

    public function findByEmail($email) {
        return $this->first('email', $email);
    }

    public function findByUsername($username) {
        return $this->first('username', $username);
    }

    public function create($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return parent::create($data);
    }

    public function update($id, $data) {
        if (isset($data['password']) && !empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }
        return parent::update($id, $data);
    }

    public function client() {
        $db = \Database::getInstance();
        $user = $this->find($this->primaryKey);
        if ($user && $user['client_id']) {
            return $db->fetch("SELECT * FROM clients WHERE id = ?", [$user['client_id']]);
        }
        return null;
    }
}
