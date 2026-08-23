# Skrip Penerangan Coding Setiap Fail PHP

**Projek:** KidZania E-Ticketing System  
**Ahli kumpulan:** 3 orang  
**Anggaran masa:** 10–12 minit  

> Cara bentang: jangan baca semua baris code. Buka fail yang disebut, tunjuk bahagian code penting, kemudian guna ayat dalam skrip ini. Untuk setiap fail, terangkan **tujuan → proses → output**.

## Pembahagian fail

| Pembentang | Fail PHP |
|---|---|
| Orang 1 | `config.php`, `includes/functions.php`, `index.php`, `register.php` |
| Orang 2 | `login.php`, `includes/header.php`, `includes/footer.php`, `booking.php` |
| Orang 3 | `confirm_booking.php`, `booking_history.php`, `edit_booking.php`, `print_ticket.php` |

---

# Orang 1 — Setup, fungsi asas dan pendaftaran

## Pembukaan

“Assalamualaikum dan salam sejahtera. Projek kami ialah **KidZania E-Ticketing System** yang dibangunkan menggunakan PHP, MySQL, HTML, CSS, JavaScript dan Bootstrap. Sistem ini membolehkan customer mendaftar, login, membuat tempahan tiket, melihat sejarah tempahan, mengedit tempahan dan mencetak tiket. Kami akan terangkan semua fail PHP mengikut flow sistem.”

## 1. `config.php`

**[Tunjuk:** bahagian session, `require_once`, session timeout dan `getDatabaseConnection()`**]**

“Fail pertama ialah `config.php`. Fail ini merupakan fail setup utama dan akan dipanggil oleh semua page PHP menggunakan `require_once`.

Mula-mula, fail ini menetapkan timezone dan memulakan session. Session digunakan untuk menyimpan maklumat user yang sedang login. Ia juga mempunyai inactivity timeout selama 30 minit. Kalau user tidak aktif terlalu lama, session login akan dibuang untuk keselamatan.

Selepas itu, fail ini memanggil `includes/functions.php` supaya function yang sama boleh digunakan pada semua page. Function `getDatabaseConnection()` pula digunakan untuk membuka connection ke database MySQL. Connection dibuat hanya apabila diperlukan dan charset ditetapkan kepada `utf8mb4`.

Jadi, tujuan utama fail ini ialah mengelakkan kami mengulang code session dan database pada setiap page.”

## 2. `includes/functions.php`

**[Tunjuk:** `e()`, `requireCustomer()`, CSRF functions, `ticketPrices()`, `calculateTotal()` dan `generateBookingCode()`**]**

“Fail `functions.php` mengandungi function yang digunakan berulang kali.

Contohnya, function `e()` menggunakan `htmlspecialchars` untuk mengelakkan XSS apabila data dipaparkan semula dalam HTML. Function `redirect()` digunakan untuk pindahkan user ke page lain. `requireCustomer()` pula memastikan hanya customer yang sudah login boleh membuka page seperti booking dan history.

Fail ini juga menyediakan CSRF token untuk melindungi form POST. Function `ticketPrices()` menyimpan enam kategori tiket dan harga dalam PHP array. `calculateTotal()` mengira harga unit darab kuantiti, manakala `formatPrice()` memaparkan harga dalam format Ringgit Malaysia.

Selain itu, terdapat validation untuk nombor telefon dan tarikh. `generateBookingCode()` menghasilkan kod tempahan unik bermula dengan `KZ`. Kami kumpulkan semua function ini dalam satu fail supaya code lebih tersusun dan mudah dikekalkan.”

## 3. `index.php`

**[Tunjuk:** `ticketPrices()`, syarat `isLoggedIn()` dan loop `foreach`**]**

“`index.php` ialah halaman utama sistem. Page ini memanggil `ticketPrices()` untuk mendapatkan senarai harga, kemudian menggunakan `foreach` untuk memaparkan semua kategori tiket.

Terdapat juga `if` dan `else` berdasarkan `isLoggedIn()`. Kalau user sudah login, sistem tunjuk butang untuk membuat tempahan dan melihat history. Kalau belum login, sistem tunjuk butang register dan login.

Fail ini tidak menjalankan query database kerana ia hanya memaparkan penerangan sistem dan harga tiket.”

## 4. `register.php`

**[Tunjuk:** `if ($_SERVER['REQUEST_METHOD'] === 'POST')`, validation, query semak username, `password_hash()` dan query INSERT**]**

