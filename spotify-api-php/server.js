const express = require("express");
const fs = require("fs");

const app = express();
const PORT = 3000;
const DB_FILE = "./spotify_database.json";

// 1. Middleware Body Parser
app.use(express.json());

// 2. Middleware Handling Error JSON Syntax (Mencegah error HTML default)
app.use((err, req, res, next) => {
  if (err instanceof SyntaxError && err.status === 400 && "body" in err) {
    return res.status(400).json({
      success: false,
      message: "Format JSON tidak valid / rusak secara syntax"
    });
  }
  next();
});

// Helper: Baca Database JSON
function readDB() {
  try {
    const data = fs.readFileSync(DB_FILE, "utf8");
    return JSON.parse(data);
  } catch (error) {
    return {};
  }
}

// Helper: Tulis Database JSON
function writeDB(data) {
  try {
    fs.writeFileSync(DB_FILE, JSON.stringify(data, null, 2), "utf8");
  } catch (error) {
    console.error("Gagal menyimpan data:", error);
  }
}

// --- ENDPOINTS ---

// GET /songs (Response 200 OK)
app.get("/songs", (req, res) => {
  const db = readDB();
  res.status(200).json({
    success: true,
    message: "Berhasil mengambil daftar lagu",
    data: db.songs || []
  });
});

// POST /songs (Bisa diatur untuk 401, 500, 400, atau 201)
app.post("/songs", (req, res) => {
  const token = req.headers.authorization;

  // 🔴 1. 401 Unauthorized (Jika token salah / tidak ada)
  if (!token || token !== "Bearer token123") {
    return res.status(401).json({
      success: false,
      message: "Unauthorized / Token tidak valid"
    });
  }

  try {
    // 💥 2. 500 Internal Server Error 
    // (Hapus tanda komentar // di bawah ini HANYA JIKA ANDA INGIN MENGAMBIL SCREENSHOT 500)
    // throw new Error("Terjadi kesalahan internal pada database server");

    const { title, artist, duration, album_id } = req.body;

    // 🟠 3. 400 Bad Request (Jika data title atau artist kosong)
    if (!title || !artist) {
      return res.status(400).json({
        success: false,
        message: "Field 'title' dan 'artist' wajib diisi"
      });
    }

    // 🟢 4. 201 Created (Jika semua data lengkap dan token benar)
    const db = readDB();
    const newSong = {
      id: `s${(db.songs ? db.songs.length : 0) + 1}`,
      title,
      artist,
      duration: duration || "3:00",
      album_id: album_id || "a1"
    };

    if (!db.songs) db.songs = [];
    db.songs.push(newSong);
    writeDB(db);

    res.status(201).json({
      success: true,
      message: "Lagu berhasil ditambahkan",
      data: newSong
    });

  } catch (error) {
    return res.status(500).json({
      success: false,
      message: "Internal Server Error",
      error: error.message
    });
  }
});

// PUT /songs/:id (Update Lagu - Response 200 OK, 400 Bad Request, atau 404 Not Found)
app.put("/songs/:id", (req, res) => {
  const songId = req.params.id;
  const { title, artist, duration, album_id } = req.body;

  if (!title || !artist) {
    return res.status(400).json({
      success: false,
      message: "Field 'title' dan 'artist' wajib diisi untuk memperbarui lagu"
    });
  }

  const db = readDB();
  const songs = db.songs || [];
  const index = songs.findIndex((s) => s.id === songId);

  if (index === -1) {
    return res.status(404).json({
      success: false,
      message: `Lagu dengan ID '${songId}' tidak ditemukan untuk diperbarui`
    });
  }

  db.songs[index] = {
    id: songId,
    title,
    artist,
    duration: duration || songs[index].duration,
    album_id: album_id || songs[index].album_id
  };

  writeDB(db);

  res.status(200).json({
    success: true,
    message: "Lagu berhasil diperbarui",
    data: db.songs[index]
  });
});

// DELETE /songs/:id (Hapus Lagu - Response 200 OK atau 404 Not Found)
app.delete("/songs/:id", (req, res) => {
  const songId = req.params.id;
  const db = readDB();
  const songs = db.songs || [];
  
  const index = songs.findIndex((s) => s.id === songId);

  if (index === -1) {
    return res.status(404).json({
      success: false,
      message: `Lagu dengan ID '${songId}' tidak ditemukan untuk dihapus`
    });
  }

  const deletedSong = songs.splice(index, 1)[0];
  writeDB(db);

  res.status(200).json({
    success: true,
    message: "Lagu berhasil dihapus",
    data: deletedSong
  });
});

// GET /genres (Response 200 OK)
app.get("/genres", (req, res) => {
  const db = readDB();
  res.status(200).json({
    success: true,
    data: db.genres || []
  });
});

