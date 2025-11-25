-- Update buyer1 and buyer2 with province and city information
-- Run this SQL in your database to update existing buyer records

UPDATE pembeli
SET province = 'Jawa Timur', city_regency = 'Surabaya'
WHERE id_akun IN (
    SELECT id FROM users WHERE email IN ('buyer1@pangania.com', 'buyer2@pangania.com')
);

-- Verify the update
SELECT u.email, p.nama_usaha_pembeli, p.province, p.city_regency, p.alamat_pengiriman_default
FROM users u
JOIN pembeli p ON u.id = p.id_akun
WHERE u.email IN ('buyer1@pangania.com', 'buyer2@pangania.com');
