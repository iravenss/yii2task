-- Исправление Access denied (1045) для пользователя yii2 при подключении с хоста
-- (клиент виден в MySQL как 172.x — проброс порта Docker).
-- Выполнить один раз:
--   docker compose exec -T mysql mysql -uroot -p"${MYSQL_ROOT_PASSWORD:-root}" < docker/mysql/grant-from-host.sql
--
CREATE DATABASE IF NOT EXISTS yii2advanced_test CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

ALTER USER 'yii2'@'%' IDENTIFIED BY 'yii2';
GRANT ALL PRIVILEGES ON yii2advanced.* TO 'yii2'@'%';
GRANT ALL PRIVILEGES ON yii2advanced_test.* TO 'yii2'@'%';
FLUSH PRIVILEGES;
