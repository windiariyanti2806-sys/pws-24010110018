# REST API Wilayah

- Nama: Windi Ariyanti
- NIM: 24010110018

## Perhitungan Nomor Provinsi

(18 mod 38) + 1 = 19, yaitu Nusa Tenggara Timur (kode 53).

## Endpoint City

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/cities | Daftar, paginasi 10, urut kode |
| GET | /api/provinces/{province}/cities | Daftar per induk |
| GET | /api/cities/{city} | Detail beserta induk |
| POST | /api/cities | Tambah |
| PUT, PATCH | /api/cities/{city} | Ubah |
| DELETE | /api/cities/{city} | Hapus (soft delete) |

## Endpoint District

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/districts | Daftar, paginasi 10, urut kode |
| GET | /api/cities/{city}/districts | Daftar per induk |
| GET | /api/districts/{district} | Detail beserta induk |
| POST | /api/districts | Tambah |
| PUT, PATCH | /api/districts/{district} | Ubah |
| DELETE | /api/districts/{district} | Hapus (soft delete) |
