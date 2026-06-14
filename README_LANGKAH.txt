LANGKAH MENJALANKAN SMARTWASTE MONITOR

1. Copy folder smartwaste_monitor ke folder htdocs XAMPP.
2. Jalankan Apache dan MySQL di XAMPP.
3. Buka phpMyAdmin, import file database.sql.
4. Akses: http://localhost/smartwaste_monitor
5. Register akun operator.
6. Login, lalu masuk dashboard.
7. Tambah data monitoring dengan foto jpg/jpeg/png.
8. Cek daftar monitoring, edit, dan hapus data.
9. Uji REST API di Postman:
   - GET    http://localhost/smartwaste_monitor/api/monitoring
   - GET    http://localhost/smartwaste_monitor/api/monitoring/1
   - POST   http://localhost/smartwaste_monitor/api/monitoring
   - PUT    http://localhost/smartwaste_monitor/api/monitoring/1
   - DELETE http://localhost/smartwaste_monitor/api/monitoring/1

Body POST/PUT JSON contoh:
{
  "user_id": 1,
  "lokasi_tempat_sampah": "Taman Kota",
  "waktu_monitoring": "2026-06-14 09:00:00",
  "volume_sampah": 85,
  "deskripsi": "Tempat sampah hampir meluap",
  "foto_bukti": "api-no-file.png"
}

Menjalankan React:
1. Masuk folder react_frontend.
2. Jalankan npm install.
3. Jalankan npm run dev.
4. React akan mengambil data dari API PHP.
