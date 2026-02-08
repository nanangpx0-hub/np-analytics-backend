# Tutorial Lengkap: Git Workflow untuk NP Analytics

Panduan lengkap untuk mengelola project NP Analytics dengan Git dan GitHub, termasuk cara menggunakan dari komputer lain.

---

## Daftar Isi

1. [Auto-Sync ke GitHub](#1-auto-sync-ke-github)
2. [Setup di Komputer Baru](#2-setup-di-komputer-baru)
3. [Workflow Harian](#3-workflow-harian)
4. [Troubleshooting](#4-troubleshooting)

---

## 1. Auto-Sync ke GitHub

### Opsi A: Git Hook (Recommended)

Buat auto-push setiap kali Anda melakukan commit:

**Langkah-langkah:**

1. Buka folder project di terminal:
   ```bash
   cd e:\laragon\www\np-analytics-backend
   ```

2. Buat file hook:
   ```bash
   # Windows PowerShell
   New-Item -Path ".git\hooks\post-commit" -ItemType File -Force
   ```

3. Edit file `.git\hooks\post-commit` dengan isi:
   ```bash
   #!/bin/sh
   git push origin main
   ```

4. Sekarang setiap kali Anda `git commit`, perubahan akan otomatis di-push ke GitHub.

---

### Opsi B: Script Auto-Watch (Advanced)

Untuk auto-commit dan push saat file berubah:

1. Install Node.js dari https://nodejs.org

2. Install chokidar-cli:
   ```bash
   npm install -g chokidar-cli
   ```

3. Buat file `auto-sync.bat` di root project:
   ```batch
   @echo off
   chokidar "app/**/*" "resources/**/*" "routes/**/*" -c "git add . && git commit -m \"Auto-sync: %date% %time%\" && git push origin main"
   ```

4. Jalankan `auto-sync.bat` saat mulai development.

> ⚠️ **Catatan**: Auto-sync setiap perubahan file **tidak disarankan** karena akan menghasilkan banyak commit kecil. Lebih baik commit manual dengan pesan yang bermakna.

---

## 2. Setup di Komputer Baru

### Persyaratan Software

| Software | Download Link | Keterangan |
|----------|---------------|------------|
| Git | https://git-scm.com/download/win | Version control |
| PHP 8.x | https://windows.php.net/download | Runtime Laravel |
| Composer | https://getcomposer.org/download | Package manager PHP |
| Laragon | https://laragon.org/download | (Opsional) Development environment |
| VS Code | https://code.visualstudio.com | Code editor |

---

### Langkah 1: Install Git

1. Download Git dari https://git-scm.com/download/win
2. Jalankan installer, gunakan settingan default
3. Buka terminal (PowerShell/Command Prompt) dan verifikasi:
   ```bash
   git --version
   # Output: git version 2.x.x
   ```

---

### Langkah 2: Konfigurasi Git

Jalankan perintah berikut di terminal:

```bash
# Set nama Anda
git config --global user.name "Nama Anda"

# Set email (gunakan email yang sama dengan GitHub)
git config --global user.email "email@example.com"

# (Opsional) Set default branch
git config --global init.defaultBranch main
```

---

### Langkah 3: Setup SSH Key (Recommended)

SSH key memungkinkan Anda push/pull tanpa memasukkan password berulang kali.

1. **Generate SSH Key:**
   ```bash
   ssh-keygen -t ed25519 -C "email@example.com"
   ```
   Tekan Enter untuk semua pertanyaan (gunakan default).

2. **Copy SSH Key:**
   ```bash
   # Windows
   type %USERPROFILE%\.ssh\id_ed25519.pub
   
   # Atau di PowerShell
   Get-Content "$env:USERPROFILE\.ssh\id_ed25519.pub"
   ```

3. **Tambahkan ke GitHub:**
   - Buka https://github.com/settings/keys
   - Klik **New SSH key**
   - Paste key yang sudah di-copy
   - Klik **Add SSH key**

4. **Test koneksi:**
   ```bash
   ssh -T git@github.com
   # Output: Hi username! You've successfully authenticated...
   ```

---

### Langkah 4: Clone Repository

```bash
# Pindah ke folder development Anda
cd C:\laragon\www

# Clone repository (gunakan SSH URL)
git clone git@github.com:USERNAME/np-analytics-backend.git

# Atau gunakan HTTPS (perlu login)
git clone https://github.com/USERNAME/np-analytics-backend.git

# Masuk ke folder project
cd np-analytics-backend
```

---

### Langkah 5: Setup Laravel Project

```bash
# 1. Install dependencies PHP
composer install

# 2. Copy file environment
copy .env.example .env

# 3. Generate application key
php artisan key:generate

# 4. Jalankan migrasi database
php artisan migrate

# 5. (Opsional) Jalankan seeder
php artisan db:seed

# 6. Jalankan development server
php artisan serve
```

Buka browser dan akses: http://localhost:8000

---

## 3. Workflow Harian

### Sebelum Mulai Kerja

**SELALU** ambil update terbaru sebelum mulai coding:

```bash
git pull origin main
```

Ini mencegah konflik dengan perubahan yang sudah di-push dari komputer lain.

---

### Selama Development

1. **Cek status perubahan:**
   ```bash
   git status
   ```

2. **Lihat perubahan detail:**
   ```bash
   git diff
   ```

---

### Setelah Selesai Coding

```bash
# 1. Tambahkan semua perubahan
git add .

# 2. Commit dengan pesan yang jelas
git commit -m "feat: tambah fitur export PDF"

# 3. Push ke GitHub
git push origin main
```

---

### Format Commit Message (Best Practice)

Gunakan format yang konsisten:

| Prefix | Kegunaan | Contoh |
|--------|----------|--------|
| `feat:` | Fitur baru | `feat: tambah filter tanggal` |
| `fix:` | Perbaikan bug | `fix: perbaiki error validasi` |
| `docs:` | Dokumentasi | `docs: update README` |
| `style:` | Formatting, styling | `style: perbaiki indentasi` |
| `refactor:` | Refactoring code | `refactor: pisahkan helper function` |
| `test:` | Testing | `test: tambah unit test login` |

---

### Diagram Workflow

```
┌─────────────────┐     ┌─────────────────┐     ┌─────────────────┐
│   KOMPUTER A    │     │     GITHUB      │     │   KOMPUTER B    │
│   (Rumah)       │     │   (Cloud)       │     │   (Kantor)      │
└────────┬────────┘     └────────┬────────┘     └────────┬────────┘
         │                       │                       │
         │   git push           │                       │
         │─────────────────────►│                       │
         │                       │                       │
         │                       │   git pull           │
         │                       │◄─────────────────────│
         │                       │                       │
         │                       │   git push           │
         │                       │◄─────────────────────│
         │                       │                       │
         │   git pull           │                       │
         │◄─────────────────────│                       │
         │                       │                       │
```

---

## 4. Troubleshooting

### Error: "Permission denied (publickey)"

**Solusi:** SSH key belum terdaftar di GitHub.

```bash
# Cek apakah SSH key sudah ada
ls ~/.ssh/

# Jika belum ada, generate baru
ssh-keygen -t ed25519 -C "email@example.com"

# Copy dan tambahkan ke GitHub Settings > SSH Keys
```

---

### Error: "Failed to push some refs"

**Penyebab:** Ada perubahan di GitHub yang belum di-pull.

**Solusi:**
```bash
# Pull dulu perubahan terbaru
git pull origin main

# Resolve conflict jika ada, lalu push lagi
git push origin main
```

---

### Error: "Merge conflict"

**Solusi:**

1. Buka file yang konflik (ditandai dengan `<<<<<<<`)
2. Edit file, pilih perubahan yang benar
3. Hapus marker konflik (`<<<<<<<`, `=======`, `>>>>>>>`)
4. Commit hasil resolve:
   ```bash
   git add .
   git commit -m "fix: resolve merge conflict"
   git push origin main
   ```

---

### Error: "composer install" gagal

**Solusi:**
```bash
# Hapus cache composer
composer clear-cache

# Install ulang dengan verbose
composer install -v

# Jika masih error, coba update composer
composer self-update
```

---

### Laravel: "No application encryption key"

**Solusi:**
```bash
php artisan key:generate
```

---

### Laravel: "SQLSTATE[HY000]: could not find driver"

**Solusi:** Enable extension database di `php.ini`:

1. Buka file `php.ini` (biasanya di `C:\laragon\bin\php\php-8.x\php.ini`)
2. Cari dan uncomment (hapus `;`) baris:
   ```ini
   extension=pdo_mysql
   extension=pdo_sqlite
   ```
3. Restart Laragon/Apache

---

## Quick Reference Card

```
┌─────────────────────────────────────────────────────────┐
│                    GIT CHEAT SHEET                      │
├─────────────────────────────────────────────────────────┤
│                                                         │
│  SETUP AWAL                                             │
│  git clone <url>          Clone repository              │
│  git config --global      Set konfigurasi global        │
│                                                         │
│  HARIAN                                                 │
│  git pull origin main     Ambil update terbaru          │
│  git status               Cek status perubahan          │
│  git add .                Tambahkan semua perubahan     │
│  git commit -m "pesan"    Simpan perubahan              │
│  git push origin main     Upload ke GitHub              │
│                                                         │
│  BANTUAN                                                │
│  git log --oneline -10    Lihat 10 commit terakhir      │
│  git diff                 Lihat perubahan detail        │
│  git stash                Simpan sementara perubahan    │
│                                                         │
└─────────────────────────────────────────────────────────┘
```

---

## Tips Tambahan

1. **Commit sering, push sering** - Jangan menumpuk perubahan terlalu banyak
2. **Tulis pesan commit yang jelas** - Memudahkan tracking perubahan
3. **Selalu pull sebelum mulai kerja** - Mencegah konflik
4. **Backup `.env` secara terpisah** - File ini tidak di-commit ke Git
5. **Gunakan branch untuk fitur besar** - Mencegah merusak kode utama

---

*Dokumen ini dibuat untuk membantu workflow development NP Analytics Backend.*
*Terakhir diupdate: Februari 2026*
