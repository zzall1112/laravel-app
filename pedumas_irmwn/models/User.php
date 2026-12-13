<?php
require_once __DIR__ . '/../config/database.php';

class User {
    private $db;

    public function __construct() {
        $this->db = new Database();
    }

    public function login($username, $password) {
        $content = $this->db->getContent();
        foreach ($content['users'] as $u) {
            if ($u['username'] === $username && $u['password'] === $password) {
                return [
                    'id' => $u['id'],
                    'nama' => $u['nama'],
                    'username' => $u['username']
                ];
            }
        }
        return null;
    }

    public function register($input) {
        $content = $this->db->getContent();

        // Cek apakah username sudah dipakai
        foreach ($content['users'] as $u) {
            if ($u['username'] === $input['username']) {
                return null;
            }
        }

        $maxId = 0;
        foreach ($content['users'] as $u) {
            if ($u['id'] > $maxId) {
                $maxId = $u['id'];
            }
        }

        $newUser = [
            'id' => $maxId + 1,
            'nama' => $input['nama'],
            'username' => $input['username'],
            'password' => $input['password']
        ];

        $content['users'][] = $newUser;
        $this->db->saveContent($content);

        return [
            'id' => $newUser['id'],
            'nama' => $newUser['nama'],
            'username' => $newUser['username']
        ];
    }

    public function getAll() {
        $content = $this->db->getContent();
        return array_map(function($u) {
            return [
                'id' => $u['id'],
                'nama' => $u['nama'],
                'username' => $u['username']
            ];
        }, $content['users']);
    }

    public function delete($id) {
        $content = $this->db->getContent();
        $index = -1;
        for ($i = 0; $i < count($content['users']); $i++) {
            if ($content['users'][$i]['id'] === $id) {
                $index = $i;
                break;
            }
        }

        if ($index === -1) return null;

        $deleted = array_splice($content['users'], $index, 1)[0];
        $this->db->saveContent($content);

        return [
            'id' => $deleted['id'],
            'nama' => $deleted['nama'],
            'username' => $deleted['username']
        ];
    }
}