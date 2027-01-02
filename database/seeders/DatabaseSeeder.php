<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Gallery;
use App\Models\SiteProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Site Profile (1 baris)
        SiteProfile::create([
            'site_name'  => 'SetupSpace',
            'tagline'    => 'Inspirasi Desk Setup, Custom Keyboard & PC Build',
            'about_text' => 'SetupSpace adalah tempat berkumpulnya para pencinta produktivitas, kreator, gamer, dan perakit PC di Indonesia. Di sini kamu bisa pamer setup meja kerja, berbagi spesifikasinya, dan baca review serta panduan seputar periferal.',
            'email'      => 'hello@setupspace.local',
            'phone'      => '0812-0000-1111',
            'address'    => 'Jl. Teknologi Raya No. 42, Bandung',
            'logo'       => null,
        ]);

        // 2. Users (1 Admin + 3 Member)
        $admin = User::create([
            'name'     => 'Admin SetupSpace',
            'npm'      => 'ADM-0001',
            'email'    => 'admin@setupspace.test',
            'password' => Hash::make('admin123'),
            'address'  => 'Kantor Pusat SetupSpace, Bandung',
            'phone'    => '0812-1000-2000',
            'photo'    => null,
            'role'     => 'admin',
        ]);

        $users = collect([
            [
                'name'    => 'Raka Pratama',
                'npm'     => 'DEV-2026-001',
                'email'   => 'raka@setupspace.test',
                'address' => 'Jl. Dago Asri No. 12, Bandung',
                'phone'   => '0812-3456-7890',
            ],
            [
                'name'    => 'Nadia Putri',
                'npm'     => 'DEV-2026-002',
                'email'   => 'nadia@setupspace.test',
                'address' => 'Jl. Kaliurang KM 5, Yogyakarta',
                'phone'   => '0813-2222-3333',
            ],
            [
                'name'    => 'Dimas Saputra',
                'npm'     => 'DEV-2026-003',
                'email'   => 'dimas@setupspace.test',
                'address' => 'Jl. Kemang Selatan No. 8, Jakarta',
                'phone'   => '0857-4444-5555',
            ],
        ])->map(function ($item, $index) {
            return User::create([
                ...$item,
                'password'   => Hash::make('password123'),
                'photo'      => null,
                'role'       => 'user',
                'created_at' => now()->subMonths(4 - $index),
                'updated_at' => now()->subMonths(4 - $index),
            ]);
        });

        // 3. Categories
        $categories = [
            'desk-setup'      => Category::create(['name' => 'Desk Setup', 'slug' => 'desk-setup', 'type' => 'all']),
            'custom-keyboard' => Category::create(['name' => 'Custom Keyboard', 'slug' => 'custom-keyboard', 'type' => 'all']),
            'pc-build'        => Category::create(['name' => 'PC Build', 'slug' => 'pc-build', 'type' => 'all']),
            'peripherals'     => Category::create(['name' => 'Peripherals', 'slug' => 'peripherals', 'type' => 'gallery']),
            'tips-tutorial'   => Category::create(['name' => 'Tips & Tutorial', 'slug' => 'tips-tutorial', 'type' => 'article']),
        ];

        // 4. Galleries (simpan file foto asli di storage/app/public/galleries/ sesuai nama di bawah)
        $galleries = [
            [
                'user_id'     => $users[0]->id,
                'category_id' => $categories['desk-setup']->id,
                'title'       => 'Minimalist Walnut Coding Desk',
                'image'       => 'galleries/setup-1.jpg',
                'specs'       => "Monitor: LG 27\" 4K IPS\nMeja: Solid Walnut 160x70cm\nKursi: Ergonomic Mesh Chair\nLamp: Xiaomi ScreenBar",
                'description' => 'Setup minimalis bernuansa kayu yang hangat. Enak buat ngoding dan WFH seharian, tanpa kabel berantakan.',
                'months_ago'  => 5,
            ],
            [
                'user_id'     => $users[1]->id,
                'category_id' => $categories['desk-setup']->id,
                'title'       => 'Monochrome Dual Monitor Setup',
                'image'       => 'galleries/setup-2.jpg',
                'specs'       => "Monitor 1: Dell U2723QE\nMonitor 2: Dell 24\" Vertical\nStand: North Bayou Dual Arm\nAudio: Edifier MR4 White",
                'description' => 'Monitor kedua saya pasang vertikal, jadi nyaman banget buat baca dokumentasi dan log terminal.',
                'months_ago'  => 4,
            ],
            [
                'user_id'     => $users[2]->id,
                'category_id' => $categories['pc-build']->id,
                'title'       => 'All-Black Stealth ITX Build',
                'image'       => 'galleries/pc-1.jpg',
                'specs'       => "CPU: Ryzen 7 7800X3D\nGPU: RTX 4070 Super\nRAM: 32GB DDR5 6000MHz\nCase: Cooler Master NR200P",
                'description' => 'PC mungil tanpa RGB berlebihan, tapi tetap kencang buat gaming dan rendering.',
                'months_ago'  => 3,
            ],
            [
                'user_id'     => $users[0]->id,
                'category_id' => $categories['custom-keyboard']->id,
                'title'       => 'Keychron Q1 Pro Retro Beige',
                'image'       => 'galleries/keyboard-1.jpg',
                'specs'       => "Barebone: Keychron Q1 Pro\nSwitch: Gateron Oil King (Lubed)\nKeycaps: GMK Classic Retro Clone\nMod: Tape Mod + PE Foam",
                'description' => 'Saya kejar suara ketikan yang thocky dan lembut, biar betah ngetik lama-lama.',
                'months_ago'  => 3,
            ],
            [
                'user_id'     => $users[1]->id,
                'category_id' => $categories['custom-keyboard']->id,
                'title'       => 'Split Ergo Mechanical 65%',
                'image'       => 'galleries/keyboard-2.jpg',
                'specs'       => "Layout: Split 65%\nSwitch: Gazzew Boba U4T\nKeycaps: PBT Botanical\nCable: Custom Coiled Aviator",
                'description' => 'Pergelangan tangan jadi tidak gampang pegal, dan bahu lebih rileks selama kerja.',
                'months_ago'  => 2,
            ],
            [
                'user_id'     => $users[2]->id,
                'category_id' => $categories['pc-build']->id,
                'title'       => 'White Airflow Mid-Tower 2026',
                'image'       => 'galleries/pc-2.jpg',
                'specs'       => "CPU: Intel Core Ultra 5\nGPU: RX 7800 XT White\nCooler: AIO 360mm White\nCase: Lian Li Lancool 216",
                'description' => 'Serba putih, airflow-nya lega, dan tetap adem walau dipakai berat.',
                'months_ago'  => 1,
            ],
            [
                'user_id'     => $users[0]->id,
                'category_id' => $categories['peripherals']->id,
                'title'       => 'Compact Audio & Desk Essentials',
                'image'       => 'galleries/peripheral-1.jpg',
                'specs'       => "DAC/Amp: FiiO K5 Pro\nHeadphone: Sennheiser HD560S\nMouse: Logitech MX Master 3S",
                'description' => 'Periferal andalan biar kerja lebih nyaman dan dengar musik pas santai jadi lebih enak.',
                'months_ago'  => 1,
            ],
            [
                'user_id'     => $users[1]->id,
                'category_id' => $categories['desk-setup']->id,
                'title'       => 'Cozy Night Coding Corner',
                'image'       => 'galleries/setup-3.jpg',
                'specs'       => "Ambient Light: LED Strip Warm 2700K\nDesk Mat: Wool Felt Dark Grey\nKeyboard: 75% Gasket Mount",
                'description' => 'Lampu warm di belakang meja bikin mata jauh lebih nyaman pas ngoding malam-malam.',
                'months_ago'  => 0,
            ],
        ];

        foreach ($galleries as $item) {
            $date = now()->subMonths($item['months_ago'])->subDays(rand(1, 15));
            Gallery::create([
                'user_id'     => $item['user_id'],
                'category_id' => $item['category_id'],
                'title'       => $item['title'],
                'slug'        => Str::slug($item['title']),
                'image'       => $item['image'],
                'specs'       => $item['specs'],
                'description' => $item['description'],
                'created_at'  => $date,
                'updated_at'  => $date,
            ]);
        }

        // 5. Articles
        $articles = [
            [
                'user_id'     => $users[0]->id,
                'category_id' => $categories['tips-tutorial']->id,
                'title'       => 'Cara Merapikan Kabel di Meja Kerja, Modal di Bawah 200 Ribu',
                'thumbnail'   => 'articles/article-1.jpg',
                'content'     => "Meja yang rapi bikin kerja jauh lebih fokus. Menyembunyikan kabel juga tidak perlu aksesori mahal.\n\n1. Pasang cable tray dari jaring besi di bawah meja.\n2. Ikat kabel per kelompok pakai velcro strap supaya gampang dibongkar pasang.\n3. Tempel stop kontak di bawah meja pakai double tape yang kuat.\n4. Pisahkan jalur kabel listrik dari kabel data dan display biar makin rapi.",
                'views'       => 342,
                'months_ago'  => 4,
            ],
            [
                'user_id'     => $users[1]->id,
                'category_id' => $categories['custom-keyboard']->id,
                'title'       => 'Memilih Switch Keyboard Mechanical: Linear, Tactile, atau Clicky?',
                'thumbnail'   => 'articles/article-2.jpg',
                'content'     => "Banyak pemula bingung waktu memilih switch pertamanya.\n\n- Linear: mulus dari atas sampai bawah, tanpa ganjalan. Banyak dipakai buat gaming dan cocok untuk ruang kerja bersama.\n- Tactile: ada bump halus yang terasa saat tombol ditekan. Favorit buat ngetik dan ngoding.\n- Clicky: bunyi kliknya nyaring. Seru dipakai di rumah sendiri, tapi bisa mengganggu orang di kantor atau perpustakaan.",
                'views'       => 518,
                'months_ago'  => 3,
            ],
            [
                'user_id'     => $users[2]->id,
                'category_id' => $categories['pc-build']->id,
                'title'       => 'Kesalahan Umum Saat Merakit PC Pertama Kali',
                'thumbnail'   => 'articles/article-3.jpg',
                'content'     => "Merakit PC sendiri itu seru, asal jangan sampai kena kesalahan klasik ini:\n\n1. Lupa melepas plastik pelindung di bagian bawah CPU cooler.\n2. Mencolok kabel HDMI ke motherboard, padahal pakai GPU dedicated.\n3. Lupa mengaktifkan profil XMP/EXPO, jadi RAM cuma jalan di kecepatan default.\n4. Asal pasang kipas casing tanpa memperhatikan arah angin (intake dan exhaust).",
                'views'       => 612,
                'months_ago'  => 2,
            ],
            [
                'user_id'     => $users[0]->id,
                'category_id' => $categories['desk-setup']->id,
                'title'       => 'Mahasiswa Perlu Beli Monitor Arm atau Tidak?',
                'thumbnail'   => 'articles/article-4.jpg',
                'content'     => "Stand bawaan monitor biasanya makan tempat, apalagi di meja kos yang sempit. Dengan monitor arm seharga mulai 200 ribuan, bagian bawah monitor jadi lega untuk buku catatan, keyboard, atau dock laptop.\n\nTinggi layar juga bisa disejajarkan dengan mata, jadi leher tidak cepat pegal.",
                'views'       => 289,
                'months_ago'  => 1,
            ],
            [
                'user_id'     => $users[1]->id,
                'category_id' => $categories['tips-tutorial']->id,
                'title'       => 'Cara Memilih Lampu Meja Kerja biar Mata Tidak Cepat Capek',
                'thumbnail'   => 'articles/article-5.jpg',
                'content'     => "Menatap monitor terang di ruangan gelap bikin mata terus-terusan menyesuaikan diri.\n\nCoba padukan monitor light bar dengan lampu ambient hangat (2700K–3000K) di belakang monitor. Kontras layar jadi lebih seimbang dan suasana meja terasa jauh lebih nyaman.",
                'views'       => 194,
                'months_ago'  => 0,
            ],
            [
                'user_id'     => $users[2]->id,
                'category_id' => $categories['pc-build']->id,
                'title'       => 'Draft: Rekomendasi Rakitan PC 10 Jutaan',
                'thumbnail'   => 'articles/article-6.jpg',
                'content'     => "Artikel ini belum selesai. Daftar harga komponen terbarunya masih disusun.",
                'status'      => 'draft',
                'views'       => 12,
                'months_ago'  => 0,
            ],
        ];

        foreach ($articles as $item) {
            $date = now()->subMonths($item['months_ago'])->subDays(rand(1, 12));
            Article::create([
                'user_id'     => $item['user_id'],
                'category_id' => $item['category_id'],
                'title'       => $item['title'],
                'slug'        => Str::slug($item['title']),
                'thumbnail'   => $item['thumbnail'],
                'content'     => $item['content'],
                'status'      => $item['status'] ?? 'published',
                'views'       => $item['views'],
                'created_at'  => $date,
                'updated_at'  => $date,
            ]);
        }

        // 6. Contact Messages
        Contact::insert([
            [
                'name'       => 'Budi Santoso',
                'email'      => 'budi@gmail.com',
                'subject'    => 'Kolaborasi Event Komunitas Keyboard',
                'message'    => 'Halo tim SetupSpace, boleh tidak komunitas kami adakan meetup pameran keyboard, lalu liputannya dimuat di sini?',
                'is_read'    => false,
                'created_at' => now()->subDays(2),
                'updated_at' => now()->subDays(2),
            ],
            [
                'name'       => 'Siti Rahma',
                'email'      => 'siti.rahma@yahoo.com',
                'subject'    => 'Gagal Upload Foto',
                'message'    => 'Saya gagal upload foto setup yang ukurannya 4 MB. Maksimal ukuran gambarnya berapa, ya?',
                'is_read'    => false,
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ],
            [
                'name'       => 'Andi Wijaya',
                'email'      => 'andi.w@example.com',
                'subject'    => 'Saran Kategori Baru',
                'message'    => 'Bisa tambah kategori khusus setup tablet atau iPad, tidak?',
                'is_read'    => true,
                'created_at' => now()->subDays(12),
                'updated_at' => now()->subDays(10),
            ],
            [
                'name'       => 'Fajar Nugroho',
                'email'      => 'fajar@example.com',
                'subject'    => 'Websitenya Keren',
                'message'    => 'Websitenya keren banget! Jadi referensi utama saya waktu menata meja kerja baru.',
                'is_read'    => true,
                'created_at' => now()->subDays(20),
                'updated_at' => now()->subDays(18),
            ],
        ]);
    }
}
