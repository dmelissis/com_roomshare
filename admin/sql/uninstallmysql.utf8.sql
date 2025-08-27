-- =============================================================================
-- ROOMSHARE COMPONENT - UNINSTALL SCRIPT
-- =============================================================================
-- File: admin/sql/uninstall.mysql.utf8.sql

-- Remove foreign key constraints first (if they exist)
-- ALTER TABLE `#__roomshare_listings` DROP FOREIGN KEY IF EXISTS `fk_listings_member`;

-- Drop tables in correct order (child tables first)
DROP TABLE IF EXISTS `#__roomshare_listings`;
DROP TABLE IF EXISTS `#__roomshare_members`;

-- Remove any menu items created for this component
DELETE FROM `#__menu` WHERE `link` LIKE '%option=com_roomshare%';

-- Clean up any orphaned assets
DELETE FROM `#__assets` WHERE `name` LIKE 'com_roomshare%';