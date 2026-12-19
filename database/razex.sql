-- =====================================================================
-- Razex – ไฟล์นำเข้าฐานข้อมูล MySQL (ฉบับสมบูรณ์)
-- ฐานข้อมูล: ronzyx91_123  |  นำเข้าซ้ำได้ปลอดภัย (ใช้ IF NOT EXISTS / ON DUPLICATE KEY)
-- วิธีใช้: phpMyAdmin > เลือกฐานข้อมูล > Import > เลือกไฟล์นี้
-- =====================================================================
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS razex_meta (
  k VARCHAR(64) PRIMARY KEY,
  v VARCHAR(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS kv_store (
  name       VARCHAR(190) PRIMARY KEY,
  data       LONGTEXT NOT NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS topup_transactions (
  id         BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  provider   VARCHAR(20)   NOT NULL,
  ref        VARCHAR(190)  NOT NULL,
  user_id    INT           NOT NULL,
  amount     DECIMAL(12,2) NOT NULL,
  created_at TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_provider_ref (provider, ref)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

REPLACE INTO razex_meta (k, v) VALUES ('schema_version', '1');

-- ข้อมูลเริ่มต้นจากระบบเดิม (ผู้ใช้ สินค้า หมวดหมู่ การตั้งค่า ฯลฯ)
INSERT INTO kv_store (name, data) VALUES ('categories.json', '[\n    {\n        "id": 1,\n        "name": "BATSTUIO.XYZ",\n        "description": "Batstuio.xyz",\n        "icon": "fa-tag",\n        "image_url": "https:\\/\\/i.postimg.cc\\/8CnMvC42\\/1775528346073.png",\n        "featured": false\n    }\n]') ON DUPLICATE KEY UPDATE data = VALUES(data);
INSERT INTO kv_store (name, data) VALUES ('orders.json', '[\n    {\n        "id": 1,\n        "user_id": 2,\n        "username": "webshop1",\n        "product_id": 2,\n        "product_name": "BATSTUDIO.XYZ [ ออนเดอร์]",\n        "price": 60,\n        "count": 1,\n        "total": 60,\n        "content": "MNI key",\n        "created_at": "2026-04-09 08:48:49"\n    },\n    {\n        "id": 2,\n        "user_id": 2,\n        "username": "webshop1",\n        "product_id": 1,\n        "product_name": "BAT-KEY",\n        "price": 35,\n        "count": 1,\n        "total": 35,\n        "content": "Batstuio.xyz",\n        "created_at": "2026-04-09 08:49:16"\n    },\n    {\n        "id": 3,\n        "user_id": 1,\n        "username": "PlayerOne",\n        "product_id": 2,\n        "product_name": "BATSTUDIO.XYZ [ ออนเดอร์]",\n        "price": 60,\n        "count": 1,\n        "total": 60,\n        "content": "MNI key",\n        "created_at": "2026-04-09 14:24:43"\n    }\n]') ON DUPLICATE KEY UPDATE data = VALUES(data);
INSERT INTO kv_store (name, data) VALUES ('products.json', '[\n    {\n        "id": 1,\n        "category_id": 1,\n        "name": "BAT-KEY",\n        "description": "Key - เช่าเว็ป",\n        "price": 35,\n        "image_url": "https:\\/\\/i.postimg.cc\\/6qWYqngd\\/removebgbymarjezsom.png",\n        "stock": 60058,\n        "content": "Batstuio.xyz",\n        "type": "ได้ตรงๆ",\n        "featured": false,\n        "active": true\n    },\n    {\n        "id": 2,\n        "category_id": 1,\n        "name": "BATSTUDIO.XYZ [ ออนเดอร์]",\n        "description": "Batstuio.xyz ออนเดอร์",\n        "price": 60,\n        "image_url": "https:\\/\\/i.postimg.cc\\/6qWYqngd\\/removebgbymarjezsom.png",\n        "stock": 28,\n        "content": "MNI key",\n        "type": "สุ่มรางวัล",\n        "featured": false,\n        "active": true\n    }\n]') ON DUPLICATE KEY UPDATE data = VALUES(data);
INSERT INTO kv_store (name, data) VALUES ('redeem_codes.json', '[\n    {\n        "id": 1,\n        "code": "RAZEX100",\n        "amount": 100,\n        "used": false,\n        "used_by": null,\n        "used_at": null,\n        "created_at": "2026-04-09 00:00:00"\n    },\n    {\n        "id": 2,\n        "code": "WELCOME50",\n        "amount": 50,\n        "used": false,\n        "used_by": null,\n        "used_at": null,\n        "created_at": "2026-04-09 00:00:00"\n    }\n]\n') ON DUPLICATE KEY UPDATE data = VALUES(data);
INSERT INTO kv_store (name, data) VALUES ('settings.json', '{\n    "site_name": "BATSTUIO.XYZ",\n    "logo": "https:\\/\\/i.postimg.cc\\/6qWYqngd\\/removebgbymarjezsom.png",\n    "wallet": "0992223333",\n    "facebook": "V",\n    "discord_webhook": "",\n    "shop_info": "BATSTUIO.XYZ ปล่อยเช่าเว็ปราคาถูก !",\n    "color_primary": "#ff0000",\n    "color_secondary": "#000000",\n    "announcement": "BATSTUIO.XYZ TOP !",\n    "bank_name": "",\n    "bank_type": "",\n    "bank_account": "",\n    "banners": [],\n    "promo_images": [\n        {\n            "image": "https:\\/\\/i.postimg.cc\\/8CnMvC42\\/1775528346073.png",\n            "link": "home.php"\n        }\n    ],\n    "shortcuts": [\n        {\n            "image": "https:\\/\\/i.postimg.cc\\/8CnMvC42\\/1775528346073.png",\n            "link": "Shop.php"\n        },\n        {\n            "image": "https:\\/\\/i.postimg.cc\\/8CnMvC42\\/1775528346073.png",\n            "link": "home.php"\n        },\n        {\n            "image": "https:\\/\\/i.postimg.cc\\/8CnMvC42\\/1775528346073.png",\n            "link": "totup.php"\n        },\n        {\n            "image": "https:\\/\\/i.postimg.cc\\/8CnMvC42\\/1775528346073.png",\n            "link": "contact.php"\n        },\n        {\n            "image": "https:\\/\\/i.postimg.cc\\/8CnMvC42\\/1775528346073.png",\n            "link": "zz.php"\n        },\n        {\n            "image": "https:\\/\\/i.postimg.cc\\/8CnMvC42\\/1775528346073.png",\n            "link": "Jnjene.php"\n        }\n    ]\n}') ON DUPLICATE KEY UPDATE data = VALUES(data);
INSERT INTO kv_store (name, data) VALUES ('topup_history.json', '[\n    {\n        "id": 1,\n        "user_id": 1,\n        "username": "admin",\n        "type": "truemoney",\n        "amount": 0,\n        "note": "รอตรวจสอบซองอั่งเปา",\n        "link": "https:\\/\\/bc136c45-a3e8-4fef-a0a7-a86e76f323d4-00-393u77gy686j5.pike.replit.dev\\/angpao.php#section-angpao",\n        "status": "rejected",\n        "created_at": "2026-04-09 03:12:50",\n        "rejected_at": "2026-04-09 04:15:29"\n    },\n    {\n        "id": 2,\n        "user_id": 1,\n        "username": "admin",\n        "type": "truemoney",\n        "amount": 20,\n        "note": "รอตรวจสอบซองอั่งเปา",\n        "link": "https:\\/\\/bc136c45-a3e8-4fef-a0a7-a86e76f323d4-00-393u77gy686j5.pike.replit.dev\\/angpao.php#section-angpao",\n        "status": "approved",\n        "created_at": "2026-04-09 03:27:57",\n        "approved_at": "2026-04-09 04:15:22"\n    },\n    {\n        "id": 3,\n        "user_id": 1,\n        "username": "admin",\n        "type": "slip",\n        "amount": 50,\n        "slip_path": "uploads\\/slips\\/slip_1_1775706745.jpg",\n        "note": "รอแอดมินตรวจสอบสลิป",\n        "status": "rejected",\n        "created_at": "2026-04-09 03:52:25",\n        "rejected_at": "2026-04-09 04:15:08"\n    },\n    {\n        "id": 4,\n        "user_id": 2,\n        "username": "webshop1",\n        "type": "truemoney",\n        "amount": 5,\n        "note": "รอตรวจสอบซองอั่งเปา",\n        "link": "http:\\/\\/localhost:8000\\/angpao.php",\n        "status": "approved",\n        "created_at": "2026-04-09 09:06:23",\n        "approved_at": "2026-04-09 09:59:05"\n    }\n]') ON DUPLICATE KEY UPDATE data = VALUES(data);
INSERT INTO kv_store (name, data) VALUES ('users.json', '[\n    {\n        "id": 1,\n        "username": "admin2",\n        "email": "0@gmail.com",\n        "password": "$2y$10$vbIeJ4Ym\\/4KOw\\/zq8jJi7edQ1DcZknnrXznEhiqs1YDL78XlDiOsO",\n        "balance": 999939,\n        "avatar_url": "",\n        "created_at": "2026-04-09 04:52:13",\n        "role": 1\n    },\n    {\n        "id": 2,\n        "username": "webshop1",\n        "email": "webshop1@gmail.com",\n        "password": "$2y$10$gM\\/EbCvRm5j7yI9q3Xc4.umX\\/9n8mDPbUkQXvfu2X15Z7bGAda.cS",\n        "balance": 999874,\n        "avatar_url": "",\n        "created_at": "2026-04-09 07:50:23",\n        "role": 1\n    }\n]') ON DUPLICATE KEY UPDATE data = VALUES(data);

SET FOREIGN_KEY_CHECKS = 1;
