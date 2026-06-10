<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Çalışanlar | Yazılım Şirketi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="dashboard-container">

        <nav class="glass-panel navbar">
            <a href="index.php" class="navbar-brand">İş Akış Yönetimi</a>
            <div class="navbar-links">
                <a href="index.php"     class="nav-link">Dashboard</a>
                <a href="employees.php" class="nav-link active">Çalışanlar</a>
                <a href="tasks.php"     class="nav-link">Görevler</a>
                <span class="nav-user">
                    <?php echo htmlspecialchars($_SESSION['user_ad'] . ' ' . $_SESSION['user_soyad']); ?>
                </span>
                <a href="logout.php" class="btn btn-sm">Çıkış</a>
            </div>
        </nav>

        <!-- Yeni Çalışan Ekle -->
        <div class="glass-panel panel-gap">
            <div class="section-title">Yeni Çalışan Ekle</div>
            <div id="addAlert" class="alert"></div>
            <form id="addForm">
                <input type="hidden" name="type" value="calisan">
                <div class="form-row">
                    <div class="form-group">
                        <label>Ad</label>
                        <input type="text" name="ad" class="form-control" placeholder="Örn: Ahmet" required>
                    </div>
                    <div class="form-group">
                        <label>Soyad</label>
                        <input type="text" name="soyad" class="form-control" placeholder="Örn: Yılmaz" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>E-posta</label>
                        <input type="email" name="email" class="form-control" placeholder="ornek@sirket.com">
                    </div>
                    <div class="form-group">
                        <label>Departman</label>
                        <select name="departman_id" class="form-control" required>
                            <option value="" disabled selected>Departman seçiniz</option>
                            <option value="1">Frontend Geliştirme</option>
                            <option value="2">Backend Geliştirme</option>
                            <option value="3">UI/UX Tasarım</option>
                            <option value="4">QA ve Test</option>
                            <option value="5">DevOps & Sistem</option>
                            <option value="6">Proje Yönetimi</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Görev / Unvan</label>
                    <input type="text" name="unvan" class="form-control" placeholder="Örn: Kıdemli Geliştirici">
                </div>
                <button type="submit" class="btn" id="addBtn">Çalışan Ekle</button>
            </form>
        </div>

        <!-- Çalışan Listesi -->
        <div class="glass-panel">
            <div class="section-title">Çalışan Listesi</div>
            <div id="listAlert" class="alert"></div>
            <div class="table-wrapper">
                <table id="employeeTable">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Ad Soyad</th>
                            <th>E-posta</th>
                            <th>Departman</th>
                            <th>Unvan</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody id="employeeBody">
                        <tr><td colspan="6" class="empty-state">Yükleniyor...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Düzenleme Modalı -->
    <div class="modal-overlay" id="editModal">
        <div class="modal">
            <div class="modal-header">
                <h2>Çalışan Düzenle</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div id="editAlert" class="alert"></div>
            <form id="editForm">
                <input type="hidden" name="type" value="calisan">
                <input type="hidden" name="id"   id="editId">
                <div class="form-row">
                    <div class="form-group">
                        <label>Ad</label>
                        <input type="text" name="ad" id="editAd" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Soyad</label>
                        <input type="text" name="soyad" id="editSoyad" class="form-control" required>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>E-posta</label>
                        <input type="email" name="email" id="editEmail" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Departman</label>
                        <select name="departman_id" id="editDepartman" class="form-control">
                            <option value="1">Frontend Geliştirme</option>
                            <option value="2">Backend Geliştirme</option>
                            <option value="3">UI/UX Tasarım</option>
                            <option value="4">QA ve Test</option>
                            <option value="5">DevOps & Sistem</option>
                            <option value="6">Proje Yönetimi</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label>Unvan</label>
                    <input type="text" name="unvan" id="editUnvan" class="form-control">
                </div>
                <div style="display:flex; gap:1rem;">
                    <button type="submit" class="btn" style="flex:1;">Kaydet</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="closeModal()" style="flex:1; padding:1rem;">İptal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function showAlert(id, msg, type) {
            const el = document.getElementById(id);
            el.className = 'alert alert-' + type;
            el.textContent = msg;
            el.style.display = 'block';
            setTimeout(() => el.style.display = 'none', 4000);
        }

        function loadEmployees() {
            fetch('api/read.php?type=calisan')
                .then(r => r.json())
                .then(res => {
                    const tbody = document.getElementById('employeeBody');
                    if (!res.success || res.data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" class="empty-state">Henüz çalışan eklenmemiş.</td></tr>';
                        return;
                    }
                    tbody.innerHTML = res.data.map((c, i) => `
                        <tr>
                            <td>${i + 1}</td>
                            <td><strong>${esc(c.ad)} ${esc(c.soyad)}</strong></td>
                            <td>${esc(c.email || '—')}</td>
                            <td>${esc(c.departman_adi || '—')}</td>
                            <td>${esc(c.unvan || '—')}</td>
                            <td class="table-actions">
                                <button class="btn btn-sm" onclick='openEdit(${JSON.stringify(c)})'>Düzenle</button>
                                <button class="btn btn-sm btn-danger" onclick="deleteEmployee(${c.id})">Sil</button>
                            </td>
                        </tr>
                    `).join('');
                });
        }

        function esc(str) {
            const d = document.createElement('div');
            d.textContent = str;
            return d.innerHTML;
        }

        document.getElementById('addForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('addBtn');
            btn.disabled = true;
            btn.textContent = 'Ekleniyor...';
            fetch('api/create.php', { method: 'POST', body: new FormData(this) })
                .then(r => r.json())
                .then(res => {
                    showAlert('addAlert', res.message, res.success ? 'success' : 'danger');
                    if (res.success) { this.reset(); loadEmployees(); }
                })
                .finally(() => { btn.disabled = false; btn.textContent = 'Çalışan Ekle'; });
        });

        function openEdit(c) {
            document.getElementById('editId').value      = c.id;
            document.getElementById('editAd').value      = c.ad;
            document.getElementById('editSoyad').value   = c.soyad;
            document.getElementById('editEmail').value   = c.email || '';
            document.getElementById('editUnvan').value   = c.unvan || '';
            document.getElementById('editDepartman').value = c.departman_id || '';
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
                    showAlert('editAlert', res.message, res.success ? 'success' : 'danger');
                    if (res.success) { closeModal(); loadEmployees(); }
                });
        });

        function deleteEmployee(id) {
            if (!confirm('Bu çalışanı silmek istediğinize emin misiniz?')) return;
            const fd = new FormData();
            fd.append('type', 'calisan');
            fd.append('id', id);
            fetch('api/delete.php', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    showAlert('listAlert', res.message, res.success ? 'success' : 'danger');
                    if (res.success) loadEmployees();
                });
        }

        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.style.transform = 'scale(1.015)';
                input.parentElement.style.transition = 'transform 0.3s ease';
            });
            input.addEventListener('blur', () => {
                input.parentElement.style.transform = 'scale(1)';
            });
        });

        loadEmployees();
    </script>
</body>
</html>
