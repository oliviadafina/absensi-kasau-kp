# Flowchart Sistem Absensi Berbasis Geolocation & QR Code

Berikut adalah flowchart yang memvisualisasikan cara kerja sistem absensi yang berjalan di sistem ini, mulai dari sisi pengguna (Browser/Frontend) hingga pemrosesan data di server (Laravel/Backend) dan interaksinya dengan basis data.

```mermaid
flowchart TD
    %% Styling
    classDef frontend fill:#e1f5fe,stroke:#0288d1,stroke-width:2px;
    classDef backend fill:#e8f5e9,stroke:#388e3c,stroke-width:2px;
    classDef error fill:#ffebee,stroke:#d32f2f,stroke-width:2px;
    classDef success fill:#fff3e0,stroke:#f57c00,stroke-width:2px;

    %% Nodes
    A([Mulai]) --> B[User Membuka Halaman Absensi\n(Blade View)]:::frontend
    B --> C{Browser Meminta\nAkses Lokasi?}:::frontend
    
    C -- Ditolak --> D[Absensi Gagal\nHarus Izinkan Akses Lokasi]:::error
    C -- Diizinkan --> E[JavaScript HTML5 Geolocation:\nMengambil Latitude & Longitude]:::frontend
    
    E --> F[User Scan QR Code Absensi\natau Tekan Tombol Checkout]:::frontend
    F --> G[Frontend Kirim Payload ke Server\n(qr_code, latitude, longitude)]:::frontend
    
    G --> H[Laravel AttendanceController\nMenerima Request API]:::backend
    
    H --> I{Validasi Token QR\nCocok dgn Token Hari Ini?}:::backend
    I -- Tidak (Bukan Checkout) --> J[Return Error:\nQR Code Tidak Valid/Kadaluarsa]:::error
    
    I -- Ya / Checkout --> K[Proses Geofencing:\nHitung Jarak dengan Haversine Formula]:::backend
    K --> L{Jarak Lokasi User <=\nRadius Kantor?}:::backend
    
    L -- Tidak --> M[Return Error:\nBerada di Luar Radius Kantor]:::error
    
    L -- Ya --> N[Query Database (MySQL):\nCek Data Absen User Hari Ini]:::backend
    
    N --> O{Ada Data Absen\nSakit/Izin/Cuti/dll?}:::backend
    O -- Ya --> P[Return Error:\nTidak Dapat Absen (Sudah Ada Status)]:::error
    
    O -- Tidak --> Q{Apakah Data Absen\nSudah Tersedia?}:::backend
    
    Q -- Belum (Absen Masuk) --> R[Buat Record Baru\nSimpan: time_in, latlon_in]:::backend
    R --> S([Response Success:\nAbsen Masuk Berhasil]):::success
    
    Q -- Sudah (Absen Pulang) --> T{Apakah time_out\nSudah Terisi?}:::backend
    
    T -- Sudah --> U[Return Error:\nAnda Sudah Melakukan Absen Pulang]:::error
    T -- Belum --> V[Update Record Absen\nSimpan: time_out, latlon_out]:::backend
    V --> W([Response Success:\nAbsen Pulang Berhasil]):::success
```

### Keterangan Teknologi:
1. **Frontend (Biru)**: Menggunakan HTML5, JavaScript, dan antarmuka Blade Template. API bawaan browser `navigator.geolocation` sangat krusial di tahap ini untuk secara diam-diam mendapatkan koordinat `latitude` dan `longitude` pengguna dengan persetujuan mereka.
2. **Backend (Hijau)**: Dibangun dengan kerangka kerja Laravel. Terdapat tiga proses validasi utama:
   - **Validasi Kriptografi Sederhana**: Memeriksa pencocokan format string QR Code.
   - **Kalkulasi Geofencing (Haversine Formula)**: Secara matematis menghitung jarak antara lokasi GPS yang dikirim dengan pusat koordinat (`$company->latitude`, `$company->longitude`) yang ada di database.
   - **Logika Cek Status Kehadiran**: Mencegah *double entry* atau pertentangan status (misal user yang sedang 'cuti' tidak boleh scan masuk).
3. **Penyimpanan**: Membaca dan menulis status kehadiran (`time_in`, `time_out`, dsb) di *database* dengan basis Eloquent ORM.

Flowchart di atas mewakili keseluruhan fungsi `processScan()` yang saat ini telah tertanam di dalam controller sistem absensi kamu.
