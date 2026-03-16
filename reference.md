# Anabiya Collections - E-Commerce Website Plan

## Brand Info
- **Brand Name:** Anabiya Collections
- **Niche:** Pakistani Clothing / Fashion (Women's & Men's)
- **Facebook:** https://www.facebook.com/people/Anabiya-collections/100064051421031/
- **Instagram:** https://www.instagram.com/anabiya_collecti
- **YouTube:** https://www.youtube.com/@anabiyacollection7506
- **Design Reference:** asimjofa.com (see screenshot)
- **Payment:** Cash on Delivery (COD) only for now
- **Hosting:** Hostinger shared hosting (PHP + MySQL)

---

## Tech Stack
| Layer | Technology |
|-------|-----------|
| Framework | Laravel 11 (PHP 8.2+) |
| Frontend | Blade templates + Tailwind CSS + Alpine.js |
| Database | MySQL 8 |
| Auth | Laravel Breeze (admin) |
| File Storage | Local disk (public) |
| Mail | SMTP (configurable from admin) |
| Deployment | Hostinger shared hosting (via SSH or Git) |

> **Why this stack?** Pure Blade + Tailwind keeps it simple, fast, SEO-friendly, and fully compatible with Hostinger shared hosting. No Node.js server needed in production.

---

## Database Schema (Key Tables)

```
users (admin accounts)
├── id, name, email, password, role(admin/superadmin), timestamps

categories
├── id, name, slug, image, parent_id (nullable, self-ref for subcategories)
├── description, is_active, sort_order, timestamps

products
├── id, name, slug, sku, description, short_description
├── category_id (FK), price, sale_price, stock_quantity
├── is_active, is_featured, is_bestseller, is_new_arrival
├── meta_title, meta_description, timestamps

product_images
├── id, product_id (FK), image_path, sort_order, is_primary

product_variants (sizes/colors)
├── id, product_id (FK), size, color, color_code
├── price_adjustment, stock_quantity, sku

orders
├── id, order_number, customer_name, customer_email, customer_phone
├── shipping_address, city, state, zip_code
├── subtotal, shipping_cost, discount, total
├── status (pending/confirmed/processing/shipped/delivered/cancelled)
├── payment_method (COD), payment_status, notes, timestamps

order_items
├── id, order_id (FK), product_id, variant_id (nullable)
├── product_name, variant_info, quantity, unit_price, total_price

coupons
├── id, code, type(fixed/percentage), value, min_order
├── usage_limit, used_count, starts_at, expires_at, is_active

sliders
├── id, title, subtitle, image, link, sort_order, is_active

pages (About Us, Contact, Privacy, Terms, etc.)
├── id, title, slug, content, is_active, timestamps

settings (key-value store for site-wide config)
├── id, key, value, group
├── Examples: site_name, site_logo, contact_email, smtp_host, smtp_user,
│   smtp_password, smtp_port, smtp_from_email, smtp_from_name,
│   facebook_url, instagram_url, youtube_url, whatsapp_number,
│   shipping_cost, free_shipping_threshold, currency, cod_enabled

reviews
├── id, product_id, customer_name, customer_email, rating, comment
├── is_approved, timestamps

subscribers (newsletter)
├── id, email, is_active, timestamps
```

---

## Pages & Routes

### Storefront (Public)
| Page | Route | Description |
|------|-------|-------------|
| Home | `/` | Hero slider, featured categories, new arrivals, best sellers, collections |
| Shop / All Products | `/shop` | Filterable product grid (category, price, sort) |
| Category | `/category/{slug}` | Products filtered by category |
| Product Detail | `/product/{slug}` | Images gallery, size/color picker, add to cart, reviews |
| Cart | `/cart` | Cart items, quantity update, coupon code, totals |
| Checkout | `/checkout` | Shipping form, order summary, COD placement |
| Order Confirmation | `/order/thank-you/{order}` | Success page with order number |
| Track Order | `/track-order` | Enter order number + email to view status |
| About Us | `/about` | Brand story (editable from admin) |
| Contact Us | `/contact` | Contact form + Google Maps + social links |
| Search | `/search?q=` | Product search results |
| Pages | `/page/{slug}` | Dynamic pages (Privacy, Terms, FAQ, etc.) |

