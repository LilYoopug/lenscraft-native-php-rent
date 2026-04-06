USE lenscraft;

INSERT INTO users (id, fullname, email, username, password, role, status, phone, address_line1, city, province, zip_code, country, bio, created_at, last_active) VALUES
(1, 'Administrator LensCraft', 'admin@lenscraft.com', 'admin', '$2y$12$9wTto3zMgWMbM5YQPdtT.OuMO92j18xYpIZTLVhnuAYrgE/Un7PnC', 'admin', 'active', '081234567890', 'Jl. Sudirman 1', 'Jakarta', 'DKI Jakarta', '10110', 'Indonesia', 'Administrator utama LensCraft.', '2026-01-10 09:00:00', '2026-04-05 09:30:00'),
(2, 'John Staff', 'staff@lenscraft.com', 'staff', '$2y$12$kvGxRv1c45itKg1a9ZkrU.Yn76exIo0J9/LETVS1C5EhncYYzjgyK', 'staff', 'active', '081234567891', 'Jl. Thamrin 2', 'Jakarta', 'DKI Jakarta', '10220', 'Indonesia', 'Petugas operasional rental.', '2026-01-12 10:00:00', '2026-04-05 08:45:00'),
(3, 'John Doe', 'user@lenscraft.com', 'user', '$2y$12$ULGMfqtHmenhLWBMjh8fQuVjaR.sYe7oiMVt/JoUtX5c8G4MXp42G', 'user', 'active', '081234567892', 'Jl. Braga 3', 'Bandung', 'Jawa Barat', '40111', 'Indonesia', 'Pelanggan utama mockup LensCraft.', '2026-01-15 11:00:00', '2026-04-04 19:10:00'),
(4, 'Jane Smith', 'jane@example.com', 'jane', '$2y$12$ULGMfqtHmenhLWBMjh8fQuVjaR.sYe7oiMVt/JoUtX5c8G4MXp42G', 'user', 'active', '081234567893', 'Jl. Malioboro 4', 'Yogyakarta', 'DI Yogyakarta', '55271', 'Indonesia', 'Fashion photographer.', '2026-02-15 09:15:00', '2026-04-01 15:45:00'),
(5, 'Sarah Wilson', 'sarah@example.com', 'sarah', '$2y$12$ULGMfqtHmenhLWBMjh8fQuVjaR.sYe7oiMVt/JoUtX5c8G4MXp42G', 'user', 'pending', '081234567894', 'Jl. Pemuda 5', 'Semarang', 'Jawa Tengah', '50132', 'Indonesia', 'Pending verification account.', '2026-03-01 08:30:00', NULL);

INSERT INTO categories (id, name, slug, description, icon, color, status) VALUES
(1, 'Mirrorless', 'mirrorless', 'Premium mirrorless cameras for stills and video.', 'camera', 'neutral', 'active'),
(2, 'Lens', 'lens', 'Professional lenses for portrait, zoom, and specialty work.', 'aperture', 'neutral', 'active'),
(3, 'Video', 'video', 'Hybrid and video-first equipment for motion production.', 'video', 'neutral', 'active');

