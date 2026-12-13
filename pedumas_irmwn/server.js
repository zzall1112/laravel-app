const express = require('express');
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

app.listen(PORT, () => console.log(`Server running on http://localhost:${PORT}`));