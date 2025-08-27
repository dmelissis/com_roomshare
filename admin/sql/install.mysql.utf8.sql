-- =============================================================================
-- ROOMSHARE COMPONENT - CORRECTED DATABASE INSTALLATION SCRIPT
-- =============================================================================
-- File: admin/sql/install.mysql.utf8.sql

-- Drop tables if they exist (for clean installation)
DROP TABLE IF EXISTS `#__roomshare_listings`;
DROP TABLE IF EXISTS `#__roomshare_members`;

-- Create Listings table with proper structure
CREATE TABLE `#__roomshare_listings` (
    `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
    `member_id` int(11) unsigned NOT NULL DEFAULT '0',
    `title` varchar(255) NOT NULL DEFAULT '',
    `description` text NULL,
    `location` varchar(255) NOT NULL DEFAULT '',
    `price` decimal(10,2) NOT NULL DEFAULT '0.00',
    `available_from` date NULL,
    `available_to` date NULL,
    `room_type` varchar(50) NOT NULL DEFAULT 'single',
    `amenities` text NULL,
    `status` tinyint(1) NOT NULL DEFAULT '1',
    `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `created_by` int(11) NOT NULL DEFAULT '0',
    `modified` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `modified_by` int(11) NOT NULL DEFAULT '0',
    `checked_out` int(11) NOT NULL DEFAULT '0',
    `checked_out_time` datetime NULL DEFAULT NULL,
    `ordering` int(11) NOT NULL DEFAULT '0',
    `access` int(11) NOT NULL DEFAULT '1',
    `params` text NULL,
    PRIMARY KEY (`id`),
    KEY `idx_member_id` (`member_id`),
    KEY `idx_status` (`status`),
    KEY `idx_created_by` (`created_by`),
    KEY `idx_access` (`access`),
    KEY `idx_checkout` (`checked_out`),
    KEY `idx_location` (`location`),
    KEY `idx_room_type` (`room_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Create Members table with proper structure
CREATE TABLE `#__roomshare_members` (
    `id` int(11) unsigned NOT NULL AUTO_INCREMENT,
    `user_id` int(11) NOT NULL DEFAULT '0',
    `full_name` varchar(255) NOT NULL DEFAULT '',
    `email` varchar(255) NOT NULL DEFAULT '',
    `phone` varchar(50) DEFAULT NULL,
    `age` int(3) unsigned DEFAULT NULL,
    `occupation` varchar(255) DEFAULT NULL,
    `bio` text NULL,
    `profile_photo` varchar(255) DEFAULT NULL,
    `verified` tinyint(1) NOT NULL DEFAULT '0',
    `status` tinyint(1) NOT NULL DEFAULT '1',
    `created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `modified` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `params` text NULL,
    PRIMARY KEY (`id`),
    UNIQUE KEY `idx_user_id` (`user_id`),
    KEY `idx_email` (`email`),
    KEY `idx_status` (`status`),
    KEY `idx_verified` (`verified`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample members first (needed for foreign key references)
INSERT INTO `#__roomshare_members` (`user_id`, `full_name`, `email`, `phone`, `age`, `occupation`, `bio`, `verified`, `status`) VALUES
(42, 'Δημήτρης Παπαδόπουλος', 'dimitris@example.com', '+30 6987654321', 28, 'Web Developer', 'Προγραμματιστής με αγάπη για τη τεχνολογία και καθαρό χώρο', 1, 1),
(43, 'Μαρία Γεωργίου', 'maria@example.com', '+30 6912345678', 24, 'Φοιτήτρια', 'Φοιτήτρια Οικονομικών, ψάχνω για ήσυχο χώρο για διάβασμα', 0, 1),
(44, 'Κώστας Αντωνίου', 'kostas@example.com', '+30 6956789012', 26, 'Γραφίστας', 'Δημιουργικός επαγγελματίας, μη καπνιστής', 1, 1);

-- Insert sample listings
INSERT INTO `#__roomshare_listings` (`member_id`, `title`, `description`, `location`, `price`, `available_from`, `available_to`, `room_type`, `amenities`, `status`, `created_by`) VALUES
(1, 'Φωτεινό δωμάτιο στο Κολωνάκι', 'Όμορφο και φωτεινό δωμάτιο σε κεντρική τοποθεσία, κοντά στο μετρό Ευαγγελισμός. Ιδανικό για επαγγελματία ή φοιτητή. Πλήρως επιπλωμένο με όλες τις ανέσεις.', 'Κολωνάκι, Αθήνα', 450.00, '2025-09-01', '2026-06-30', 'single', 'WiFi, Κλιματισμός, Πλυντήριο, Πλυντήριο πιάτων, Μπαλκόνι', 1, 42),
(2, 'Κοινό δωμάτιο στο Παγκράτι', 'Κοινόχρηστο δωμάτιο σε φιλικό περιβάλλον, ιδανικό για φοιτητές. Κοντά στο Πάντειο Πανεπιστήμιο και στο μετρό Συγγρού-Φιξ. Κοινή κουζίνα και μπάνιο.', 'Παγκράτι, Αθήνα', 280.00, '2025-08-15', NULL, 'shared', 'WiFi, Κουζίνα, Θέρμανση, Κοινή αυλή', 1, 43),
(3, 'Studio στην Πλάκα', 'Μικρό αλλά λειτουργικό στούντιο με μαγευτική θέα στην Ακρόπολη. Πλήρως ανακαινισμένο με σύγχρονες ανέσεις. Ιδανικό για κάποιον που αγαπά την ιστορία και την παράδοση.', 'Πλάκα, Αθήνα', 650.00, '2025-10-01', '2026-03-31', 'studio', 'WiFi, Κλιματισμός, Θέα Ακρόπολης, Smart TV, Μικρή κουζίνα', 0, 44),
(1, 'Διαμέρισμα στο Κέντρο', 'Ολόκληρο διαμέρισμα 2 δωματίων προς ενοικίαση. Κεντρική τοποθεσία, κοντά σε μετρό και λεωφορεία. Ιδανικό για 2-3 άτομα.', 'Κέντρο, Αθήνα', 800.00, '2025-09-15', NULL, 'apartment', 'WiFi, Κλιματισμός, Πλυντήριο, Μπαλκόνια, Ασανσέρ', 1, 42),
(2, 'Οικονομικό δωμάτιο στα Εξάρχεια', 'Μικρό αλλά άνετο δωμάτιο σε ζωντανή γειτονιά. Κοντά σε καφέ, μπαρ και πολιτιστικούς χώρους. Ιδανικό για νέους επαγγελματίες.', 'Εξάρχεια, Αθήνα', 320.00, '2025-08-20', '2026-02-20', 'single', 'WiFi, Θέρμανση, Κοινή κουζίνα', 1, 43);

-- Note: Menu items should NOT be inserted in install.mysql.utf8.sql
-- They should be created manually through Joomla admin or via component installer events
-- The following is for reference only and should be commented out:

/*
-- MENU ITEMS - DO NOT INCLUDE IN INSTALL SCRIPT
-- These should be created through proper Joomla installation process

INSERT INTO `#__menu` (`menutype`, `title`, `alias`, `path`, `link`, `type`, `published`, `parent_id`, `level`, `component_id`, `browserNav`, `access`, `params`, `home`, `language`, `client_id`) 
SELECT 'mainmenu', 'Available Rooms', 'available-rooms', 'available-rooms', 'index.php?option=com_roomshare&view=listings', 'component', 1, 1, 1, extension_id, 0, 1, '{"num_listings":"12","show_search":"1","show_filters":"1","default_ordering":"created DESC","show_hero":"1","show_member_info":"1","show_price":"1","show_availability":"1","truncate_description":"120","page_title":"Find Your Perfect Room","meta_description":"Browse available rooms and accommodations. Find your perfect living space today.","meta_keywords":"rooms, accommodation, rent, housing"}', 0, '*', 0
FROM `#__extensions` WHERE `element` = 'com_roomshare' AND `type` = 'component';
*/

-- Add foreign key constraints (optional, for data integrity)
-- ALTER TABLE `#__roomshare_listings` ADD CONSTRAINT `fk_listings_member` FOREIGN KEY (`member_id`) REFERENCES `#__roomshare_members` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;