INSERT INTO products (id, category_id, name, brand, category_slug, price_per_day, discount_percentage, description, image_path, stock_total, stock_available, in_stock, status) VALUES
(1, 1, 'Sony Alpha A7 IV', 'Sony', 'mirrorless', 99.00, 0, '33MP full-frame mirrorless with 4K 60p video, 10fps shooting, and advanced autofocus.', 'assets/images/sony-alpha-a7-iv.jpg', 4, 3, 1, 'active'),
(2, 1, 'Canon EOS R5', 'Canon', 'mirrorless', 129.00, 15, '45MP full-frame mirrorless with 8K video, IBIS, and lightning-fast autofocus system.', 'assets/images/canon-eos-r5.jpg', 3, 2, 1, 'active'),
(3, 1, 'Fujifilm X-T5', 'Fujifilm', 'mirrorless', 79.00, 20, '40MP APS-C mirrorless with classic design, film simulations, and excellent handling.', 'assets/images/fujifilm-x-t5.jpg', 4, 3, 1, 'active'),
(4, 1, 'Nikon Z8', 'Nikon', 'mirrorless', 119.00, 0, '45.7MP full-frame mirrorless with 8K video, compact body, and pro-grade features.', 'assets/images/nikon-z8.jpg', 2, 0, 0, 'active'),
(5, 2, 'Sony FE 24-70mm f/2.8 GM', 'Sony', 'lens', 49.00, 25, 'Professional standard zoom lens with exceptional sharpness and beautiful bokeh.', 'assets/images/sony-24-70mm.jpg', 5, 4, 1, 'active'),
(6, 2, 'Canon RF 70-200mm f/2.8L IS', 'Canon', 'lens', 59.00, 0, 'Telephoto zoom with image stabilization, perfect for portraits and sports.', 'assets/images/canon-70-200mm.jpg', 4, 3, 1, 'active'),
(7, 3, 'Panasonic GH6', 'Panasonic', 'video', 89.00, 10, 'Video-focused mirrorless with 5.7K 30p, unlimited recording, and pro video features.', 'assets/images/panasonic-gh6.jpg', 3, 2, 1, 'active'),
(8, 1, 'Sigma fp L', 'Sigma', 'mirrorless', 69.00, 0, 'World''s smallest full-frame camera with 61MP sensor, modular design, and cinematic features.', 'assets/images/sigma-fp-l.jpg', 2, 2, 1, 'active'),
(9, 1, 'Sony A7 III', 'Sony', 'mirrorless', 89.00, 30, 'Popular full-frame mirrorless with 24MP sensor, excellent autofocus, and great low-light performance.', 'assets/images/sony-a7-iii.jpg', 4, 3, 1, 'active'),
(10, 1, 'Canon EOS R6 Mark II', 'Canon', 'mirrorless', 109.00, 0, 'High-speed full-frame mirrorless with 24MP sensor, 40fps burst, and advanced AF tracking.', 'assets/images/canon-eos-r6-mark-ii.jpg', 3, 2, 1, 'active'),
(11, 1, 'Fujifilm X-S20', 'Fujifilm', 'mirrorless', 79.00, 12, '26MP APS-C mirrorless with 6-stop IBIS, 6.2K 30p video, and excellent film simulations.', 'assets/images/fujifilm-x-s20.jpg', 4, 4, 1, 'active'),
(12, 1, 'Nikon Z6 II', 'Nikon', 'mirrorless', 99.00, 0, '24.5MP full-frame mirrorless with dual EXPEED processors, 14fps burst, and 6K video.', 'assets/images/nikon-z6ii.jpg', 2, 0, 0, 'active'),
(13, 2, 'Sony FE 50mm f/1.4 GM', 'Sony', 'lens', 79.00, 0, 'Ultra-fast prime lens with exceptional sharpness and beautiful bokeh for portraits.', 'assets/images/sony-50mm-f1.4.jpg', 5, 4, 1, 'active'),
(14, 2, 'Canon RF 85mm f/1.2L', 'Canon', 'lens', 99.00, 18, 'Legendary portrait lens with extreme f/1.2 aperture and stunning image quality.', 'assets/images/canon-85mm-f1.2.jpg', 3, 2, 1, 'active'),
(15, 2, 'Nikon Z 70-200mm f/2.8 VR S', 'Nikon', 'lens', 89.00, 22, 'Professional telephoto zoom with 5-stop vibration reduction and fast autofocus.', 'assets/images/nikon-70-200mm.jpg', 3, 2, 1, 'active'),
(16, 1, 'Panasonic Lumix S5 II', 'Panasonic', 'mirrorless', 99.00, 0, '24MP full-frame mirrorless with phase detect AF, 6K video, and excellent stabilization.', 'assets/images/panasonic-lumix-s5-ii.jpg', 3, 2, 1, 'active'),
(17, 2, 'Sigma 18-35mm f/1.8 DC HSM', 'Sigma', 'lens', 59.00, 0, 'High-performance standard zoom for APS-C with constant f/1.8 aperture.', 'assets/images/sigma-18-35mm.jpg', 3, 2, 1, 'active'),
(18, 1, 'Fujifilm GFX100 II', 'Fujifilm', 'mirrorless', 199.00, 0, '102MP medium format mirrorless with incredible detail, 8K video, and IBIS.', 'assets/images/fujifilm-gfx100-ii.jpg', 1, 0, 0, 'active');

