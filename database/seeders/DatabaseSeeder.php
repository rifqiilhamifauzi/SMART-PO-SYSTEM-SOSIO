<?php

namespace Database\Seeders;

use App\Models\AppNotification;
use App\Models\CampusLocation;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderStatusHistory;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductImage;
use App\Models\Review;
use App\Models\Store;
use App\Models\StoreCategory;
use App\Models\StoreVerification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Users
        $admin = User::create([
            'name' => 'Administrator Kampus',
            'email' => 'admin@preorder.test',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
            'phone' => '081234567890',
            'avatar' => null,
            'nim' => 'ADMIN-UIN-001',
            'major' => 'Pusat Pengembangan Bisnis & Inkubator UIN SGD',
            'email_verified_at' => now(),
        ]);

        $sellerKantin = User::create([
            'name' => 'Pak Asep (Kedai Kampus)',
            'email' => 'kantin@preorder.test',
            'password' => Hash::make('password'),
            'role' => 'seller_store',
            'is_active' => true,
            'phone' => '081234567891',
            'avatar' => null,
            'nim' => null,
            'major' => 'Pengelola Kios Kantin GSG',
            'email_verified_at' => now(),
        ]);

        $sellerKopi = User::create([
            'name' => 'Kang Dimas (Kopi Sudut)',
            'email' => 'kopisudut@preorder.test',
            'password' => Hash::make('password'),
            'role' => 'seller_store',
            'is_active' => true,
            'phone' => '081234567892',
            'avatar' => null,
            'nim' => null,
            'major' => 'Pengelola Kios Rektorat',
            'email_verified_at' => now(),
        ]);

        $sellerBuEuis = User::create([
            'name' => 'Ibu Euis (Kantin Bu Euis)',
            'email' => 'bueuis@preorder.test',
            'password' => Hash::make('password'),
            'role' => 'seller_store',
            'is_active' => true,
            'phone' => '081234567893',
            'avatar' => null,
            'nim' => null,
            'major' => 'Kantin Fakultas Saintek',
            'email_verified_at' => now(),
        ]);

        $sellerMahasiswa = User::create([
            'name' => 'Rifqi Ilhami (Rifqi Food)',
            'email' => 'mahasiswa@preorder.test',
            'password' => Hash::make('password'),
            'role' => 'seller_student',
            'is_active' => true,
            'phone' => '081234567894',
            'avatar' => null,
            'nim' => '1217050001',
            'major' => 'Teknik Informatika (FST)',
            'email_verified_at' => now(),
        ]);

        $sellerSweet = User::create([
            'name' => 'Annisa Zahra (Sweet Corner)',
            'email' => 'sweetcorner@preorder.test',
            'password' => Hash::make('password'),
            'role' => 'seller_student',
            'is_active' => true,
            'phone' => '081234567895',
            'avatar' => null,
            'nim' => '1217050042',
            'major' => 'Manajemen Bisnis Syariah (FEBI)',
            'email_verified_at' => now(),
        ]);

        $sellerKreasi = User::create([
            'name' => 'Fajar Pratama (Kreasi Mahasiswa)',
            'email' => 'kreasimhs@preorder.test',
            'password' => Hash::make('password'),
            'role' => 'seller_student',
            'is_active' => true,
            'phone' => '081234567896',
            'avatar' => null,
            'nim' => '1217050088',
            'major' => 'Komunikasi & Penyiaran Islam (FDK)',
            'email_verified_at' => now(),
        ]);

        $pendingSeller = User::create([
            'name' => 'Dewi Lestari (Snack Mhs)',
            'email' => 'pending@preorder.test',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_active' => true,
            'phone' => '081234567897',
            'avatar' => null,
            'nim' => '1227050015',
            'major' => 'Ekonomi Syariah (FEBI)',
            'email_verified_at' => now(),
        ]);

        $buyer = User::create([
            'name' => 'Ahmad Fauzan',
            'email' => 'buyer@preorder.test',
            'password' => Hash::make('password'),
            'role' => 'user',
            'is_active' => true,
            'phone' => '081987654321',
            'avatar' => null,
            'nim' => '1217050099',
            'major' => 'Teknik Informatika',
            'email_verified_at' => now(),
        ]);

        // 2. Campus Locations (UIN Sunan Gunung Djati Bandung)
        $locGSG = CampusLocation::create([
            'name' => 'Kantin Gedung Serba Guna (GSG)',
            'code' => 'KANTIN-GSG',
            'building_name' => 'Gedung Anwar Musaddad (GSG)',
            'description' => 'Area pujasera sentral dekat lapangan utama dan perpustakaan pusat UIN SGD.',
            'is_active' => true,
        ]);

        $locRektorat = CampusLocation::create([
            'name' => 'Kantin Belakang Rektorat',
            'code' => 'KANTIN-REKTORAT',
            'building_name' => 'Gedung Rektorat Kampus 1',
            'description' => 'Kantin asri di samping danau kampus & taman rektorat.',
            'is_active' => true,
        ]);

        $locSaintek = CampusLocation::create([
            'name' => 'Kantin Fakultas Sains & Teknologi',
            'code' => 'KANTIN-SAINTEK',
            'building_name' => 'Gedung FST & Fakultas Psikologi',
            'description' => 'Kantin favorit mahasiswa fakultas teknik dan sains.',
            'is_active' => true,
        ]);

        $locKopma = CampusLocation::create([
            'name' => 'Kantin Student Center & Kopma',
            'code' => 'KANTIN-SC',
            'building_name' => 'Gedung Student Center Lt. 1',
            'description' => 'Pusat aktivitas ormawa dan UKM kampus UIN SGD.',
            'is_active' => true,
        ]);

        $locKampus2 = CampusLocation::create([
            'name' => 'Kantin Kampus 2 UIN SGD (Cipadung)',
            'code' => 'KANTIN-KAMPUS-2',
            'building_name' => 'Gedung Perkuliahan Kampus 2',
            'description' => 'Area kantin lantai dasar kampus 2 Jl. Soekarno-Hatta / Cipadung.',
            'is_active' => true,
        ]);

        // 3. Store Categories
        $catFood = StoreCategory::create(['name' => 'Makanan Berat & Olahan', 'slug' => 'makanan-berat']);
        $catDrink = StoreCategory::create(['name' => 'Minuman & Cafe Kampus', 'slug' => 'minuman-cafe']);
        $catSnack = StoreCategory::create(['name' => 'Jajanan & Camilan Tradisional', 'slug' => 'jajanan-camilan']);
        $catBakery = StoreCategory::create(['name' => 'Bakery & Dessert Box', 'slug' => 'bakery-dessert']);
        $catCraft = StoreCategory::create(['name' => 'Merchandise & Handycraft', 'slug' => 'merchandise-handycraft']);

        // 4. Product Categories
        $pcatMeal = ProductCategory::create(['name' => 'Makanan Berat', 'slug' => 'makanan-berat', 'icon' => 'UtensilsCrossed', 'description' => 'Nasi ayam, rice bowl, mie, dan menu makan siang mahasiswa']);
        $pcatDrink = ProductCategory::create(['name' => 'Minuman & Kopi', 'slug' => 'minuman-kopi', 'icon' => 'Coffee', 'description' => 'Kopi susu, es teh jumbo, matcha, boba, dan jus segar']);
        $pcatSnack = ProductCategory::create(['name' => 'Jajanan & Gorengan', 'slug' => 'jajanan-gorengan', 'icon' => 'Flame', 'description' => 'Cireng, cilok kuah, risol mayo, dan camilan gurih']);
        $pcatDessert = ProductCategory::create(['name' => 'Dessert & Roti', 'slug' => 'dessert-roti', 'icon' => 'Cake', 'description' => 'Dessert box lumer, roti bakar, brownies, cookies']);
        $pcatMerch = ProductCategory::create(['name' => 'Merchandise & Kreatif', 'slug' => 'merchandise-kreatif', 'icon' => 'Sparkles', 'description' => 'Gantungan kunci, tote bag UIN, stiker, dan karya kreatif']);

        // 5. Stores - UIN Canteen
        $storeKedai = Store::create([
            'user_id' => $sellerKantin->id,
            'name' => 'Kedai Kampus',
            'slug' => 'kedai-kampus',
            'type' => 'canteen',
            'campus_location_id' => $locGSG->id,
            'store_category_id' => $catFood->id,
            'booth_number' => 'Kios No. 04',
            'description' => 'Spesialis hidangan ayam geprek krispi sambal korek dan paket nasi kenyang hemat untuk mahasiswa UIN Sunan Gunung Djati.',
            'logo' => null,
            'phone' => '081234567891',
            'whatsapp_number' => '6281234567891',
            'status' => 'active',
            'is_open' => true,
            'po_status' => 'open',
            'po_start_time' => now()->startOfDay(),
            'po_end_time' => now()->addDays(7)->endOfDay(),
            'po_batch_info' => 'Batch Siang (Ambil jam 11:30 - 13:00) & Batch Sore (Ambil jam 15:30 - 17:00)',
            'estimated_prep_time' => '30 - 45 Menit',
            'rating_avg' => 4.85,
            'rating_count' => 38,
        ]);

        $storeKopi = Store::create([
            'user_id' => $sellerKopi->id,
            'name' => 'Kopi Sudut',
            'slug' => 'kopi-sudut',
            'type' => 'canteen',
            'campus_location_id' => $locRektorat->id,
            'store_category_id' => $catDrink->id,
            'booth_number' => 'Kios No. 02',
            'description' => 'Kedai kopi ramah kantong mahasiswa di samping taman rektorat. Biji kopi pilihan dengan racikan gula aren autentik.',
            'logo' => null,
            'phone' => '081234567892',
            'whatsapp_number' => '6281234567892',
            'status' => 'active',
            'is_open' => true,
            'po_status' => 'open',
            'po_start_time' => now()->startOfDay(),
            'po_end_time' => now()->addDays(7)->endOfDay(),
            'po_batch_info' => 'Pre-order pagi siap jam 09.00, siang siap jam 13.00',
            'estimated_prep_time' => '15 - 30 Menit',
            'rating_avg' => 4.90,
            'rating_count' => 52,
        ]);

        $storeBuEuis = Store::create([
            'user_id' => $sellerBuEuis->id,
            'name' => 'Kantin Bu Euis',
            'slug' => 'kantin-bu-euis',
            'type' => 'canteen',
            'campus_location_id' => $locSaintek->id,
            'store_category_id' => $catSnack->id,
            'booth_number' => 'Kios Saintek No. 01',
            'description' => 'Aneka masakan Sunda rumahan, cireng isi ayam suwir pedas nagih, dan jajanan hangat khas Bandung.',
            'logo' => null,
            'phone' => '081234567893',
            'whatsapp_number' => '6281234567893',
            'status' => 'active',
            'is_open' => true,
            'po_status' => 'open',
            'po_start_time' => now()->startOfDay(),
            'po_end_time' => now()->addDays(7)->endOfDay(),
            'po_batch_info' => 'Pre-order H-1 atau pagi hari untuk bekal kelas',
            'estimated_prep_time' => '1 Jam',
            'rating_avg' => 4.80,
            'rating_count' => 29,
        ]);

        // 6. Stores - Student Marketplace
        $storeRifqi = Store::create([
            'user_id' => $sellerMahasiswa->id,
            'name' => 'Rifqi Food',
            'slug' => 'rifqi-food',
            'type' => 'student',
            'campus_location_id' => null,
            'store_category_id' => $catFood->id,
            'booth_number' => 'Stand Inkubator FEBI / Delivery Kampus',
            'description' => 'Bisnis kuliner mahasiswa Teknik Informatika UIN SGD. Menyajikan Rice Bowl Japanese Teriyaki dan Blackpepper dengan porsi puas.',
            'logo' => null,
            'phone' => '081234567894',
            'whatsapp_number' => '6281234567894',
            'status' => 'active',
            'is_open' => true,
            'po_status' => 'open',
            'po_start_time' => now()->startOfDay(),
            'po_end_time' => now()->addDays(5)->endOfDay(),
            'po_batch_info' => 'Batch PO Setiap Hari Selasa & Kamis (Pengiriman jam istirahat sholat Dzuhur)',
            'estimated_prep_time' => '1 Hari Sebelum (H-1)',
            'rating_avg' => 4.95,
            'rating_count' => 45,
        ]);

        StoreVerification::create([
            'store_id' => $storeRifqi->id,
            'admin_id' => $admin->id,
            'status' => 'approved',
            'student_id_number' => '1217050001',
            'student_id_card' => null,
            'notes' => 'Verifikasi mahasiswa FST aktif tingkat akhir. Proposal bisnis wirausaha disetujui.',
            'submitted_at' => now()->subDays(10),
            'verified_at' => now()->subDays(9),
        ]);

        $storeSweet = Store::create([
            'user_id' => $sellerSweet->id,
            'name' => 'Sweet Corner',
            'slug' => 'sweet-corner',
            'type' => 'student',
            'campus_location_id' => null,
            'store_category_id' => $catBakery->id,
            'booth_number' => 'Pre-order Mandiri Mahasiswa FEBI',
            'description' => 'Home bakery buatan mahasiswa Manajemen Bisnis Syariah. Dessert box lumer cokelat Belgia, fudgy brownies, dan tiramisu cup premium.',
            'logo' => null,
            'phone' => '081234567895',
            'whatsapp_number' => '6281234567895',
            'status' => 'active',
            'is_open' => true,
            'po_status' => 'open',
            'po_start_time' => now()->startOfDay(),
            'po_end_time' => now()->addDays(4)->endOfDay(),
            'po_batch_info' => 'Batch PO Jumat Berkah (Ambil di Gazebo Tarbiyah atau Delivery Fakultas)',
            'estimated_prep_time' => '2 Hari (Freshly Baked)',
            'rating_avg' => 4.92,
            'rating_count' => 31,
        ]);

        StoreVerification::create([
            'store_id' => $storeSweet->id,
            'admin_id' => $admin->id,
            'status' => 'approved',
            'student_id_number' => '1217050042',
            'student_id_card' => null,
            'notes' => 'KTM dan verifikasi prodi Manajemen terverifikasi sah.',
            'submitted_at' => now()->subDays(7),
            'verified_at' => now()->subDays(6),
        ]);

        $storeKreasi = Store::create([
            'user_id' => $sellerKreasi->id,
            'name' => 'Kreasi Mahasiswa',
            'slug' => 'kreasi-mahasiswa',
            'type' => 'student',
            'campus_location_id' => null,
            'store_category_id' => $catCraft->id,
            'booth_number' => 'Workshop FDK Kampus 1',
            'description' => 'Merchandise resmi karya mahasiswa UIN Bandung: Gantungan kunci akrilik custom nama prodi, tote bag kanvas estetis, pin ormawa, dan stiker waterproof.',
            'logo' => null,
            'phone' => '081234567896',
            'whatsapp_number' => '6281234567896',
            'status' => 'active',
            'is_open' => true,
            'po_status' => 'open',
            'po_start_time' => now()->startOfDay(),
            'po_end_time' => now()->addDays(14)->endOfDay(),
            'po_batch_info' => 'Batch PO Produksi Cetak Akrilik Custom Mingguan',
            'estimated_prep_time' => '3 - 5 Hari Kerja',
            'rating_avg' => 4.88,
            'rating_count' => 20,
        ]);

        StoreVerification::create([
            'store_id' => $storeKreasi->id,
            'admin_id' => $admin->id,
            'status' => 'approved',
            'student_id_number' => '1217050088',
            'student_id_card' => null,
            'notes' => 'Unit usaha kreatif mahasiswa FDK lolos kurasi wirausaha muda.',
            'submitted_at' => now()->subDays(5),
            'verified_at' => now()->subDays(4),
        ]);

        // 7. Store - Pending Verification for Admin Demo
        $storePending = Store::create([
            'user_id' => $pendingSeller->id,
            'name' => 'Snack Mahasiswa Baru',
            'slug' => 'snack-mahasiswa-baru',
            'type' => 'student',
            'campus_location_id' => null,
            'store_category_id' => $catSnack->id,
            'booth_number' => 'Koridor FEBI',
            'description' => 'Menjual aneka makaroni pedas level, basreng daun jeruk renyah, dan keripik kaca gurih buatan anak rantau.',
            'logo' => null,
            'phone' => '081234567897',
            'whatsapp_number' => '6281234567897',
            'status' => 'pending',
            'is_open' => false,
            'po_status' => 'closed',
            'po_batch_info' => 'Menunggu verifikasi admin inkubator bisnis',
            'estimated_prep_time' => '1 Hari',
            'rating_avg' => 0.00,
            'rating_count' => 0,
        ]);

        StoreVerification::create([
            'store_id' => $storePending->id,
            'admin_id' => null,
            'status' => 'pending',
            'student_id_number' => '1227050015',
            'student_id_card' => null,
            'notes' => 'Pendaftaran toko baru oleh mahasiswa angkatan 2022 FEBI. Menunggu verifikasi dokumen identitas.',
            'submitted_at' => now()->subHours(6),
        ]);

        // 8. Products
        // Kedai Kampus Products
        $pGeprek = Product::create([
            'store_id' => $storeKedai->id,
            'product_category_id' => $pcatMeal->id,
            'name' => 'Nasi Ayam Geprek Sambal Korek',
            'slug' => 'nasi-ayam-geprek-sambal-korek',
            'description' => 'Paket komplit: Nasi pulen hangat + Ayam fillet crispy digeprek dengan cabai rawit domba asli khas Pasundan + lalapan timun segar dan tahu tempe goreng.',
            'price' => 15000,
            'stock' => 50,
            'is_unlimited_stock' => false,
            'is_available' => true,
            'is_preorder' => true,
            'min_order' => 1,
            'max_order' => 20,
            'po_lead_time' => 'Pesan 1 jam sebelum atau H-1',
            'total_sold' => 140,
            'rating_avg' => 4.90,
        ]);

        $pRoti = Product::create([
            'store_id' => $storeKedai->id,
            'product_category_id' => $pcatDessert->id,
            'name' => 'Roti Bakar Coklat Keju Susu',
            'slug' => 'roti-bakar-coklat-keju-susu',
            'description' => 'Roti tawar tebal dipanggang margarin wangi dengan isian coklat meses melimpah, parutan keju cheddar gurih, dan kental manis nikmat.',
            'price' => 12000,
            'stock' => 30,
            'is_unlimited_stock' => false,
            'is_available' => true,
            'is_preorder' => true,
            'min_order' => 1,
            'po_lead_time' => 'Siap dalam 30 menit',
            'total_sold' => 65,
            'rating_avg' => 4.80,
        ]);

        // Kopi Sudut Products
        $pEsKopi = Product::create([
            'store_id' => $storeKopi->id,
            'product_category_id' => $pcatDrink->id,
            'name' => 'Es Kopi Susu Aren Sudut',
            'slug' => 'es-kopi-susu-aren-sudut',
            'description' => 'Espresso house blend robusta-arabika dipadukan susu creamy segar dan gula aren murni Ciamis. Sensasi rasa seimbang, menyegarkan suasana belajar.',
            'price' => 13000,
            'stock' => 100,
            'is_unlimited_stock' => false,
            'is_available' => true,
            'is_preorder' => true,
            'min_order' => 1,
            'po_lead_time' => 'Pesan pagi untuk jam istirahat',
            'total_sold' => 220,
            'rating_avg' => 4.95,
        ]);

        $pMatcha = Product::create([
            'store_id' => $storeKopi->id,
            'product_category_id' => $pcatDrink->id,
            'name' => 'Iced Creamy Matcha Latte',
            'slug' => 'iced-creamy-matcha-latte',
            'description' => 'Matcha bubuk premium dengan susu segar dan sentuhan sirup vanila. Manis pas tidak eneg, cocok teman nugas di kampus.',
            'price' => 14000,
            'stock' => 50,
            'is_unlimited_stock' => false,
            'is_available' => true,
            'is_preorder' => true,
            'min_order' => 1,
            'po_lead_time' => 'Siap dalam 20 menit',
            'total_sold' => 88,
            'rating_avg' => 4.85,
        ]);

        // Kantin Bu Euis Products
        $pCireng = Product::create([
            'store_id' => $storeBuEuis->id,
            'product_category_id' => $pcatSnack->id,
            'name' => 'Cireng Isi Ayam Suwir Pedas (Isi 5)',
            'slug' => 'cireng-isi-ayam-suwir-pedas',
            'description' => 'Cireng kenyal renyah di luar, dengan isian suwiran daging ayam bumbu rempah pedas daun jeruk berlimpah. Selalu digoreng dadakan saat pesanan diambil.',
            'price' => 10000,
            'stock' => 40,
            'is_unlimited_stock' => false,
            'is_available' => true,
            'is_preorder' => true,
            'min_order' => 1,
            'po_lead_time' => 'Pre-order 1 jam sebelumnya',
            'total_sold' => 195,
            'rating_avg' => 4.85,
        ]);

        // Rifqi Food Products
        $pRiceBowl = Product::create([
            'store_id' => $storeRifqi->id,
            'product_category_id' => $pcatMeal->id,
            'name' => 'Rice Bowl Beef Teriyaki Special',
            'slug' => 'rice-bowl-beef-teriyaki-special',
            'description' => 'Daging sapi iris pilihan dimasak dengan saus teriyaki manis gurih meresap, disajikan di atas nasi hangat aromatik dengan telur mata sapi dan taburan wijen.',
            'price' => 20000,
            'stock' => 35,
            'is_unlimited_stock' => false,
            'is_available' => true,
            'is_preorder' => true,
            'min_order' => 1,
            'po_lead_time' => 'PO H-1 (Ditutup jam 21.00 setiap hari)',
            'total_sold' => 110,
            'rating_avg' => 4.96,
        ]);

        $pAyamKatsu = Product::create([
            'store_id' => $storeRifqi->id,
            'product_category_id' => $pcatMeal->id,
            'name' => 'Rice Bowl Chicken Katsu Curry',
            'slug' => 'rice-bowl-chicken-katsu-curry',
            'description' => 'Chicken katsu fillet renyah bumbu kari kental jepang lengkap dengan potongan wortel & kentang empuk serta nasi jepang pulen.',
            'price' => 18000,
            'stock' => 40,
            'is_unlimited_stock' => false,
            'is_available' => true,
            'is_preorder' => true,
            'min_order' => 1,
            'po_lead_time' => 'PO H-1',
            'total_sold' => 95,
            'rating_avg' => 4.90,
        ]);

        // Sweet Corner Products
        $pDessertBox = Product::create([
            'store_id' => $storeSweet->id,
            'product_category_id' => $pcatDessert->id,
            'name' => 'Dessert Box Belgian Choco Melt',
            'slug' => 'dessert-box-belgian-choco-melt',
            'description' => 'Lapisan sponge cake lembut dilapisi mousse coklat Belgia, lelehan dark chocolate ganache, dan choco chips renyah dalam boks ukuran 250ml.',
            'price' => 25000,
            'stock' => 25,
            'is_unlimited_stock' => false,
            'is_available' => true,
            'is_preorder' => true,
            'min_order' => 1,
            'po_lead_time' => 'PO H-2 (Dibuat fresh per batch)',
            'total_sold' => 84,
            'rating_avg' => 4.95,
        ]);

        $pBrownies = Product::create([
            'store_id' => $storeSweet->id,
            'product_category_id' => $pcatDessert->id,
            'name' => 'Fudgy Brownies Shiny Crust Bites (Isi 16)',
            'slug' => 'fudgy-brownies-shiny-crust-bites',
            'description' => 'Brownies panggang tekstur chewy fudgy dengan lapisan shiny crust berkilau dan aneka topping: almond slice, keju, choco chips, dan oreo crumbles.',
            'price' => 30000,
            'stock' => 20,
            'is_unlimited_stock' => false,
            'is_available' => true,
            'is_preorder' => true,
            'min_order' => 1,
            'po_lead_time' => 'PO H-2',
            'total_sold' => 62,
            'rating_avg' => 4.88,
        ]);

        // Kreasi Mahasiswa Products
        $pGantungan = Product::create([
            'store_id' => $storeKreasi->id,
            'product_category_id' => $pcatMerch->id,
            'name' => 'Gantungan Kunci Custom Akrilik Prodi UIN SGD',
            'slug' => 'gantungan-kunci-custom-akrilik-prodi-uin-sgd',
            'description' => 'Gantungan kunci akrilik 2 sisi anti luntur dengan desain maskot prodi kampus, fakultas, atau custom nama dan NIM sendiri. Ring besi kuat premium.',
            'price' => 12000,
            'stock' => 150,
            'is_unlimited_stock' => true,
            'is_available' => true,
            'is_preorder' => true,
            'min_order' => 1,
            'po_lead_time' => 'PO Produksi 3 Hari',
            'total_sold' => 160,
            'rating_avg' => 4.90,
        ]);

        $pToteBag = Product::create([
            'store_id' => $storeKreasi->id,
            'product_category_id' => $pcatMerch->id,
            'name' => 'Tote Bag Kanvas Minimalis "UIN Bandung Pride"',
            'slug' => 'tote-bag-kanvas-minimalis-uin-bandung',
            'description' => 'Tote bag kain kanvas tebal warna broken white dengan sablon presisi tipografi quotes kampus, dilengkapi resleting utama dan saku kecil di dalam.',
            'price' => 35000,
            'stock' => 50,
            'is_unlimited_stock' => false,
            'is_available' => true,
            'is_preorder' => true,
            'min_order' => 1,
            'po_lead_time' => 'PO 3 - 4 Hari',
            'total_sold' => 45,
            'rating_avg' => 4.85,
        ]);

        // 9. Orders for Demo Showcasing different statuses
        // Order 1: Completed (Kedai Kampus)
        $order1 = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $buyer->id,
            'store_id' => $storeKedai->id,
            'status' => 'completed',
            'fulfillment_type' => 'pickup',
            'pickup_location' => 'Kios No. 04 Kantin GSG UIN SGD',
            'total_amount' => 30000,
            'buyer_notes' => 'Cabainya level 5 sangat pedas ya mas, terima kasih!',
            'seller_notes' => 'Siap kak, pesanan telah diselesaikan dan diambil.',
            'estimated_ready_at' => now()->subDays(2)->setHour(12)->setMinute(30),
            'pickup_time' => now()->subDays(2)->setHour(12)->setMinute(35),
            'completed_at' => now()->subDays(2)->setHour(12)->setMinute(40),
            'created_at' => now()->subDays(2)->subHours(3),
        ]);

        OrderItem::create([
            'order_id' => $order1->id,
            'product_id' => $pGeprek->id,
            'product_name' => $pGeprek->name,
            'price' => 15000,
            'quantity' => 2,
            'subtotal' => 30000,
            'notes' => 'Level pedas maksimal',
        ]);

        OrderStatusHistory::create([
            'order_id' => $order1->id,
            'status' => 'pending',
            'notes' => 'Pesanan berhasil dibuat oleh pembeli',
            'changed_by_user_id' => $buyer->id,
            'created_at' => now()->subDays(2)->subHours(3),
        ]);
        OrderStatusHistory::create([
            'order_id' => $order1->id,
            'status' => 'confirmed',
            'notes' => 'Pesanan diterima penjual Kedai Kampus',
            'changed_by_user_id' => $sellerKantin->id,
            'created_at' => now()->subDays(2)->subHours(2),
        ]);
        OrderStatusHistory::create([
            'order_id' => $order1->id,
            'status' => 'ready_for_pickup',
            'notes' => 'Pesanan telah siap diambil di Kios No. 04 Kantin GSG',
            'changed_by_user_id' => $sellerKantin->id,
            'created_at' => now()->subDays(2)->setHour(12)->setMinute(25),
        ]);
        OrderStatusHistory::create([
            'order_id' => $order1->id,
            'status' => 'completed',
            'notes' => 'Pesanan telah diterima oleh pembeli',
            'changed_by_user_id' => $sellerKantin->id,
            'created_at' => now()->subDays(2)->setHour(12)->setMinute(40),
        ]);

        Review::create([
            'order_id' => $order1->id,
            'store_id' => $storeKedai->id,
            'product_id' => $pGeprek->id,
            'user_id' => $buyer->id,
            'rating' => 5,
            'comment' => 'Ayamnya bener-bener renyah dan sambalnya nendang pol! Siap tepat waktu pas jam keluar kelas.',
            'seller_reply' => 'Alhamdulillah, terima kasih kak Ahmad! Ditunggu PO selanjutnya yaa.',
        ]);

        // Order 2: Processing (Rifqi Food - Student Marketplace)
        $order2 = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $buyer->id,
            'store_id' => $storeRifqi->id,
            'status' => 'processing',
            'fulfillment_type' => 'delivery',
            'delivery_address' => 'Gedung FST Lt. 3 Lab Software Engineering UIN SGD',
            'total_amount' => 38000,
            'buyer_notes' => 'Bisa diantar jam 12.15 pas jam istirahat ya kak.',
            'seller_notes' => 'Pesanan sedang dipersiapkan untuk batch siang ini.',
            'estimated_ready_at' => now()->addHours(2),
            'created_at' => now()->subHours(2),
        ]);

        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $pRiceBowl->id,
            'product_name' => $pRiceBowl->name,
            'price' => 20000,
            'quantity' => 1,
            'subtotal' => 20000,
            'notes' => 'Daging jangan terlalu manis',
        ]);
        OrderItem::create([
            'order_id' => $order2->id,
            'product_id' => $pAyamKatsu->id,
            'product_name' => $pAyamKatsu->name,
            'price' => 18000,
            'quantity' => 1,
            'subtotal' => 18000,
            'notes' => 'Saus curry dipisah jika memungkinkan',
        ]);

        OrderStatusHistory::create([
            'order_id' => $order2->id,
            'status' => 'pending',
            'notes' => 'Pesanan Pre-Order dibuat oleh pembeli',
            'changed_by_user_id' => $buyer->id,
            'created_at' => now()->subHours(2),
        ]);
        OrderStatusHistory::create([
            'order_id' => $order2->id,
            'status' => 'confirmed',
            'notes' => 'Penjual menyetujui pesanan',
            'changed_by_user_id' => $sellerMahasiswa->id,
            'created_at' => now()->subHour(),
        ]);
        OrderStatusHistory::create([
            'order_id' => $order2->id,
            'status' => 'processing',
            'notes' => 'Bahan sedang dimasak fresh untuk jadwal pengantaran',
            'changed_by_user_id' => $sellerMahasiswa->id,
            'created_at' => now()->subMinutes(30),
        ]);

        // Order 3: Pending confirmation (Kopi Sudut)
        $order3 = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $buyer->id,
            'store_id' => $storeKopi->id,
            'status' => 'pending',
            'fulfillment_type' => 'pickup',
            'pickup_location' => 'Kios No. 02 Kantin Rektorat',
            'total_amount' => 27000,
            'buyer_notes' => 'Less sugar untuk es kopi arennya ya.',
            'estimated_ready_at' => now()->addMinutes(45),
            'created_at' => now()->subMinutes(15),
        ]);

        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $pEsKopi->id,
            'product_name' => $pEsKopi->name,
            'price' => 13000,
            'quantity' => 1,
            'subtotal' => 13000,
            'notes' => 'Less sugar 50%',
        ]);
        OrderItem::create([
            'order_id' => $order3->id,
            'product_id' => $pMatcha->id,
            'product_name' => $pMatcha->name,
            'price' => 14000,
            'quantity' => 1,
            'subtotal' => 14000,
            'notes' => 'Normal ice',
        ]);

        OrderStatusHistory::create([
            'order_id' => $order3->id,
            'status' => 'pending',
            'notes' => 'Pesanan baru menunggu konfirmasi dari Kopi Sudut',
            'changed_by_user_id' => $buyer->id,
            'created_at' => now()->subMinutes(15),
        ]);

        // 10. Sample Conversations and Messages
        // Conversation 1: Buyer with Rifqi Food
        $convRifqi = Conversation::create([
            'store_id' => $storeRifqi->id,
            'buyer_id' => $buyer->id,
            'seller_id' => $sellerMahasiswa->id,
            'last_message' => 'Baik kak, pesanan Rice Bowl sudah masuk list batch jam 12 ya!',
            'last_message_at' => now()->subMinutes(25),
        ]);

        Message::create([
            'conversation_id' => $convRifqi->id,
            'sender_id' => $buyer->id,
            'message' => 'Halo kak Rifqi, saya sudah checkout pesanan Rice Bowl beef teriyaki & chicken katsu ya.',
            'is_read' => true,
            'read_at' => now()->subMinutes(40),
            'created_at' => now()->subMinutes(45),
        ]);
        Message::create([
            'conversation_id' => $convRifqi->id,
            'sender_id' => $sellerMahasiswa->id,
            'message' => 'Halo kak Ahmad! Siap, kami konfirmasi pesanannya. Ada catatan khusus untuk tingkat kematangan telur?',
            'is_read' => true,
            'read_at' => now()->subMinutes(35),
            'created_at' => now()->subMinutes(38),
        ]);
        Message::create([
            'conversation_id' => $convRifqi->id,
            'sender_id' => $buyer->id,
            'message' => 'Telurnya matang sempurna saja kak. Nanti diantar ke Lab Software ya.',
            'is_read' => true,
            'read_at' => now()->subMinutes(28),
            'created_at' => now()->subMinutes(30),
        ]);
        Message::create([
            'conversation_id' => $convRifqi->id,
            'sender_id' => $sellerMahasiswa->id,
            'message' => 'Baik kak, pesanan Rice Bowl sudah masuk list batch jam 12 ya!',
            'is_read' => false,
            'created_at' => now()->subMinutes(25),
        ]);

        // Conversation 2: Buyer with Kedai Kampus
        $convKedai = Conversation::create([
            'store_id' => $storeKedai->id,
            'buyer_id' => $buyer->id,
            'seller_id' => $sellerKantin->id,
            'last_message' => 'Terima kasih banyak atas kunjungannya, mas!',
            'last_message_at' => now()->subDays(2),
        ]);

        Message::create([
            'conversation_id' => $convKedai->id,
            'sender_id' => $buyer->id,
            'message' => 'Pak, ayam gepreknya saya ambil pas bel istirahat ya.',
            'is_read' => true,
            'read_at' => now()->subDays(2)->subHours(2),
            'created_at' => now()->subDays(2)->subHours(2)->subMinutes(5),
        ]);
        Message::create([
            'conversation_id' => $convKedai->id,
            'sender_id' => $sellerKantin->id,
            'message' => 'Mangga mas, tos disiapkeun dina bungkus rapih.',
            'is_read' => true,
            'read_at' => now()->subDays(2)->subHour(),
            'created_at' => now()->subDays(2)->subHour(),
        ]);
        Message::create([
            'conversation_id' => $convKedai->id,
            'sender_id' => $sellerKantin->id,
            'message' => 'Terima kasih banyak atas kunjungannya, mas!',
            'is_read' => true,
            'read_at' => now()->subDays(2),
            'created_at' => now()->subDays(2),
        ]);

        // 11. Sample Notifications
        AppNotification::create([
            'user_id' => $buyer->id,
            'title' => 'Pesanan Sedang Diproses',
            'message' => 'Pesanan ' . $order2->order_number . ' dari Rifqi Food sedang dipersiapkan untuk pengantaran.',
            'link' => '/orders/' . $order2->id,
            'type' => 'order',
            'is_read' => false,
            'created_at' => now()->subMinutes(29),
        ]);

        AppNotification::create([
            'user_id' => $sellerMahasiswa->id,
            'title' => 'Pesanan Pre-Order Baru!',
            'message' => 'Ahmad Fauzan membuat pesanan Pre-Order baru (' . $order2->order_number . ') senilai Rp 38.000.',
            'link' => '/seller/orders/' . $order2->id,
            'type' => 'order',
            'is_read' => true,
            'read_at' => now()->subHour(),
            'created_at' => now()->subHours(2),
        ]);

        AppNotification::create([
            'user_id' => $admin->id,
            'title' => 'Pengajuan Toko Mahasiswa Baru',
            'message' => 'Toko "Snack Mahasiswa Baru" oleh Dewi Lestari menunggu verifikasi pendaftaran.',
            'link' => '/admin/verifications',
            'type' => 'store',
            'is_read' => false,
            'created_at' => now()->subHours(6),
        ]);
    }
}
