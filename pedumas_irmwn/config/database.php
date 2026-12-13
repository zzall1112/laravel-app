<?php
class Database {
    private $dbFile;
    public function __construct() { $this->dbFile = __DIR__ . '/../db_pedumas.json'; }
    public function getContent() {
        if (!file_exists($this->dbFile)) return ['users' => [], 'pengaduan' => []];
        return json_decode(file_get_contents($this->dbFile), true) ?: ['users' => [], 'pengaduan' => []];
    }
    public function saveContent($data) { file_put_contents($this->dbFile, json_encode($data, JSON_PRETTY_PRINT)); }
}