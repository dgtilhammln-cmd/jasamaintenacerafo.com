# Checklist Perbaikan SEO, AEO, dan GEO — PT. Mardika Sarana Engineering

Sumber: analisis source code homepage `jasamaintenancetrafo.hvmdigital.id`.

Catatan: robots.txt, sitemap, halaman dalam, dan Core Web Vitals aktual belum diperiksa. Cek ulang dengan tool (Search Console, PageSpeed Insights, Screaming Frog).

---

## 1. Temuan Kritis

### 1.1 Sisa template dari website lain
- [ ] Hapus teks di section jangkauan: "pengadaan tableware hotel, resto & catering"
- [ ] Hapus "500+ Klien Aktif... usaha F&B"
- [ ] Hapus "Garansi Pecah Ganti Baru"
- [ ] Hapus komentar CSS "UD. Sukses Makmur (Pusat Piring Keramik)"
- [ ] Hapus komentar dan CSS lain yang tidak relevan (panel admin, dll.)

Dampak: sinyal topik bercampur, kepercayaan mesin pencari dan LLM terhadap entitas turun.

### 1.2 Fakta yang saling bertentangan

| Elemen | Klaim |
|---|---|
| Meta description, schema, produk | Sejak **1982**, 40+ tahun |
| Hero dan section About | "lebih dari **10 tahun**", "sejak **2013**" |
| Counter | 44+ tahun |
| Counter vs section jangkauan | 173+ klien vs "500+ klien" |
| Meta geo | Semarang, kode `ID-JT` (Jawa Tengah) |
| Alamat dan koordinat | Surabaya (Jawa Timur, seharusnya `ID-JI`) |

- [ ] Tentukan satu tahun berdiri resmi dan samakan di seluruh situs (meta, schema, hero, About, counter, footer, floating badge)
- [ ] Samakan jumlah klien di semua section
- [ ] Ubah `geo.placename` menjadi Surabaya, Jawa Timur
- [ ] Ubah `geo.region` menjadi `ID-JI`
- [ ] Pastikan koordinat `geo.position` dan `ICBM` sesuai alamat kantor

Dampak: konsistensi fakta adalah dasar GEO. LLM yang menemukan data bertentangan cenderung tidak mengutip.

### 1.3 Schema JSON-LD salah konteks
- [ ] Hapus `BlogPosting` dari homepage (kebocoran template halaman artikel). Pindahkan ke halaman artikel masing-masing
- [ ] Hapus `mainEntity` yang menunjuk ke `#article` pada `WebPage` homepage
- [ ] Hapus `FAQPage` dari schema jika FAQ tidak tampil di halaman. Schema harus cocok dengan konten yang terlihat
- [ ] Lengkapi `Organization`: `address`, `geo`, `areaServed`, `foundingDate`, `contactPoint`, `sameAs`, sertifikasi
- [ ] Hapus `SearchAction` (sitelinks search box sudah dihentikan Google)

### 1.4 Counter terbaca "0" oleh crawler
HTML statis berisi `<div class="mse-stat-val" data-counter="44+">0</div>`. Crawler tanpa JavaScript, termasuk banyak crawler AI, membaca "0 Years Experience" dan "0 Projects".
- [ ] Isi angka asli di HTML (`44+`, `459+`, dst.)
- [ ] Biarkan JavaScript hanya menganimasikan angka tersebut

---

## 2. SEO On-Page dan Teknikal

### 2.1 Head dan meta
- [ ] Persingkat title (sekarang sekitar 83 karakter) menjadi 55-60 karakter. Contoh: `Jasa Maintenance & Purifikasi Oli Trafo Surabaya | PT MSE`
- [ ] Hapus `meta keywords` (tidak berguna, ada typo "overhaull")
- [ ] Ganti `og:image` dan gambar schema dengan gambar 1200x630 sungguhan, bukan logo
- [ ] Hapus atau perbaiki `<link rel="preload" as="image" href=".../storage">` karena path kosong
- [ ] Hapus `preconnect` fonts.gstatic yang ganda
- [ ] Hapus `X-UA-Compatible` (usang)
- [ ] Hapus `dns-prefetch` ke Google Analytics jika GA4/GTM tidak dipasang
- [ ] Pasang verifikasi Google Search Console dan analytics (GA4)

