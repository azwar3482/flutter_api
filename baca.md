# 📱 Tutorial Lengkap: Instalasi Laravel untuk API Flutter

## 📋 Daftar Isi

1. [Persiapan](#persiapan)
2. [Instalasi Laravel](#instalasi-laravel)
3. [Konfigurasi Database](#konfigurasi-database)
4. [Setup CORS untuk Flutter](#setup-cors-untuk-flutter)
5. [Membuat API Endpoint Pertama](#membuat-api-endpoint-pertama)
6. [Testing API](#testing-api)
7. [Struktur Folder API](#struktur-folder-api)

---

## 1. Persiapan

### Yang Harus Diinstall:

**A. PHP & Composer**

```bash
# Cek PHP sudah terinstall
php -v

# Cek Composer
composer -v
```

**B. XAMPP/WAMP/Laragon** (untuk database MySQL)

- Download di: https://www.apachefriends.org/

**C. Code Editor**

- VS Code (recommended): https://code.visualstudio.com/

---

## 2. Instalasi Laravel

### Langkah 1: Buat Project Laravel

Buka terminal/command prompt:

```bash
# Cara 1: Menggunakan Composer (Recommended)
composer create-project laravel/laravel flutter-api

# Masuk ke folder project
cd flutter-api
```

**Penjelasan:**

- `composer create-project`: Perintah untuk membuat project baru
- `laravel/laravel`: Package Laravel official
- `flutter-api`: Nama folder project Anda

```bash
# Cara 2: Menggunakan Laravel Installer
composer global require laravel/installer
laravel new flutter-api
cd flutter-api
```

### Langkah 2: Jalankan Server Development

```bash
php artisan serve
```

**Output:**

```
Starting development server: http://127.0.0.1:8000
```

**Penjelasan:**

- `php artisan serve`: Menjalankan server PHP built-in
- Server akan berjalan di port 8000
- Tekan `Ctrl + C` untuk menghentikan server

---

## 3. Konfigurasi Database

### Langkah 1: Buat Database

Buka **phpMyAdmin** (http://localhost/phpmyadmin):

```sql
CREATE DATABASE flutter_db;
```

### Langkah 2: Konfigurasi .env

Buka file `.env` di root project:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=flutter_db
DB_USERNAME=root
DB_PASSWORD=
```

**Penjelasan:**

- `DB_CONNECTION`: Jenis database (mysql, postgresql, sqlite)
- `DB_HOST`: Lokasi database (localhost = 127.0.0.1)
- `DB_DATABASE`: Nama database yang dibuat
- `DB_USERNAME`: Username database (default: root)
- `DB_PASSWORD`: Password database (kosong untuk XAMPP default)

### Langkah 3: Migrasi Database

```bash
php artisan migrate
```

**Penjelasan:**

- Perintah ini membuat tabel default Laravel (users, password_resets, dll)
- Jika berhasil, akan muncul pesan "Migration table created successfully"

---

## 4. Setup CORS untuk Flutter

**PENTING:** CORS diperlukan agar Flutter bisa mengakses API Laravel.

### Install Package CORS

```bash
composer require fruitcake/laravel-cors
```

### Konfigurasi CORS

Buka file `config/cors.php`:

```php
<?php

return [
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'],  // Izinkan semua origin

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];
```

**Penjelasan:**

- `allowed_origins: ['*']`: Izinkan request dari semua domain (untuk development)
- `allowed_methods: ['*']`: Izinkan semua method HTTP (GET, POST, PUT, DELETE)
- `allowed_headers: ['*']`: Izinkan semua header

**⚠️ Catatan Keamanan:**
Untuk production, ganti `'*'` dengan domain spesifik:

```php
'allowed_origins' => ['https://yourapp.com'],
```

---

## 5. Membuat API Endpoint Pertama

### Langkah 1: Buat Controller

```bash
php artisan make:controller Api/UserController --api
```

**Penjelasan:**

- `make:controller`: Perintah membuat controller baru
- `Api/UserController`: Nama controller dengan namespace Api
- `--api`: Membuat controller dengan method resource (index, store, show, update, destroy)

### Langkah 2: Buat Model & Migration

```bash
php artisan make:model UserApi -m
```

**Penjelasan:**

- `make:model`: Membuat model baru
- `UserApi`: Nama model
- `-m`: Sekalian membuat migration file

### Langkah 3: Edit Migration

Buka file migration di `database/migrations/xxxx_create_user_apis_table.php`:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('user_apis', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_apis');
    }
};
```

**Penjelasan:**

- `$table->id()`: Primary key auto increment
- `$table->string('name')`: Kolom name tipe varchar
- `$table->unique()`: Membuat kolom unique (tidak boleh duplikat)
- `$table->nullable()`: Kolom boleh kosong
- `$table->timestamps()`: Kolom created_at dan updated_at

Jalankan migration:

```bash
php artisan migrate
```

### Langkah 4: Edit Controller

Buka `app/Http/Controllers/Api/UserController.php`:

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserApi;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    /**
     * Get all users
     */
    public function index(): JsonResponse
    {
        $users = UserApi::all();

        return response()->json([
            'success' => true,
            'message' => 'Data users berhasil diambil',
            'data' => $users
        ], 200);
    }

    /**
     * Store new user
     */
    public function store(Request $request): JsonResponse
    {
        // Validasi input
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:user_apis',
            'phone' => 'nullable|string|max:20',
        ]);

        // Buat user baru
        $user = UserApi::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil ditambahkan',
            'data' => $user
        ], 201);
    }

    /**
     * Get user by id
     */
    public function show($id): JsonResponse
    {
        $user = UserApi::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $user
        ], 200);
    }

    /**
     * Update user
     */
    public function update(Request $request, $id): JsonResponse
    {
        $user = UserApi::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:user_apis,email,' . $id,
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'User berhasil diupdate',
            'data' => $user
        ], 200);
    }

    /**
     * Delete user
     */
    public function destroy($id): JsonResponse
    {
        $user = UserApi::find($id);

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User tidak ditemukan'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'User berhasil dihapus'
        ], 200);
    }
}
```

**Penjelasan Method:**

- `index()`: Mengambil semua data (GET)
- `store()`: Menyimpan data baru (POST)
- `show()`: Mengambil data by ID (GET)
- `update()`: Update data (PUT/PATCH)
- `destroy()`: Hapus data (DELETE)

### Langkah 5: Buat Routes API

Buka file `routes/api.php`:

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Route sederhana
Route::get('/hello', function () {
    return response()->json([
        'message' => 'Hello from Laravel API!',
        'status' => 'success'
    ]);
});

// Route untuk User API
Route::prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index']);           // GET /api/users
    Route::post('/', [UserController::class, 'store']);          // POST /api/users
    Route::get('/{id}', [UserController::class, 'show']);        // GET /api/users/1
    Route::put('/{id}', [UserController::class, 'update']);      // PUT /api/users/1
    Route::patch('/{id}', [UserController::class, 'update']);    // PATCH /api/users/1
    Route::delete('/{id}', [UserController::class, 'destroy']);  // DELETE /api/users/1
});
```

