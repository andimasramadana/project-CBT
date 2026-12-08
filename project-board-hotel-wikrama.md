# 📋 Project Board — Hotel Wikrama

> 💡 **Rancangan Proyek**
> Sistem Informasi Reservasi Hotel & Kafe **Hotel Wikrama** (Laravel + Midtrans).

---

## 🔗 Rancangan Proyek

**Product Docs:** [Link Dokumentasi Produk Hotel Wikrama]

**ERD (Entity Relationship Diagram):**
> *Tempel gambar ERD Anda di sini (`users`, `room_types`, `rooms`, `room_images`, `amenities`, `guests`, `reservations`, `reservation_items`, `payments`, `reviews`, `menu_categories`, `menu_items`, `cafe_orders`, `cafe_order_items`, `contact_messages`, `hotel_settings`).*

**Flow App:**
> *Tempel Use Case Diagram & User Flow Diagram di sini.*

> 📝 **Engineering Docs**
> Tersedia di dalam card tiap-tiap task. Klik card task **"[Template Engineering Docs]"** untuk template, dan card fitur yang sudah jadi untuk contoh engineering docs yang terisi.
>
> *Satu card engineering docs di bawah digunakan untuk satu fitur atau satu halaman sistem yang dibuat.*

---

## 📊 Status Board — By Status

> 🏨 **Hotel Wikrama**
>
> **All Projects · Gantt**
>
> - 🟥 **Not started** — 1
> - 🟧 **In progress** — 0
> - 🟩 **Done** — 16

### 🟥 Not started (1)

- 📖 **[Template Engineering Docs]**
  - Progress: `0%` · Priority: `Medium`

### 🟧 In progress (0)

> *Belum ada task yang sedang dikerjakan.*

### 🟩 Done (16)

- 🏠 **Landing Page & Halaman Publik (Home, About, Contact)** — `100%` · `Low`
- 🔐 **Autentikasi Tamu & Admin (Login, Register, Logout)** — `100%` · `High`
- 🛏️ **Katalog Tipe Kamar & Detail Kamar** — `100%` · `High`
- ❤️ **Favorit Kamar** — `100%` · `Low`
- 📅 **Booking & Konfirmasi Reservasi Kamar** — `100%` · `High`
- 💳 **Integrasi Pembayaran Midtrans (Reservasi & Cafe Order)** — `100%` · `High`
- ☕ **Kafe & Pemesanan Menu Publik** — `100%` · `High`
- 👨‍🍳 **Portal Cafe Manager (Kategori & Item Menu)** — `100%` · `Medium`
- 📊 **Dashboard Statistik Admin** — `100%` · `Medium`
- 🛎️ **Master Data Tipe Kamar, Kamar & Fasilitas (Amenities)** — `100%` · `High`
- 📋 **Manajemen Reservasi & Tamu (Admin)** — `100%` · `High`
- 💰 **Manajemen Pembayaran (Admin)** — `100%` · `High`
- 🧾 **Manajemen Pesanan Kafe & Staf Kafe (Admin)** — `100%` · `Medium`
- ⭐ **Manajemen Ulasan / Review (Admin)** — `100%` · `Low`
- ✉️ **Manajemen Pesan Kontak (Admin)** — `100%` · `Low`
- ⚙️ **Pengaturan Hotel (Hotel Settings)** — `100%` · `Low`

---

## 🗂️ Database Fitur (Import sebagai Notion Database)

> Ubah tabel di bawah menjadi **Database → Board** di Notion (Group by `Status`, urutkan `Priority`).

