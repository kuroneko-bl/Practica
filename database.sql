CREATE DATABASE IF NOT EXISTS recipebook
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE recipebook;

CREATE TABLE IF NOT EXISTS recipes (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(150) NOT NULL,
  category VARCHAR(60) DEFAULT NULL,
  description TEXT DEFAULT NULL,
  ingredients TEXT NOT NULL,
  instructions TEXT NOT NULL,
  prep_time INT UNSIGNED DEFAULT NULL,
  servings INT UNSIGNED DEFAULT NULL,
  image_url VARCHAR(1000) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO recipes (title, category, description, ingredients, instructions, prep_time, servings)
VALUES
('Овсяная каша с бананом', 'Завтрак', 'Простой и быстрый завтрак на каждый день.',
 '50 г овсяных хлопьев\n200 мл молока\n1 банан\nМёд по вкусу',
 '1. Налейте молоко в кастрюлю и доведите до кипения.\n2. Добавьте овсяные хлопья.\n3. Варите 5–7 минут, помешивая.\n4. Добавьте нарезанный банан и мёд.',
 10, 1),
('Овощной салат', 'Салат', 'Лёгкий салат из свежих овощей.',
 '2 помидора\n1 огурец\nПоловина сладкого перца\n1 ст. л. оливкового масла\nСоль по вкусу',
 '1. Вымойте овощи.\n2. Нарежьте их небольшими кусочками.\n3. Смешайте в салатнике.\n4. Заправьте маслом и добавьте соль.',
 15, 2);


CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  role ENUM('user','admin') NOT NULL DEFAULT 'user',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Связь рецепта с автором. Старые рецепты остаются без автора и доступны администратору.
ALTER TABLE recipes ADD COLUMN IF NOT EXISTS user_id INT UNSIGNED NULL;
