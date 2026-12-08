# 📋 Project Board

> 💡 **Rancangan Proyek**
> **[NAMA WEB / PROYEK ANDA]** — [deskripsi singkat, mis. "Aplikasi web manajemen ... untuk ..."]

---

## 🔗 Rancangan Proyek

**Product Docs:** [https://app.notion.com/p/Link-Dokumentasi-Produk](https://app.notion.com/p/Link-Dokumentasi-Produk)

**ERD (Entity Relationship Diagram):**
![ERD](tempel-gambar-erd-di-sini.png)

**Flow App:**
![Use Case Diagram](tempel-use-case-diagram-di-sini.png)

![User Flow Diagram](tempel-user-flow-diagram-di-sini.png)

> 📝 **Engineering Docs**
> Tersedia di dalam card tiap-tiap task. Klik card task **"[Template Engineering Docs]"** untuk template, dan card contoh (mis. "Autentikasi Login") untuk engineering docs yang sudah terisi.
>
> *Satu card engineering docs di bawah digunakan untuk satu fitur atau satu halaman sistem yang dibuat.*

---

## 📊 Status Board — By Status

> 🔄 **Perpustakaan Digital SMP** → ganti dengan nama web Anda
>
> **All Projects · Gantt**
>
> - 🟥 **Not started** — 1
> - 🟧 **In progress** — 0
> - 🟩 **Done** — 0

### 🟥 Not started (1)

- 📖 **[Template Engineering Docs]**
  - Progress: 0%
  - Priority: Medium
  - 🔗 [Buka Engineering Docs](https://app.notion.com/p/Template-Engineering-Docs)

### 🟧 In progress (0)

> _Belum ada task. Tambahkan card fitur yang sedang dikerjakan di sini._

### 🟩 Done (0)

> _Belum ada task. Pindahkan card ke sini setelah fitur selesai._

---

## 🗂️ Daftar Fitur (ganti dengan fitur web Anda)

> Salin tabel ini sebagai **database** di Notion, lalu set property:
> `Status` (select: Not started / In progress / Done), `Priority` (select: High / Medium / Low), `Progress` (number %), dan `Engineering Docs` (relation/url).

| Icon | Fitur | Progress | Priority | Status | Engineering Docs |
|------|-------|----------|----------|--------|------------------|
| 🔐 | Autentikasi Terpadu (Login & Logout) | 100% | High | Done | [link] |
| 🏠 | Landing Page Katalog Awal | 100% | Low | Done | [link] |
| 📊 | Dashboard Statistik Petugas | 100% | Medium | Done | [link] |
| 🎓 | Dashboard Portal Siswa | 100% | High | Done | [link] |
| 🏫 | Master Data Kelas | 100% | Low | Done | [link] |
| 👨‍🎓 | Master Data Siswa | 100% | Medium | Done | [link] |
| 🏷️ | Master Data Kategori | 100% | Low | Done | [link] |
| 🗄️ | Master Data Rak | 100% | Low | Done | [link] |
| 📚 | Master Data Buku & Cover | 100% | High | Done | [link] |
| 📝 | Catat Kunjungan / Absensi | 100% | Medium | Done | [link] |
| 📤 | Transaksi Peminjaman & Export Excel | 100% | High | Done | [link] |
| 📥 | Transaksi Pengembalian, Denda & Export Excel | 100% | High | Done | [link] |

> Contoh di atas mengikuti struktur board "Perpustakaan Digital SMP".
> **Ganti baris-baris ini dengan fitur web Anda sendiri.**

---

## 🧩 Template isi Engineering Docs (per card)

Setiap card fitur sebaiknya berisi sub-halaman **Engineering Docs** dengan struktur:

```
## [Nama Fitur]

### 1. Tujuan
- [apa masalah yang diselesaikan fitur ini]

### 2. Alur / Flow
- [step-by-step alur fitur]

### 3. Endpoint / Komponen
- Method | Path | Deskripsi
- GET   | /api/...   | ...
- POST  | /api/...   | ...

### 4. Validasi & Aturan Bisnis
- [aturan: siapa boleh akses, kondisi error, dll]

### 5. Catatan Teknis
- [library / dependency / edge case]

### 6. Status
- [ ] Implementasi
- [ ] Testing
- [ ] Dokumentasi
```

---

## ✅ Cara pakai di Notion

1. **Import file ini** ke Notion: klik `…` → `Import` → `Markdown & CSV` → pilih file `.md` ini.
   Atau drag-and-drop file ke sidebar Notion.
2. Jadikan bagian **"Daftar Fitur"** sebagai **database**:
   - `…` → `Turn into → Database → Table` (atau Board).
   - Tambah property: `Status` (Select), `Priority` (Select), `Progress` (Number %).
3. Untuk tampilan **Board By Status** seperti contoh:
   - View baru → `Board` → Group by `Status`.
4. Setiap baris = 1 card. Buka card → tambah sub-page **"Engineering Docs"** dengan template di atas.
5. Ganti semua `[NAMA WEB ANDA]`, `[link]`, dan baris fitur dengan data web Anda.

---

_Dibuat sebagai template dari contoh Project Board "Perpustakaan Digital SMP"._
