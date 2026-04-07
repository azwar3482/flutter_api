# 📱 Panduan Lengkap: Integrasi API Laravel ke Flutter

## ❓ Kode Flutter Diletakkan di File Apa?

**Jawaban singkat:** **Tidak di `main.dart`.**
`main.dart` hanya berfungsi sebagai **titik masuk aplikasi** (entry point). Best practice Flutter adalah memisahkan kode menjadi beberapa file agar rapi, mudah di-maintain, dan scalable.

Berikut struktur folder yang akan kita buat:

```
lib/
├── main.dart                  # Entry point aplikasi
├── services/
│   └── api_service.dart       # Logika pemanggilan API Laravel
└── screens/
    └── home_screen.dart       # UI untuk menampilkan & mengirim data
```

---

## 🛠️ Langkah 1: Buat Project Flutter Baru

Buka terminal/command prompt, jalankan:

```bash
flutter create laravel_api_app
cd laravel_api_app
```

---

## 📦 Langkah 2: Tambahkan Package `http`

Flutter tidak memiliki HTTP client bawaan yang lengkap. Kita butuh package `http`.

1. Buka file `pubspec.yaml`
2. Tambahkan di bawah `dependencies:`:

```yaml
dependencies:
    flutter:
        sdk: flutter
    http: ^1.2.0 # ← Tambahkan ini
```

3. Simpan & jalankan di terminal:

```bash
flutter pub get
```

---

## 🌐 Langkah 3: Buat File API Service

Buat folder `lib/services/`, lalu buat file `api_service.dart`.

**File:** `lib/services/api_service.dart`

```dart
import 'package:http/http.dart' as http;
import 'dart:convert';

class ApiService {
  // ⚠️ PENTING: Ganti sesuai perangkat yang Anda gunakan
  // Android Emulator : 10.0.2.2
  // iOS Simulator    : localhost
  // HP Asli (WiFi)   : http://<IP_KOMPUTER>:8000
  static const String baseUrl = 'http://10.0.2.2:8000/api';

  // 🔹 GET: Ambil semua users
  static Future<List<Map<String, dynamic>>> getUsers() async {
    final response = await http.get(Uri.parse('$baseUrl/users'));

    if (response.statusCode == 200) {
      final data = json.decode(response.body);
      return List<Map<String, dynamic>>.from(data['data']);
    } else {
      throw Exception('Gagal mengambil data. Status: ${response.statusCode}');
    }
  }

  // 🔹 POST: Tambah user baru
  static Future<Map<String, dynamic>> createUser({
    required String name,
    required String email,
  }) async {
    final response = await http.post(
      Uri.parse('$baseUrl/users'),
      headers: {'Content-Type': 'application/json'},
      body: json.encode({
        'name': name,
        'email': email,
      }),
    );

    if (response.statusCode == 201 || response.statusCode == 200) {
      return json.decode(response.body);
    } else {
      throw Exception('Gagal menambah user: ${response.body}');
    }
  }
}
```

### 📝 Penjelasan:

- `static const String baseUrl`: URL Laravel API. `10.0.2.2` adalah alamat khusus Android Emulator untuk mengakses `localhost` host.
- `http.get()` & `http.post()`: Metode HTTP bawaan package `http`.
- `json.decode()`: Mengubah string JSON dari Laravel menjadi Map Dart.
- `throw Exception`: Jika gagal, kita lempar error agar UI bisa menanganinya.

---

## 🖼️ Langkah 4: Buat UI Screen

Buat folder `lib/screens/`, lalu buat file `home_screen.dart`.

**File:** `lib/screens/home_screen.dart`

```dart
import 'package:flutter/material.dart';
import '../services/api_service.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  final _nameController = TextEditingController();
  final _emailController = TextEditingController();
  List<Map<String, dynamic>> _users = [];
  bool _isLoading = false;
  String? _errorMessage;

  @override
  void initState() {
    super.initState();
    _loadUsers();
  }

  // 🔹 Load data dari Laravel
  Future<void> _loadUsers() async {
    setState(() {
      _isLoading = true;
      _errorMessage = null;
    });

    try {
      final users = await ApiService.getUsers();
      setState(() => _users = users);
    } catch (e) {
      setState(() => _errorMessage = e.toString());
    } finally {
      setState(() => _isLoading = false);
    }
  }

  // 🔹 Kirim data ke Laravel
  Future<void> _submitUser() async {
    if (_nameController.text.isEmpty || _emailController.text.isEmpty) {
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('Nama & Email wajib diisi!')),
      );
      return;
    }

    setState(() => _isLoading = true);
    try {
      await ApiService.createUser(
        name: _nameController.text,
        email: _emailController.text,
      );
      _nameController.clear();
      _emailController.clear();
      _loadUsers(); // Refresh list
      ScaffoldMessenger.of(context).showSnackBar(
        const SnackBar(content: Text('✅ User berhasil ditambahkan!')),
      );
    } catch (e) {
      ScaffoldMessenger.of(context).showSnackBar(
        SnackBar(content: Text('❌ Error: $e')),
      );
    } finally {
      setState(() => _isLoading = false);
    }
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Laravel API + Flutter')),
      body: Padding(
        padding: const EdgeInsets.all(16.0),
        child: Column(
          children: [
            // 📝 Form Input
            TextField(
              controller: _nameController,
              decoration: const InputDecoration(labelText: 'Nama', border: OutlineInputBorder()),
            ),
            const SizedBox(height: 10),
            TextField(
              controller: _emailController,
              decoration: const InputDecoration(labelText: 'Email', border: OutlineInputBorder()),
              keyboardType: TextInputType.emailAddress,
            ),
            const SizedBox(height: 10),
            ElevatedButton.icon(
              onPressed: _isLoading ? null : _submitUser,
              icon: const Icon(Icons.add),
              label: const Text('Tambah User'),
            ),
            const Divider(height: 30),

            // 📊 List Data dari API
            if (_isLoading)
              const CircularProgressIndicator()
            else if (_errorMessage != null)
              Text(_errorMessage!, style: const TextStyle(color: Colors.red))
            else if (_users.isEmpty)
              const Text('Belum ada data. Tambahkan user di atas.', style: TextStyle(color: Colors.grey))
            else
              Expanded(
                child: ListView.builder(
                  itemCount: _users.length,
                  itemBuilder: (context, index) {
                    final user = _users[index];
                    return Card(
                      margin: const EdgeInsets.symmetric(vertical: 5),
                      child: ListTile(
                        leading: CircleAvatar(child: Text(user['name'][0].toUpperCase())),
                        title: Text(user['name']),
                        subtitle: Text(user['email']),
                      ),
                    );
                  },
                ),
              ),
          ],
        ),
      ),
    );
  }
}
```

