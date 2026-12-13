const http = require("http");
const fs = require("fs");
const path = require("path");
const { URL } = require("url");

const PORT = 3000;
const DB_FILE = path.join(__dirname, "kasir_final.json");

function readDB() {
  try {
    return JSON.parse(fs.readFileSync(DB_FILE, "utf8"));
  } catch (err) {
    return {
      users: [
        { id: 1, username: "admin", password: "12345" },
        { id: 2, username: "kasir", password: "kasir123" }
      ],
      login: [],
      produk: [],
      keranjang: [],
      checkout: []
    };
  }
}

function saveDB(db) {
  fs.writeFileSync(DB_FILE, JSON.stringify(db, null, 2), "utf8");
}

function send(res, statusCode, payload) {
  res.writeHead(statusCode, {
    "Content-Type": "application/json; charset=utf-8",
    "Access-Control-Allow-Origin": "*",
    "Access-Control-Allow-Methods": "GET, POST, PUT, PATCH, DELETE, OPTIONS",
    "Access-Control-Allow-Headers": "Content-Type"
  });
  res.end(JSON.stringify(payload, null, 2));
}

function success(res, statusCode, message, data = null) {
  send(res, statusCode, {
    success: true,
    status: "BERHASIL",
    message,
    data
  });
}

function failure(res, statusCode, message, data = null) {
  send(res, statusCode, {
    success: false,
    status: "GAGAL",
    message,
    data
  });
}

function getBody(req) {
  return new Promise((resolve, reject) => {
    let raw = "";
    req.on("data", chunk => {
      raw += chunk;
      if (raw.length > 1_000_000) req.destroy();
    });
    req.on("end", () => {
      if (!raw.trim()) return resolve({});
      try {
        resolve(JSON.parse(raw));
      } catch {
        reject(new Error("Body harus berupa JSON yang valid."));
      }
    });
    req.on("error", reject);
  });
}

function nextId(items) {
  if (!Array.isArray(items) || items.length === 0) return 1;
  return Math.max(...items.map(x => Number(x.id) || 0)) + 1;
}

function findById(items, id) {
  return Array.isArray(items)
    ? items.find(item => String(item.id) === String(id))
    : null;
}