**Penjelasan:**

- `Route::get()`: HTTP Method GET
- `Route::post()`: HTTP Method POST
- `Route::put()`: HTTP Method PUT
- `Route::delete()`: HTTP Method DELETE
- `prefix('users')`: Menambahkan prefix '/users' pada semua route
- `{id}`: Parameter dinamis

---

## 6. Testing API

### Cara 1: Menggunakan Browser

Buka browser:

```
http://localhost:8000/api/hello
```

**Expected Response:**

```json
{
    "message": "Hello from Laravel API!",
    "status": "success"
}
```

### Cara 2: Menggunakan Postman/Insomnia

**Test GET Users:**

- Method: GET
- URL: `http://localhost:8000/api/users`

**Test POST User:**

- Method: POST
- URL: `http://localhost:8000/api/users`
- Headers: `Content-Type: application/json`
- Body (raw JSON):

```json
{
    "name": "John Doe",
    "email": "john@example.com",
    "phone": "08123456789"
}
```

### Cara 3: Menggunakan cURL (Terminal)

```bash
# Test GET
curl http://localhost:8000/api/users

# Test POST
curl -X POST http://localhost:8000/api/users \
  -H "Content-Type: application/json" \
  -d '{"name":"Jane Doe","email":"jane@example.com"}'
```

