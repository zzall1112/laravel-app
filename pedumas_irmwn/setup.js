const fs = require('fs');
const path = require('path');

const files = {
  // NODE.JS SERVER & DB
  "package.json": JSON.stringify({
    "name": "pedumas_irmwn",
    "version": "1.0.0",
    "main": "server.js",
    "scripts": {
      "start": "node server.js"
    },
    "dependencies": {
      "cors": "^2.8.5",
      "express": "^4.18.2"
    }
  }, null, 2),

  "db_pedumas.json": JSON.stringify({
    "users": [
      { "id": 1, "nama": "Administrator", "username": "admin", "password": "123" }
    ],
    "pengaduan": [
      {
        "id": 1,
        "nama": "Ahmad",
        "judul": "Jalan Rusak",
        "isi": "Ada jalan berlubang di RT 02",
        "kategori": "Infrastruktur",
        "status": "Menunggu",
        "tanggal": "2026-09-10"
      }
    ]
  }, null, 2),

  "server.js": `const express = require('express');
const cors = require('cors');
const fs = require('fs');
const path = require('path');

const app = express();
const PORT = 3000;
const DB_FILE = path.join(__dirname, 'db_pedumas.json');

app.use(cors());
app.use(express.json());

const getDb = () => {
  if (!fs.existsSync(DB_FILE)) return { users: [], pengaduan: [] };
  return JSON.parse(fs.readFileSync(DB_FILE, 'utf8'));
};

const saveDb = (data) => fs.writeFileSync(DB_FILE, JSON.stringify(data, null, 2));

app.post('/api/login', (req, res) => {
  const { username, password } = req.body;
  const db = getDb();
  const user = db.users.find(u => u.username === username && u.password === password);
  if (!user) return res.status(401).json({ success: false, message: 'Username/Password salah' });
  res.json({ success: true, message: 'Login berhasil', data: user });
});

app.get('/api/pengaduan', (req, res) => {
  res.json({ success: true, data: getDb().pengaduan });
});

app.listen(PORT, () => console.log(\`Server running on http://localhost:\${PORT}\`));`,

  // PHP CONFIG, MODELS, CONTROLLERS, & API
  "config/database.php": `<?php
class Database {
    private $dbFile;
    public function __construct() { $this->dbFile = __DIR__ . '/../db_pedumas.json'; }
    public function getContent() {
        if (!file_exists($this->dbFile)) return ['users' => [], 'pengaduan' => []];
        return json_decode(file_get_contents($this->dbFile), true) ?: ['users' => [], 'pengaduan' => []];
    }
    public function saveContent($data) { file_put_contents($this->dbFile, json_encode($data, JSON_PRETTY_PRINT)); }
}`,

  "models/Pengaduan.php": `<?php
require_once __DIR__ . '/../config/database.php';
class Pengaduan {
    private $db;
    public function __construct() { $this->db = new Database(); }
    public function getAll() { return $this->db->getContent()['pengaduan']; }
}`,

  "controllers/PengaduanController.php": `<?php
require_once __DIR__ . '/../models/Pengaduan.php';
class PengaduanController {
    private $model;
    public function __construct() { $this->model = new Pengaduan(); }
    public function handleRequest() {
        echo json_encode(["success" => true, "data" => $this->model->getAll()]);
    }
}`,

  "api/pengaduan.php": `<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
require_once __DIR__ . '/../controllers/PengaduanController.php';
(new PengaduanController())->handleRequest();`
};

Object.keys(files).forEach((filePath) => {
  const fullPath = path.join(__dirname, filePath);
  const dirName = path.dirname(fullPath);
  if (!fs.existsSync(dirName)) fs.mkdirSync(dirName, { recursive: true });
  fs.writeFileSync(fullPath, files[filePath].trim());
  console.log(`[OK] Created: ${filePath}`);
});

console.log("\nSelesai! File Node.js & PHP Native berhasil diselaraskan.");