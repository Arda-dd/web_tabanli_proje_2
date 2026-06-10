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
    <title>Görev Atama | Yazılım Şirketi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .checkbox-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            padding: 0.75rem;
            background: var(--input-bg);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            max-height: 160px;
            overflow-y: auto;
        }
        .checkbox-list input[type="checkbox"] { display: none; }
        .checkbox-list label {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            padding: 0.4rem 0.9rem;
            border-radius: 20px;
            border: 1px solid var(--border-color);
            background: rgba(255,255,255,0.04);
            color: var(--text-muted);
            font-size: 0.85rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            user-select: none;
        }
        .checkbox-list label:hover {
            border-color: var(--primary);
            color: var(--text-main);
            background: rgba(99,102,241,0.1);
        }
        .checkbox-list input[type="checkbox"]:checked + label,
        .checkbox-list label.checked {
            background: linear-gradient(135deg, rgba(99,102,241,0.3), rgba(236,72,153,0.2));
            border-color: var(--primary);
            color: #fff;
        }
        .chip-check::before { content: ''; }
        .chip-check.selected::before { content: '✓ '; }
        .atanan-tags { display: flex; flex-wrap: wrap; gap: 0.3rem; }
        .tag {
            background: rgba(99,102,241,0.2);
            color: #a5b4fc;
            border-radius: 20px;
            padding: 0.2rem 0.6rem;
            font-size: 0.78rem;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">

        <nav class="glass-panel navbar">
            <a href="index.php" class="navbar-brand">İş Akış Yönetimi</a>
            <div class="navbar-links">
                <a href="index.php"     class="nav-link">Dashboard</a>
                <a href="employees.php" class="nav-link">Çalışanlar</a>
                <a href="tasks.php"     class="nav-link active">Görev Atama</a>
                <span class="nav-user">
                    <?php echo htmlspecialchars($_SESSION['user_ad'] . ' ' . $_SESSION['user_soyad']); ?>
                </span>
                <a href="logout.php" class="btn btn-sm">Çıkış</a>
            </div>
        </nav>

        <!-- Yeni Görev Oluştur -->
        <div class="glass-panel panel-gap">
            <div class="section-title">Yeni Görev Oluştur ve Ata</div>
            <div id="addAlert" class="alert"></div>
            <form id="addForm">
                <input type="hidden" name="type" value="gorev">
                <div class="form-group">
                    <label>Görev Başlığı</label>
                    <input type="text" name="baslik" class="form-control" placeholder="Örn: Login sayfası tasarımı" required>
                </div>
                <div class="form-group">
                    <label>Açıklama</label>
                    <textarea name="aciklama" class="form-control" rows="2" style="resize:vertical;" placeholder="Görev detayları..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Atanacak Çalışanlar</label>
                        <div class="checkbox-list" id="addCalisanList">
                            <label style="color:var(--text-muted)">Yükleniyor...</label>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Öncelik</label>
                        <select name="oncelik" class="form-control">
                            <option value="dusuk">Düşük</option>
                            <option value="orta" selected>Orta</option>
                            <option value="yuksek">Yüksek</option>
                        </select>
                        <br>
                        <label>Durum</label>
                        <select name="durum" class="form-control">
                            <option value="beklemede" selected>Beklemede</option>
                            <option value="devam_ediyor">Devam Ediyor</option>
                            <option value="tamamlandi">Tamamlandı</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Son Tarih</label>
                        <input type="date" name="son_tarih" class="form-control">
                    </div>
                </div>
                <button type="submit" class="btn" id="addBtn">Görevi Oluştur ve Ata</button>
            </form>
        </div>

        <!-- Görev Listesi -->
        <div class="glass-panel">
            <div class="section-title">Görev Atamaları</div>
            <div id="listAlert" class="alert"></div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Görev</th>
                            <th>Atanan Çalışanlar</th>
                            <th>Öncelik</th>
                            <th>Durum</th>
                            <th>Son Tarih</th>
                            <th>İşlemler</th>
                        </tr>
                    </thead>
                    <tbody id="taskBody">
                        <tr><td colspan="7" class="empty-state">Yükleniyor...</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <!-- Düzenleme Modalı -->
    <div class="modal-overlay" id="editModal">
        <div class="modal">
            <div class="modal-header">
                <h2>Görevi Düzenle</h2>
                <button class="modal-close" onclick="closeModal()">&times;</button>
            </div>
            <div id="editAlert" class="alert"></div>
            <form id="editForm">
                <input type="hidden" name="type" value="gorev">
                <input type="hidden" name="id" id="editId">
                <div class="form-group">
                    <label>Görev Başlığı</label>
                    <input type="text" name="baslik" id="editBaslik" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Açıklama</label>
                    <textarea name="aciklama" id="editAciklama" class="form-control" rows="2" style="resize:vertical;"></textarea>
                </div>
                <div class="form-group">
                    <label>Atanan Çalışanlar</label>
                    <div class="checkbox-list" id="editCalisanList">
                        <label style="color:var(--text-muted)">Yükleniyor...</label>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Öncelik</label>
                        <select name="oncelik" id="editOncelik" class="form-control">
                            <option value="dusuk">Düşük</option>
                            <option value="orta">Orta</option>
                            <option value="yuksek">Yüksek</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Durum</label>
                        <select name="durum" id="editDurum" class="form-control">
                            <option value="beklemede">Beklemede</option>
                            <option value="devam_ediyor">Devam Ediyor</option>
                            <option value="tamamlandi">Tamamlandı</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Son Tarih</label>
                        <input type="date" name="son_tarih" id="editSonTarih" class="form-control">
                    </div>
                </div>
                <div style="display:flex; gap:1rem;">
                    <button type="submit" class="btn" style="flex:1;">Kaydet</button>
                    <button type="button" class="btn btn-secondary btn-sm" onclick="closeModal()" style="flex:1; padding:1rem;">İptal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const oncelikBadge = { dusuk: 'badge-low', orta: 'badge-mid', yuksek: 'badge-high' };
        const oncelikLabel = { dusuk: 'Düşük', orta: 'Orta', yuksek: 'Yüksek' };
        const durumBadge   = { beklemede: 'badge-wait', devam_ediyor: 'badge-prog', tamamlandi: 'badge-done' };
        const durumLabel   = { beklemede: 'Beklemede', devam_ediyor: 'Devam Ediyor', tamamlandi: 'Tamamlandı' };

        let calisanlar = [];

        function esc(str) {
            const d = document.createElement('div');
            d.textContent = str || '';
            return d.innerHTML;
        }

        function showAlert(id, msg, type) {
            const el = document.getElementById(id);
            el.className = 'alert alert-' + type;
            el.textContent = msg;
            el.style.display = 'block';
            setTimeout(() => el.style.display = 'none', 4000);
        }

        function buildCheckboxList(containerId, selectedIds = []) {
            const container = document.getElementById(containerId);
            if (calisanlar.length === 0) {
                container.innerHTML = '<span style="color:var(--text-muted);font-size:0.9rem">Önce çalışan ekleyin.</span>';
                return;
            }
            container.innerHTML = calisanlar.map(c => {
                const uid  = containerId + '_c' + c.id;
                const checked = selectedIds.includes(String(c.id));
                return `
                <span style="display:inline-flex">
                    <input type="checkbox" name="calisan_id[]" value="${c.id}" id="${uid}" ${checked ? 'checked' : ''}>
                    <label for="${uid}" style="${checked ? 'background:linear-gradient(135deg,rgba(99,102,241,0.3),rgba(236,72,153,0.2));border-color:var(--primary);color:#fff' : ''}">
                        ${esc(c.ad)} ${esc(c.soyad)}
                        <small style="opacity:0.7"> · ${esc(c.departman_adi || '')}</small>
                    </label>
                </span>`;
            }).join('');
        }

        function loadCalisanlar() {
            fetch('api/read.php?type=calisan')
                .then(r => r.json())
                .then(res => {
                    if (!res.success) return;
                    calisanlar = res.data;
                    buildCheckboxList('addCalisanList');
                });
        }

        function loadTasks() {
            fetch('api/read.php?type=gorev')
                .then(r => r.json())
                .then(res => {
                    const tbody = document.getElementById('taskBody');
                    if (!res.success || res.data.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="7" class="empty-state">Henüz görev oluşturulmamış.</td></tr>';
                        return;
                    }
                    tbody.innerHTML = res.data.map((g, i) => {
                        const atananHTML = g.atanan_calisanlar
                            ? g.atanan_calisanlar.split(', ').map(ad => `<span class="tag">${esc(ad)}</span>`).join('')
                            : '<span style="color:var(--text-muted);font-size:0.85rem">Atanmamış</span>';
                        return `
                        <tr>
                            <td>${i + 1}</td>
                            <td>
                                <strong>${esc(g.baslik)}</strong>
                                ${g.aciklama ? `<br><small style="color:var(--text-muted)">${esc(g.aciklama.substring(0,60))}${g.aciklama.length > 60 ? '...' : ''}</small>` : ''}
                            </td>
                            <td><div class="atanan-tags">${atananHTML}</div></td>
                            <td><span class="badge ${oncelikBadge[g.oncelik] || ''}">${oncelikLabel[g.oncelik] || g.oncelik}</span></td>
                            <td><span class="badge ${durumBadge[g.durum] || ''}">${durumLabel[g.durum] || g.durum}</span></td>
                            <td>${g.son_tarih ? esc(g.son_tarih) : '—'}</td>
                            <td class="table-actions">
                                <button class="btn btn-sm" onclick='openEdit(${JSON.stringify(g)})'>Düzenle</button>
                                <button class="btn btn-sm btn-danger" onclick="deleteTask(${g.id})">Sil</button>
                            </td>
                        </tr>`;
                    }).join('');
                });
        }

        document.getElementById('addForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('addBtn');
            btn.disabled = true;
            btn.textContent = 'Oluşturuluyor...';
            fetch('api/create.php', { method: 'POST', body: new FormData(this) })
                .then(r => r.json())
                .then(res => {
                    showAlert('addAlert', res.message, res.success ? 'success' : 'danger');
                    if (res.success) { this.reset(); buildCheckboxList('addCalisanList'); loadTasks(); }
                })
                .finally(() => { btn.disabled = false; btn.textContent = 'Görevi Oluştur ve Ata'; });
        });

        function openEdit(g) {
            document.getElementById('editId').value       = g.id;
            document.getElementById('editBaslik').value   = g.baslik;
            document.getElementById('editAciklama').value = g.aciklama || '';
            document.getElementById('editOncelik').value  = g.oncelik;
            document.getElementById('editDurum').value    = g.durum;
            document.getElementById('editSonTarih').value = g.son_tarih || '';
            const selectedIds = g.atanan_calisan_ids ? g.atanan_calisan_ids.split(',') : [];
            buildCheckboxList('editCalisanList', selectedIds);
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
                    if (res.success) { closeModal(); loadTasks(); }
                });
        });

        function deleteTask(id) {
            if (!confirm('Bu görevi silmek istediğinize emin misiniz?')) return;
            const fd = new FormData();
            fd.append('type', 'gorev');
            fd.append('id', id);
            fetch('api/delete.php', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    showAlert('listAlert', res.message, res.success ? 'success' : 'danger');
                    if (res.success) loadTasks();
                });
        }

        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) closeModal();
        });

        loadCalisanlar();
        loadTasks();
    </script>
</body>
</html>
