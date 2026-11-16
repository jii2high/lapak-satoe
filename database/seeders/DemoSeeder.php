<?php

namespace Database\Seeders;

use App\Enums\ApplicationStatus;
use App\Enums\OrderStatus;
use App\Enums\ReportStatus;
use App\Enums\Role;
use App\Enums\StoreStatus;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Report;
use App\Models\SellerApplication;
use App\Models\Store;
use App\Models\User;
use App\Models\UserRole;
use App\Models\Wishlist;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (User::query()->where('email', 'rani@lapaksatoe.test')->exists()) {
            $this->command?->info('Demo data sudah ada, dilewati.');

            return;
        }

        $buyer = $this->user('Rani Puspita', 'rani', 'rani@lapaksatoe.test', Role::Buyer);
        $rina = $this->user('Ibu Rina', 'ibu-rina', 'rina@lapaksatoe.test', Role::Seller);
        $budi = $this->user('Pak Budi', 'pak-budi', 'budi@lapaksatoe.test', Role::Seller);
        $nadia = $this->user('Nadia', 'nadia', 'nadia@lapaksatoe.test', Role::Seller);
        $sinta = $this->user('Sinta Maharani', 'sinta', 'sinta@lapaksatoe.test', Role::Buyer);

        $kue = Store::create([
            'user_id' => $rina->id,
            'name' => 'Dapur Ibu Rina',
            'slug' => 'dapur-ibu-rina',
            'description' => 'Kue kering dan roti rumahan, dibuat setiap pagi.',
            'whatsapp' => '081234567801',
            'status' => StoreStatus::Open,
        ]);

        $kantin = Store::create([
            'user_id' => $budi->id,
            'name' => 'Kantin Pak Budi',
            'slug' => 'kantin-pak-budi',
            'description' => 'Makanan berat dan minuman dingin untuk jam istirahat.',
            'whatsapp' => '081234567802',
            'status' => StoreStatus::Open,
        ]);

        $kreasi = Store::create([
            'user_id' => $nadia->id,
            'name' => 'Kreasi Nadia',
            'slug' => 'kreasi-nadia',
            'description' => 'Gelang dan aksesori buatan tangan dari manik dan perak.',
            'whatsapp' => '081234567803',
            'status' => StoreStatus::Closed,
        ]);

        $makanan = Category::query()->where('name', 'Makanan')->firstOrFail();
        $minuman = Category::query()->where('name', 'Minuman')->firstOrFail();
        $kerajinan = Category::query()->where('name', 'Kerajinan')->firstOrFail();
        $fashion = Category::query()->where('name', 'Fashion')->firstOrFail();

        $nastar = $this->product($kue, $makanan, 'Kue Nastar Keju', 12500, 24, 31,
            'Nastar lembut dengan selai nanas dan taburan keju Edam.', 'nastar-keju');
        $bolu = $this->product($kue, $makanan, 'Bolu Cokelat Kukus', 18000, 8, 12,
            'Bolu kukus cokelat, teksturnya lembut dan tidak terlalu manis.', 'bolu-cokelat');
        $roti = $this->product($kue, $makanan, 'Roti Gandum Utuh', 22000, 6, 9,
            'Roti gandum tanpa pengawet, cocok untuk sarapan.', 'roti-gandum');
        $tart = $this->product($kue, $makanan, 'Tart Buah Mini', 15000, 0, 20,
            'Tart mini dengan krim vanila dan buah potong segar.', 'tart-buah');

        $jeruk = $this->product($kantin, $minuman, 'Es Jeruk Segar', 5000, 40, 58,
            'Perasan jeruk asli dengan es batu, tanpa pemanis buatan.', 'es-jeruk');
        $kopi = $this->product($kantin, $minuman, 'Kopi Susu Gula Aren', 12000, 18, 27,
            'Kopi susu dengan gula aren, disajikan dingin.', 'kopi-susu');
        $ayam = $this->product($kantin, $makanan, 'Ayam Panggang Sambal', 20000, 12, 44,
            'Ayam panggang dengan sambal bawang dan lalapan.', 'ayam-panggang');
        $burger = $this->product($kantin, $makanan, 'Burger Komplit', 17000, 15, 38,
            'Burger daging sapi, telur, dan kentang goreng.', 'burger-komplit');

        $this->product($kreasi, $kerajinan, 'Kalung Mutiara', 45000, 4, 3,
            'Kalung mutiara air tawar dengan rantai perak.', 'kalung-mutiara');
        $gelang = $this->product($kreasi, $kerajinan, 'Gelang Manik', 15000, 9, 7,
            'Gelang manik warna-warni, diikat tangan satu per satu.', 'gelang-manik');
        $this->product($kreasi, $kerajinan, 'Bros Perak', 65000, 2, 1,
            'Bros perak dengan batu biru, dibuat terbatas.', 'bros-perak');
        $this->product($kreasi, $fashion, 'Hijab Voal Motif', 35000, 11, 6,
            'Hijab voal motif daun, adem dan tidak menerawang.', 'hijab-voal');

        $unconfirmed = $this->order($buyer, $kue, OrderStatus::Unconfirmed, [
            [$nastar, 2], [$roti, 1],
        ], '-1 jam');
        $awaiting = $this->order($buyer, $kantin, OrderStatus::AwaitingBuyer, [
            [$ayam, 1], [$jeruk, 2],
        ], '-3 jam');
        $this->order($buyer, $kue, OrderStatus::Completed, [
            [$bolu, 1], [$nastar, 1],
        ], '-2 hari');
        $this->order($buyer, $kreasi, OrderStatus::Cancelled, [
            [$tart, 1],
        ], '-4 hari');

        $unconfirmed->forceFill(['remind_at' => now()->addHours(10)])->save();
        $awaiting->forceFill(['auto_confirm_at' => now()->addHours(46)])->save();

        Wishlist::create(['user_id' => $buyer->id, 'product_id' => $kopi->id]);
        Wishlist::create(['user_id' => $buyer->id, 'product_id' => $gelang->id]);
        Wishlist::create(['user_id' => $buyer->id, 'store_id' => $kantin->id]);

        $cart = Cart::create(['user_id' => $buyer->id]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $nastar->id, 'qty' => 2]);
        CartItem::create(['cart_id' => $cart->id, 'product_id' => $kopi->id, 'qty' => 1]);

        Report::create([
            'reporter_id' => $buyer->id,
            'reported_user_id' => $budi->id,
            'product_id' => $burger->id,
            'store_id' => $kantin->id,
            'order_id' => $awaiting->id,
            'violation_type' => 'Barang tidak sesuai',
            'description' => 'Kemasan burger penyok dan kentang sudah dingin saat diterima.',
            'status' => ReportStatus::New,
        ]);

        $application = SellerApplication::create([
            'user_id' => $sinta->id,
            'full_name' => 'Sinta Maharani',
            'nis' => '2324100187',
            'whatsapp' => '081234567804',
            'store_name' => 'Kertas Sinta',
            'description' => 'Alat tulis dan aksesori meja dari kertas daur ulang.',
            'status' => ApplicationStatus::Pending,
            'agreed_terms_at' => now()->subDays(2),
        ]);

        $application->categories()->attach([$kerajinan->id, $fashion->id]);

        foreach ([
            ['Pesanan baru masuk', 'Pesanan LS dari Rani Puspita menunggu konfirmasi.', '/seller/orders'],
            ['Laporan produk baru', 'Burger Komplit dilaporkan oleh pembeli.', '/admin/reports'],
        ] as $i => [$type, $message, $url]) {
            User::query()->where('email', $i === 0 ? 'rina@lapaksatoe.test' : 'admin@lapaksatoe.test')
                ->first()?->notifications()->create([
                    'id' => (string) \Illuminate\Support\Str::uuid(),
                    'type' => 'demo',
                    'data' => ['type' => $type, 'message' => $message, 'url' => $url],
                    'read_at' => null,
                ]);
        }
    }

    private function user(string $displayName, string $username, string $email, Role $role): User
    {
        $user = User::create([
            'display_name' => $displayName,
            'username' => $username,
            'email' => $email,
            'password' => 'password',
            'active_role' => $role,
            'email_verified_at' => now(),
            'is_active' => true,
        ]);

        foreach ([Role::Buyer, $role] as $each) {
            UserRole::firstOrCreate(['user_id' => $user->id, 'role' => $each->value]);
        }

        return $user;
    }

    /**
     * @return \App\Models\Product
     */
    private function product(
        Store $store,
        Category $category,
        string $name,
        int $price,
        int $stock,
        int $sold,
        string $description,
        string $image,
    ): Product {
        $product = Product::create([
            'store_id' => $store->id,
            'category_id' => $category->id,
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'stock' => $stock,
            'reserved' => 0,
            'sold_count' => $sold,
            'is_active' => true,
            'is_suspended' => false,
        ]);

        ProductImage::create([
            'product_id' => $product->id,
            'path' => 'products/'.$image.'.jpg',
            'sort' => 0,
        ]);

        return $product;
    }

    /**
     * @param  array<int, array{0: Product, 1: int}>  $items
     */
    private function order(User $buyer, Store $store, OrderStatus $status, array $items, string $age): Order
    {
        $total = 0;
        foreach ($items as [$product, $qty]) {
            $total += $product->price * $qty;
        }

        $createdAt = now()->modify($age);

        $order = Order::create([
            'code' => 'LS-'.\Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(8)),
            'buyer_id' => $buyer->id,
            'store_id' => $store->id,
            'status' => $status,
            'total' => $total,
            'expires_at' => $createdAt->copy()->addHours(24),
            'remind_at' => $createdAt->copy()->addHours(12),
        ]);

        $order->forceFill([
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
            'confirmed_at' => in_array($status, [OrderStatus::Pending, OrderStatus::AwaitingBuyer, OrderStatus::Completed], true)
                ? $createdAt->copy()->addMinutes(30) : null,
            'seller_done_at' => in_array($status, [OrderStatus::AwaitingBuyer, OrderStatus::Completed], true)
                ? $createdAt->copy()->addHours(2) : null,
            'completed_at' => $status === OrderStatus::Completed ? $createdAt->copy()->addHours(5) : null,
            'cancelled_by' => $status === OrderStatus::Cancelled ? 'buyer' : null,
            'cancel_note' => $status === OrderStatus::Cancelled ? 'Salah pilih produk.' : null,
        ])->save();

        foreach ($items as [$product, $qty]) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'price' => $product->price,
                'qty' => $qty,
                'subtotal' => $product->price * $qty,
            ]);
        }

        return $order;
    }
}