### Admin Dashboard (`/admin/*`)
| Page | Route | Description |
|------|-------|-------------|
| Login | `/admin/login` | Admin authentication |
| Dashboard | `/admin/dashboard` | Sales stats, recent orders, quick metrics |
| Products | `/admin/products` | CRUD products with images, variants |
| Categories | `/admin/categories` | CRUD categories with nesting |
| Orders | `/admin/orders` | Order list, status update, view details |
| Coupons | `/admin/coupons` | CRUD discount coupons |
| Sliders | `/admin/sliders` | Homepage banner management |
| Pages | `/admin/pages` | CMS pages editor |
| Reviews | `/admin/reviews` | Approve/reject product reviews |
| Subscribers | `/admin/subscribers` | Newsletter subscriber list + export |
| Settings | `/admin/settings` | Site-wide settings grouped into tabs: |
| | | - **General:** Site name, logo, favicon, currency |
| | | - **Contact:** Phone, email, address, social links |
| | | - **Email/SMTP:** SMTP config, from email, from name |
| | | - **Shipping:** Flat rate, free shipping threshold |
| | | - **Payment:** COD toggle (future: more methods) |

---

## Frontend Design (Reference: asimjofa.com)

### Design System
- **Colors:** Elegant neutral palette (off-white, beige, charcoal, gold accents) - customizable from admin
- **Typography:** Clean serif headings (Playfair Display) + sans-serif body (Inter/Poppins)
- **Layout:** Full-width hero, grid-based product cards, generous whitespace
- **Mobile-first:** Fully responsive with hamburger menu, swipeable galleries

### Homepage Sections (Top to Bottom)
1. **Top Bar** - Free shipping notice, phone, social icons
2. **Navbar** - Logo (center), categories dropdown, search, cart icon with count
3. **Hero Slider** - Full-width image slider with CTA buttons (admin-managed)
4. **Category Showcase** - Circular/rectangular category images in a row
5. **New Arrivals** - Product grid (4 columns desktop, 2 mobile)
6. **Banner/CTA** - Full-width promotional banner (Best Sellers / Sale)
7. **Best Sellers** - Product grid section
8. **Collections Grid** - Large image blocks linking to collections
9. **Instagram Feed** - Embedded or manual image grid
10. **Newsletter** - Email subscription bar
11. **Footer** - Links, social icons, contact info, copyright

### Product Card Design
- Product image with hover second-image swap
- Quick "Add to Cart" button on hover
- Product name, price (with sale price strikethrough)
- "New" or "Sale" badge

### Product Detail Page
- Image gallery with thumbnails (zoom on hover)
- Product title, price, short description
- Size selector buttons
- Color swatches
- Quantity picker + Add to Cart button
- Tabs: Description | Size Guide | Reviews
- Related products section

---

## Key Features

### Customer-Facing
- [x] Responsive design matching asimjofa.com aesthetic
- [x] Product browsing with filters (category, price range, sort)
- [x] Product search with autocomplete
- [x] Shopping cart (session-based, no login required)
- [x] Guest checkout with COD
- [x] Order confirmation email to customer
- [x] Order tracking by order number
- [x] Product reviews & ratings
- [x] Coupon/discount code support
- [x] Newsletter subscription
- [x] WhatsApp chat button (floating)
- [x] SEO-friendly URLs and meta tags
- [x] Social media links (FB, IG, YouTube)

### Admin Dashboard
- [x] Sales dashboard with charts (daily/weekly/monthly)
- [x] Full product management (CRUD, images, variants)
- [x] Category management with parent-child
- [x] Order management with status workflow + email notifications
- [x] **Configurable SMTP/Email settings** (change sender email from dashboard)
- [x] Coupon management
- [x] Homepage slider management
- [x] CMS pages (About, Privacy, Terms, etc.)
- [x] Review moderation
- [x] Site settings (logo, contact, social links, shipping rates)
- [x] Subscriber list with CSV export

### Email Notifications (via admin-configured SMTP)
- Order placed (to customer + admin)
- Order status changed (to customer)
- Contact form submission (to admin)

---

## Folder Structure (Laravel 11)

