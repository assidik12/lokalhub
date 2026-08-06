# **3-Minute Video Script & Portfolio Presentation Outline**

> **Project**: LokalHub (Platform Agregator UMKM & Portal Informasi Berita Daerah)  
> **Target Audience**: Technical Reviewer & Hiring Manager at LokalKotim.ID  
> **Duration**: 180 Seconds (3 Minutes)

---

## 🎬 **Video Structure & Timeline**

### **0:00 - 0:30 | Introduction & Problem Statement**
- **Visual**: Show home page of LokalHub with smooth scrolling over the hero section and glassmorphic navbar.
- **Script**:
  > *"Halo tim LokalKotim.ID, nama saya [Nama Anda]. Ini adalah proyek LokalHub, platform agregator berita daerah dan direktori UMKM lokal yang saya bangun sebagai bukti kompetensi Full Stack Laravel Developer."*
  > *"Masalah utama portal berita & direktori lokal umumnya adalah fragmentasi data, performa lambat akibat masalah N+1 query, serta controller yang terlalu menumpuk logika bisnis. LokalHub hadir menjawab masalah ini dengan arsitektur berkinerja tinggi."*

---

### **0:30 - 1:15 | Core Features & UI/UX Showcase**
- **Visual**: 
  - Showcase News Carousel & Featured Articles.
  - Navigate to `/umkm` and demonstrate Alpine.js live category filter & instant search bar.
  - Click on a verified UMKM profile and showcase the direct WhatsApp integration button.
- **Script**:
  > *"Di bagian depan, kita memiliki portal berita daerah yang responsif dan terorganisir per kategori. Untuk direktori UMKM, pengunjung dapat mencari produk secara interaktif dengan filter kategori Alpine.js secara real-time."*
  > *"Setiap profil UMKM memiliki lencana verifikasi dan tombol kontak WhatsApp yang langsung terhubung ke nomor pemilik usaha tanpa hambatan."*

---

### **1:15 - 2:15 | Technical Deep Dive (Service Pattern & Eager Loading)**
- **Visual**: Open VS Code showing `ArticleService.php`, `UmkmService.php`, `ArticleFormRequest.php`, and `QueryEfficiencyTest.php`.
- **Script**:
  > *"Dari sisi teknis backend, aplikasi ini 100% menerapkan Clean Architecture:"*
  > *1. **Slim Controllers**: Controller hanya bertugas menerima request HTTP dan mengembalikan view atau JSON.*
  > *2. **Service Pattern**: Seluruh logika bisnis dan operasi database berada di `app/Services/`.*
  > *3. **Validation**: Menggunakan Form Request khusus tanpa `$request->validate()` di dalam controller.*
  > *4. **Zero N+1 & Caching**: Setiap query relasi menggunakan Eager Loading (`with()`) dan Cache::remember(). Hasil pengujian pengujian otomatis `QueryEfficiencyTest` membuktikan jumlah query per halaman selalu di bawah atau sama dengan 5 query DB.*

---

### **2:15 - 2:45 | REST API Envelope & Admin Panel**
- **Visual**: Show Postman/Browser JSON output `/api/v1/articles` and `/api/v1/umkms`, then show `/admin/dashboard` table with Spatie RBAC.
- **Script**:
  > *"Aplikasi ini juga menyediakan REST API berformat standar dengan envelope `{ success, message, data }` untuk kesiapan integrasi aplikasi mobile di masa depan."*
  > *"Di sisi pengelolaan, Admin Panel terlindungi dengan Spatie Permission RBAC untuk operasi CRUD berita dan UMKM."*

---

### **2:45 - 3:00 | Conclusion & Call to Action**
- **Visual**: Show GitHub repository & project documentation (`README.md`, `ARCHITECTURE.md`, `walkthrough.md`).
- **Script**:
  > *"Seluruh kode bersih, pengujian otomatis, dan dokumentasi lengkap telah tersedia di repositori GitHub ini. Terima kasih atas waktunya, dan saya sangat antusias untuk berkontribusi secara langsung di LokalKotim.ID."*