“`register.php` digunakan untuk mendaftarkan customer baru. Apabila form dihantar menggunakan method POST, PHP mengambil full name, username, password, confirm password dan phone number.

Sistem melakukan server-side validation. Contohnya, nama mesti mempunyai panjang yang sesuai, username hanya boleh menggunakan huruf, nombor dan underscore, password minimum lapan aksara, kedua-dua password mesti sama dan nombor telefon mesti mengikut format Malaysia.

Selepas validation lulus, prepared statement digunakan untuk menyemak sama ada username sudah wujud. Kalau username masih tersedia, password tidak disimpan secara plain text. Ia ditukar kepada hash menggunakan `password_hash()`, kemudian data user dimasukkan ke table `users` menggunakan prepared statement.

Kalau pendaftaran berjaya, sistem memberi flash message dan redirect user ke login page.”

## Serahan kepada Orang 2

“Setakat ini kami sudah terangkan setup, function asas, home page dan pendaftaran. Seterusnya, ahli kedua akan terangkan proses login, layout yang dikongsi dan cara user menyediakan tempahan.”

---

# Orang 2 — Login, layout dan borang booking

## 5. `login.php`

**[Tunjuk:** logout branch, CSRF check, prepared SELECT, `password_verify()`, session assignment dan remember cookie**]**

“`login.php` menguruskan proses login dan logout. Untuk login, username dan password diterima melalui POST. Sistem menyemak CSRF token dan mengehadkan percubaan login dalam session.

Prepared statement digunakan untuk mencari user berdasarkan username. Selepas user dijumpai, `password_verify()` membandingkan password yang dimasukkan dengan password hash dalam database. Sistem juga memastikan role user ialah `customer`.

Kalau berjaya, `session_regenerate_id()` dijalankan untuk keselamatan. Kemudian data seperti user ID, full name, username, phone dan role disimpan dalam session. Checkbox remember me hanya menyimpan **username** dalam cookie selama tujuh hari; ia tidak menyimpan password dan tidak terus mengekalkan login.

Logout juga diuruskan dalam fail ini melalui `action=logout`. Sistem membuang data session, memadam session cookie dan redirect ke home page.”

## 6. `includes/header.php`

**[Tunjuk:** `$pageTitle`, navbar `isLoggedIn()` dan flash message**]**

“`header.php` ialah layout bahagian atas yang digunakan semula pada kebanyakan page. Ia mengandungi pembukaan HTML, Bootstrap CSS, navigation bar dan flash message.

Navigation bar berubah mengikut status login. User yang sudah login boleh melihat menu Book Tickets, Booking History dan Logout. Guest pula melihat Home, Login dan Register.

Data dinamik seperti nama user dan mesej dipaparkan menggunakan function `e()` supaya output lebih selamat. Dengan shared header ini, kami tidak perlu menyalin navigation bar ke setiap page.”

## 7. `includes/footer.php`

**[Tunjuk:** penutup HTML, Bootstrap JS dan `validation.js`**]**

“`footer.php` ialah pasangan kepada header. Fail ini menutup bahagian `main` dan HTML, memaparkan footer, kemudian memanggil Bootstrap JavaScript dan fail `assets/js/validation.js`.

JavaScript digunakan untuk perkara seperti live total, client-side validation dan confirmation sebelum delete. Tetapi validation PHP masih dijalankan kerana JavaScript boleh dimatikan atau diubah oleh user.”

## 8. `booking.php`

**[Tunjuk:** `requireCustomer()`, POST validation, `$prices`, `$quantity`, `$_SESSION['booking_draft']` dan redirect**]**

“`booking.php` ialah borang utama tempahan tiket. Pertama sekali, `requireCustomer()` memastikan page ini hanya boleh dibuka selepas login.

User memilih tarikh lawatan, kategori tiket dan kuantiti. Sistem menyemak CSRF token, memastikan tarikh adalah sah dan bukan tarikh lepas, kategori wujud dalam price array, serta kuantiti antara 1 hingga 20.

Harga unit tidak diambil daripada input user. Sistem mendapatkannya sendiri daripada `ticketPrices()` dan mengira jumlah menggunakan `calculateTotal()`.

Selepas semua data sah, page ini **belum menyimpan booking ke database**. Data disimpan sementara dalam `$_SESSION['booking_draft']`, termasuk user ID dan masa draft dibuat. Selepas itu user dihantar ke `confirm_booking.php`. Cara ini membolehkan user menyemak maklumat dahulu sebelum tempahan disahkan.”

