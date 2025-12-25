project-kelasan/
├── app/
│   ├── Filament/
│   │   └── Resources/
│   │       ├── KelasResource.php
│   │       ├── SiswaResource.php
│   │       ├── GaleriResource.php
│   │       ├── KegiatanResource.php
│   │       └── PesanResource.php
│   │
│   ├── Http/
│   │   └── Controllers/
│   │       ├── HomeController.php
│   │       ├── ProfilKelasController.php
│   │       ├── SiswaController.php
│   │       ├── GaleriController.php
│   │       ├── KegiatanController.php
│   │       └── PesanController.php
│   │
│   ├── Models/
│   │   ├── Kelas.php
│   │   ├── Siswa.php
│   │   ├── Galeri.php
│   │   ├── Kegiatan.php
│   │   └── Pesan.php
│   │
│   └── Providers/
│
├── database/
│   ├── factories/
│   │   ├── SiswaFactory.php
│   │   └── GaleriFactory.php
│   │
│   ├── migrations/
│   │   ├── 2025_01_01_000001_create_kelas_table.php
│   │   ├── 2025_01_01_000002_create_siswas_table.php
│   │   ├── 2025_01_01_000003_create_kegiatans_table.php
│   │   ├── 2025_01_01_000004_create_galeris_table.php
│   │   └── 2025_01_01_000005_create_pesans_table.php
│   │
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── KelasSeeder.php
│       └── SiswaSeeder.php
│
├── public/
│   └── storage/   (hasil dari storage:link)
│
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   └── app.blade.php
│   │   │
│   │   ├── home/
│   │   │   └── index.blade.php
│   │   │
│   │   ├── kelas/
│   │   │   └── profile.blade.php
│   │   │
│   │   ├── siswa/
│   │   │   ├── index.blade.php
│   │   │   └── show.blade.php
│   │   │
│   │   ├── galeri/
│   │   │   ├── index.blade.php
│   │   │   └── show.blade.php
│   │   │
│   │   ├── kegiatan/
│   │   │   └── index.blade.php
│   │   │
│   │   └── pesan/
│   │       └── create.blade.php
│   │
│   ├── css/
│   └── js/
│
├── routes/
│   ├── web.php
│   ├── auth.php
│   └── filament.php
│
├── storage/
│   └── app/
│       └── public/
│           ├── kelas/
│           ├── siswa/
│           ├── galeri/
│           └── kegiatan/
│
├── .env
├── artisan
└── composer.json
