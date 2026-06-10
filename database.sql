-- Yazılım Şirketi İş Akışı Yönetimi
-- Veritabanı şeması

CREATE TABLE IF NOT EXISTS users (
    id          INT          AUTO_INCREMENT PRIMARY KEY,
    ad          VARCHAR(100) NOT NULL,
    soyad       VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS departman (
    id          INT          AUTO_INCREMENT PRIMARY KEY,
    ad          VARCHAR(100) NOT NULL,
    aciklama    TEXT,
    created_at  TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS calisan (
    id           INT          AUTO_INCREMENT PRIMARY KEY,
    ad           VARCHAR(100) NOT NULL,
    soyad        VARCHAR(100) NOT NULL,
    email        VARCHAR(150),
    unvan        VARCHAR(100),
    departman_id INT,
    created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (departman_id) REFERENCES departman(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS gorev (
    id           INT          AUTO_INCREMENT PRIMARY KEY,
    baslik       VARCHAR(200) NOT NULL,
    aciklama     TEXT,
    oncelik      ENUM('dusuk','orta','yuksek')                          DEFAULT 'orta',
    durum        ENUM('beklemede','devam_ediyor','tamamlandi')          DEFAULT 'beklemede',
    son_tarih    DATE,
    olusturan_id INT,
    created_at   TIMESTAMP    DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (olusturan_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS gorev_atama (
    id           INT       AUTO_INCREMENT PRIMARY KEY,
    gorev_id     INT       NOT NULL,
    calisan_id   INT       NOT NULL,
    atanma_tarihi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (gorev_id)   REFERENCES gorev(id)   ON DELETE CASCADE,
    FOREIGN KEY (calisan_id) REFERENCES calisan(id) ON DELETE CASCADE,
    UNIQUE KEY unique_atama (gorev_id, calisan_id)
);

-- Örnek departman verileri
INSERT INTO departman (ad, aciklama) VALUES
('Frontend Geliştirme', 'Kullanıcı arayüzü geliştirme ekibi'),
('Backend Geliştirme',  'Sunucu tarafı ve API geliştirme ekibi'),
('UI/UX Tasarım',       'Kullanıcı deneyimi ve arayüz tasarımı'),
('QA ve Test',          'Kalite güvence ve test ekibi'),
('DevOps & Sistem',     'Altyapı ve sürekli entegrasyon ekibi'),
('Proje Yönetimi',      'Proje planlama ve koordinasyon ekibi');