### 2.2 Heading dan konten
- [ ] Perbaiki typo H1 `Solusi PerawatanTransformator` menjadi `Solusi Perawatan Transformator`
- [ ] Masukkan kata kunci utama ke H1 (maintenance trafo, purifikasi oli, Surabaya)
- [ ] Ganti H2 generik ("Layanan Kami", "Artikel & Insight", "Kata Mereka...") dengan H2 yang memuat topik dan kata kunci
- [ ] Hero hanya berisi dua gambar dengan alt sama yang mengulang H1. Beri alt unik dan deskriptif
- [ ] Tambah lebih dari 3 layanan di homepage dengan deskripsi yang lebih kuat
- [ ] Perbaiki deskripsi Dry Air Generator (diawali huruf kapital semua dan terpotong)
- [ ] Samakan positioning: title menyebut "Konstruksi Kelistrikan", hero menyebut "Perawatan Transformator"
- [ ] Tambah penjelasan proses kerja, standar yang dipakai, estimasi harga/rentang biaya, dan studi kasus

### 2.3 Link dan struktur URL
- [ ] Samakan URL navigasi dan footer. Navigasi memakai `/product`, `/articles`, `/contact`, footer memakai `/artikel`, `/kontak`, `/tentang-kami`, `/galeri`. Cek 404 atau redirect
- [ ] Gabungkan atau bedakan dua kolom footer yang hampir identik ("Useful Links" dan "Quick Services")
- [ ] Terjemahkan label footer berbahasa Inggris ke bahasa Indonesia
- [ ] Isi link Terms & Condition dan Privacy Policy (sekarang hanya `#`)
- [ ] Ganti link sosial generik (`instagram.com`, `tiktok.com`, `facebook.com`) dengan profil asli
- [ ] Tambahkan halaman "Tentang Kami" ke menu utama
- [ ] Perbaiki atribut rusak pada tombol CTA: `target=&quot;_blank&quot; rel=&quot;noopener&quot;` menjadi `target="_blank" rel="noopener"`
- [ ] Ganti copyright footer "HVM Digital ID" dengan nama perusahaan

### 2.4 Gambar dan performa
- [ ] Tambahkan atribut `width` dan `height` pada gambar (hindari CLS)
- [ ] Ganti alt logo klien "Client 1..4" dengan nama klien sebenarnya
- [ ] Buang CSS panel admin dan template lain yang tidak dipakai
- [ ] Buang JS Swiper hero lama dan GLightbox jika tidak ada elemen targetnya
- [ ] Tinjau preloader putih yang menutup halaman sampai `load` + 300 ms (merugikan LCP)
- [ ] Hentikan hotlink peta Indonesia dari amcharts.com. Host sendiri dan ringankan filter CSS

---

## 3. Local SEO
- [ ] Tambahkan tautan ke Google Business Profile
- [ ] Gunakan nama bisnis pada embed peta
- [ ] Tampilkan sinyal lokal Indonesia: SBUJPTL/SBU, SKP, SLO, mitra PLN, dan rujukan standar SPLN/SNI/IEC 60422

---

## 4. AEO (Answer Engine Optimization)

Homepage saat ini nyaris tidak punya konten yang bisa dikutip langsung sebagai jawaban.
- [ ] Tambahkan blok definisi 40-60 kata, misalnya "Apa itu purifikasi oli trafo?"
- [ ] Tampilkan 5-8 FAQ asli di halaman dengan jawaban ringkas lalu detail
- [ ] Pertahankan schema FAQ hanya jika isinya identik dengan FAQ yang tampil
- [ ] Gunakan heading berbentuk pertanyaan
- [ ] Tambahkan tabel perbandingan
- [ ] Tambahkan daftar langkah (urutan purifikasi online, frekuensi DGA, kapan oli perlu diganti)

Catatan: rich result FAQ di Google kini terbatas, tetapi struktur Q&A tetap berguna untuk AI answer engines.

---

## 5. GEO (Generative Engine Optimization)

1. **Konsistensi entitas**
   - [ ] Nama, tahun berdiri, alamat, dan telepon sama di semua tempat
