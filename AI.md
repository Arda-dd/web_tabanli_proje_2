# Yapay Zeka İle İş Akış Yönetim Sistemi Geliştirme Sohbeti

## Soru 1: Veritabanı Bağlantısı Nasıl Kurulacak?

**Öğrenci:** Merhaba! PHP projesi başlıyorum ama veritabanına bağlanmakta zorluk çekiyorum. Bağlantı kodunu nasıl yazmalıyım?

**Yapay Zeka:** Merhaba! PDO (PHP Data Objects) kullanarak veritabanı bağlantısı kurmak en güvenli yoldur. İşte nasıl yapacağınızı göstereyim:

```php
<?php
class Database {
    private $host = "localhost";
    private $db_name = "DB_NAME";
    private $username = "DB_USER";
    private $password = "DB_PASS";
    public $conn;

    public function getConnection() {
        $this->conn = null;

        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name,
                $this->username,
                $this->password
            );
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        } catch (PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}
```

Bu sınıf, bağlantı oluşturup geri döndürüyor. `PDO::ATTR_ERRMODE` sayesinde hataları yakalayabilirsiniz.

---

## Soru 2: Model Sınıfı Yapısı Nasıl Olmalı?

**Öğrenci:** Anladım. Peki veritabanı işlemleri için model sınıfları nasıl yazarım? Kullanıcı modeli örneği verebilir misiniz?

**Yapay Zeka:** Tabii! Model sınıfı, ilgili tablo ile etkileşim kurar ve CRUD işlemlerini yapar. İşte User modeli:

```php
<?php
class User {
    private $conn;
    private $table = "users";
    public $id;
    public $ad;
    public $soyad;
    public $email;
    public $password;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create() {
        $query = "INSERT INTO " . $this->table . " (ad, soyad, email, password)
                  VALUES (:ad, :soyad, :email, :password)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":ad", $this->ad);
        $stmt->bindParam(":soyad", $this->soyad);
        $stmt->bindParam(":email", $this->email);
        $stmt->bindParam(":password", $this->password);
        return $stmt->execute();
    }

    public function findByEmail() {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $this->email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
```

`bindParam` kullanarak SQL injection'dan korunuyoruz.

---

## Soru 3: Şifre Hash'lemesi Nasıl Yapılır?

**Öğrenci:** Kaydolma sırasında şifre hash'leme işlemini nasıl yaparız? Veritabanında açık şifre saklamak tehlikeli değil mi?

**Yapay Zeka:** Kesinlikle haklısınız! `password_hash()` ve `password_verify()` kullanmalısınız:

```php
// Kaydolma sırasında
$user->password = password_hash($_POST['password'], PASSWORD_DEFAULT);

if ($user->create()) {
    echo json_encode(['success' => true, 'message' => 'Kayıt başarıyla tamamlandı']);
}
```

Giriş sırasında doğrulama:

```php
$userData = $user->findByEmail();

if ($userData && password_verify($password, $userData['password'])) {
    $_SESSION['user_id'] = $userData['id'];
} else {
    echo json_encode(['success' => false, 'message' => 'E-posta veya şifre hatalı']);
}
```

`password_hash()` otomatik olarak salt ekliyor ve bcrypt algoritması kullanıyor.

---

## Soru 4: Session ve Login Yönetimi Nasıl Çalışır?

**Öğrenci:** Session yönetimi nasıl yapılıyor? Kaydolan kullanıcı nasıl giriş yapıyor?

**Yapay Zeka:** Login API'si session'ı ayarlıyor:

```php
<?php
session_start();
header('Content-Type: application/json');

$userData = $user->findByEmail();

if ($userData && password_verify($password, $userData['password'])) {
    $_SESSION['user_id']    = $userData['id'];
    $_SESSION['user_ad']    = $userData['ad'];
    $_SESSION['user_soyad'] = $userData['soyad'];
    $_SESSION['user_email'] = $userData['email'];
    echo json_encode(['success' => true, 'message' => 'Giriş başarılı']);
} else {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'E-posta veya şifre hatalı']);
}
```