```
anabiya-collections/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Front/          # Storefront controllers
│   │   │   │   ├── HomeController.php
│   │   │   │   ├── ShopController.php
│   │   │   │   ├── ProductController.php
│   │   │   │   ├── CartController.php
│   │   │   │   ├── CheckoutController.php
│   │   │   │   ├── OrderController.php
│   │   │   │   ├── PageController.php
│   │   │   │   └── ContactController.php
│   │   │   └── Admin/          # Admin controllers
│   │   │       ├── DashboardController.php
│   │   │       ├── ProductController.php
│   │   │       ├── CategoryController.php
│   │   │       ├── OrderController.php
│   │   │       ├── CouponController.php
│   │   │       ├── SliderController.php
│   │   │       ├── PageController.php
│   │   │       ├── ReviewController.php
│   │   │       ├── SubscriberController.php
│   │   │       └── SettingController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   ├── Models/
│   │   ├── User.php
│   │   ├── Category.php
│   │   ├── Product.php
│   │   ├── ProductImage.php
│   │   ├── ProductVariant.php
│   │   ├── Order.php
│   │   ├── OrderItem.php
│   │   ├── Coupon.php
│   │   ├── Slider.php
│   │   ├── Page.php
│   │   ├── Setting.php
│   │   ├── Review.php
│   │   └── Subscriber.php
│   ├── Mail/
│   │   ├── OrderPlaced.php
│   │   ├── OrderStatusUpdated.php
│   │   └── ContactFormMail.php
│   └── Services/
│       ├── CartService.php
│       └── SettingService.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php       # Storefront layout
│       │   └── admin.blade.php     # Admin layout
│       ├── front/
│       │   ├── home.blade.php
│       │   ├── shop.blade.php
│       │   ├── product.blade.php
│       │   ├── cart.blade.php
│       │   ├── checkout.blade.php
│       │   ├── order-confirmation.blade.php
│       │   ├── track-order.blade.php
│       │   ├── contact.blade.php
│       │   ├── page.blade.php
│       │   └── search.blade.php
│       ├── admin/
│       │   ├── dashboard.blade.php
│       │   ├── products/
│       │   ├── categories/
│       │   ├── orders/
│       │   ├── coupons/
│       │   ├── sliders/
│       │   ├── pages/
│       │   ├── reviews/
│       │   ├── subscribers/
│       │   └── settings.blade.php
│       ├── emails/
│       │   ├── order-placed.blade.php
│       │   └── order-status.blade.php
│       └── components/
│           ├── product-card.blade.php
│           ├── navbar.blade.php
│           ├── footer.blade.php
│           └── ...
├── public/
│   ├── uploads/          # Product images, sliders, etc.
│   └── assets/           # Compiled CSS/JS
├── routes/
│   └── web.php
├── database/
│   ├── migrations/
│   └── seeders/
│       └── AdminSeeder.php
└── .env
```

---

## Implementation Phases

### Phase 1 - Foundation (Core Setup)
1. Install Laravel 11 + configure for MySQL
2. Install Tailwind CSS + Alpine.js
3. Create all database migrations + models + relationships
4. Seed admin user + default settings
5. Set up admin authentication + middleware
6. Build admin layout (sidebar, topbar)

### Phase 2 - Admin Dashboard
7. Settings management (General, Contact, Email/SMTP, Shipping)
8. Category CRUD with image upload
9. Product CRUD with multi-image upload + variants (size/color)
10. Slider management
11. CMS Pages management
12. Coupon management

### Phase 3 - Storefront
13. Storefront layout (navbar, footer, top bar)
14. Homepage with all sections (slider, categories, products, etc.)
15. Shop page with filters + pagination
16. Category page
17. Product detail page with gallery + variants
18. Search functionality

### Phase 4 - Cart & Checkout
19. Cart system (session-based) with Alpine.js interactivity
20. Checkout page with form validation
21. Order placement (COD)
22. Order confirmation page + email
23. Order tracking page

### Phase 5 - Admin Orders & Extras
24. Admin order management + status workflow
25. Order status email notifications
26. Review system (submit + admin moderation)
27. Newsletter subscription
28. Contact form + email
29. Dashboard stats & charts

### Phase 6 - Polish & Deploy
30. SEO meta tags + sitemap
31. Performance optimization (image compression, caching)
32. Mobile responsiveness testing
33. Hostinger deployment setup (.htaccess, environment config)
34. Final testing (all flows end-to-end)

---

## Hostinger Deployment Notes
- Upload via SSH or Git (Hostinger supports both)
- Point document root to `/public` folder
- Set `.env` with Hostinger MySQL credentials
- Run migrations via SSH: `php artisan migrate --seed`
- Set up cron for Laravel scheduler: `* * * * * php artisan schedule:run`
- Storage link: `php artisan storage:link`
- Ensure PHP 8.2+ is selected in Hostinger panel
- `.htaccess` in public folder handles Laravel routing

---

## Ready to Build
All planning is complete. The project will be built phase by phase inside this directory.