### 📝 Penjelasan:

- `StatefulWidget`: Diperlukan karena UI berubah saat data dimuat/ditambahkan.
- `TextEditingController`: Mengambil input dari TextField.
- `_loadUsers()`: Memanggil `ApiService.getUsers()` saat screen pertama kali dibuka.
- `_submitUser()`: Memvalidasi input → panggil `ApiService.createUser()` → refresh list.
- `ListView.builder`: Menampilkan data secara efisien.

---

## 🚪 Langkah 5: Update `main.dart`

Ganti isi `lib/main.dart` dengan kode sederhana ini:

**File:** `lib/main.dart`

```dart
import 'package:flutter/material.dart';
import 'screens/home_screen.dart';

void main() {
  runApp(const MyApp());
}

class MyApp extends StatelessWidget {
  const MyApp({super.key});

  @override
  Widget build(BuildContext context) {
    return MaterialApp(
      title: 'Laravel Flutter API',
      debugShowCheckedModeBanner: false,
      theme: ThemeData(primarySwatch: Colors.blue),
      home: const HomeScreen(), // ← Arahkan ke screen kita
    );
  }
}
```

---

## ▶️ Langkah 6: Jalankan & Test

1. **Pastikan Laravel berjalan:**

    ```bash
    cd /path/to/flutter-api
    php artisan serve --host=0.0.0.0
    ```

    _(Tambahkan `--host=0.0.2.2` atau `--host=0.0.0.0` agar bisa diakses emulator/device)_

2. **Jalankan Flutter:**

    ```bash
    flutter run
    ```

3. **Test di UI:**
    - Isi Nama & Email → klik "Tambah User"
    - Tunggu loading → data muncul di list
    - Restart app → data tetap ada (tersimpan di database Laravel)

---

## 🚨 Troubleshooting Umum

| Masalah                               | Solusi                                                                                                                          |
| ------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------- |
| `SocketException: Connection refused` | Pastikan `baseUrl` sesuai perangkat. Android Emulator pakai `10.0.2.2`, bukan `localhost`.                                      |
| `CORS policy blocked`                 | Pastikan `config/cors.php` di Laravel sudah `'allowed_origins' => ['*']` untuk development.                                     |
| `404 Not Found`                       | Cek route di `routes/api.php`. Pastikan URL Flutter sesuai: `http://IP:8000/api/users`                                          |
| `Unexpected character at line 1`      | Laravel mungkin mengembalikan HTML error. Cek response di `postman` atau terminal.                                              |
| App tidak connect ke WiFi laptop      | Pastikan HP & laptop di jaringan WiFi yang sama. Gunakan `ipconfig` (Windows) atau `ifconfig` (Mac/Linux) untuk cari IP laptop. |

---

## ✅ Checklist Berhasil

- [ ] `http` package sudah ditambahkan & `pub get` berjalan
- [ ] File `api_service.dart` & `home_screen.dart` dibuat
- [ ] `main.dart` mengarah ke `HomeScreen`
- [ ] Laravel `php artisan serve` berjalan
- [ ] `baseUrl` di Flutter sudah benar sesuai emulator/device
- [ ] CORS di Laravel diizinkan
- [ ] App berhasil menampilkan & mengirim data

---

## 💡 Langkah Selanjutnya (Setelah Berhasil)

1. Tambahkan **Authentication** (Laravel Sanctum + Flutter Token Storage)
2. Gunakan **State Management** (Provider, Riverpod, atau BLoC)
3. Tambahkan **Error Handling & Loading States** yang lebih rapi
4. Implementasi **PUT/DELETE** di UI
5. Gunakan **Dio** sebagai pengganti `http` untuk project production

Jika ada error spesifik saat menjalankan, paste pesan errornya di sini. Saya akan bantu troubleshoot langkah demi langkah! 🛠️✨