2. **Sinyal eksternal**
   - [ ] Isi `sameAs` dengan LinkedIn, Google Business Profile, Instagram, YouTube, dan direktori industri (Kompass, Indonetwork, dll.)
3. **Bukti keahlian (E-E-A-T)**
   - [ ] Tambahkan profil engineer
   - [ ] Pajang sertifikat ISO 9001/14001/45001 (sekarang hanya disebut di artikel)
   - [ ] Tambahkan daftar proyek dengan lokasi dan kapasitas (misalnya gardu 150 kV)
   - [ ] Tambahkan studi kasus
4. **Testimoni berisiko**
   - [ ] Nama manajer di Krakatau Steel, PLN, dan Pelindo dengan avatar generik dari ui-avatars.com tampak tidak autentik. Ganti dengan testimoni asli lengkap dengan izin, atau hapus. Testimoni yang tidak terverifikasi merugikan kredibilitas dan berisiko hukum
5. **Konten tidak bergantung JS**
   - [ ] Angka, FAQ, dan daftar layanan ada di HTML awal
6. **Data orisinal**
   - [ ] Tambahkan statistik, tabel hasil uji, dan sumber yang dirujuk
7. **Akses crawler AI**
   - [ ] Cek `robots.txt` untuk GPTBot, ClaudeBot, PerplexityBot, dan Google-Extended
   - [ ] Pertimbangkan `llms.txt` berisi ringkasan perusahaan dan layanan (murah, tapi pengaruhnya belum terbukti)
8. **Format konten**
   - [ ] Gunakan paragraf pendek yang berdiri sendiri, satu gagasan per bagian, dan klaim yang bisa diverifikasi

---

## 6. Contoh Schema Homepage yang Lebih Tepat

```json
{
  "@context": "https://schema.org",
  "@type": ["Organization", "ProfessionalService"],
  "@id": "https://DOMAIN-ANDA/#organization",
  "name": "PT. Mardika Sarana Engineering",
  "url": "https://DOMAIN-ANDA/",
  "logo": "https://DOMAIN-ANDA/logo.png",
  "foundingDate": "TAHUN-RESMI",
  "telephone": "+6281805890181",
  "email": "office@mse.co.id",
  "address": {
    "@type": "PostalAddress",
    "streetAddress": "Jl. Tenggilis Lama IV No. 54",
    "addressLocality": "Surabaya",
    "addressRegion": "Jawa Timur",
    "postalCode": "60292",
    "addressCountry": "ID"
  },
  "geo": {"@type": "GeoCoordinates", "latitude": -7.3184, "longitude": 112.7563},
  "areaServed": {"@type": "Country", "name": "Indonesia"},
  "openingHours": "Mo-Fr 08:00-17:00",
  "sameAs": ["URL LinkedIn", "URL Google Business Profile", "URL Instagram"]
}
```

Sesuaikan koordinat, tahun, dan postal code dengan data resmi.
- [ ] Hapus `BlogPosting` dari homepage
- [ ] Tambahkan `Service` untuk tiap halaman layanan
- [ ] Tambahkan `BreadcrumbList` di halaman dalam

---

## 7. Urutan Prioritas

### Minggu 1 (kritis)
- [ ] Bersihkan semua teks sisa template (tableware/F&B)
- [ ] Samakan tahun berdiri dan jumlah klien di seluruh situs
- [ ] Perbaiki meta geo (Surabaya, `ID-JI`), schema homepage, dan counter agar bernilai asli di HTML
- [ ] Perbaiki H1, title, link footer, dan atribut `target` yang rusak

### Minggu 2-4 (tinggi)
- [ ] Lengkapi Google Business Profile dan `sameAs`
- [ ] Tambah section FAQ asli, definisi layanan, sertifikasi, dan daftar proyek
- [ ] Pasang Search Console dan GA4

### Bulan 2-3 (sedang)
- [ ] Tambah tautan internal dari artikel ke layanan dan studi kasus berdata
- [ ] Bersihkan CSS/JS yang tidak terpakai, tambah dimensi gambar, dan tinjau preloader
- [ ] Atur `robots.txt` untuk crawler AI dan buat `llms.txt`