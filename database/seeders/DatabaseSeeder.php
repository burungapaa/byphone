<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@byphone.test'],
            [
                'name' => 'Admin BY Phone',
                'phone' => '081188990011',
                'password' => Hash::make('admin12345'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        $demoUser = User::query()->updateOrCreate(
            ['email' => 'user@byphone.test'],
            [
                'name' => 'Raka Pratama',
                'phone' => '081234567890',
                'password' => Hash::make('user12345'),
                'role' => User::ROLE_USER,
                'email_verified_at' => now(),
            ]
        );

        $extraUsers = [
            ['name' => 'Nadia Kusuma', 'email' => 'nadia@byphone.test', 'phone' => '081398765432'],
            ['name' => 'Dimas Wijaya', 'email' => 'dimas@byphone.test', 'phone' => '081511223344'],
            ['name' => 'Siti Rahmawati', 'email' => 'siti@byphone.test', 'phone' => '081755667788'],
        ];

        $customers = collect([$demoUser]);
        foreach ($extraUsers as $u) {
            $customers->push(User::query()->updateOrCreate(
                ['email' => $u['email']],
                [
                    'name' => $u['name'],
                    'phone' => $u['phone'],
                    'password' => Hash::make('user12345'),
                    'role' => User::ROLE_USER,
                    'email_verified_at' => now(),
                ]
            ));
        }

        $categoriesData = [
            ['name' => 'iPhone', 'slug' => 'iphone', 'description' => 'Ponsel pintar lini Pro dan standar bergaransi resmi Indonesia.'],
            ['name' => 'iPad', 'slug' => 'ipad', 'description' => 'Tablet bertenaga untuk produktivitas, desain, dan hiburan.'],
            ['name' => 'Mac', 'slug' => 'mac', 'description' => 'Laptop dan komputer desktop bertenaga Apple Silicon.'],
            ['name' => 'Watch', 'slug' => 'watch', 'description' => 'Jam tangan pintar untuk kesehatan, olahraga, dan konektivitas harian.'],
            ['name' => 'AirPods', 'slug' => 'airpods', 'description' => 'Perangkat audio nirkabel dengan peredam bising aktif.'],
            ['name' => 'Aksesori', 'slug' => 'aksesori', 'description' => 'Pengisi daya MagSafe, casing pelindung, stylus, dan kabel resmi.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['slug']] = Category::query()->updateOrCreate(
                ['slug' => $cat['slug']],
                $cat
            );
        }

        $productsData = [

            [
                'category' => 'iphone',
                'name' => 'iPhone 16 Pro Max 256GB',
                'slug' => 'iphone-16-pro-max-256gb',
                'price' => 22499000,
                'original_price' => 23999000,
                'stock' => 14,
                'body_color' => '#C4B5A0',
                'screen_accent' => '#26211D',
                'description' => 'Layar Super Retina XDR 6,9 inci, rangka titanium kelas dirgantara, chip A18 Pro, dan sistem kamera Pro dengan perekaman 4K 120 fps.',
                'specs' => ['Chip' => 'A18 Pro', 'Layar' => '6,9" OLED 120Hz', 'Storage' => '256GB', 'RAM' => '8GB', 'Warna' => 'Desert Titanium', 'Garansi' => 'Resmi Indonesia 1 Tahun'],
            ],
            [
                'category' => 'iphone',
                'name' => 'iPhone 16 Pro 128GB',
                'slug' => 'iphone-16-pro-128gb',
                'price' => 18999000,
                'original_price' => 19999000,
                'stock' => 9,
                'body_color' => '#B7B5AE',
                'screen_accent' => '#18181B',
                'description' => 'Performa kelas pro dengan desain ringkas 6,3 inci, tombol Kontrol Kamera khusus, dan daya tahan baterai sepanjang hari.',
                'specs' => ['Chip' => 'A18 Pro', 'Layar' => '6,3" OLED 120Hz', 'Storage' => '128GB', 'RAM' => '8GB', 'Warna' => 'Natural Titanium', 'Garansi' => 'Resmi Indonesia 1 Tahun'],
            ],
            [
                'category' => 'iphone',
                'name' => 'iPhone 16 128GB',
                'slug' => 'iphone-16-128gb',
                'price' => 14999000,
                'original_price' => 15999000,
                'stock' => 22,
                'body_color' => '#4E629C',
                'screen_accent' => '#172554',
                'description' => 'Dibekali chip A18, Tombol Tindakan, Kontrol Kamera cepat, dan kamera Fusion 48 MP untuk foto harian yang tajam.',
                'specs' => ['Chip' => 'A18', 'Layar' => '6,1" Super Retina XDR', 'Storage' => '128GB', 'RAM' => '8GB', 'Warna' => 'Ultramarine', 'Garansi' => 'Resmi Indonesia 1 Tahun'],
            ],
            [
                'category' => 'iphone',
                'name' => 'iPhone 15 128GB',
                'slug' => 'iphone-15-128gb',
                'price' => 12499000,
                'original_price' => 13999000,
                'stock' => 18,
                'body_color' => '#2C2E35',
                'screen_accent' => '#1E293B',
                'description' => 'Dynamic Island, kamera utama 48 MP dengan telefoto 2x, dan konektor USB-C universal dalam bodi aluminium matte.',
                'specs' => ['Chip' => 'A16 Bionic', 'Layar' => '6,1" Super Retina XDR', 'Storage' => '128GB', 'RAM' => '6GB', 'Warna' => 'Black', 'Garansi' => 'Resmi Indonesia 1 Tahun'],
            ],
            [
                'category' => 'iphone',
                'name' => 'iPhone 14 128GB',
                'slug' => 'iphone-14-128gb',
                'price' => 9999000,
                'original_price' => 11499000,
                'stock' => 3,
                'body_color' => '#E5E2DC',
                'screen_accent' => '#1E1B4B',
                'description' => 'Pilihan andal dengan kamera ganda 12 MP, Mode Aksi stabil, dan deteksi tabrakan otomatis.',
                'specs' => ['Chip' => 'A15 Bionic', 'Layar' => '6,1" OLED', 'Storage' => '128GB', 'RAM' => '6GB', 'Warna' => 'Starlight', 'Garansi' => 'Resmi Indonesia 1 Tahun'],
            ],

            [
                'category' => 'ipad',
                'name' => 'iPad Pro 11 M4 256GB Wi-Fi',
                'slug' => 'ipad-pro-11-m4-256gb',
                'price' => 17499000,
                'original_price' => null,
                'stock' => 7,
                'body_color' => '#27272A',
                'screen_accent' => '#0F172A',
                'description' => 'Tablet tertipis dengan layar Ultra Retina XDR Tandem OLED dan tenaga chip M4 untuk alur kerja kreatif berat.',
                'specs' => ['Chip' => 'Apple M4', 'Layar' => '11" Tandem OLED', 'Storage' => '256GB', 'RAM' => '8GB', 'Warna' => 'Space Black', 'Konektivitas' => 'Wi-Fi 6E'],
            ],
            [
                'category' => 'ipad',
                'name' => 'iPad Air 11 M2 128GB Wi-Fi',
                'slug' => 'ipad-air-11-m2-128gb',
                'price' => 10499000,
                'original_price' => 10999000,
                'stock' => 11,
                'body_color' => '#7C8798',
                'screen_accent' => '#1E293B',
                'description' => 'Keseimbangan ideal antara portabilitas dan performa M2 dengan kamera depan lanskap Center Stage.',
                'specs' => ['Chip' => 'Apple M2', 'Layar' => '11" Liquid Retina', 'Storage' => '128GB', 'RAM' => '8GB', 'Warna' => 'Blue', 'Konektivitas' => 'Wi-Fi 6E'],
            ],
            [
                'category' => 'ipad',
                'name' => 'iPad Gen 10 64GB Wi-Fi',
                'slug' => 'ipad-gen-10-64gb',
                'price' => 6299000,
                'original_price' => 6999000,
                'stock' => 19,
                'body_color' => '#D4D4D8',
                'screen_accent' => '#1D4ED8',
                'description' => 'Layar penuh 10,9 inci dengan port USB-C dan dukungan Magic Keyboard Folio untuk belajar maupun bekerja.',
                'specs' => ['Chip' => 'A14 Bionic', 'Layar' => '10,9" Liquid Retina', 'Storage' => '64GB', 'RAM' => '4GB', 'Warna' => 'Silver', 'Konektivitas' => 'Wi-Fi 6'],
            ],

            [
                'category' => 'mac',
                'name' => 'MacBook Air 13 M3 16GB/256GB',
                'slug' => 'macbook-air-13-m3-256gb',
                'price' => 17999000,
                'original_price' => 18999000,
                'stock' => 10,
                'body_color' => '#262C3A',
                'screen_accent' => '#111827',
                'description' => 'Laptop tipis tanpa kipas dengan daya tahan baterai hingga 18 jam, chip M3, dan memori terpadu 16GB.',
                'specs' => ['Chip' => 'Apple M3 (8-Core CPU)', 'Layar' => '13,6" Liquid Retina', 'RAM' => '16GB Unified', 'Storage' => '256GB SSD', 'Warna' => 'Midnight'],
            ],
            [
                'category' => 'mac',
                'name' => 'MacBook Air 15 M3 16GB/512GB',
                'slug' => 'macbook-air-15-m3-512gb',
                'price' => 22999000,
                'original_price' => null,
                'stock' => 4,
                'body_color' => '#DCD9D2',
                'screen_accent' => '#18181B',
                'description' => 'Layar luas 15,3 inci dalam bodi setipis 11,5 mm dengan enam speaker audio spasial.',
                'specs' => ['Chip' => 'Apple M3 (10-Core GPU)', 'Layar' => '15,3" Liquid Retina', 'RAM' => '16GB Unified', 'Storage' => '512GB SSD', 'Warna' => 'Starlight'],
            ],
            [
                'category' => 'mac',
                'name' => 'MacBook Pro 14 M4 16GB/512GB',
                'slug' => 'macbook-pro-14-m4-512gb',
                'price' => 27999000,
                'original_price' => 28999000,
                'stock' => 6,
                'body_color' => '#1E1E21',
                'screen_accent' => '#09090B',
                'description' => 'Layar Liquid Retina XDR 120Hz, tiga port Thunderbolt 4, HDMI, slot SDXC, dan performa tinggi chip M4.',
                'specs' => ['Chip' => 'Apple M4', 'Layar' => '14,2" Liquid Retina XDR', 'RAM' => '16GB Unified', 'Storage' => '512GB SSD', 'Warna' => 'Space Black'],
            ],
            [
                'category' => 'mac',
                'name' => 'Mac mini M4 16GB/256GB',
                'slug' => 'mac-mini-m4-256gb',
                'price' => 10499000,
                'original_price' => null,
                'stock' => 8,
                'body_color' => '#D4D4D8',
                'screen_accent' => '#1E293B',
                'description' => 'Desktop super ringkas berukuran 5x5 inci dengan port Thunderbolt 4 di belakang dan USB-C di depan.',
                'specs' => ['Chip' => 'Apple M4', 'RAM' => '16GB Unified', 'Storage' => '256GB SSD', 'Port' => 'Thunderbolt 4, HDMI, Ethernet', 'Warna' => 'Silver'],
            ],

            [
                'category' => 'watch',
                'name' => 'Apple Watch Series 10 46mm GPS',
                'slug' => 'watch-series-10-46mm-gps',
                'price' => 7299000,
                'original_price' => 7699000,
                'stock' => 12,
                'body_color' => '#18181B',
                'screen_accent' => '#0F172A',
                'description' => 'Desain paling tipis dengan layar OLED sudut lebar, sensor suhu air, dan pengisian daya cepat.',
                'specs' => ['Ukuran' => '46mm Aluminium', 'Chip' => 'S10 SiP', 'Ketahanan Air' => '50 meter', 'Warna' => 'Jet Black', 'Tali' => 'Sport Band M/L'],
            ],
            [
                'category' => 'watch',
                'name' => 'Apple Watch Ultra 2 49mm Titanium',
                'slug' => 'watch-ultra-2-49mm-titanium',
                'price' => 14999000,
                'original_price' => null,
                'stock' => 3,
                'body_color' => '#27272A',
                'screen_accent' => '#1C1917',
                'description' => 'Casing titanium tahan banting, GPS frekuensi ganda presisi tinggi, dan baterai hingga 36 jam.',
                'specs' => ['Ukuran' => '49mm Titanium', 'Chip' => 'S9 SiP', 'Ketahanan Air' => '100 meter (EN13319)', 'Warna' => 'Black Titanium', 'Kecerahan' => '3000 nits'],
            ],
            [
                'category' => 'watch',
                'name' => 'Apple Watch SE Gen 2 40mm GPS',
                'slug' => 'watch-se-gen-2-40mm-gps',
                'price' => 4299000,
                'original_price' => 4599000,
                'stock' => 16,
                'body_color' => '#E4E4E7',
                'screen_accent' => '#1E293B',
                'description' => 'Fitur pelacakan kebugaran esensial, deteksi jatuh, dan notifikasi detak jantung dengan harga terjangkau.',
                'specs' => ['Ukuran' => '40mm Aluminium', 'Chip' => 'S8 SiP', 'Ketahanan Air' => '50 meter', 'Warna' => 'Starlight', 'Tali' => 'Sport Loop'],
            ],

            [
                'category' => 'airpods',
                'name' => 'AirPods Pro 2 USB-C',
                'slug' => 'airpods-pro-2-usb-c',
                'price' => 3899000,
                'original_price' => 4299000,
                'stock' => 25,
                'body_color' => '#FFFFFF',
                'screen_accent' => '#16A34A',
                'description' => 'Peredam bising aktif hingga 2x lebih senyap, Mode Transparansi Adaptif, dan casing MagSafe USB-C.',
                'specs' => ['Chip' => 'H2 Headphone', 'ANC' => 'Active Noise Cancellation', 'Ketahanan' => 'IP54', 'Port' => 'USB-C + MagSafe', 'Baterai' => 'Hingga 30 jam'],
            ],
            [
                'category' => 'airpods',
                'name' => 'AirPods 4 Active Noise Cancellation',
                'slug' => 'airpods-4-anc',
                'price' => 2999000,
                'original_price' => null,
                'stock' => 15,
                'body_color' => '#FFFFFF',
                'screen_accent' => '#0066CC',
                'description' => 'Desain open-ear ergonomis yang kini dilengkapi peredam bising aktif dan Audio Spasial Personal.',
                'specs' => ['Chip' => 'H2', 'ANC' => 'Ya', 'Ketahanan' => 'IP54', 'Port' => 'USB-C + Wireless', 'Warna' => 'White'],
            ],
            [
                'category' => 'airpods',
                'name' => 'AirPods Max USB-C',
                'slug' => 'airpods-max-usb-c',
                'price' => 8999000,
                'original_price' => null,
                'stock' => 4,
                'body_color' => '#334155',
                'screen_accent' => '#0066CC',
                'description' => 'Headphone over-ear dengan earcup aluminium anodisasi, audio lossless via USB-C, dan ANC tingkat studio.',
                'specs' => ['Tipe' => 'Over-Ear', 'Chip' => 'Dual H1', 'Koneksi' => 'Bluetooth 5.0 & USB-C', 'Warna' => 'Midnight', 'Baterai' => 'Hingga 20 jam'],
            ],

            [
                'category' => 'aksesori',
                'name' => 'Pengisi Daya MagSafe 25W (1m)',
                'slug' => 'magsafe-charger-25w-1m',
                'price' => 799000,
                'original_price' => null,
                'stock' => 32,
                'body_color' => '#E4E4E7',
                'screen_accent' => '#18181B',
                'description' => 'Pengisian daya nirkabel cepat hingga 25W untuk seri iPhone 16 dengan penyelarasan magnet presisi.',
                'specs' => ['Daya Maks' => '25W', 'Kabel' => 'USB-C Braided 1 Meter', 'Kompatibilitas' => 'iPhone 12 ke atas & AirPods', 'Warna' => 'Silver'],
            ],
            [
                'category' => 'aksesori',
                'name' => 'Apple Pencil Pro',
                'slug' => 'apple-pencil-pro',
                'price' => 2199000,
                'original_price' => 2399000,
                'stock' => 13,
                'body_color' => '#FFFFFF',
                'screen_accent' => '#0066CC',
                'description' => 'Dilengkapi sensor tekan (squeeze), umpan balik haptik, barrel roll giroskop, dan Find My.',
                'specs' => ['Fitur' => 'Squeeze, Barrel Roll, Haptic', 'Pengisian' => 'Magnetik di sisi iPad', 'Kompatibilitas' => 'iPad Pro M4 & iPad Air M2', 'Warna' => 'White'],
            ],
            [
                'category' => 'aksesori',
                'name' => 'Adaptor Daya USB-C 20W Resmi',
                'slug' => 'usb-c-power-adapter-20w',
                'price' => 399000,
                'original_price' => null,
                'stock' => 45,
                'body_color' => '#FFFFFF',
                'screen_accent' => '#52525B',
                'description' => 'Adaptor pengisian cepat yang ringkas dan aman untuk iPhone, iPad, dan Apple Watch.',
                'specs' => ['Output' => '20W USB-C PD', 'Tipe Colokan' => 'EU / Indonesia', 'Garansi' => 'Resmi 1 Tahun', 'Warna' => 'White'],
            ],
            [
                'category' => 'aksesori',
                'name' => 'AirTag 1-Pack Pelacak Barang',
                'slug' => 'airtag-1-pack',
                'price' => 499000,
                'original_price' => null,
                'stock' => 2,
                'body_color' => '#FFFFFF',
                'screen_accent' => '#18181B',
                'description' => 'Temukan kunci, tas, atau koper Anda secara akurat menggunakan jaringan Lacak dan chip Ultra Wideband.',
                'specs' => ['Ketahanan' => 'IP67', 'Baterai' => 'CR2032 (tahan > 1 tahun)', 'Konektivitas' => 'Bluetooth & UWB', 'Warna' => 'Silver / White'],
            ],
        ];

        $createdProducts = [];
        foreach ($productsData as $item) {
            $category = $categories[$item['category']];
            $imagePath = ProductVisualSeeder::generate(
                $item['slug'],
                $item['category'],
                $item['body_color'],
                $item['screen_accent']
            );

            $createdProducts[$item['slug']] = Product::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'original_price' => $item['original_price'],
                    'stock' => $item['stock'],
                    'image' => $imagePath,
                    'specs' => $item['specs'],
                    'is_active' => true,
                ]
            );
        }

        if (Order::query()->count() === 0) {
            $sampleOrders = [
                [
                    'user' => $customers[0],
                    'code' => 'BYP-20261208-1001',
                    'status' => Order::STATUS_DONE,
                    'payment' => 'bank_transfer_bca',
                    'address' => 'Jl. Senopati No. 42, Kebayoran Baru, Jakarta Selatan 12190',
                    'days_ago' => 2,
                    'items' => [
                        ['slug' => 'iphone-16-pro-128gb', 'qty' => 1],
                        ['slug' => 'magsafe-charger-25w-1m', 'qty' => 1],
                    ],
                ],
                [
                    'user' => $customers[1],
                    'code' => 'BYP-20261209-1002',
                    'status' => Order::STATUS_SHIPPED,
                    'payment' => 'qris',
                    'address' => 'Jl. Dago Pakar Barat No. 18, Coblong, Bandung 40198',
                    'days_ago' => 1,
                    'items' => [
                        ['slug' => 'macbook-air-13-m3-256gb', 'qty' => 1],
                    ],
                ],
                [
                    'user' => $customers[2],
                    'code' => 'BYP-20261209-1003',
                    'status' => Order::STATUS_PAID,
                    'payment' => 'virtual_account',
                    'address' => 'Jl. HR Muhammad No. 110, Sukomanunggal, Surabaya 60189',
                    'days_ago' => 1,
                    'items' => [
                        ['slug' => 'airpods-pro-2-usb-c', 'qty' => 1],
                        ['slug' => 'usb-c-power-adapter-20w', 'qty' => 2],
                    ],
                ],
                [
                    'user' => $customers[3],
                    'code' => 'BYP-20261210-1004',
                    'status' => Order::STATUS_PENDING,
                    'payment' => 'bank_transfer_mandiri',
                    'address' => 'Jl. Kaliurang KM 7,5, Sleman, Yogyakarta 55281',
                    'days_ago' => 0,
                    'items' => [
                        ['slug' => 'ipad-air-11-m2-128gb', 'qty' => 1],
                        ['slug' => 'apple-pencil-pro', 'qty' => 1],
                    ],
                ],
                [
                    'user' => $customers[0],
                    'code' => 'BYP-20261205-1005',
                    'status' => Order::STATUS_DONE,
                    'payment' => 'cicilan_0',
                    'address' => 'Jl. Senopati No. 42, Kebayoran Baru, Jakarta Selatan 12190',
                    'days_ago' => 5,
                    'items' => [
                        ['slug' => 'watch-series-10-46mm-gps', 'qty' => 1],
                    ],
                ],
            ];

            foreach ($sampleOrders as $row) {
                $total = 0;
                foreach ($row['items'] as $line) {
                    $total += $createdProducts[$line['slug']]->price * $line['qty'];
                }

                $timestamp = now()->subDays($row['days_ago']);
                $order = Order::query()->create([
                    'user_id' => $row['user']->id,
                    'order_code' => $row['code'],
                    'total_price' => $total,
                    'status' => $row['status'],
                    'address' => $row['address'],
                    'payment_method' => $row['payment'],
                    'notes' => 'Mohon packing kayu dan asuransi pengiriman.',
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ]);

                foreach ($row['items'] as $line) {
                    $product = $createdProducts[$line['slug']];
                    OrderItem::query()->create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'quantity' => $line['qty'],
                        'price' => $product->price,
                    ]);
                }
            }
        }
    }
}
