<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Review;
use App\Models\Slider;
use App\Models\Subscriber;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SampleDataSeeder extends Seeder
{
    public function run(): void
    {
        // Categories
        $categories = [
            ['name' => 'Unstitched', 'description' => 'Premium unstitched fabric collections', 'sort_order' => 1],
            ['name' => 'Ready to Wear', 'description' => 'Beautifully stitched and ready to wear outfits', 'sort_order' => 2],
            ['name' => 'Luxury Formals', 'description' => 'Elegant formal wear for special occasions', 'sort_order' => 3],
            ['name' => 'Bridal Collection', 'description' => 'Exquisite bridal wear for your special day', 'sort_order' => 4],
            ['name' => 'Accessories', 'description' => 'Complete your look with our accessories', 'sort_order' => 5],
        ];

        $catModels = [];
        foreach ($categories as $cat) {
            $catModels[] = Category::create([
                'name' => $cat['name'],
                'slug' => Str::slug($cat['name']),
                'description' => $cat['description'],
                'is_active' => true,
                'sort_order' => $cat['sort_order'],
            ]);
        }

        // Sub-categories
        $subCategories = [
            ['name' => 'Lawn Collection', 'parent' => 0, 'sort_order' => 1],
            ['name' => 'Chiffon Collection', 'parent' => 0, 'sort_order' => 2],
            ['name' => 'Silk Collection', 'parent' => 0, 'sort_order' => 3],
            ['name' => 'Kurti', 'parent' => 1, 'sort_order' => 1],
            ['name' => '2 Piece', 'parent' => 1, 'sort_order' => 2],
            ['name' => '3 Piece', 'parent' => 1, 'sort_order' => 3],
        ];

        foreach ($subCategories as $sub) {
            Category::create([
                'name' => $sub['name'],
                'slug' => Str::slug($sub['name']),
                'parent_id' => $catModels[$sub['parent']]->id,
                'is_active' => true,
                'sort_order' => $sub['sort_order'],
            ]);
        }

        // Products
        $products = [
            [
                'name' => 'Emerald Dream Unstitched 3PC',
                'category' => 0,
                'price' => 8500,
                'sale_price' => 6999,
                'description' => 'A stunning emerald green unstitched 3-piece suit featuring intricate embroidery on premium lawn fabric. Includes shirt, dupatta, and trouser fabric. Perfect for summer gatherings and casual events.',
                'stock' => 25,
                'is_featured' => true,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'Royal Blue Chiffon Formal',
                'category' => 2,
                'price' => 15000,
                'sale_price' => null,
                'description' => 'Elegant royal blue chiffon formal dress with hand-embellished sequin work. Features a flattering silhouette with delicate lacework on sleeves and hemline. Ideal for weddings and formal events.',
                'stock' => 15,
                'is_featured' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'Blush Pink Ready to Wear Kurti',
                'category' => 1,
                'price' => 4500,
                'sale_price' => 3750,
                'description' => 'A beautiful blush pink kurti crafted from soft cotton silk. Features subtle embroidery on the neckline and sleeves. Comfortable and stylish for everyday wear.',
                'stock' => 40,
                'is_featured' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'Crimson Bridal Lehenga',
                'category' => 3,
                'price' => 85000,
                'sale_price' => null,
                'description' => 'Breathtaking crimson red bridal lehenga with heavy zardozi and dabka work. Features a fully embroidered blouse, flared lehenga skirt, and matching dupatta with four-sided border. A masterpiece for your wedding day.',
                'stock' => 5,
                'is_featured' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'Ivory Silk Dupatta',
                'category' => 4,
                'price' => 3500,
                'sale_price' => 2800,
                'description' => 'Luxurious ivory silk dupatta with delicate gold zari border and tassels. Versatile accessory that complements both casual and formal outfits.',
                'stock' => 50,
                'is_featured' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'Sage Green Lawn 3PC',
                'category' => 0,
                'price' => 6500,
                'sale_price' => null,
                'description' => 'Refreshing sage green lawn 3-piece suit with digital print design and embroidered patches. Includes printed shirt, dyed trouser fabric, and printed chiffon dupatta.',
                'stock' => 35,
                'is_featured' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'Midnight Black Velvet Formal',
                'category' => 2,
                'price' => 22000,
                'sale_price' => 18500,
                'description' => 'Sophisticated midnight black velvet formal dress with gold threadwork. Features a modern cut with traditional embellishments. Perfect for winter formal occasions.',
                'stock' => 10,
                'is_featured' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'Peach Organza Ready to Wear',
                'category' => 1,
                'price' => 9500,
                'sale_price' => null,
                'description' => 'Delicate peach organza ready-to-wear outfit with hand-embroidered floral motifs. Comes with matching pants and organza dupatta.',
                'stock' => 20,
                'is_featured' => true,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'Turquoise Cotton Kurti',
                'category' => 1,
                'price' => 3200,
                'sale_price' => 2500,
                'description' => 'Vibrant turquoise cotton kurti with block print design. Light and breezy fabric perfect for everyday summer wear.',
                'stock' => 60,
                'is_featured' => false,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'Gold Embroidered Clutch',
                'category' => 4,
                'price' => 4800,
                'sale_price' => null,
                'description' => 'Handcrafted gold embroidered clutch with intricate beadwork. Features a satin lining and detachable chain strap. Perfect companion for formal outfits.',
                'stock' => 30,
                'is_featured' => false,
                'is_new_arrival' => true,
            ],
            [
                'name' => 'Maroon Bridal Gharara Set',
                'category' => 3,
                'price' => 95000,
                'sale_price' => 82000,
                'description' => 'Traditional maroon bridal gharara set with stunning gold kaamdani work. Includes short shirt with heavy front embroidery, flared gharara pants, and net dupatta with gold border.',
                'stock' => 3,
                'is_featured' => true,
                'is_new_arrival' => false,
            ],
            [
                'name' => 'Lavender Chiffon Unstitched',
                'category' => 0,
                'price' => 12000,
                'sale_price' => 9999,
                'description' => 'Dreamy lavender chiffon unstitched suit with pearl and crystal embellishments. Premium quality fabric with exclusive design. Includes embroidered front, plain back, sleeves, and embroidered dupatta.',
                'stock' => 18,
                'is_featured' => false,
                'is_new_arrival' => true,
            ],
        ];

        $productModels = [];
        foreach ($products as $p) {
            $product = Product::create([
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'sku' => 'AC-' . strtoupper(Str::random(6)),
                'description' => $p['description'],
                'price' => $p['price'],
                'sale_price' => $p['sale_price'],
                'stock_quantity' => $p['stock'],
                'category_id' => $catModels[$p['category']]->id,
                'is_active' => true,
                'is_featured' => $p['is_featured'],
                'is_new_arrival' => $p['is_new_arrival'],
            ]);

            // Add variants for clothing products (not accessories)
            if ($p['category'] != 4) {
                $sizes = ['S', 'M', 'L', 'XL'];
                foreach ($sizes as $size) {
                    ProductVariant::create([
                        'product_id' => $product->id,
                        'size' => $size,
                        'color' => null,
                        'stock_quantity' => rand(3, 15),
                        'price_adjustment' => $size === 'XL' ? 500 : 0,
                    ]);
                }
            }

            $productModels[] = $product;
        }

        // Orders with items
        $statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'];
        $cities = ['Karachi', 'Lahore', 'Islamabad', 'Rawalpindi', 'Faisalabad', 'Multan', 'Peshawar', 'Quetta'];
        $names = [
            ['Ayesha Khan', 'ayesha.khan@gmail.com', '03001234567'],
            ['Sara Ahmed', 'sara.ahmed@gmail.com', '03012345678'],
            ['Fatima Ali', 'fatima.ali@gmail.com', '03023456789'],
            ['Zainab Hassan', 'zainab.hassan@gmail.com', '03034567890'],
            ['Maria Malik', 'maria.malik@gmail.com', '03045678901'],
            ['Hira Siddiqui', 'hira.siddiqui@gmail.com', '03056789012'],
            ['Noor Bukhari', 'noor.bukhari@gmail.com', '03067890123'],
            ['Amna Sheikh', 'amna.sheikh@gmail.com', '03078901234'],
        ];

        for ($i = 0; $i < 15; $i++) {
            $customer = $names[array_rand($names)];
            $status = $statuses[array_rand($statuses)];
            $itemCount = rand(1, 3);
            $subtotal = 0;
            $orderItems = [];

            for ($j = 0; $j < $itemCount; $j++) {
                $product = $productModels[array_rand($productModels)];
                $qty = rand(1, 3);
                $price = $product->sale_price ?? $product->price;
                $subtotal += $price * $qty;
                $orderItems[] = [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'quantity' => $qty,
                    'unit_price' => $price,
                    'total_price' => $price * $qty,
                ];
            }

            $shipping = $subtotal >= 5000 ? 0 : 200;
            $total = $subtotal + $shipping;

            $order = Order::create([
                'order_number' => 'AC-' . date('Ymd') . '-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
                'customer_name' => $customer[0],
                'customer_email' => $customer[1],
                'customer_phone' => $customer[2],
                'shipping_address' => rand(1, 999) . ' Block ' . chr(rand(65, 72)) . ', DHA Phase ' . rand(1, 8),
                'city' => $cities[array_rand($cities)],
                'state' => 'Punjab',
                'zip_code' => rand(40000, 99999),
                'subtotal' => $subtotal,
                'shipping_cost' => $shipping,
                'discount' => 0,
                'total' => $total,
                'status' => $status,
                'payment_method' => 'cod',
                'payment_status' => in_array($status, ['delivered']) ? 'paid' : 'pending',
                'created_at' => now()->subDays(rand(0, 90)),
            ]);

            foreach ($orderItems as $item) {
                OrderItem::create(array_merge($item, ['order_id' => $order->id]));
            }
        }

        // Reviews
        $reviewComments = [
            'Absolutely stunning quality! The fabric is so soft and the embroidery is impeccable. Will definitely order again.',
            'Beautiful design but the color was slightly different from the picture. Still very happy with my purchase.',
            'Perfect fit! I love how comfortable it is. Got so many compliments at the wedding.',
            'The stitching quality is excellent. Received my order within 3 days. Highly recommended!',
            'Gorgeous outfit! The dupatta is especially beautiful. Five stars all the way!',
            'Good quality for the price. The fabric feels premium and the design is elegant.',
            'Loved it! My sister ordered the same one after seeing mine. Fast delivery too.',
            'The embroidery work is even better in person. Truly a masterpiece!',
        ];

        foreach ($productModels as $index => $product) {
            $reviewCount = rand(1, 3);
            for ($r = 0; $r < $reviewCount; $r++) {
                $customer = $names[array_rand($names)];
                Review::create([
                    'product_id' => $product->id,
                    'customer_name' => $customer[0],
                    'customer_email' => $customer[1],
                    'rating' => rand(3, 5),
                    'comment' => $reviewComments[array_rand($reviewComments)],
                    'is_approved' => rand(0, 1),
                    'created_at' => now()->subDays(rand(1, 60)),
                ]);
            }
        }

        // Sliders
        $sliders = [
            ['title' => 'New Summer Collection 2026', 'subtitle' => 'Discover the latest trends in Pakistani fashion', 'sort_order' => 1],
            ['title' => 'Luxury Bridal Wear', 'subtitle' => 'Make your special day unforgettable', 'sort_order' => 2],
            ['title' => 'Eid Collection', 'subtitle' => 'Celebrate in style with our exclusive Eid range', 'sort_order' => 3],
        ];

        foreach ($sliders as $slider) {
            Slider::create([
                'title' => $slider['title'],
                'subtitle' => $slider['subtitle'],
                'image' => '',
                'link' => route('shop'),
                'sort_order' => $slider['sort_order'],
                'is_active' => true,
            ]);
        }

        // Pages
        $pages = [
            [
                'title' => 'About Us',
                'slug' => 'about-us',
                'content' => '<h2>Welcome to Anabiya Collections</h2>
<p>Anabiya Collections is a premium Pakistani fashion brand dedicated to bringing you the finest quality clothing and accessories. Founded with a passion for traditional craftsmanship and modern design, we offer a curated collection of unstitched fabrics, ready-to-wear outfits, luxury formals, and bridal wear.</p>
<h3>Our Mission</h3>
<p>To make premium Pakistani fashion accessible to everyone, combining traditional artistry with contemporary designs. Every piece in our collection tells a story of craftsmanship, quality, and elegance.</p>
<h3>Why Choose Us?</h3>
<ul>
<li>Premium quality fabrics sourced from the finest mills</li>
<li>Expert craftsmanship with attention to detail</li>
<li>Affordable luxury for every occasion</li>
<li>Fast and reliable delivery across Pakistan</li>
<li>Easy returns and exchanges</li>
</ul>',
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'content' => '<h2>Privacy Policy</h2>
<p>At Anabiya Collections, we respect your privacy and are committed to protecting your personal information. This policy outlines how we collect, use, and safeguard your data.</p>
<h3>Information We Collect</h3>
<p>We collect information you provide directly to us, including your name, email address, phone number, shipping address, and payment information when you place an order.</p>
<h3>How We Use Your Information</h3>
<p>We use your information to process orders, communicate about your purchases, send promotional offers (with your consent), and improve our services.</p>
<h3>Data Security</h3>
<p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, or destruction.</p>',
            ],
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-conditions',
                'content' => '<h2>Terms & Conditions</h2>
<p>By using our website and services, you agree to the following terms and conditions.</p>
<h3>Orders</h3>
<p>All orders are subject to availability. We reserve the right to refuse or cancel any order for any reason. Prices are listed in Pakistani Rupees (PKR) and are subject to change without notice.</p>
<h3>Payment</h3>
<p>We currently accept Cash on Delivery (COD) as our payment method. Full payment is due upon delivery of your order.</p>
<h3>Cancellation</h3>
<p>Orders can be cancelled before they are shipped. Once shipped, orders cannot be cancelled and must follow our return policy.</p>',
            ],
            [
                'title' => 'Shipping Policy',
                'slug' => 'shipping-policy',
                'content' => '<h2>Shipping Policy</h2>
<h3>Delivery Time</h3>
<p>Orders are typically delivered within 3-5 business days for major cities and 5-7 business days for other areas across Pakistan.</p>
<h3>Shipping Charges</h3>
<p>Standard shipping is Rs. 200 for all orders. Free shipping is available on orders above Rs. 5,000.</p>
<h3>Tracking</h3>
<p>Once your order is shipped, you will receive an SMS/email with tracking details. You can also track your order on our website using your order number.</p>',
            ],
            [
                'title' => 'Return Policy',
                'slug' => 'return-policy',
                'content' => '<h2>Return & Exchange Policy</h2>
<h3>Returns</h3>
<p>We accept returns within 7 days of delivery. Items must be unused, unwashed, and in their original packaging with tags attached.</p>
<h3>Exchanges</h3>
<p>We offer free exchanges for size-related issues within 7 days of delivery. Please contact our customer service team to initiate an exchange.</p>
<h3>Refunds</h3>
<p>Refunds will be processed within 7-10 business days after we receive the returned item. The refund will be credited to your original payment method.</p>
<h3>Non-Returnable Items</h3>
<p>Customized or altered items, sale items, and intimate wear cannot be returned or exchanged.</p>',
            ],
        ];

        foreach ($pages as $page) {
            Page::create([
                'title' => $page['title'],
                'slug' => $page['slug'],
                'content' => $page['content'],
                'is_active' => true,
            ]);
        }

        // Coupons
        $coupons = [
            [
                'code' => 'WELCOME10',
                'type' => 'percentage',
                'value' => 10,
                'min_order' => 3000,
                'usage_limit' => 100,
                'starts_at' => now(),
                'expires_at' => now()->addMonths(3),
            ],
            [
                'code' => 'FLAT500',
                'type' => 'fixed',
                'value' => 500,
                'min_order' => 5000,
                'usage_limit' => 50,
                'starts_at' => now(),
                'expires_at' => now()->addMonths(1),
            ],
            [
                'code' => 'BRIDAL20',
                'type' => 'percentage',
                'value' => 20,
                'min_order' => 50000,
                'usage_limit' => 20,
                'starts_at' => now(),
                'expires_at' => now()->addMonths(6),
            ],
        ];

        foreach ($coupons as $coupon) {
            Coupon::create(array_merge($coupon, ['is_active' => true, 'used_count' => 0]));
        }

        // Subscribers
        $subscriberEmails = [
            'aisha.nawaz@gmail.com', 'bushra.tariq@gmail.com', 'dua.rizwan@gmail.com',
            'esha.farooq@gmail.com', 'fariha.imran@gmail.com', 'ghazala.parveen@gmail.com',
            'huma.arshad@gmail.com', 'iqra.jamil@gmail.com', 'javeria.nasir@gmail.com',
            'kiran.mahmood@gmail.com',
        ];

        foreach ($subscriberEmails as $email) {
            Subscriber::create([
                'email' => $email,
                'is_active' => true,
                'created_at' => now()->subDays(rand(1, 90)),
            ]);
        }
    }
}