## Serahan kepada Orang 3

“Selepas booking draft disediakan, ahli ketiga akan terangkan bagaimana sistem mengesahkan dan menyimpan booking, kemudian menjalankan fungsi read, update, delete dan print.”

---

# Orang 3 — Confirmation, CRUD dan tiket

## 9. `confirm_booking.php`

**[Tunjuk:** draft ownership, 15-minute expiry, revalidation, price calculation, booking code dan prepared INSERT**]**

“`confirm_booking.php` memaparkan ringkasan tempahan sebelum disimpan. Page ini memastikan draft memang wujud, dimiliki oleh user yang sedang login dan belum melebihi 15 minit. Kalau draft tidak sah atau expired, sistem membuangnya dan kembali ke booking page.

Apabila user menekan Confirm Booking, sistem menyemak CSRF token dan melakukan validation semula. Harga juga dikira semula menggunakan price array di server. Ini penting supaya user tidak boleh mengubah harga daripada browser.

Kemudian `generateBookingCode()` menghasilkan kod tempahan unik. Prepared INSERT digunakan untuk menyimpan user ID, booking code, tarikh, kategori, harga unit, kuantiti dan jumlah ke table `bookings`.

Selepas berjaya, booking draft dibuang daripada session dan user di-redirect ke booking history. Jadi, database INSERT sebenar berlaku di fail ini, bukan di `booking.php`.”

## 10. `booking_history.php`

**[Tunjuk:** SELECT dengan `user_id`, table output, `canModifyBooking()` dan delete POST branch**]**

“`booking_history.php` menjalankan fungsi read dan delete. Untuk read, prepared SELECT mengambil booking yang mempunyai `user_id` sama dengan user dalam session. Oleh itu, setiap customer hanya boleh melihat booking sendiri.

Data dipaparkan dalam table dan disusun daripada booking terbaru. Sistem juga menentukan status upcoming atau visited. Function `canModifyBooking()` digunakan untuk menentukan sama ada butang Edit patut diaktifkan.

Delete turut dibuat dalam fail ini menggunakan form POST. Sistem menyemak CSRF token dan menjalankan DELETE menggunakan kedua-dua booking ID dan user ID. Syarat user ID ini penting supaya user tidak boleh delete booking milik orang lain. JavaScript hanya memberi confirmation dialog; security sebenar masih dibuat oleh PHP.”

## 11. `edit_booking.php`

**[Tunjuk:** dapatkan ID, SELECT `id` + `user_id`, date check, recalculation dan UPDATE `id` + `user_id`**]**

“`edit_booking.php` digunakan untuk mengemas kini booking. Sistem mengambil booking ID daripada URL atau form, kemudian membuat prepared SELECT menggunakan booking ID dan user ID yang sedang login.

Jika booking tidak wujud atau bukan milik user tersebut, sistem terus redirect ke history. Booking pada hari ini atau tarikh lepas juga tidak boleh diedit.

Apabila form edit dihantar, sistem validate tarikh baru, kategori dan kuantiti. Harga unit serta total dikira semula di server. Prepared UPDATE sekali lagi menggunakan booking ID bersama user ID. Jadi walaupun seseorang cuba menukar hidden ID, dia masih tidak boleh mengedit rekod customer lain.”

## 12. `print_ticket.php`

**[Tunjuk:** GET ID, JOIN `bookings` dengan `users`, syarat user ID dan `window.print()`**]**

“Fail terakhir ialah `print_ticket.php`. Page ini menerima booking ID dan menggunakan prepared JOIN untuk mendapatkan data booking bersama nama dan nombor telefon customer.

Query masih mempunyai syarat booking ID dan current user ID. Kalau ID tidak sah atau booking milik orang lain, user akan dihantar kembali ke history.

Page ini tidak menggunakan shared header dan footer kerana ia mempunyai layout khas yang lebih sesuai untuk cetakan. Butang Print Ticket memanggil `window.print()` untuk membuka fungsi print browser. Jadi sistem menghasilkan printable ticket, bukan fail PDF atau barcode.”

## Penutup

