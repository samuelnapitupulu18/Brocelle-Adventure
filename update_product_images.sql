-- Update image paths untuk produk yang sudah ada
-- Jalankan script ini di phpMyAdmin atau MySQL client

USE dbbrocelle;

-- Update produk dengan gambar custom yang baru dibuat
UPDATE products SET image = '/Brocelle/assets/images/products/tenda_nsm_expedition_6.png' WHERE slug = 'tenda-nsm-expedition-6';
UPDATE products SET image = '/Brocelle/assets/images/products/tenda_borneo_expedition_4.png' WHERE slug = 'tenda-borneo-expedition-4';
UPDATE products SET image = '/Brocelle/assets/images/products/tenda_gopro_expedition_4.png' WHERE slug = 'tenda-go-pro-expedition-4';
UPDATE products SET image = '/Brocelle/assets/images/products/sleeping_bag_mummy.png' WHERE slug = 'sleeping-bag-model-mummy';
UPDATE products SET image = '/Brocelle/assets/images/products/carrier_45l.png' WHERE slug = 'carrier-45l';
UPDATE products SET image = '/Brocelle/assets/images/products/carrier_60l.png' WHERE slug = 'carrier-60l';
UPDATE products SET image = '/Brocelle/assets/images/products/headlamp.png' WHERE slug = 'head-lamp';

-- Update produk dengan gambar dari Unsplash yang sudah di-download
UPDATE products SET image = '/Brocelle/assets/images/products/sepatu_tracking.jpg' WHERE slug = 'sepatu-tracking';
UPDATE products SET image = '/Brocelle/assets/images/products/tracking_pole.jpg' WHERE slug = 'tracking-pole';
UPDATE products SET image = '/Brocelle/assets/images/products/kursi_portable.jpg' WHERE slug = 'kursi-portable';
UPDATE products SET image = '/Brocelle/assets/images/products/cooking_set.jpg' WHERE slug = 'cooking-set';
UPDATE products SET image = '/Brocelle/assets/images/products/kompor.jpg' WHERE slug = 'kompor';
UPDATE products SET image = '/Brocelle/assets/images/products/gas.jpg' WHERE slug = 'gas';
UPDATE products SET image = '/Brocelle/assets/images/products/matras.jpg' WHERE slug = 'matras';

-- Verifikasi perubahan
SELECT id, name, image FROM products ORDER BY id;
