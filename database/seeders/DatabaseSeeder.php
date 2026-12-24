<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Menu;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::updateOrCreate(
            ['username' => 'owner'],
            [
                'name' => 'Veronica (Owner)',
                'email' => 'owner@veronicafe.com',
                'password' => Hash::make('owner123'),
                'role' => 'owner',
                'is_active' => true,
            ]
        );

        $kasir1 = User::updateOrCreate(
            ['username' => 'kasir1'],
            [
                'name' => 'Rina (Kasir)',
                'email' => 'kasir1@veronicafe.com',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir',
                'is_active' => true,
            ]
        );

        $kasir2 = User::updateOrCreate(
            ['username' => 'kasir2'],
            [
                'name' => 'Budi (Kasir)',
                'email' => 'kasir2@veronicafe.com',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir',
                'is_active' => true,
            ]
        );

        $categories = [
            ['name' => 'Food', 'description' => 'Makanan berat, cemilan, bolen, dan paket hemat Veroni Caffe'],
            ['name' => 'Beverage', 'description' => 'Hot coffee, ice coffee, non-coffee, fresh juice, dan minuman'],
        ];

        $catMap = [];
        foreach ($categories as $cat) {
            $c = Category::updateOrCreate(['name' => $cat['name']], $cat);
            $catMap[$cat['name']] = $c->id;
        }

        $menus = [
            // BEVERAGE - HOT COFFEE
            ['category_id' => $catMap['Beverage'], 'name' => 'Americano', 'price' => 18000, 'description' => 'Hot Coffee - Espresso double shot dengan air panas', 'image' => 'images/menus/hot-black-coffee.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Long Black', 'price' => 18000, 'description' => 'Hot Coffee - Air panas dituang espresso dengan crema kaya', 'image' => 'images/menus/hot-black-coffee.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Coffee Latte', 'price' => 22000, 'description' => 'Hot Coffee - Espresso berpadu susu segar steamed', 'image' => 'images/menus/hot-latte.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Cappuccino Latte', 'price' => 22000, 'description' => 'Hot Coffee - Espresso dengan microfoam susu lembut', 'image' => 'images/menus/hot-latte.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Vietnam Drip', 'price' => 17000, 'description' => 'Hot Coffee - Seduhan kopi drip khas Vietnam dengan susu kental manis', 'image' => 'images/menus/vietnam-drip.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'K.A', 'price' => 6000, 'description' => 'Hot Coffee - Kopi hitam klasik Veroni Caffe', 'image' => 'images/menus/hot-black-coffee.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'G.D', 'price' => 6000, 'description' => 'Hot Coffee - Kopi hangat spesial ekonomis', 'image' => 'images/menus/hot-latte.jpg', 'is_available' => true],

            // BEVERAGE - ICE COFFEE
            ['category_id' => $catMap['Beverage'], 'name' => 'Americano Ice', 'price' => 18000, 'description' => 'Ice Coffee - Espresso double shot dingin dengan es batu', 'image' => 'images/menus/iced-americano.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Long Black Ice', 'price' => 18000, 'description' => 'Ice Coffee - Kopi hitam dingin segar dengan crema', 'image' => 'images/menus/iced-americano.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Coffee Latte Ice', 'price' => 22000, 'description' => 'Ice Coffee - Espresso dan susu segar dingin', 'image' => 'images/menus/iced-coffee-latte.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Coffee Cappuccino Latte', 'price' => 22000, 'description' => 'Ice Coffee - Cappuccino dingin creamy dengan es batu', 'image' => 'images/menus/iced-coffee-latte.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Coffee Gula Aren Latte Ice', 'price' => 23000, 'description' => 'Ice Coffee - Es kopi susu dengan manis legit gula aren', 'image' => 'images/menus/iced-coffee-latte.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Coffee Butterscotch Latte Ice', 'price' => 23000, 'description' => 'Ice Coffee - Es kopi susu dengan sirup butterscotch gurih manis', 'image' => 'images/menus/iced-coffee-latte.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Coffee Vanilla Latte Ice', 'price' => 24000, 'description' => 'Ice Coffee - Es kopi susu dengan aroma vanilla lembut', 'image' => 'images/menus/iced-coffee-latte.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Coffee Hazelnut Ice', 'price' => 23000, 'description' => 'Ice Coffee - Es kopi susu dengan rasa hazelnut panggang', 'image' => 'images/menus/iced-coffee-latte.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Coffee Caramel Latte Ice', 'price' => 24000, 'description' => 'Ice Coffee - Es kopi susu dengan saus karamel manis', 'image' => 'images/menus/iced-coffee-latte.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Coffee Lechie Kano', 'price' => 18000, 'description' => 'Ice Coffee - Perpaduan unik espresso dingin dan buah leci', 'image' => 'images/menus/iced-lychee-coffee.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Coffee Strawberry Kano', 'price' => 18000, 'description' => 'Ice Coffee - Perpaduan segar espresso dingin dan sirup strawberry', 'image' => 'images/menus/iced-berry-coffee.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Avogato', 'price' => 15000, 'description' => 'Es krim vanilla disiram espresso hangat nikmat', 'image' => 'images/menus/affogato.jpg', 'is_available' => true],

            // BEVERAGE - NON COFFEE
            ['category_id' => $catMap['Beverage'], 'name' => 'Lemon Teh Ice', 'price' => 15000, 'description' => 'Non Coffee - Es teh manis segar dengan perasan lemon', 'image' => 'images/menus/lemon-tea.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Lemon Squash', 'price' => 12000, 'description' => 'Non Coffee - Minuman soda lemon segar pelepas dahaga', 'image' => 'images/menus/lemon-squash.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Blue Lagoon', 'price' => 25000, 'description' => 'Non Coffee - Mocktail biru segar rasa citrus & soda', 'image' => 'images/menus/blue-lagoon.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Macca Latte', 'price' => 18000, 'description' => 'Non Coffee - Matcha hijau pilihan berpadu susu creamy', 'image' => 'images/menus/matcha-latte.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Teh Tarik', 'price' => 18000, 'description' => 'Non Coffee - Teh susu klasik berbusa lembut', 'image' => 'images/menus/teh-tarik.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Macca Berry', 'price' => 25000, 'description' => 'Non Coffee - Matcha latte berlapis puree strawberry segar', 'image' => 'images/menus/matcha-berry.jpg', 'is_available' => true],

            // BEVERAGE - FRESH JUS
            ['category_id' => $catMap['Beverage'], 'name' => 'Jus Strawberry', 'price' => 18000, 'description' => 'Fresh Jus - Jus buah strawberry segar alami', 'image' => 'images/menus/jus-strawberry.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Jus Alpukat', 'price' => 15000, 'description' => 'Fresh Jus - Jus alpukat kental dengan cokelat', 'image' => 'images/menus/jus-alpukat.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Jus Mangga', 'price' => 15000, 'description' => 'Fresh Jus - Jus mangga manis segar', 'image' => 'images/menus/jus-mangga.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Jus Jeruk Peras', 'price' => 15000, 'description' => 'Fresh Jus - Perasan jeruk segar kaya vitamin C', 'image' => 'images/menus/jus-jeruk.jpg', 'is_available' => true],

            // BEVERAGE - MINUMAN
            ['category_id' => $catMap['Beverage'], 'name' => 'Leminerale 900 ml', 'price' => 6000, 'description' => 'Air mineral botol ukuran 900 ml', 'image' => 'images/menus/mineral-water.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Leminerale 330 ml', 'price' => 3000, 'description' => 'Air mineral botol ukuran 330 ml', 'image' => 'images/menus/mineral-water.jpg', 'is_available' => true],
            ['category_id' => $catMap['Beverage'], 'name' => 'Extra Es', 'price' => 3000, 'description' => 'Tambahan gelas es batu', 'image' => 'images/menus/extra-es.jpg', 'is_available' => true],

            // FOOD - BOLEN & CEMILAN VERONI
            ['category_id' => $catMap['Food'], 'name' => 'Bolen All Varian', 'price' => 7000, 'description' => 'Bolen panggang renyah aneka varian rasa', 'image' => 'images/menus/bolen.jpg', 'is_available' => true],
            ['category_id' => $catMap['Food'], 'name' => 'Dimsum', 'price' => 20000, 'description' => 'Cemilan Veroni - Dimsum kukus hangat dengan saus sambal', 'image' => 'images/menus/dimsum.jpg', 'is_available' => true],
            ['category_id' => $catMap['Food'], 'name' => 'Risol Mayo', 'price' => 20000, 'description' => 'Cemilan Veroni - Risol renyah isi smoked beef, telur, dan mayo', 'image' => 'images/menus/risol-mayo.jpg', 'is_available' => true],
            ['category_id' => $catMap['Food'], 'name' => 'Cireng Goreng', 'price' => 15000, 'description' => 'Cemilan Veroni - Cireng krispi dengan bumbu rujak pedas manis', 'image' => 'images/menus/cireng-goreng.jpg', 'is_available' => true],
            ['category_id' => $catMap['Food'], 'name' => 'Pisang Krispi', 'price' => 15000, 'description' => 'Cemilan Veroni - Pisang goreng krispi topping cokelat / keju', 'image' => 'images/menus/pisang-krispi.jpg', 'is_available' => true],

            // FOOD - MAKAN BERAT MENU
            ['category_id' => $catMap['Food'], 'name' => 'Nasi Goreng VERONI', 'price' => 35000, 'description' => 'Makan Berat - Nasi goreng spesial signature Veroni Caffe lengkap', 'image' => 'images/menus/nasi-goreng-veroni.jpg', 'is_available' => true],
            ['category_id' => $catMap['Food'], 'name' => 'Nasi Goreng ORIGINAL', 'price' => 20000, 'description' => 'Makan Berat - Nasi goreng klasik gurih dengan telur', 'image' => 'images/menus/nasi-goreng-original.jpg', 'is_available' => true],
            ['category_id' => $catMap['Food'], 'name' => 'Nasi Ayam Geprek', 'price' => 25000, 'description' => 'Makan Berat - Nasi hangat dengan ayam geprek sambal pedas', 'image' => 'images/menus/nasi-ayam-geprek.jpg', 'is_available' => true],
            ['category_id' => $catMap['Food'], 'name' => 'Nasi Ayam Goreng', 'price' => 25000, 'description' => 'Makan Berat - Nasi hangat dengan ayam goreng renyah & sambal', 'image' => 'images/menus/nasi-ayam-goreng.jpg', 'is_available' => true],

            // FOOD - CEMILAN MENU
            ['category_id' => $catMap['Food'], 'name' => 'Kentang Goreng', 'price' => 20000, 'description' => 'Cemilan - Kentang goreng renyah dengan saus sambal & tomat', 'image' => 'images/menus/kentang-goreng.jpg', 'is_available' => true],
            ['category_id' => $catMap['Food'], 'name' => 'Kentang, Sosis', 'price' => 25000, 'description' => 'Cemilan - Kombinasi kentang goreng dan sosis gurih', 'image' => 'images/menus/kentang-platter.jpg', 'is_available' => true],
            ['category_id' => $catMap['Food'], 'name' => 'K,S,N (Kentang, Sosis, Naget)', 'price' => 30000, 'description' => 'Cemilan - Platter lengkap kentang goreng, sosis, dan naget', 'image' => 'images/menus/kentang-platter.jpg', 'is_available' => true],

            // FOOD - PAKETAN & GEN Z
            ['category_id' => $catMap['Food'], 'name' => 'Paketan 1', 'price' => 25000, 'description' => 'Paket hemat Veroni Caffe 1', 'image' => 'images/menus/paketan.jpg', 'is_available' => true],
            ['category_id' => $catMap['Food'], 'name' => 'Paketan 2', 'price' => 25000, 'description' => 'Paket hemat Veroni Caffe 2', 'image' => 'images/menus/paketan.jpg', 'is_available' => true],
            ['category_id' => $catMap['Food'], 'name' => 'Paketan 3', 'price' => 36000, 'description' => 'Paket hemat spesial Veroni Caffe 3', 'image' => 'images/menus/paketan.jpg', 'is_available' => true],
            ['category_id' => $catMap['Food'], 'name' => 'GEN Z 1', 'price' => 12000, 'description' => 'Paket Gen Z hemat 1', 'image' => 'images/menus/paketan.jpg', 'is_available' => true],
            ['category_id' => $catMap['Food'], 'name' => 'GEN Z 2', 'price' => 25000, 'description' => 'Paket Gen Z hemat 2', 'image' => 'images/menus/paketan.jpg', 'is_available' => true],
        ];

        $menuMap = [];
        foreach ($menus as $m) {
            $menu = Menu::updateOrCreate(['name' => $m['name']], $m);
            $menuMap[$m['name']] = $menu;
        }

        if (Transaction::count() === 0) {
            $trx1 = Transaction::create([
                'invoice_number' => 'VRC-'.now()->format('Ymd').'-0001',
                'user_id' => $kasir1->id,
                'customer_name' => 'Meja 02',
                'total_amount' => 53000,
                'paid_amount' => 100000,
                'change_amount' => 47000,
                'payment_method' => 'cash',
                'notes' => 'Less sugar',
            ]);

            TransactionItem::create([
                'transaction_id' => $trx1->id,
                'menu_id' => $menuMap['Coffee Gula Aren Latte Ice']->id,
                'menu_name' => 'Coffee Gula Aren Latte Ice',
                'unit_price' => 23000,
                'quantity' => 2,
                'subtotal' => 46000,
            ]);
            TransactionItem::create([
                'transaction_id' => $trx1->id,
                'menu_id' => $menuMap['Bolen All Varian']->id,
                'menu_name' => 'Bolen All Varian',
                'unit_price' => 7000,
                'quantity' => 1,
                'subtotal' => 7000,
            ]);

            $trx2 = Transaction::create([
                'invoice_number' => 'VRC-'.now()->format('Ymd').'-0002',
                'user_id' => $kasir2->id,
                'customer_name' => 'Takeaway',
                'total_amount' => 53000,
                'paid_amount' => 53000,
                'change_amount' => 0,
                'payment_method' => 'qris',
                'notes' => null,
            ]);

            TransactionItem::create([
                'transaction_id' => $trx2->id,
                'menu_id' => $menuMap['Nasi Goreng VERONI']->id,
                'menu_name' => 'Nasi Goreng VERONI',
                'unit_price' => 35000,
                'quantity' => 1,
                'subtotal' => 35000,
            ]);
            TransactionItem::create([
                'transaction_id' => $trx2->id,
                'menu_id' => $menuMap['Macca Latte']->id,
                'menu_name' => 'Macca Latte',
                'unit_price' => 18000,
                'quantity' => 1,
                'subtotal' => 18000,
            ]);
        }
    }
}