Her korumalı sayfanın başında:

```php
<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
```

---

## Soru 5: CRUD API'leri Nasıl Organize Edilir?

**Öğrenci:** Çalışan ekleme, silme, güncelleme için API'ler nasıl yazarız?

**Yapay Zeka:** Dört ayrı dosya kullanıyoruz: `create.php`, `read.php`, `update.php`, `delete.php`. Her biri `type` parametresiyle hangi modeli kullanacağını anlıyor:

```php
<?php
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Oturum açmanız gerekiyor']);
    exit;
}

$db   = (new Database())->getConnection();
$type = $_POST['type'] ?? '';

switch ($type) {
    case 'calisan':
        include_once '../models/employee.php';
        $calisan              = new Calisan($db);
        $calisan->ad          = trim($_POST['ad']    ?? '');
        $calisan->soyad       = trim($_POST['soyad'] ?? '');
        $calisan->email       = trim($_POST['email'] ?? '');
        $calisan->departman_id = $_POST['departman_id'] ?? null;

        if ($calisan->create()) {
            echo json_encode(['success' => true, 'message' => 'Çalışan eklendi']);
        }
        break;
}
```

Frontend'den çağrı:

```javascript
fetch('api/create.php', { method: 'POST', body: new FormData(formElement) })
    .then(r => r.json())
    .then(res => {
        if (res.success) showAlert('success', res.message);
    });
```

---

## Soru 6: Çalışan Modeli Departmanlarla Nasıl Bağlanır?

**Öğrenci:** Çalışanları departmanlara atayacağız. JOIN sorgusunu nasıl yazarız?

**Yapay Zeka:** LEFT JOIN ile departman adını da çekebilirsiniz:

```php
public function read() {
    $query = "SELECT c.*, d.ad AS departman_adi
              FROM " . $this->table . " c
              LEFT JOIN departman d ON c.departman_id = d.id
              ORDER BY c.ad ASC";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt;
}
```

Frontend'de tabloya yazdırırken:

```javascript
tbody.innerHTML = res.data.map(c => `
    <tr>
        <td><strong>${c.ad} ${c.soyad}</strong></td>
        <td>${c.departman_adi || '—'}</td>
        <td class="table-actions">
            <button onclick='openEdit(${JSON.stringify(c)})'>Düzenle</button>
            <button onclick="deleteEmployee(${c.id})">Sil</button>
        </td>
    </tr>
`).join('');
```

---

## Soru 7: Görev Atamasında Çoktan Çoğa İlişki Nasıl Kurulur?

**Öğrenci:** Bir görev birden fazla çalışana atanabilecek. Bu ilişkiyi nasıl yönetiriz?

**Yapay Zeka:** Ara tablo (`gorev_atama`) kullanılıyor. Okuma sorgusunda GROUP_CONCAT ile tüm atananlar tek satırda geliyor:

```php
public function read() {
    $query = "SELECT g.*,
                     u.ad AS olusturan_ad,
                     GROUP_CONCAT(CONCAT(c.ad, ' ', c.soyad) SEPARATOR ', ') AS atanan_calisanlar,
                     GROUP_CONCAT(c.id SEPARATOR ',') AS atanan_calisan_ids
              FROM gorev g
              LEFT JOIN users u        ON g.olusturan_id = u.id
              LEFT JOIN gorev_atama ga ON g.id           = ga.gorev_id
              LEFT JOIN calisan c      ON ga.calisan_id  = c.id
              GROUP BY g.id
              ORDER BY g.created_at DESC";
    $stmt = $this->conn->prepare($query);
    $stmt->execute();
    return $stmt;
}
```

Görev oluştururken atamalar:

```php
if ($gorev->create()) {
    $calisan_ids = $_POST['calisan_id'] ?? [];
    $atama = new GorevAtama($db);
    $atama->gorev_id = $gorev->id;

    foreach ($calisan_ids as $cid) {
        $atama->calisan_id = intval($cid);
        if (!$atama->exists()) {
            $atama->create();
        }
    }
}
```