---

## 7. Struktur Folder API

```
flutter-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── Api/
│   │   │       └── UserController.php    # Controller API
│   │   └── Middleware/                   # Middleware (CORS, Auth, dll)
│   └── Models/
│       └── UserApi.php                   # Model database
├── config/
│   ├── cors.php                          # Konfigurasi CORS
│   └── database.php                      # Konfigurasi database
├── database/
│   ├── migrations/                       # File migration
│   │   └── xxxx_create_user_apis_table.php
│   └── seeders/                          # Data dummy
├── routes/
│   ├── api.php                           # Routes API
│   └── web.php                           # Routes Web
├── .env                                  # Environment variables
└── composer.json                         # Dependencies PHP
```

---

## 📱 Integrasi dengan Flutter

### Contoh Code Flutter (Dart):

```dart
import 'package:http/http.dart' as http;
import 'dart:convert';

class ApiService {
  static const String baseUrl = 'http://10.0.2.2:8000/api';
  // 10.0.2.2 untuk Android emulator
  // localhost untuk iOS simulator

  // GET all users
  Future<List<dynamic>> getUsers() async {
    final response = await http.get(Uri.parse('$baseUrl/users'));

    if (response.statusCode == 200) {
      final data = json.decode(response.body);
      return data['data'];
    } else {
      throw Exception('Failed to load users');
    }
  }

  // POST new user
  Future<Map<String, dynamic>> createUser({
    required String name,
    required String email,
    String? phone,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/users'),
      headers: {'Content-Type': 'application/json'},
      body: json.encode({
        'name': name,
        'email': email,
        'phone': phone,
      }),
    );

    return json.decode(response.body);
  }
}
```

**Catatan Penting untuk Flutter:**

- **Android Emulator**: Gunakan `10.0.2.2` bukan `localhost`
- **iOS Simulator**: Gunakan `localhost`
- **Real Device**: Gunakan IP komputer Anda (contoh: `192.168.1.100`)

---

## ✅ Checklist Selesai

- [ ] Laravel terinstall
- [ ] Database terhubung
- [ ] CORS sudah dikonfigurasi
- [ ] API endpoint sudah dibuat
- [ ] API bisa diakses dari Postman
- [ ] Siap diintegrasikan dengan Flutter

---

## 🚀 Perintah Penting

```bash
# Jalankan server
php artisan serve

# Buat controller
php artisan make:controller Api/NamaController --api

# Buat model + migration
php artisan make:model NamaModel -m

# Jalankan migration
php artisan migrate

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Lihat semua routes
php artisan route:list
```

---

## 🎯 Kesimpulan

Anda sekarang sudah memiliki:

1. ✅ Backend Laravel yang siap sebagai API
2. ✅ Endpoint CRUD untuk User
3. ✅ CORS yang sudah dikonfigurasi untuk Flutter
4. ✅ Database yang terkoneksi

**Langkah selanjutnya:**

- Tambahkan authentication (Sanctum/JWT)
- Validasi data yang lebih kompleks
- Upload file/gambar
- Relasi antar tabel

**Selamat! API Laravel Anda siap digunakan di aplikasi Flutter! 🎉**
