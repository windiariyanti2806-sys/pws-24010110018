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

## Tugas 3: JWT dan Hak Akses

| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE provinces | 401 | 403 | 403 | boleh |
| POST, PUT, PATCH, DELETE cities, districts | 401 | 403 | boleh | boleh |
| POST restore cities, districts | 401 | 403 | 403 | boleh |

### Restore berhasil (200)

```json
{"data":{"id":10,"province_id":5,"code":"K119449","name":"Kota Uji","created_at":"2026-12-25T09:02:20.000000Z","updated_at":"2026-12-25T09:02:20.000000Z"}}
```

### Restore ditolak (409)

```json
{"message":"Province is deleted."}
```