INSERT INTO rentals (id, rental_code, user_id, product_id, start_date, end_date, total_days, daily_rate, discount_percentage, delivery_method, delivery_fee, total_price, status, cancel_reason, created_at, approved_at, completed_at, cancelled_at) VALUES
(1, 'RENT-2026-001', 3, 2, '2026-03-10', '2026-03-12', 3, 110.00, 15, 'pickup', 0.00, 330.00, 'active', NULL, '2026-03-07 09:30:00', '2026-03-08 10:00:00', NULL, NULL),
(2, 'RENT-2026-002', 3, 5, '2026-03-15', '2026-03-18', 4, 37.00, 25, 'delivery', 15.00, 163.00, 'pending', NULL, '2026-03-12 14:10:00', NULL, NULL, NULL),
(3, 'RENT-2026-003', 4, 7, '2026-02-01', '2026-02-03', 3, 80.00, 10, 'pickup', 0.00, 240.00, 'completed', NULL, '2026-01-28 10:00:00', '2026-01-29 09:30:00', '2026-02-04 16:00:00', NULL),
(4, 'RENT-2026-004', 4, 9, '2026-02-20', '2026-02-24', 5, 62.00, 30, 'delivery', 15.00, 325.00, 'cancelled', 'Schedule conflict', '2026-02-15 11:30:00', NULL, NULL, '2026-02-18 09:15:00'),
(5, 'RENT-2026-005', 3, 3, '2026-01-05', '2026-01-06', 2, 63.00, 20, 'pickup', 0.00, 126.00, 'completed', NULL, '2026-01-02 08:30:00', '2026-01-03 12:00:00', '2026-01-07 15:20:00', NULL),
(6, 'RENT-2026-006', 5, 10, '2026-04-12', '2026-04-14', 3, 109.00, 0, 'pickup', 0.00, 327.00, 'pending', NULL, '2026-04-02 13:15:00', NULL, NULL, NULL);

INSERT INTO returns (id, return_code, rental_id, processed_by, condition_status, notes, status, returned_at, created_at) VALUES
(1, 'RET-2026-001', 3, 2, 'good', 'Returned in excellent condition.', 'completed', '2026-02-04 16:00:00', '2026-02-04 16:00:00'),
(2, 'RET-2026-002', 5, 2, 'good', 'Body and accessories complete.', 'completed', '2026-01-07 15:20:00', '2026-01-07 15:20:00'),
(3, 'RET-2026-003', 1, NULL, 'good', 'Awaiting counter confirmation.', 'pending', NULL, '2026-04-05 09:00:00');

INSERT INTO user_settings (user_id, language, timezone, theme, is_profile_public, allow_marketing, allow_data_export) VALUES
(1, 'id', 'Asia/Jakarta', 'dark', 0, 0, 1),
(2, 'id', 'Asia/Jakarta', 'dark', 0, 0, 1),
(3, 'id', 'Asia/Jakarta', 'dark', 1, 1, 1),
(4, 'en', 'Asia/Jakarta', 'dark', 0, 0, 1),
(5, 'id', 'Asia/Jakarta', 'dark', 0, 0, 1);

INSERT INTO activity_log (user_id, actor_name, actor_role, activity_type, message, timestamp) VALUES
(1, 'Administrator LensCraft', 'admin', 'user', 'Approved customer account for John Doe.', '2026-03-05 09:00:00'),
(2, 'John Staff', 'staff', 'rental', 'Confirmed return RET-2026-001 for Panasonic GH6.', '2026-02-04 16:10:00'),
(1, 'Administrator LensCraft', 'admin', 'inventory', 'Updated stock availability for Nikon Z8.', '2026-03-20 11:45:00'),
(3, 'John Doe', 'user', 'rental', 'Created new rental request RENT-2026-002.', '2026-03-12 14:10:00'),
(1, 'Administrator LensCraft', 'admin', 'category', 'Added premium video category curation note.', '2026-03-25 10:05:00');

