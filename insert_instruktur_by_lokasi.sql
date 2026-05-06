-- ================================================================
-- INSERT DATA INSTRUKTUR/COACH BERDASARKAN WILAYAH
-- ================================================================
-- Password default untuk semua instruktur: 123456
-- ================================================================

-- PALEMBANG
-- 1. Kevin Ariyanto S.IP (Head Coach Palembang)
INSERT INTO instruktur (
    nama_lengkap, 
    email, 
    username, 
    password, 
    no_telepon, 
    spesialisasi, 
    lokasi_pelatihan, 
    pengalaman, 
    foto, 
    status, 
    created_at, 
    updated_at
) VALUES (
    'Kevin Ariyanto S.IP',
    'ariyantokevin11@gmail.com',
    'head_coach_palembang',
    SHA1(MD5('123456')),
    '081234567890',
    'Head Coach - Kesemaptaan Jasmani',
    'palembang',
    'Spesialis pelatihan kesemaptaan jasmani untuk calon TNI/POLRI',
    'default.png',
    'aktif',
    NOW(),
    NOW()
);

-- 2. M. Harry Zalili (Asisten Coach PLG 1)
INSERT INTO instruktur (
    nama_lengkap, 
    email, 
    username, 
    password, 
    no_telepon, 
    spesialisasi, 
    lokasi_pelatihan, 
    pengalaman, 
    foto, 
    status, 
    created_at, 
    updated_at
) VALUES (
    'M. Harry Zalili',
    'dial69702@gmail.com',
    'assisten_coach_plg_1',
    SHA1(MD5('123456')),
    '081234567891',
    'Asisten Coach - Latihan Fisik',
    'palembang',
    'Asisten pelatih untuk latihan fisik dasar',
    'default.png',
    'aktif',
    NOW(),
    NOW()
);

-- 3. Nover Arlandika (Asisten Coach PLG 2)
INSERT INTO instruktur (
    nama_lengkap, 
    email, 
    username, 
    password, 
    no_telepon, 
    spesialisasi, 
    lokasi_pelatihan, 
    pengalaman, 
    foto, 
    status, 
    created_at, 
    updated_at
) VALUES (
    'Nover Arlandika',
    'noverarlandika2019@gmail.com',
    'assisten_coach_plg_2',
    SHA1(MD5('123456')),
    '081234567892',
    'Asisten Coach - Teknik Lari',
    'palembang',
    'Asisten pelatih untuk teknik lari dan endurance',
    'default.png',
    'aktif',
    NOW(),
    NOW()
);

-- 4. Dedi Prabowo (Asisten Coach PLG 3)
INSERT INTO instruktur (
    nama_lengkap, 
    email, 
    username, 
    password, 
    no_telepon, 
    spesialisasi, 
    lokasi_pelatihan, 
    pengalaman, 
    foto, 
    status, 
    created_at, 
    updated_at
) VALUES (
    'Dedi Prabowo',
    'dediprabowoo21@gmail.com',
    'assisten_coach_plg_3',
    SHA1(MD5('123456')),
    '081234567893',
    'Asisten Coach - Kekuatan Otot',
    'palembang',
    'Asisten pelatih untuk latihan kekuatan otot',
    'default.png',
    'aktif',
    NOW(),
    NOW()
);

-- BANGKA BELITUNG
-- 5. RM Ainur Fahri S, Tr.K.K.K (Head Coach Babel)
INSERT INTO instruktur (
    nama_lengkap, 
    email, 
    username, 
    password, 
    no_telepon, 
    spesialisasi, 
    lokasi_pelatihan, 
    pengalaman, 
    foto, 
    status, 
    created_at, 
    updated_at
) VALUES (
    'RM Ainur Fahri S, Tr.K.K.K',
    'ainurfahri97@gmail.com',
    'head_coach_babel',
    SHA1(MD5('123456')),
    '081234567894',
    'Head Coach - Kesemaptaan Jasmani',
    'bangka_belitung',
    'Spesialis pelatihan kesemaptaan jasmani untuk calon TNI/POLRI',
    'default.png',
    'aktif',
    NOW(),
    NOW()
);

-- 6. Heru Jatmiko (Asisten Coach Babel 1)
INSERT INTO instruktur (
    nama_lengkap, 
    email, 
    username, 
    password, 
    no_telepon, 
    spesialisasi, 
    lokasi_pelatihan, 
    pengalaman, 
    foto, 
    status, 
    created_at, 
    updated_at
) VALUES (
    'Heru Jatmiko',
    'herujatmiko979@gmail.com',
    'assisten_coach_babel_1',
    SHA1(MD5('123456')),
    '081234567895',
    'Asisten Coach - Latihan Fisik',
    'bangka_belitung',
    'Asisten pelatih untuk latihan fisik dasar',
    'default.png',
    'aktif',
    NOW(),
    NOW()
);

-- JAMBI
-- 7. M. Septiangga Yuriko S.Pd (Head Coach Jambi)
INSERT INTO instruktur (
    nama_lengkap, 
    email, 
    username, 
    password, 
    no_telepon, 
    spesialisasi, 
    lokasi_pelatihan, 
    pengalaman, 
    foto, 
    status, 
    created_at, 
    updated_at
) VALUES (
    'M. Septiangga Yuriko S.Pd',
    'septianangga428@gmail.com',
    'head_coach_jambi',
    SHA1(MD5('123456')),
    '081234567896',
    'Head Coach - Kesemaptaan Jasmani',
    'jambi',
    'Spesialis pelatihan kesemaptaan jasmani untuk calon TNI/POLRI',
    'default.png',
    'aktif',
    NOW(),
    NOW()
);

-- 8. Sukma Putra Jaya (Asisten Coach Jambi 1)
INSERT INTO instruktur (
    nama_lengkap, 
    email, 
    username, 
    password, 
    no_telepon, 
    spesialisasi, 
    lokasi_pelatihan, 
    pengalaman, 
    foto, 
    status, 
    created_at, 
    updated_at
) VALUES (
    'Sukma Putra Jaya',
    'sukmaputrajaya02@gmail.com',
    'assisten_coach_jambi_1',
    SHA1(MD5('123456')),
    '081234567897',
    'Asisten Coach - Latihan Fisik',
    'jambi',
    'Asisten pelatih untuk latihan fisik dasar',
    'default.png',
    'aktif',
    NOW(),
    NOW()
);

-- BENGKULU
-- 9. Egi Patli Pranata S.Pd (Head Coach Bengkulu)
INSERT INTO instruktur (
    nama_lengkap, 
    email, 
    username, 
    password, 
    no_telepon, 
    spesialisasi, 
    lokasi_pelatihan, 
    pengalaman, 
    foto, 
    status, 
    created_at, 
    updated_at
) VALUES (
    'Egi Patli Pranata S.Pd',
    'egipatlipranata1@gmail.com',
    'head_coach_bengkulu',
    SHA1(MD5('123456')),
    '081234567898',
    'Head Coach - Kesemaptaan Jasmani',
    'bengkulu',
    'Spesialis pelatihan kesemaptaan jasmani untuk calon TNI/POLRI',
    'default.png',
    'aktif',
    NOW(),
    NOW()
);

-- ================================================================
-- VERIFIKASI DATA YANG DIINSERT
-- ================================================================
SELECT 'Data Instruktur berhasil ditambahkan!' as message;
SELECT lokasi_pelatihan, COUNT(*) as jumlah_coach
FROM instruktur 
WHERE status = 'aktif'
GROUP BY lokasi_pelatihan
ORDER BY lokasi_pelatihan;
