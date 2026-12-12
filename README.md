# Portfolio Website

Portfolio personal satu halaman dengan tema gelap modern dan aksen biru elektrik.

## Setup

1. **Install dependencies:**
   ```bash
   composer install
   npm install
   ```

2. **Copy environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Build assets:**
   ```bash
   npm run build
   ```

4. **Jalankan server:**
   ```bash
   php artisan serve
   ```

   Akses di: `http://127.0.0.1:8000`

## Customization

Semua konten portfolio ada di **`config/portfolio.php`**. Edit file ini untuk mengubah:

- **Profile**: Nama, role, tagline, email, lokasi, foto
- **About**: Heading dan paragraf about
- **Projects**: Daftar proyek dengan deskripsi, tags, dan URL
- **Interests**: Minat/keahlian
- **Socials**: Link media sosial (GitHub, LinkedIn, Instagram)

Setelah mengubah config, jalankan:
```bash
php artisan config:clear
```

## Sections

- **HOME**: Hero dengan nama besar, deskripsi, tombol CTA, foto, dan scroll indicator
- **ABOUT**: Tentang diri
- **PROJECTS**: Grid karya/proyek
- **INTERESTS**: Minat dan keahlian
- **CONTACT**: Form kontak dan info kontak

## Form Kontak

Form mengirim ke endpoint `/contact` (POST). Saat ini hanya log ke Laravel log.

Untuk mengirim email sungguhan, edit `app/Http/Controllers/PortfolioController.php` method `contactSubmit()` dan gunakan `Mail::send()`.

## Teknologi

- Laravel 13
- Tailwind CSS v4
- Vite
- Font: Inter (via Bunny Fonts CDN)

---

**Developed by [Nama Kamu]**