“Kesimpulannya, sistem kami memenuhi proses utama e-ticketing: pendaftaran, authentication, booking, confirmation dan CRUD untuk tempahan. Kami menggunakan function, array, condition, loop, session, cookie, prepared statement, password hashing, CSRF token dan output escaping. Data booking pula sentiasa dikaitkan dengan user ID supaya setiap customer hanya boleh mengurus tempahan sendiri. Terima kasih.”

---

# Urutan demonstration yang mudah

1. **Home (`index.php`)** — tunjuk senarai kategori dan harga.
2. **Register (`register.php`)** — cuba satu input salah untuk tunjuk validation, kemudian daftar akaun.
3. **Login (`login.php`)** — login dan tunjuk navbar berubah.
4. **Booking (`booking.php`)** — pilih tarikh, kategori dan kuantiti; tunjuk live total.
5. **Confirmation (`confirm_booking.php`)** — tekankan bahawa ini belum selesai sehingga butang Confirm ditekan.
6. **History (`booking_history.php`)** — tunjuk booking baru muncul.
7. **Edit (`edit_booking.php`)** — ubah kategori atau kuantiti dan tunjuk total dikira semula.
8. **Print (`print_ticket.php`)** — tunjuk printable ticket, tidak perlu betul-betul print.
9. **Delete (`booking_history.php`)** — buat terakhir supaya data demo tidak hilang awal.

> Semasa demo, jangan taip semua data dengan lambat. Sediakan awal satu akaun dan satu booking sebagai backup kalau registration atau database bermasalah.

---

# Soalan lecturer yang mungkin keluar

### 1. Kenapa guna `require_once`?
“Supaya fail config dan function dimasukkan sekali sahaja, serta mengelakkan function didefinisikan dua kali.”

### 2. Apa beza session dengan cookie dalam sistem ini?
“Session menyimpan data login dan booking draft di server. Cookie remember me hanya menyimpan username di browser untuk memudahkan login seterusnya.”

### 3. Kenapa password tidak disimpan terus?
“Password disimpan sebagai hash menggunakan `password_hash()`. Semasa login, `password_verify()` digunakan. Jadi password asal tidak disimpan dalam database.”

### 4. Kenapa guna prepared statement?
“Prepared statement memisahkan SQL daripada data input dan mengurangkan risiko SQL injection.”

### 5. Apa fungsi CSRF token?
“Token memastikan request POST datang daripada form dan session sistem kami, bukan request palsu daripada website lain.”

### 6. Apa fungsi `e()` atau `htmlspecialchars()`?
“Ia menukar special character sebelum dipaparkan dalam HTML untuk mengurangkan risiko XSS.”

### 7. Kenapa ada validation JavaScript dan PHP?
“JavaScript memberi feedback cepat kepada user, tetapi PHP ialah validation utama kerana request masih boleh dihantar tanpa JavaScript.”

### 8. Bilakah booking masuk database?
“Booking hanya masuk database selepas user menekan Confirm dalam `confirm_booking.php`. `booking.php` cuma menyimpan draft dalam session.”

### 9. Bagaimana elak user tengok atau edit booking orang lain?
“Query untuk rekod booking menggunakan booking ID bersama user ID daripada session. Jika user ID tidak sepadan, rekod tidak akan dijumpai atau diubah.”

### 10. Kenapa harga dikira semula di server?
“Supaya harga tidak bergantung pada nilai HTML atau JavaScript yang boleh diubah oleh user.”

### 11. Boleh edit booking hari ini?
“Tidak. Sistem membenarkan booking baru untuk hari ini, tetapi edit hanya dibenarkan untuk tarikh selepas hari ini.”

### 12. Adakah Print Ticket menghasilkan PDF?
“Tidak. Versi ini menyediakan layout cetakan dan menggunakan print dialog browser. PDF dan barcode ialah cadangan penambahbaikan.”

### 13. Apakah kelemahan atau penambahbaikan sistem?
“Versi ini masih customer-only. Penambahbaikan boleh termasuk admin dashboard, payment gateway, capacity checking, email ticket, PDF atau QR code dan logout POST bersama CSRF.”

---

# Checklist liputan fail PHP

- [x] `config.php`
- [x] `includes/functions.php`
- [x] `index.php`
- [x] `register.php`
- [x] `login.php`
- [x] `includes/header.php`
- [x] `includes/footer.php`
- [x] `booking.php`
- [x] `confirm_booking.php`
- [x] `booking_history.php`
- [x] `edit_booking.php`
- [x] `print_ticket.php`

**Jumlah: 12/12 fail PHP diterangkan.**