const server = http.createServer(async (req, res) => {
  if (req.method === "OPTIONS") {
    res.writeHead(204, {
      "Access-Control-Allow-Origin": "*",
      "Access-Control-Allow-Methods": "GET, POST, PUT, PATCH, DELETE, OPTIONS",
      "Access-Control-Allow-Headers": "Content-Type"
    });
    return res.end();
  }

  const url = new URL(req.url, `http://${req.headers.host || "localhost"}`);
  const parts = url.pathname.split("/").filter(Boolean);
  const method = req.method.toUpperCase();

  if (url.pathname === "/") {
    return success(res, 200, "Server API Kasir berjalan", {
      server: "Nendenn Kasir API",
      port: PORT,
      endpoints: [
        "GET /login?username=admin&password=12345",
        "GET /produk",
        "GET /produk/:id",
        "POST /produk",
        "PUT /produk/:id",
        "PATCH /produk/:id",
        "DELETE /produk/:id",
        "POST /keranjang",
        "POST /checkout"
      ]
    });
  }

  let db = readDB();

  try {
    // 1. LOGIN
    if (parts[0] === "login" && method === "GET") {
      const username = url.searchParams.get("username");
      const password = url.searchParams.get("password");

      const user = (db.users || []).find(
        u => u.username === username && u.password === password
      );

      if (!user) {
        return failure(res, 401, "Username atau password salah");
      }

      return success(res, 200, "Login berhasil", {
        id: user.id,
        username: user.username
      });
    }

    // 2. GET ALL PRODUCTS
    if (parts[0] === "produk" && parts.length === 1 && method === "GET") {
      return success(res, 200, "Data produk berhasil diambil", db.produk || []);
    }

    // 3. GET PRODUCT DETAIL
    if (parts[0] === "produk" && parts.length === 2 && method === "GET") {
      const product = findById(db.produk || [], parts[1]);

      if (!product) return failure(res, 404, "Produk tidak ditemukan");

      return success(res, 200, "Detail produk berhasil diambil", product);
    }

    // 4. CREATE PRODUCT
    if (parts[0] === "produk" && parts.length === 1 && method === "POST") {
      const body = await getBody(req);

      if (!body.nama || body.harga === undefined || body.stok === undefined || !body.kategori) {
        return failure(res, 400, "nama, harga, stok, dan kategori wajib diisi");
      }

      const product = {
        id: nextId(db.produk || []),
        nama: body.nama,
        harga: Number(body.harga),
        stok: Number(body.stok),
        kategori: body.kategori
      };

      db.produk = db.produk || [];
      db.produk.push(product);
      saveDB(db);

      return success(res, 201, "Produk berhasil ditambahkan", product);
    }

    // 5. PUT PRODUCT
    if (parts[0] === "produk" && parts.length === 2 && method === "PUT") {
      const product = findById(db.produk || [], parts[1]);

      if (!product) return failure(res, 404, "Produk tidak ditemukan");

      const body = await getBody(req);

      if (!body.nama || body.harga === undefined || body.stok === undefined || !body.kategori) {
        return failure(res, 400, "PUT wajib mengirim nama, harga, stok, dan kategori");
      }

      product.nama = body.nama;
      product.harga = Number(body.harga);
      product.stok = Number(body.stok);
      product.kategori = body.kategori;
      saveDB(db);

      return success(res, 200, "Produk berhasil diperbarui", product);
    }

    // 6. PATCH PRODUCT
    if (parts[0] === "produk" && parts.length === 2 && method === "PATCH") {
      const product = findById(db.produk || [], parts[1]);

      if (!product) return failure(res, 404, "Produk tidak ditemukan");

      const body = await getBody(req);

      if (body.nama !== undefined) product.nama = body.nama;
      if (body.harga !== undefined) product.harga = Number(body.harga);
      if (body.stok !== undefined) product.stok = Number(body.stok);
      if (body.kategori !== undefined) product.kategori = body.kategori;

      saveDB(db);

      return success(res, 200, "Produk berhasil diperbarui sebagian", product);
    }

    // 7. DELETE PRODUCT
    if (parts[0] === "produk" && parts.length === 2 && method === "DELETE") {
      const index = (db.produk || []).findIndex(
        item => String(item.id) === String(parts[1])
      );

      if (index === -1) return failure(res, 404, "Produk tidak ditemukan");

      const deleted = db.produk.splice(index, 1)[0];
      saveDB(db);

      return success(res, 200, "Produk berhasil dihapus", deleted);
    }

    // 8. ADD TO CART
    if (parts[0] === "keranjang" && parts.length === 1 && method === "POST") {
      const body = await getBody(req);
      const product = findById(db.produk || [], body.produkId);

      if (!product) return failure(res, 404, "Produk tidak ditemukan");
      if (!body.jumlah || Number(body.jumlah) <= 0) {
        return failure(res, 400, "Jumlah harus lebih dari 0");
      }
      if (Number(body.jumlah) > Number(product.stok)) {
        return failure(res, 400, "Stok produk tidak mencukupi");
      }

      const jumlah = Number(body.jumlah);
      const item = {
        id: nextId(db.keranjang || []),
        produkId: product.id,
        nama: product.nama,
        harga: product.harga,
        jumlah,
        subtotal: product.harga * jumlah
      };

      db.keranjang = db.keranjang || [];
      db.keranjang.push(item);
      saveDB(db);

      return success(res, 201, "Produk berhasil ditambahkan ke keranjang", item);
    }

    // 9. CHECKOUT
    if (parts[0] === "checkout" && parts.length === 1 && method === "POST") {
      const body = await getBody(req);
      const cart = db.keranjang || [];

      if (cart.length === 0) {
        return failure(res, 400, "Keranjang masih kosong");
      }

      const subtotal = cart.reduce(
        (sum, item) => sum + Number(item.subtotal || 0),
        0
      );
      const diskon = Number(body.diskon || 0);
      const total = subtotal - diskon;
      const bayar = Number(body.bayar || 0);

      if (bayar < total) {
        return failure(res, 400, "Uang pembayaran tidak mencukupi", {
          total,
          bayar,
          kekurangan: total - bayar
        });
      }

      const transaction = {
        id: nextId(db.checkout || []),
        subtotal,
        diskon,
        total,
        bayar,
        kembalian: bayar - total,
        items: cart
      };

      db.checkout = db.checkout || [];
      db.checkout.push(transaction);

      // Kurangi stok setelah checkout.
      for (const item of cart) {
        const product = findById(db.produk || [], item.produkId);
        if (product) product.stok = Number(product.stok) - Number(item.jumlah);
      }

      db.keranjang = [];
      saveDB(db);

      return success(res, 201, "Checkout berhasil", transaction);
    }

    return failure(res, 404, "Endpoint tidak ditemukan");
  } catch (err) {
    return failure(res, 500, err.message || "Terjadi kesalahan server");
  }
});

server.listen(PORT, () => {
  console.log("========================================");
  console.log(" NENDENN KASIR API");
  console.log(" Server berjalan di:");
  console.log(` http://localhost:${PORT}`);
  console.log("========================================");
});
