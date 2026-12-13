# SmartFarm React

Tampilan responsive berdasarkan referensi SmartFarm yang diberikan.

## Fitur
- Login
- Register
- Lupa password
- Dashboard utama
- Sidebar responsive
- Tanaman, Lahan, Jadwal, Monitoring
- Deteksi Penyakit AI
- Hama & Penyakit
- Riwayat, Panen, Laporan
- Pengaturan / Profil
- Responsive untuk HP Android/iPhone, tablet, dan desktop
- Siap dihubungkan ke REST API/backend

## Menjalankan
Pastikan Node.js sudah terpasang.

```bash
npm install
npm run dev
```

Kemudian buka alamat Vite yang muncul, biasanya `http://localhost:5173`.

Untuk build:
```bash
npm run build
```

## Catatan
Data login masih demo dan disimpan di localStorage. Untuk aplikasi nyata, ganti fungsi login/register dengan endpoint API.
