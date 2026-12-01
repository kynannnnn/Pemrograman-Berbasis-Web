# Latihan Docker: Nginx + PHP-FPM + MySQL + phpMyAdmin

## Struktur

```
docker-latihan/
├── docker-compose.yml
├── .env                 # password database (jangan di-commit)
├── .gitignore
├── nginx/
│   └── default.conf     # konfigurasi nginx -> PHP-FPM
├── php/
│   └── Dockerfile       # PHP 8.3 FPM + pdo_mysql
├── mysql/
│   └── init.sql         # tabel + data awal (otomatis dijalankan)
└── src/                 # kode website (di-mount ke nginx & php)
    ├── index.php
    ├── koneksi.php
    └── style.css
```

## Menjalankan

```bash
docker compose up -d --build
```

- Website:     http://localhost:8080
- phpMyAdmin:  http://localhost:8081  (user `root`, password `rootpass`)

## Perintah berguna

```bash
docker compose ps                 # status container
docker compose logs -f php        # log PHP
docker compose down               # matikan (data tetap aman)
docker compose down -v            # matikan + HAPUS data database
```

## Catatan

- Edit file di `src/` lalu refresh browser, tidak perlu rebuild.
- `init.sql` hanya berjalan saat database pertama kali dibuat. Kalau kamu
  mengubahnya, jalankan `docker compose down -v` lalu `up` lagi.
- Di dalam container, host database adalah `db` (nama service), bukan `localhost`.
