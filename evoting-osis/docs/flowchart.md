# Flowchart E-Voting OSIS

Diagram sederhana alur utama aplikasi:

```mermaid
flowchart TD
    A([Mulai]) --> B[Beranda]
    B --> C{Pilih peran}

    C -->|Admin| D[Login admin]
    D --> E{Login valid?}
    E -->|Tidak| D
    E -->|Ya| F[Dashboard admin]
    F --> G[Kelola kandidat, siswa, token, dan pengaturan voting]
    F --> H[Lihat hasil voting]
    G --> F
    H --> F
    F --> I([Logout admin])

    C -->|Pemilih| J[Login dengan NIS dan token]
    J --> K{Voting aktif dan akun valid?}
    K -->|Tidak| J
    K -->|Ya| L[Lihat kandidat dan visi misi]
    L --> M[Pilih kandidat]
    M --> N{Konfirmasi pilihan?}
    N -->|Tidak| L
    N -->|Ya| O[Simpan suara dan tandai token digunakan]
    O --> P[Hapus sesi pemilih]
    P --> Q([Selesai])

    G -. data .-> R[(Database)]
    O -. data .-> R
    H -. data .-> R
```