// POST /genres (Response 400 Bad Request atau 201 Created)
app.post("/genres", (req, res) => {
  const { name, description } = req.body;

  if (!name || !description) {
    return res.status(400).json({
      success: false,
      message: "Data tidak lengkap! Field 'name' dan 'description' wajib diisi"
    });
  }

  const db = readDB();
  const newGenre = {
    id: `g${(db.genres ? db.genres.length : 0) + 1}`,
    name,
    description
  };

  if (!db.genres) db.genres = [];
  db.genres.push(newGenre);
  writeDB(db);

  res.status(201).json({
    success: true,
    message: "Genre berhasil ditambahkan",
    data: newGenre
  });
});

// GET /users (Response 200 OK)
app.get("/users", (req, res) => {
  const db = readDB();
  res.status(200).json({
    success: true,
    data: db.users || []
  });
});

// POST /users (Response 201 Created atau 400 Bad Request)
app.post("/users", (req, res) => {
  const { username, email, subscription_type } = req.body;

  if (!username || !email) {
    return res.status(400).json({
      success: false,
      message: "Username dan email wajib diisi"
    });
  }

  const db = readDB();
  const newUser = {
    id: `u${(db.users ? db.users.length : 0) + 1}`,
    username,
    email,
    subscription_type: subscription_type || "Free"
  };

  if (!db.users) db.users = [];
  db.users.push(newUser);
  writeDB(db);

  res.status(201).json({
    success: true,
    message: "User berhasil terdaftar",
    data: newUser
  });
});

// GET /playlists (Response 200 OK)
app.get("/playlists", (req, res) => {
  const db = readDB();
  res.status(200).json({
    success: true,
    data: db.playlists || []
  });
});

// POST /playlists (Response 201 Created atau 400 Bad Request)
app.post("/playlists", (req, res) => {
  const { playlist_name, creator_id, is_collaborative } = req.body;

  if (!playlist_name) {
    return res.status(400).json({
      success: false,
      message: "Field 'playlist_name' wajib diisi"
    });
  }

  const db = readDB();
  const newPlaylist = {
    id: `p${(db.playlists ? db.playlists.length : 0) + 1}`,
    playlist_name,
    creator_id: creator_id || "u1",
    is_collaborative: is_collaborative ?? false
  };

  if (!db.playlists) db.playlists = [];
  db.playlists.push(newPlaylist);
  writeDB(db);

  res.status(201).json({
    success: true,
    message: "Playlist berhasil dibuat",
    data: newPlaylist
  });
});

// GET /albums/:id (Response 404 Not Found jika ID salah, 200 OK jika ditemukan)
app.get("/albums/:id", (req, res) => {
  const db = readDB();
  const albums = db.albums || [];
  const album = albums.find((a) => a.id === req.params.id);

  if (!album) {
    return res.status(404).json({
      success: false,
      message: `Album dengan ID '${req.params.id}' tidak ditemukan`
    });
  }

  res.status(200).json({
    success: true,
    data: album
  });
});

// POST /albums (Response 201 Created atau 400 Bad Request)
app.post("/albums", (req, res) => {
  const { title, artist_id } = req.body;

  if (!title) {
    return res.status(400).json({
      success: false,
      message: "Field 'title' album wajib diisi"
    });
  }

  const db = readDB();
  const newAlbum = {
    id: `a${(db.albums ? db.albums.length : 0) + 1}`,
    title,
    artist_id: artist_id || "ar1"
  };

  if (!db.albums) db.albums = [];
  db.albums.push(newAlbum);
  writeDB(db);

  res.status(201).json({
    success: true,
    message: "Album berhasil ditambahkan",
    data: newAlbum
  });
});

// PUT /albums/:id (Update Album - Response 200 OK, 400 Bad Request, atau 404 Not Found)
app.put("/albums/:id", (req, res) => {
  const albumId = req.params.id;
  const { title, artist_id } = req.body;

  if (!title) {
    return res.status(400).json({
      success: false,
      message: "Field 'title' wajib diisi untuk memperbarui album"
    });
  }

  const db = readDB();
  const albums = db.albums || [];
  const index = albums.findIndex((a) => a.id === albumId);

  if (index === -1) {
    return res.status(404).json({
      success: false,
      message: `Album dengan ID '${albumId}' tidak ditemukan untuk diperbarui`
    });
  }

  db.albums[index] = {
    id: albumId,
    title,
    artist_id: artist_id || albums[index].artist_id
  };

  writeDB(db);

  res.status(200).json({
    success: true,
    message: "Album berhasil diperbarui",
    data: db.albums[index]
  });
});

// GET /artists (Memicu 500 Internal Server Error)
app.get("/artists", (req, res) => {
  try {
    throw new Error("Terjadi kesalahan internal pada database server");
  } catch (error) {
    return res.status(500).json({
      success: false,
      message: "Internal Server Error",
      error: error.message
    });
  }
});

// 🔴 Wildcard Route (Harus SELALU di bawah semua route biasa)
app.use((req, res) => {
  res.status(404).json({
    success: false,
    message: "Endpoint / URL tidak ditemukan"
  });
});

app.listen(PORT, () => {
  console.log(`Server API berjalan di http://localhost:${PORT}`);
});