---

## Soru 8: Checkbox Listesiyle Çoklu Seçim Nasıl Yapılır?

**Öğrenci:** Görev oluştururken birden fazla çalışan seçeceğiz. Checkbox liste nasıl dinamik oluşturulur?

**Yapay Zeka:** JavaScript ile dinamik checkbox listesi:

```javascript
function buildCheckboxList(containerId, selectedIds = []) {
    const container = document.getElementById(containerId);
    container.innerHTML = calisanlar.map(c => {
        const uid     = containerId + '_c' + c.id;
        const checked = selectedIds.includes(String(c.id));
        return `
            <span style="display:inline-flex">
                <input type="checkbox" name="calisan_id[]"
                       value="${c.id}" id="${uid}"
                       ${checked ? 'checked' : ''}>
                <label for="${uid}">
                    ${c.ad} ${c.soyad}
                    <small> · ${c.departman_adi || ''}</small>
                </label>
            </span>`;
    }).join('');
}
```

Backend'de dizi olarak geliyor:

```php
$calisan_ids = $_POST['calisan_id'] ?? [];
foreach ($calisan_ids as $cid) {
    $atama->calisan_id = intval($cid);
    $atama->create();
}
```

---

## Soru 9: Modal Dialog ile Düzenleme Nasıl Yapılır?

**Öğrenci:** Düzenleme için modal penceresi açmak ve form doldurmak nasıl çalışıyor?

**Yapay Zeka:** CSS class toggle ve JSON veri aktarımı ile:

```javascript
function openEdit(calisan) {
    document.getElementById('editId').value      = calisan.id;
    document.getElementById('editAd').value      = calisan.ad;
    document.getElementById('editSoyad').value   = calisan.soyad;
    document.getElementById('editEmail').value   = calisan.email || '';
    document.getElementById('editModal').classList.add('open');
}

function closeModal() {
    document.getElementById('editModal').classList.remove('open');
}

document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();
    fetch('api/update.php', { method: 'POST', body: new FormData(this) })
        .then(r => r.json())
        .then(res => {
            if (res.success) { closeModal(); loadEmployees(); }
        });
});
```

CSS:

```css
.modal-overlay { display: none; position: fixed; inset: 0; }
.modal-overlay.open { display: flex; }
```

Tablo satırından açma:

```javascript
`<button onclick='openEdit(${JSON.stringify(c)})'>Düzenle</button>`
```

---

## Soru 10: CSS ile Modern Glassmorphism Tasarım

**Öğrenci:** Tasarımda glassmorphism ve gradient nasıl uygulandı?

**Yapay Zeka:** CSS değişkenleri ve backdrop-filter ile:

```css
:root {
    --primary:  #6366f1;
    --secondary: #ec4899;
    --bg-dark:  #0f172a;
    --bg-card:  rgba(30, 41, 59, 0.7);
}

body {
    background-color: var(--bg-dark);
    background-image:
        radial-gradient(circle at 15% 50%, rgba(99, 102, 241, 0.15), transparent 25%),
        radial-gradient(circle at 85% 30%, rgba(236, 72, 153, 0.15), transparent 25%);
}

.glass-panel {
    background: var(--bg-card);
    backdrop-filter: blur(12px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 20px;
    transition: transform 0.3s ease;
}

.glass-panel:hover { transform: translateY(-5px); }

.header h1 {
    background: linear-gradient(135deg, #a5b4fc, #f9a8d4);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
}
```

Form input animasyonları JavaScript ile:

```javascript
document.querySelectorAll('.form-control').forEach(input => {
    input.addEventListener('focus', () => {
        input.parentElement.style.transform = 'scale(1.015)';
    });
    input.addEventListener('blur', () => {
        input.parentElement.style.transform = 'scale(1)';
    });
});
```