| Icon | Nama Fitur | Status | Progress | Priority | Controller / Route Utama |
|------|------------|--------|----------|----------|--------------------------|
| 📖 | [Template Engineering Docs] | Not started | 0% | Medium | — |
| 🏠 | Landing Page & Halaman Publik | Done | 100% | Low | `HomeController`, `AboutController`, `ContactController` |
| 🔐 | Autentikasi Tamu & Admin | Done | 100% | High | `AuthenticatedSessionController`, `RegisteredUserController`, `AdminLoginController` |
| 🛏️ | Katalog & Detail Kamar | Done | 100% | High | `RoomController` (`/rooms`, `/rooms/{roomType}`) |
| ❤️ | Favorit Kamar | Done | 100% | Low | `FavoriteController` (`/favorites`) |
| 📅 | Booking & Konfirmasi Reservasi | Done | 100% | High | `BookingController` (`/booking`) |
| 💳 | Pembayaran Midtrans (Snap & Webhook) | Done | 100% | High | `MidtransPaymentController` (`/payments/...`, `/cafe/orders/...`) |
| ☕ | Kafe & Pemesanan Menu Publik | Done | 100% | High | `CafeController` (`/cafe`, `/cafe/orders`) |
| 👨‍🍳 | Portal Cafe Manager | Done | 100% | Medium | `/cafe-manager/menu-categories`, `/cafe-manager/menu-items` |
| 📊 | Dashboard Statistik Admin | Done | 100% | Medium | `Admin\DashboardController` (`/admin`) |
| 🛎️ | Master Data Kamar, Tipe & Fasilitas | Done | 100% | High | `Admin\RoomTypeController`, `Admin\RoomController`, `Admin\AmenityController` |
| 📋 | Manajemen Reservasi & Tamu | Done | 100% | High | `Admin\ReservationController`, `Admin\GuestController` |
| 💰 | Manajemen Pembayaran Admin | Done | 100% | High | `Admin\PaymentController` (`/admin/payments`) |
| 🧾 | Manajemen Pesanan & Staf Kafe | Done | 100% | Medium | `Admin\CafeOrderController`, `Admin\CafeStaffController` |
| ⭐ | Manajemen Ulasan (Reviews) | Done | 100% | Low | `Admin\ReviewController` (`/admin/reviews`) |
| ✉️ | Manajemen Pesan Kontak | Done | 100% | Low | `Admin\ContactMessageController` (`/admin/contact-messages`) |
| ⚙️ | Pengaturan Hotel | Done | 100% | Low | `Admin\HotelSettingController` (`/admin/settings`) |

---

## 🧩 Contoh Isi Card: `[Template Engineering Docs]`

```markdown
## [Nama Fitur]

### 1. Tujuan
Menjelaskan masalah yang diselesaikan oleh fitur ini.

### 2. Aktor & Hak Akses
- Guest / Tamu / Cafe Staff / Admin

### 3. Alur / User Flow
1. User membuka halaman ...
2. Sistem memvalidasi ...
3. Sistem menyimpan ke tabel ...

### 4. Routes & Controller
| Method | URI | Controller@Method | Middleware |
|--------|-----|-------------------|------------|
| GET | /... | ... | ... |

### 5. Tabel Database Terkait
- `nama_tabel`: kolom penting

### 6. Validasi & Edge Case
- ...
```

---

## 🧩 Contoh Isi Card Terisi: `Pembayaran Midtrans (Snap & Webhook)`

### 1. Tujuan
Menangani pembayaran online untuk reservasi kamar dan pesanan kafe menggunakan Midtrans Snap serta verifikasi status otomatis melalui webhook notification.

### 2. Aktor & Hak Akses
- Tamu / Pelanggan Kafe (membuat Snap token & cek status)
- Midtrans Server (mengirim webhook notification)

### 3. Routes & Controller (`MidtransPaymentController`)
| Method | URI | Name | Fungsi |
|--------|-----|------|--------|
| POST | `/payments/{payment}/snap-token` | `payment.snap-token` | Generate Snap Token reservasi |
| GET | `/payments/{payment}/status` | `payment.status` | Cek status pembayaran reservasi |
| POST | `/cafe/orders/{cafeOrder}/snap-token` | `cafe.orders.snap-token` | Generate Snap Token pesanan kafe |
| GET | `/cafe/orders/{cafeOrder}/status` | `cafe.orders.status` | Cek status pembayaran pesanan kafe |
| POST | `/payments/midtrans/notification` | `payment.notification` | Webhook handler Midtrans |
| GET | `/payments/finish` | `payment.finish` | Redirect setelah pembayaran selesai |

### 4. Tabel Terkait
- `payments` (kolom Midtrans dari migrasi `add_midtrans_columns_to_payments_table`)
- `cafe_orders` (kolom Midtrans dari migrasi `add_midtrans_columns_to_cafe_orders_table`)
