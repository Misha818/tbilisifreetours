-- phpMyAdmin SQL Dump
-- version 3.5.1
-- http://www.phpmyadmin.net
--
-- Host: 127.0.0.1
-- Generation Time: Aug 05, 2025 at 04:56 PM
-- Server version: 5.5.25
-- PHP Version: 5.3.13

SET SQL_MODE="NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8 */;

--
-- Database: `tbilisifreetours`
--

-- --------------------------------------------------------

--
-- Table structure for table `alias`
--

CREATE TABLE IF NOT EXISTS `alias` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `en` varchar(100) NOT NULL,
  `tr` varchar(100) NOT NULL,
  `ru` varchar(100) DEFAULT NULL,
  `it` varchar(100) DEFAULT NULL,
  `fr` varchar(100) DEFAULT NULL,
  `de` varchar(100) DEFAULT NULL,
  `ka` varchar(100) DEFAULT NULL,
  `ar` varchar(100) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=132 ;

--
-- Dumping data for table `alias`
--

INSERT INTO `alias` (`id`, `en`, `tr`, `ru`, `it`, `fr`, `de`, `ka`, `ar`) VALUES
(1, 'narikala-fortress', 'narikala-kalesi', 'крепость-нарикала', NULL, NULL, NULL, NULL, NULL),
(2, 'book-a-free-tour', 'ucretsiz-turu-ayirin', 'забронируйте-бесплатный-тур', NULL, NULL, NULL, NULL, NULL),
(3, 'sulfur-baths', 'sulfur-hamamlar', 'серные-бани', NULL, NULL, NULL, NULL, NULL),
(4, 'juma-mosque', 'cuma-camisi', 'джума-мечеть', NULL, NULL, NULL, NULL, NULL),
(5, 'Offers', 'Teklifler', 'Сервисы', NULL, NULL, NULL, NULL, NULL),
(6, 'About-the-Tour', 'Tur-Hakkında', 'О-Туре', NULL, NULL, NULL, NULL, NULL),
(7, 'Venue', 'Mekan', 'Место-Встречи', NULL, NULL, NULL, NULL, NULL),
(8, 'Contacts', 'İletişim', 'Контакты', NULL, NULL, NULL, NULL, NULL),
(23, 'Test-File1', 'tiflis-kutaisi-tren-otobus', 'Тбилиси-Кутаиси-Автобус-Поезд', NULL, NULL, NULL, NULL, NULL),
(24, 'event-test111', '', NULL, NULL, NULL, NULL, NULL, NULL),
(25, 'Events', 'Etkinlikler', 'Мероприятия', NULL, NULL, NULL, NULL, NULL),
(26, 'CS-weekly-meeting-Tbilisi', 'Haftalik-CS-Tiflis-toplantisi', 'CS-еженедельная-встреча-Тбилиси', NULL, NULL, NULL, NULL, NULL),
(27, 'FREE-city-tour-Tbilisi', 'UCRETSIZ-Tiflis-şehir-turu', 'Бесплатная-экскурсия-по-Тбилиси', NULL, NULL, NULL, NULL, NULL),
(28, 'Georgian-National-Museum-The-exhibition-Uplistsikhe-60', '', NULL, NULL, NULL, NULL, NULL, NULL),
(29, 'Tbilisi-In-Motion', 'Hareketli-Tiflis', 'Тбилиси-в-движении', NULL, NULL, NULL, NULL, NULL),
(30, 'Events-2017-01-15', 'Etkinlikler-2017-01-15', 'Мероприятия-2017-01-15', NULL, NULL, NULL, NULL, NULL),
(31, 'Events-2017-01-14', 'Etkinlikler-2017-01-14', 'Мероприятия-2017-01-14', NULL, NULL, NULL, NULL, NULL),
(32, 'Events-2017-01-15', 'Etkinlikler-2017-01-15', 'Мероприятия-2017-01-15', NULL, NULL, NULL, NULL, NULL),
(33, 'Events-2017-01-15', 'Etkinlikler-2017-01-15', 'Мероприятия-2017-01-15', NULL, NULL, NULL, NULL, NULL),
(34, 'Events-2017-01-14', 'Etkinlikler-2017-01-14', 'Мероприятия-2017-01-14', NULL, NULL, NULL, NULL, NULL),
(35, 'Events-2017-01-18', 'Etkinlikler-2017-01-18', 'Мероприятия-2017-01-18', NULL, NULL, NULL, NULL, NULL),
(36, 'Events-2017-01-18', 'Etkinlikler-2017-01-18', 'Мероприятия-2017-01-18', NULL, NULL, NULL, NULL, NULL),
(37, 'Events-2017-01-14', 'Etkinlikler-2017-01-14', 'Мероприятия-2017-01-14', NULL, NULL, NULL, NULL, NULL),
(38, 'Events-2017-01-13', 'Etkinlikler-2017-01-13', 'Мероприятия-2017-01-13', NULL, NULL, NULL, NULL, NULL),
(39, 'Events-2017-01-13', 'Etkinlikler-2017-01-13', 'Мероприятия-2017-01-13', NULL, NULL, NULL, NULL, NULL),
(40, 'Events-2017-01-13', 'Etkinlikler-2017-01-13', 'Мероприятия-2017-01-13', NULL, NULL, NULL, NULL, NULL),
(41, 'Project-N2-and-Friends-@Generator-9.8', 'Proje-N2-ve-Arkadaşlar-@Generator-9.8', 'Проект-N2-и-друзья-@Generator-9.8', NULL, NULL, NULL, NULL, NULL),
(42, 'Lady-Heroine-@Generator-9.8', 'Bayan-kahraman- @Generator-9.8', 'Леди-Героиния-@Generator-9.8', NULL, NULL, NULL, NULL, NULL),
(43, 'Events-2017-01-15', 'Etkinlikler-2017-01-15', 'Мероприятия-2017-01-15', NULL, NULL, NULL, NULL, NULL),
(44, 'Events-2017-01-16', 'Etkinlikler-2017-01-16', 'Мероприятия-2017-01-16', NULL, NULL, NULL, NULL, NULL),
(45, 'Events-2017-01-19', 'Etkinlikler-2017-01-19', 'Мероприятия-2017-01-19', NULL, NULL, NULL, NULL, NULL),
(46, 'Events-2017-01-19', 'Etkinlikler-2017-01-19', 'Мероприятия-2017-01-19', NULL, NULL, NULL, NULL, NULL),
(47, 'Events-2017-01-19', 'Etkinlikler-2017-01-19', 'Мероприятия-2017-01-19', NULL, NULL, NULL, NULL, NULL),
(48, 'Events-2017-01-20', 'Etkinlikler-2017-01-20', 'Мероприятия-2017-01-20', NULL, NULL, NULL, NULL, NULL),
(49, 'Events-2017-01-16', 'Etkinlikler-2017-01-16', 'Мероприятия-2017-01-16', NULL, NULL, NULL, NULL, NULL),
(50, 'Events-2017-01-16', 'Etkinlikler-2017-01-16', 'Мероприятия-2017-01-16', NULL, NULL, NULL, NULL, NULL),
(51, 'Karaoke-Battle-in-METRO-BAR', 'Karaoke-Battle-METRO-BARda', 'Караоке-беттл-в-Метро-баре', NULL, NULL, NULL, NULL, NULL),
(52, 'Events-2017-01-19', 'Etkinlikler-2017-01-19', 'Мероприятия-2017-01-19', NULL, NULL, NULL, NULL, NULL),
(53, 'The-natural-born-lovers-at-PAM-club', 'Dogal-dogan-asiklar-PAM-kulubde', 'Естественнорожденные-любители-в-РАМ-клубе', NULL, NULL, NULL, NULL, NULL),
(54, 'Live-karaoke-PAM-club', 'Canli-karaoke-PAM-club', 'Живое-караоке-в-PAM-клубе', NULL, NULL, NULL, NULL, NULL),
(55, 'Mariam-Kaviladzes-Poetry-PAM-club', 'Mariam-Kaviladzenin-shiiri-PAM club', 'Поэзия-Мариама-Кавиладзе-PAM-клубе', NULL, NULL, NULL, NULL, NULL),
(56, 'Events-2017-01-19', 'Etkinlikler-2017-01-19', 'Мероприятия-2017-01-19', NULL, NULL, NULL, NULL, NULL),
(57, 'Events-2017-01-20', 'Etkinlikler-2017-01-20', 'Мероприятия-2017-01-20', NULL, NULL, NULL, NULL, NULL),
(58, 'Domenico-Rosa-Riccardo-Cobert-Tomma-Berika-Skyra', 'Domenico-Rosa-Riccardo-Cobert-Tomma-Berika-Skyra-t', 'Domenico-Rosa-Riccardo-Cobert-Tomma-Berika-Skyra-ru', NULL, NULL, NULL, NULL, NULL),
(59, 'Events-2017-01-18', 'Etkinlikler-2017-01-18', 'Мероприятия-2017-01-18', NULL, NULL, NULL, NULL, NULL),
(60, 'Events-2017-01-19', 'Etkinlikler-2017-01-19', 'Мероприятия-2017-01-19', NULL, NULL, NULL, NULL, NULL),
(61, 'Events-2017-01-19', 'Etkinlikler-2017-01-19', 'Мероприятия-2017-01-19', NULL, NULL, NULL, NULL, NULL),
(62, 'Events-2017-01-18', 'Etkinlikler-2017-01-18', 'Мероприятия-2017-01-18', NULL, NULL, NULL, NULL, NULL),
(63, 'Events-2017-01-26', 'Etkinlikler-2017-01-26', 'Мероприятия-2017-01-26', NULL, NULL, NULL, NULL, NULL),
(64, 'Events-2017-01-25', 'Etkinlikler-2017-01-25', 'Мероприятия-2017-01-25', NULL, NULL, NULL, NULL, NULL),
(65, 'Events-2017-01-27', 'Etkinlikler-2017-01-27', 'Мероприятия-2017-01-27', NULL, NULL, NULL, NULL, NULL),
(66, 'Events-2017-01-19', 'Etkinlikler-2017-01-19', 'Мероприятия-2017-01-19', NULL, NULL, NULL, NULL, NULL),
(67, 'Events-2017-01-20', 'Etkinlikler-2017-01-20', 'Мероприятия-2017-01-20', NULL, NULL, NULL, NULL, NULL),
(68, 'Events-2017-01-20', 'Etkinlikler-2017-01-20', 'Мероприятия-2017-01-20', NULL, NULL, NULL, NULL, NULL),
(69, 'Zura-Ramishvili-Trio-Jazz-Cafe-Singer', 'Zura-Ramishvili-Trio-Caz-Kafe-Singerde', 'Зура-Рамишвили-Трио-Джаз-кафе-Singer', NULL, NULL, NULL, NULL, NULL),
(70, 'Salsa-Kizomba-Bachata-Party-Tbilisi', 'Salsa-Kizomba-Bachata-Partisi-Tiflis', 'Сальса-Кизомба-Бачата-Тбилиси-Вечеринк', NULL, NULL, NULL, NULL, NULL),
(71, 'fb-contest-test-review', 'fb-yarisma-test-review', 'fb-конкурс-test-review', NULL, NULL, NULL, NULL, NULL),
(72, 'fb-contest-test-1', 'fb-yarisma-test-1', 'fb-конкурс-test-1', NULL, NULL, NULL, NULL, NULL),
(73, 'fb-contest-test-2', 'fb-yarisma-test-2', 'fb-конкурс-test-2', NULL, NULL, NULL, NULL, NULL),
(74, 'fb-contest-gaby-test-3', 'fb-yarisma-gaby-test-3', 'fb-конкурс-gaby-test-3', NULL, NULL, NULL, NULL, NULL),
(75, 'fb-contest-test-4', 'fb-yarisma-test-4', 'fb-конкурс-test-4', NULL, NULL, NULL, NULL, NULL),
(76, 'fb-contest-mobile-test', 'fb-yarisma-mobile-test', 'fb-конкурс-mobile-test', NULL, NULL, NULL, NULL, NULL),
(77, 'Georgian-Folk-dance-Tbilisi', 'Tifliste-Gurcu-Halk-Danslari', 'Грузинские-народные-танцы-Тбилиси', NULL, NULL, NULL, NULL, NULL),
(78, 'fb-contest-visiting-the-unknown', 'fb-yarisma-visiting-the-unknown', 'fb-конкурс-visiting-the-unknown', NULL, NULL, NULL, NULL, NULL),
(79, 'Transport-to-Gudauri', 'Gudauriye-ulasim', 'Транспорт-в-Гудаури', NULL, NULL, NULL, NULL, NULL),
(80, 'fb-contest-great-experience', 'fb-yarisma-great-experience', 'fb-конкурс-great-experience', NULL, NULL, NULL, NULL, NULL),
(81, '', '', 'Какие-блюда-попробовать-в-Грузии', NULL, NULL, NULL, NULL, NULL),
(82, 'fb-contest-very-nice-walk-in-tbilisi-with-a-local-guy', 'fb-yarisma-very-nice-walk-in-tbilisi-with-a-local-guy', 'fb-конкурс-very-nice-walk-in-tbilisi-with-a-local-guy', NULL, NULL, NULL, NULL, NULL),
(83, 'fb-contest-experiencing-tbilisi-by-feet', 'fb-yarisma-experiencing-tbilisi-by-feet', 'fb-конкурс-experiencing-tbilisi-by-feet', NULL, NULL, NULL, NULL, NULL),
(84, 'fb-contest-nice-tour', 'fb-yarisma-nice-tour', 'fb-конкурс-nice-tour', NULL, NULL, NULL, NULL, NULL),
(85, 'Transport-Mtskheta-and-Jvari-from-Tbilisi', '', NULL, NULL, NULL, NULL, NULL, NULL),
(86, 'Georgian-barbecue-Mtsvadi', '', 'Мцвади-грузинский-шашлык', NULL, NULL, NULL, NULL, NULL),
(87, 'Ojakhuri', '', 'Оджахури', NULL, NULL, NULL, NULL, NULL),
(88, 'Ostri', '', 'Остри', NULL, NULL, NULL, NULL, NULL),
(89, 'Kharcho', '', 'Суп-харчо', NULL, NULL, NULL, NULL, NULL),
(90, 'Chikhirtma', '', 'Чихиртма', NULL, NULL, NULL, NULL, NULL),
(91, 'Lobio', '', 'Лобио', NULL, NULL, NULL, NULL, NULL),
(92, 'Аjarian-khachapuri', '', 'Аджарское-хачапури', NULL, NULL, NULL, NULL, NULL),
(93, 'Megrelian-khachapuri', '', 'Мегрельское-Хачапури', NULL, NULL, NULL, NULL, NULL),
(94, 'Imeretian-Khachapuri', '', 'Имеретинское-Хачапури', NULL, NULL, NULL, NULL, NULL),
(95, 'Lobiani', '', 'Лобиани', NULL, NULL, NULL, NULL, NULL),
(96, 'Khinkali', '', 'Хинкали', NULL, NULL, NULL, NULL, NULL),
(97, 'Churchkhela', '', 'Чурчхела', NULL, NULL, NULL, NULL, NULL),
(98, 'Machakhela-restaurant', '', 'Ресторан-Мачахела', NULL, NULL, NULL, NULL, NULL),
(99, 'Restaurant-Pasanauri', '', 'Ресторан-Пасанаури', NULL, NULL, NULL, NULL, NULL),
(100, 'Restaurant-Racha', '', 'Ресторан-Рача', NULL, NULL, NULL, NULL, NULL),
(101, '144-Stairs-Cafe', '', 'Кафе-144-Лестницы', NULL, NULL, NULL, NULL, NULL),
(102, 'useful-tips', '', 'советы', NULL, NULL, NULL, NULL, NULL),
(103, 'Sofia-Melnikovas-Fantastic-Douqan', '', 'Фантастический-Дукан-Софии-Мельниковой', NULL, NULL, NULL, NULL, NULL),
(104, 'Art-Cafe-Home-Tbilisi', '', NULL, NULL, NULL, NULL, NULL, NULL),
(105, 'Moulin-Electrique', '', NULL, NULL, NULL, NULL, NULL, NULL),
(106, 'Burger-House-Tbilisi', '', NULL, NULL, NULL, NULL, NULL, NULL),
(107, 'Restaurant-Barbarestan-Tbilisi', '', NULL, NULL, NULL, NULL, NULL, NULL),
(108, 'Saint-George-Hostel', '', NULL, NULL, NULL, NULL, NULL, NULL),
(109, 'Second-Tbilisi-International-Dance-Festival', '', NULL, NULL, NULL, NULL, NULL, NULL),
(110, 'Tbilisi-Mtskheta-Jvari-One-day-tour', '', 'Однодневная-экскурсия-Тбилиси-Мцхета-Джвари', NULL, NULL, NULL, NULL, NULL),
(111, 'drone', '', NULL, NULL, NULL, NULL, NULL, NULL),
(112, 'Kutaisi-Prometheus-caves', '', 'Экскурсия-в-Кутаиси-и-Пещеру-Прометея', NULL, NULL, NULL, NULL, NULL),
(113, 'Tour-to-Kazbegi', '', 'Тур-в-Казбеги', NULL, NULL, NULL, NULL, NULL),
(114, 'New-tour', '', NULL, NULL, NULL, NULL, NULL, NULL),
(115, 'ytrfhgcb', '', NULL, NULL, NULL, NULL, NULL, NULL),
(116, 'Gallery', 'Galeri', 'Галерея', NULL, NULL, NULL, NULL, NULL),
(117, 'Events-2017-08-01', 'Etkinlikler-2017-08-01', 'Мероприятия-2017-08-01', NULL, NULL, NULL, NULL, NULL),
(118, 'Events-2017-08-01', 'Etkinlikler-2017-08-01', 'Мероприятия-2017-08-01', NULL, NULL, NULL, NULL, NULL),
(119, 'review', '', NULL, NULL, NULL, NULL, NULL, NULL),
(120, 'Narikala-Fortress', '', NULL, NULL, NULL, NULL, NULL, NULL),
(121, 'Best-places-of-Georgia-to-visit-in-winter', '', NULL, NULL, NULL, NULL, NULL, NULL),
(122, 'Tour-to-Kakheti-Sighnaghi-Bodbe-Monastery-Holy-spring-St-Nino', '', 'Однонеяная-Экскурсия-в-Кахети', NULL, NULL, NULL, NULL, NULL),
(123, 'Tbilisi-Full-Day-Tour', '', 'Однодневная-экскурсия-по-Тбилиси', NULL, NULL, NULL, NULL, NULL),
(124, 'Private-walking-tour-of-Tbilisi', '', 'Индивидуальная-пешая-экскурсия-по-Тбилиси', NULL, NULL, NULL, NULL, NULL),
(125, 'Testhgsdjhsdvcnxdv', '', NULL, NULL, NULL, NULL, NULL, NULL),
(126, 'Transfers-in-Georgia', '', 'Трансферы-по-Грузии', NULL, NULL, NULL, NULL, NULL),
(127, 'One-day-shopping-tour-in-Tbilisi', '', NULL, NULL, NULL, NULL, NULL, NULL),
(128, 'payment-test', '', NULL, NULL, NULL, NULL, NULL, NULL),
(129, 'Payment_2', '', NULL, NULL, NULL, NULL, NULL, NULL),
(130, 'Test-purchase', '', NULL, NULL, NULL, NULL, NULL, NULL),
(131, 'luikhgjn', '', NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `country`
--

CREATE TABLE IF NOT EXISTS `country` (
  `id` int(3) NOT NULL AUTO_INCREMENT,
  `country_code` varchar(3) DEFAULT NULL,
  `country_name` varchar(100) DEFAULT NULL,
  KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=493 ;

--
-- Dumping data for table `country`
--

INSERT INTO `country` (`id`, `country_code`, `country_name`) VALUES
(247, 'AF', 'Afghanistan'),
(248, 'AL', 'Albania'),
(249, 'DZ', 'Algeria'),
(250, 'DS', 'American Samoa'),
(251, 'AD', 'Andorra'),
(252, 'AO', 'Angola'),
(253, 'AI', 'Anguilla'),
(254, 'AQ', 'Antarctica'),
(255, 'AG', 'Antigua and Barbuda'),
(256, 'AR', 'Argentina'),
(257, 'AM', 'Armenia'),
(258, 'AW', 'Aruba'),
(259, 'AU', 'Australia'),
(260, 'AT', 'Austria'),
(261, 'AZ', 'Azerbaijan'),
(262, 'BS', 'Bahamas'),
(263, 'BH', 'Bahrain'),
(264, 'BD', 'Bangladesh'),
(265, 'BB', 'Barbados'),
(266, 'BY', 'Belarus'),
(267, 'BE', 'Belgium'),
(268, 'BZ', 'Belize'),
(269, 'BJ', 'Benin'),
(270, 'BM', 'Bermuda'),
(271, 'BT', 'Bhutan'),
(272, 'BO', 'Bolivia'),
(273, 'BA', 'Bosnia and Herzegovina'),
(274, 'BW', 'Botswana'),
(275, 'BV', 'Bouvet Island'),
(276, 'BR', 'Brazil'),
(277, 'IO', 'British Indian Ocean Territory'),
(278, 'BN', 'Brunei Darussalam'),
(279, 'BG', 'Bulgaria'),
(280, 'BF', 'Burkina Faso'),
(281, 'BI', 'Burundi'),
(282, 'KH', 'Cambodia'),
(283, 'CM', 'Cameroon'),
(284, 'CA', 'Canada'),
(285, 'CV', 'Cape Verde'),
(286, 'KY', 'Cayman Islands'),
(287, 'CF', 'Central African Republic'),
(288, 'TD', 'Chad'),
(289, 'CL', 'Chile'),
(290, 'CN', 'China'),
(291, 'CX', 'Christmas Island'),
(292, 'CC', 'Cocos (Keeling) Islands'),
(293, 'CO', 'Colombia'),
(294, 'KM', 'Comoros'),
(295, 'CG', 'Congo'),
(296, 'CK', 'Cook Islands'),
(297, 'CR', 'Costa Rica'),
(298, 'HR', 'Croatia (Hrvatska)'),
(299, 'CU', 'Cuba'),
(300, 'CY', 'Cyprus'),
(301, 'CZ', 'Czech Republic'),
(302, 'DK', 'Denmark'),
(303, 'DJ', 'Djibouti'),
(304, 'DM', 'Dominica'),
(305, 'DO', 'Dominican Republic'),
(306, 'TP', 'East Timor'),
(307, 'EC', 'Ecuador'),
(308, 'EG', 'Egypt'),
(309, 'SV', 'El Salvador'),
(310, 'GQ', 'Equatorial Guinea'),
(311, 'ER', 'Eritrea'),
(312, 'EE', 'Estonia'),
(313, 'ET', 'Ethiopia'),
(314, 'FK', 'Falkland Islands (Malvinas)'),
(315, 'FO', 'Faroe Islands'),
(316, 'FJ', 'Fiji'),
(317, 'FI', 'Finland'),
(318, 'FR', 'France'),
(319, 'FX', 'France, Metropolitan'),
(320, 'GF', 'French Guiana'),
(321, 'PF', 'French Polynesia'),
(322, 'TF', 'French Southern Territories'),
(323, 'GA', 'Gabon'),
(324, 'GM', 'Gambia'),
(325, 'GE', 'Georgia'),
(326, 'DE', 'Germany'),
(327, 'GH', 'Ghana'),
(328, 'GI', 'Gibraltar'),
(329, 'GK', 'Guernsey'),
(330, 'GR', 'Greece'),
(331, 'GL', 'Greenland'),
(332, 'GD', 'Grenada'),
(333, 'GP', 'Guadeloupe'),
(334, 'GU', 'Guam'),
(335, 'GT', 'Guatemala'),
(336, 'GN', 'Guinea'),
(337, 'GW', 'Guinea-Bissau'),
(338, 'GY', 'Guyana'),
(339, 'HT', 'Haiti'),
(340, 'HM', 'Heard and Mc Donald Islands'),
(341, 'HN', 'Honduras'),
(342, 'HK', 'Hong Kong'),
(343, 'HU', 'Hungary'),
(344, 'IS', 'Iceland'),
(345, 'IN', 'India'),
(346, 'IM', 'Isle of Man'),
(347, 'ID', 'Indonesia'),
(348, 'IR', 'Iran (Islamic Republic of)'),
(349, 'IQ', 'Iraq'),
(350, 'IE', 'Ireland'),
(351, 'IL', 'Israel'),
(352, 'IT', 'Italy'),
(353, 'CI', 'Ivory Coast'),
(354, 'JE', 'Jersey'),
(355, 'JM', 'Jamaica'),
(356, 'JP', 'Japan'),
(357, 'JO', 'Jordan'),
(358, 'KZ', 'Kazakhstan'),
(359, 'KE', 'Kenya'),
(360, 'KI', 'Kiribati'),
(361, 'KP', 'Korea, Democratic People''s Republic of'),
(362, 'KR', 'Korea, Republic of'),
(363, 'XK', 'Kosovo'),
(364, 'KW', 'Kuwait'),
(365, 'KG', 'Kyrgyzstan'),
(366, 'LA', 'Lao People''s Democratic Republic'),
(367, 'LV', 'Latvia'),
(368, 'LB', 'Lebanon'),
(369, 'LS', 'Lesotho'),
(370, 'LR', 'Liberia'),
(371, 'LY', 'Libyan Arab Jamahiriya'),
(372, 'LI', 'Liechtenstein'),
(373, 'LT', 'Lithuania'),
(374, 'LU', 'Luxembourg'),
(375, 'MO', 'Macau'),
(376, 'MK', 'Macedonia'),
(377, 'MG', 'Madagascar'),
(378, 'MW', 'Malawi'),
(379, 'MY', 'Malaysia'),
(380, 'MV', 'Maldives'),
(381, 'ML', 'Mali'),
(382, 'MT', 'Malta'),
(383, 'MH', 'Marshall Islands'),
(384, 'MQ', 'Martinique'),
(385, 'MR', 'Mauritania'),
(386, 'MU', 'Mauritius'),
(387, 'TY', 'Mayotte'),
(388, 'MX', 'Mexico'),
(389, 'FM', 'Micronesia, Federated States of'),
(390, 'MD', 'Moldova, Republic of'),
(391, 'MC', 'Monaco'),
(392, 'MN', 'Mongolia'),
(393, 'ME', 'Montenegro'),
(394, 'MS', 'Montserrat'),
(395, 'MA', 'Morocco'),
(396, 'MZ', 'Mozambique'),
(397, 'MM', 'Myanmar'),
(398, 'NA', 'Namibia'),
(399, 'NR', 'Nauru'),
(400, 'NP', 'Nepal'),
(401, 'NL', 'Netherlands'),
(402, 'AN', 'Netherlands Antilles'),
(403, 'NC', 'New Caledonia'),
(404, 'NZ', 'New Zealand'),
(405, 'NI', 'Nicaragua'),
(406, 'NE', 'Niger'),
(407, 'NG', 'Nigeria'),
(408, 'NU', 'Niue'),
(409, 'NF', 'Norfolk Island'),
(410, 'MP', 'Northern Mariana Islands'),
(411, 'NO', 'Norway'),
(412, 'OM', 'Oman'),
(413, 'PK', 'Pakistan'),
(414, 'PW', 'Palau'),
(415, 'PS', 'Palestine'),
(416, 'PA', 'Panama'),
(417, 'PG', 'Papua New Guinea'),
(418, 'PY', 'Paraguay'),
(419, 'PE', 'Peru'),
(420, 'PH', 'Philippines'),
(421, 'PN', 'Pitcairn'),
(422, 'PL', 'Poland'),
(423, 'PT', 'Portugal'),
(424, 'PR', 'Puerto Rico'),
(425, 'QA', 'Qatar'),
(426, 'RE', 'Reunion'),
(427, 'RO', 'Romania'),
(428, 'RU', 'Russian Federation'),
(429, 'RW', 'Rwanda'),
(430, 'KN', 'Saint Kitts and Nevis'),
(431, 'LC', 'Saint Lucia'),
(432, 'VC', 'Saint Vincent and the Grenadines'),
(433, 'WS', 'Samoa'),
(434, 'SM', 'San Marino'),
(435, 'ST', 'Sao Tome and Principe'),
(436, 'SA', 'Saudi Arabia'),
(437, 'SN', 'Senegal'),
(438, 'RS', 'Serbia'),
(439, 'SC', 'Seychelles'),
(440, 'SL', 'Sierra Leone'),
(441, 'SG', 'Singapore'),
(442, 'SK', 'Slovakia'),
(443, 'SI', 'Slovenia'),
(444, 'SB', 'Solomon Islands'),
(445, 'SO', 'Somalia'),
(446, 'ZA', 'South Africa'),
(447, 'GS', 'South Georgia South Sandwich Islands'),
(448, 'ES', 'Spain'),
(449, 'LK', 'Sri Lanka'),
(450, 'SH', 'St. Helena'),
(451, 'PM', 'St. Pierre and Miquelon'),
(452, 'SD', 'Sudan'),
(453, 'SR', 'Suriname'),
(454, 'SJ', 'Svalbard and Jan Mayen Islands'),
(455, 'SZ', 'Swaziland'),
(456, 'SE', 'Sweden'),
(457, 'CH', 'Switzerland'),
(458, 'SY', 'Syrian Arab Republic'),
(459, 'TW', 'Taiwan'),
(460, 'TJ', 'Tajikistan'),
(461, 'TZ', 'Tanzania, United Republic of'),
(462, 'TH', 'Thailand'),
(463, 'TG', 'Togo'),
(464, 'TK', 'Tokelau'),
(465, 'TO', 'Tonga'),
(466, 'TT', 'Trinidad and Tobago'),
(467, 'TN', 'Tunisia'),
(468, 'TR', 'Turkey'),
(469, 'TM', 'Turkmenistan'),
(470, 'TC', 'Turks and Caicos Islands'),
(471, 'TV', 'Tuvalu'),
(472, 'UG', 'Uganda'),
(473, 'UA', 'Ukraine'),
(474, 'AE', 'United Arab Emirates'),
(475, 'GB', 'United Kingdom'),
(476, 'US', 'United States'),
(477, 'UM', 'United States minor outlying islands'),
(478, 'UY', 'Uruguay'),
(479, 'UZ', 'Uzbekistan'),
(480, 'VU', 'Vanuatu'),
(481, 'VA', 'Vatican City State'),
(482, 'VE', 'Venezuela'),
(483, 'VN', 'Vietnam'),
(484, 'VG', 'Virgin Islands (British)'),
(485, 'VI', 'Virgin Islands (U.S.)'),
(486, 'WF', 'Wallis and Futuna Islands'),
(487, 'EH', 'Western Sahara'),
(488, 'YE', 'Yemen'),
(489, 'YU', 'Yugoslavia'),
(490, 'ZR', 'Zaire'),
(491, 'ZM', 'Zambia'),
(492, 'ZW', 'Zimbabwe');

-- --------------------------------------------------------

--
-- Table structure for table `currency_rate`
--

CREATE TABLE IF NOT EXISTS `currency_rate` (
  `GEL` varchar(100) NOT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8;

--
-- Dumping data for table `currency_rate`
--

INSERT INTO `currency_rate` (`GEL`) VALUES
('2.4');

-- --------------------------------------------------------

--
-- Table structure for table `customer`
--

CREATE TABLE IF NOT EXISTS `customer` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `fb_id` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(100) NOT NULL,
  `find` text NOT NULL,
  `country_id` int(3) DEFAULT NULL,
  `reg_date` datetime DEFAULT NULL,
  KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=310 ;



-- --------------------------------------------------------

--
-- Table structure for table `customer_status`
--

CREATE TABLE IF NOT EXISTS `customer_status` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `event_id` int(5) DEFAULT NULL,
  `customer_id` int(5) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=347 ;

--
-- Dumping data for table `customer_status`
--


-- --------------------------------------------------------

CREATE TABLE IF NOT EXISTS `date` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `start_date` date DEFAULT NULL,
  `start_time` time DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `client_id` varchar(255) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=34 ;

--
-- Dumping data for table `date`
--

INSERT INTO `date` (`id`, `start_date`, `start_time`, `end_date`, `end_time`, `client_id`, `status`) VALUES
(3, '2017-01-08', '01:00:00', '2017-01-08', '01:30:00', '37', 2),
(4, NULL, NULL, NULL, NULL, '38', NULL),
(5, '2017-01-19', '20:00:00', '2017-01-19', '23:00:00', '39', 3),
(6, '2017-01-10', '11:00:00', '2017-08-31', '14:00:00', '40', 2),
(7, '2017-01-16', '15:00:00', '2017-01-16', '17:00:00', '41', 1),
(8, '2017-01-19', '22:00:00', '2017-01-19', '01:00:00', '45', 1),
(9, '2017-01-20', '22:00:00', '2017-01-21', '01:00:00', '46', 1),
(10, '2017-01-19', '20:00:00', '2017-01-19', '23:30:00', '47', 1),
(11, '2017-01-19', '21:00:00', '2017-01-19', '01:00:00', '48', 1),
(12, '2017-01-20', '21:00:00', '2017-01-21', '12:00:00', '49', 1),
(13, '2017-01-29', '19:00:00', '2017-01-29', '22:00:00', '50', 1),
(14, '2017-01-20', '23:00:00', '2017-01-20', '23:30:00', '51', 1),
(15, '2017-01-19', '21:00:00', '2017-01-19', '23:30:00', '52', 1),
(16, '2017-01-22', '20:00:00', '2017-01-22', '23:30:00', '54', 3),
(17, '2017-01-28', '04:52:51', NULL, NULL, '57', 1),
(18, '2017-01-28', '04:56:43', '2017-02-27', '06:14:23', '58', 1),
(19, '2017-01-28', '05:02:22', '2017-02-27', '06:16:27', '59', 1),
(20, '2017-01-28', '05:08:36', NULL, NULL, '60', 1),
(21, '2017-01-28', '05:44:39', '2017-02-27', '05:47:31', '61', 1),
(22, '2017-01-30', '03:19:39', NULL, NULL, '62', 1),
(23, '2017-02-01', '04:45:19', '2017-03-03', '05:06:44', '64', 1),
(24, '2017-02-05', '08:11:58', NULL, NULL, '66', 1),
(25, '2017-02-13', '01:10:48', '2017-03-15', '01:10:48', '67', 1),
(26, '2017-02-15', '06:29:09', '2017-03-17', '06:29:09', '69', 1),
(27, '2017-02-15', '06:53:08', '2017-03-17', '06:53:08', '70', 1),
(28, '2017-02-15', '07:02:43', '2017-03-17', '07:02:43', '71', 1),
(29, NULL, NULL, NULL, NULL, '95', 0),
(30, '2017-04-28', '16:00:00', '2017-05-01', '02:00:00', '95', 1),
(31, '2017-04-29', '16:00:00', '2017-05-01', '02:00:00', '95', 1),
(32, '2017-04-30', '16:00:00', '2017-05-01', '02:00:00', '95', 1),
(33, '2017-05-01', '16:00:00', '2017-05-01', '02:00:00', '95', 1);

-- --------------------------------------------------------

--
-- Table structure for table `edit_lang`
--

CREATE TABLE IF NOT EXISTS `edit_lang` (
  `order` int(10) NOT NULL AUTO_INCREMENT,
  `id` text,
  `en` text,
  `it` text NOT NULL,
  `fr` text NOT NULL,
  `de` text NOT NULL,
  `ar` text NOT NULL,
  `ka` text NOT NULL,
  `tr` text NOT NULL,
  `ru` text NOT NULL,
  PRIMARY KEY (`order`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=533 ;

--
-- Dumping data for table `edit_lang`
--

INSERT INTO `edit_lang` (`order`, `id`, `en`, `it`, `fr`, `de`, `ar`, `ka`, `tr`, `ru`) VALUES
(1, 'included', 'What‘s included?', 'Che cosa &egrave; incluso?', '', 'Was schliesst das Program in sich ein?', '', '', 'Dahil olan şeyler', 'Что включено?'),
(2, 'free_wine', 'FREE wine', 'Vino GRATIS', '', 'KOSTENLOSER Wein', '', '', '&Uuml;cretsiz şarap', 'Бесплатное вино'),
(3, 'free_wifi_1', 'FREE wifi', 'Wi-fi Gratis', '', 'KOSTENLOSES WLAN', '', '', '&Uuml;cretsiz wifi', 'Бесплатный вай-фай'),
(4, 'free_drone', 'Free drone photo and video (on request in advance)', 'Video e foto riprese dal Drone GRATIS (da richiedere anticipatamente)', '', 'Kostenlose Drohnenfotos und Videos ( bitte im Voraus bestellen)', '', '', '', 'Бесплатные фото и видео с дрона (по предварительному запросу)'),
(5, 'please_complete', 'Please complete or fix all required sections (marked in red).', 'Per favore riempite tutti i campi sottolineati in rosso per completare la registrazione', '', 'Bitte f&uuml;llen Sie aus oder korrigieren Sie die notwendige Abschnitte (in rot angestrichen)', '', '', 'Lütfen tüm zorunlu alanları (kırmızı renkli) doldurun veya düzenleyin.', 'Заполните или внесите исправления во все необходимые разделы (отмеченные красным цветом).'),
(6, 'thank_you_dear', 'Thank you', 'Grazie', '', 'Danke', '', '', '', 'Спасибо'),
(7, 'friend', 'friend', 'amico', '', 'Freund', '', '', '', 'друг'),
(8, 'download_second', 'Your photo will be downloaded in a few seconds. ', 'La vostra fotografia verr&agrave; caricata tra qualche secondo', '', 'Ihr Foto wird in ein paar Sekunden heruntergeladen', '', '', '', 'Ваша фотография будет загружена в течении нескольких секунд.'),
(9, 'second_review', 'Please take a few more seconds to review us!', 'Vi chiediamo il favore di usare qualche minuto del vostro tempo per scrivere una recensione!', '', 'Bitte nehmen Sie ein  bischen Zeit, um uns zu beurteilen', '', '', '', 'Пожалуйста, уделите несколько секунд написав отзыв о нас!'),
(10, 'review_helps_1', 'Your review helps other travelers', 'La vostra recensione sar&agrave; utile per gli altri viaggiatori', '', 'Ihre Bewertung wird anderen Reisenden behilflich', '', '', '', 'Ваш отзыв поможет другим путешественникам'),
(11, 'review_helps_2', 'Your review helps us', 'La vostra recensione &egrave; utile per noi', '', 'Ihre Bewertung wird uns behilflich', '', '', '', 'Ваш отзыв поможет нам'),
(12, 'click_to_review', 'Click on me to review', 'Cliccami per lasciare una recensione', '', 'Bitte klicken Sie auf mich, um zu beurteilen', '', '', '', 'Нажмите на меня для отзыва'),
(13, 'dont_review', 'Don''t review', 'Non recensire', '', 'Nicht beurteilen', '', '', '', 'Не оставлять отзыв'),
(14, 'tips_1', 'Tips', 'Suggerimenti', '', 'Trinkgeld', '', '', '', 'Зачем?'),
(15, 'download', 'Download', 'Scarica', '', 'Herunterladen', '', '', '', 'Скачать'),
(16, 'load_more', 'Load more', 'Carica di pi&ugrave;', '', 'Mehr herunterladen', '', '', '', 'Загрузить еще'),
(17, 'click_zoom', 'Click to zoom', 'Clicca per zommare', '', 'Klicken Sie bitte, um zu vergr&ouml;&szlig;ern', '', '', '', 'Увеличить'),
(18, 'gallery', 'Gallery', 'Galleria', '', 'Galerie', '', '', '', 'Галерея'),
(19, 'photo_day', 'Photo of the day', 'Foto del giorno', '', 'Das Foto von heute', '', '', '', 'Фотография дня'),
(20, 'click_to_download', 'Click on the photo and download this and other high quality photos of the tour with You from our gallery.', 'Clicca sulla foto per scaricare questa e altre immagini in alt&agrave; qualit&agrave; scattate durante il tour', '', 'Klicken Sie bitte auf das Foto und laden Sie dieses und andere Photos von der besten Qualit&auml;t von der Stadtf&uuml;hrung mit Ihnen aus unserer Galerie herunter.', '', '', '', 'Нажмите на фотографию и скачайте эту и другие фотографии с Вашего тура в высоком качестве из нашей галереи.'),
(21, 'awesome_photos', 'Awesome photos of our awesome guests!', 'Foto meravigliose dei nostri meravigliosi ospiti!', '', 'Gro&szlig;artige Fotos von unseren gro&szlig;artigen G&auml;sten!', '', '', '', 'Прекрасные фотки прекрасных гостей!'),
(22, 'confirmation_registration', 'Confirmation of your registration', 'La vostra registrazione &egrave; confermata', '', 'Best&auml;tigung Ihrer Anmeldung', '', '', '', 'Подтверждение регистрации на тур'),
(23, 'free_tour_address', 'For details about the meeting point, please click on the link below.', 'Cliccate sul link sotto per avere maggiori informazioni sul punto d&#039;incontro', '', 'F&uuml;r die ausf&uuml;hrlichen Informationen &uuml;ber den Treffpunkt klicken Sie bitte auf den Link unten.', '', '', '', 'Для подробной информации о место встречи, пожалуйста, перейдите по ссылке ниже.'),
(24, 'narikala_fortress_desc', 'Narikala is one of the main places we show our guests during Free city tour. Read more about Narikala!', 'Narikala &egrave; una dei luoghi che mostriamo ai nostri ospiti durante il tour. Per saperne di pi&ugrave;.', '', 'Narikala ist eine der Sehensw&uuml;rdigkeiten, die w&auml;hrend der kostenlosen Stadtf&uuml;hrung unseren G&auml;sten gezeigt wird. Mehr &uuml;ber Narikala lesen!', '', '', 'Narikala kalesi Tiflis Ücretsiz Turunun misafirlerine gösterilecek ana mekanlardan biridir. Narikala Kalesi hakkında daha fazla bilgi alın!', 'Нарикала одно из основных достопримичательностей мы показываем нашим гостям во времия БЕСПЛАТНОЙ пешей экскурсии по Тбилиси. Прочитаете историю крепости в нашем блогпосте!'),
(25, 'sulfur_baths_desc', 'n', 'n', '', 'n', '', '', 'n', 'n'),
(26, 'juma_mosque_desc', 'n', 'n', '', 'n', '', '', 'n', 'n'),
(27, 'come_in_advance', 'If you did not have a chance to book online please come to the meeting point ten minutes earlier.', 'Se non hai avuto la possibilit&agrave; di iscriverti al tour, presentati al punto di incontro dieci minuti in anticipo', '', 'Wenn Sie keine M&ouml;glichkeit haben, die Stadtf&uuml;hrung online zu buchen, kommen Sie bitte zum Treffpunkt zehn Minuten fr&uuml;her.', '', '', '', 'Если у вас не было возможности забронировать онлайн, пожалуйста, приходите на место встречи на десять минут заранее.'),
(28, 'share', 'Share', 'Condividi', '', 'Teilen', '', '', '', 'Поделиться'),
(29, 'transport', 'Transport', 'Trasporti', '', 'Verkehrsmittel', '', '', 'Ulaşım', 'Транспорт'),
(30, 'nightlife', 'Nightlife', 'Vita notturna', '', 'Nachtleben', '', '', '', 'Где потусить'),
(31, 'drinks', 'Drinks', 'Bevande', '', 'Getr&auml;nke', '', '', '', 'Напитки'),
(32, 'restaurants_cafes', 'Restaurants/Cafes', 'Ristoranti e bar', '', 'Restaurants/Cafes', '', '', '', 'Рестораны/Кафе'),
(33, 'restaurants', 'Restaurants', 'Ristoranti', '', 'Restaurants', '', '', '', 'Рестораны'),
(34, 'cafes', 'Cafes', 'Bar', '', 'Cafes', '', '', '', 'Кафе'),
(35, 'food', 'Food', 'Cibo', '', 'Essen', '', '', '', 'Еда'),
(36, 'r_w_competition', 'Review writing competition', 'Concorso sulle recensioni', '', 'Ein Preisausschreiben beurteilen', '', '', '', ''),
(37, 'review_to_win', 'Review to win', 'Lascia una recensione per vincere', '', 'Beurteilen um zu gewinnen', '', '', '', ''),
(38, 'copy_and_paste_your_review', 'Copy and paste your review here', 'Incolla la tua recensione qui', '', 'Die Bewertung kopieren und einf&uuml;gen', '', '', '', ''),
(39, 'wrong_link', 'Please make sure you added a valid link of contest!', 'Controlla di aver lasciato un link valido per partecipare al concorso', '', 'Bitte vergewissern Sie sich, dass Sie einen g&uuml;ltigen Link des Wettbewerbs hinzugef&uuml;gt haben!', '', '', '', ''),
(40, 'not_loged_in', 'You are not loged in!', 'Non sei registrato', '', 'Sie sind nicht eingeloggt!', '', '', '', ''),
(41, 'not_authorized', 'not_authorized', 'Non sei autorizzato', '', 'nicht_bevollm&auml;chtigt', '', '', '', ''),
(42, 'title_of_review', 'Title of review *', 'Titolo della recensione *', '', 'Titel der Bewertung*', '', '', '', ''),
(43, 'human_verification', 'Please verify that you are human!', 'Verifica che sei un umano', '', 'Bitte &uuml;berpr&uuml;fen Sie, ob Sie menschlich sind!', '', '', '', ''),
(44, 'max_img_siz', 'Maximum allowed image size is', 'Dimensione massima dell&#039;immagine consentita', '', 'Die maximal zul&auml;ssige Bildgr&ouml;&szlig;e ist', '', '', '', ''),
(45, 'allowed_img_formats', 'Allowed image formats are', 'Formati ammessi:', '', 'Die zul&auml;ssigen Bildformate sind', '', '', '', ''),
(46, 'contest_registration', 'Contest registration', 'Iscrizione al concorso', '', 'Wettbewerbregistrierung', '', '', '', ''),
(47, 'new_registration', 'New registration', 'Nuova iscrizione', '', 'Neue Registrierung', '', '', '', ''),
(48, 'click_to_confirm', 'For confirmation click on this link', 'Per la conferma segui questo link', '', 'F&uuml;r Best&auml;tigung klicken Sie bitte auf diesen Link.', '', '', '', ''),
(49, 'confirm', 'Confirm', 'Conferma', '', 'Best&auml;tigt', '', '', '', ''),
(50, 'deny', 'Deny', 'Rifiuta', '', 'Abgelehnt', '', '', '', ''),
(51, 'vote_for', 'Vote for', 'Vota', '', 'Stimmen Sie f&uuml;r', '', '', '', ''),
(52, 'read_review', 'Read the review!', 'Leggi la recensione', '', 'Die Bewertung lesen!', '', '', '', ''),
(53, 'by', 'By', 'Verso le', '', 'Von', '', '', '', ''),
(54, 'fb_login', 'Log in to Tbilisi Free Tours with Facebook', 'Entra in Tbilisi Free Tour da Facebook: //tbilisifreetours.com/k!', '', '&Uuml;ber Facebook in Tbilisi Free Tours einloggen', '', '', '', ''),
(55, 'fb_signin', 'Sign in to Tbilisi Free Tours with Facebook!', 'Registrati a Tbilisi Free Tours con Facebook', '', '&Uuml;ber Facebook in Tbilisi Free Tours anmelden!', '', '', '', ''),
(56, 'vote_reg', 'Once you are logged in your vote will be registered for ', 'Una volta che sarai entrato sarai registrato per', '', 'Nach Ihrer Anmeldung wird Ihre Bewertung registriert', '', '', '', ''),
(57, 'vote_regS', 'Once you are signed in your vote will be registered for ', 'Una volta che sarai entrato il tuo voto verr&agrave; registrato per', '', 'Nach Ihrer Anmeldung wird Ihre Bewertung registriert', '', '', '', ''),
(58, 'log_in', 'Log in', 'Log in', '', 'Anmelden', '', '', '', ''),
(59, 'sign_in', 'Sign in', 'Entra', '', 'Anmelden', '', '', '', ''),
(60, 'great_to_see', 'Great to see you again', 'Siamo felici di rivederti', '', 'Wir freuen uns Sie wieder zu sehen', '', '', '', ''),
(61, 'hi', 'Hi', 'Ciao', '', 'Hallo', '', '', '', ''),
(62, 'help', 'Help', 'Aiuto', '', 'Hilfe', '', '', '', ''),
(63, 'to_win_the_contest', 'to win the contest', 'Per vincere il concorso', '', 'Der Wettbewerb gewinnen', '', '', '', ''),
(64, 'like_and_share', 'Like and share this page', 'Metti mi piace e condividi questa pagina', '', 'Mit &quot;Gef&auml;llt mir&quot; markieren und teilen', '', '', '', ''),
(65, 'more_visites', 'Let more people visit it', 'Permetti ad un maggior numero di persone di visitarci', '', 'Lassen Sie mehr Leute diese Internetseite besuchen', '', '', '', ''),
(66, 'as_visits', 'As one visits the page he/she votes for', 'Quando qualcuno visita questa pagina vota per', '', 'Nach dem Besuch dieser Seite k&ouml;nnen Sie beurteilen', '', '', '', ''),
(67, 'increasing', 'increasing chances for', 'Aumentando le possibilit&agrave; di', '', 'Steigende Chancen f&uuml;r', '', '', '', ''),
(68, 'thank_you_vote', 'Thank you for voting', 'Grazie per aver votato', '', 'Vielen Dank f&uuml;r Ihre Bewertung', '', '', '', ''),
(69, 'great_help', 'it''s a great help', 'Ci hai aiutati', '', 'Das ist eine gro&szlig;e Hilfe', '', '', '', ''),
(70, 'do_more', 'but you can do more for ', 'ma puoi fare di pi&ugrave; per', '', 'Aber Sie k&ouml;nnen mehr tun', '', '', '', ''),
(71, 'has', 'has', 'ha', '', 'hat', '', '', '', ''),
(72, 'votes', 'votes', 'voti', '', 'Stimmen', '', '', '', ''),
(73, 'you_have_already_registered_with_email', 'You have already registered with email', 'Sei gi&agrave; registrato con la email', '', 'Sie sind schon mit Ihrer E-Mail Adresse registriert', '', '', '', ''),
(74, 'send_confirmation_message', 'We will send you a confirmation message in a few hours. ', 'Ti manderemo un messaggio di conferma tra poche ore', '', 'Die Best&auml;tigungsnachricht erhalten Sie in wenigen Stunden.', '', '', '', ''),
(75, 'confirmation_contest_registration', 'Confirmation of contest registration', 'Conferma dell&#039;iscrizione al concorso', '', 'Best&auml;tigung der Wettbewerbanmeldung', '', '', '', ''),
(76, 'tft_team', 'Free Private Tour of Tbilisi team', 'La squadra di Tbilisi Free Tours', '', 'das Team von Free Tbilisi Tour', '', '', '', 'Команда Бесплатный обзорный тур в Тбилиси'),
(77, 'approved_1', 'We are happy to inform you that your request for participation in ', 'Siamo felici di informarti che la tua richiesta di partecipazione a', '', 'Wir freuen uns, Ihnen mitteilen zu k&ouml;nnen, dass Ihre Anfrage f&uuml;r Teilnahme an', '', '', '', ''),
(78, 'approved_2', 'competition has been approved.', 'l concorso &egrave; stata approvata', '', 'Der Wettbewrb ist best&auml;tigt.', '', '', '', ''),
(79, 'review_to_win_url', 'Review-to-Win', 'Recensici-per-vincere', '', 'Bewerten Sie, um zu gewinnen', '', '', '', ''),
(80, 'go_link_start_contest', 'Go by the link below to start the contest.', 'Clicca il link sotto per iniziare il concorso', '', 'gehen Sie auf den Link unten , um den Wettbewerb zu beginnen', '', '', '', ''),
(81, 'have_days_participation', 'As you start the contest you will have 30 days of participation period.', 'Una volta iniziato il concorso ne farai parte per un periodo di trenta giorni', '', 'Wenn Sie  mit dem Wettbewerb anfangen, haben Sie 30 Tage Teilnahmezeit.', '', '', '', ''),
(82, 'click_to_start', 'Click to start!', 'Clicca per iniziare', '', 'Klicken Sie, um zu starten!', '', '', '', ''),
(83, 'details_rules_win_contest', 'More details about the rules and how to win the contest you can find by clicking the link ''how it works'' below.', 'Per avere maggiori informazioni sulle regole e su come vincere il concorso clicca il link &#039;come funziona&#039;', '', 'Einzelheiten &uuml;ber die Regeln und wie man den Wettbewerb gewinnen kann erfahren Sie, wenn Sie auf den Link unten &quot;Wie das funktioniert&quot;  klicken.', '', '', '', ''),
(84, 'how_it_works_url', 'How-it-works', 'Come-funziona', '', 'Wie das funktioniert', '', '', '', ''),
(85, 'how_it_works', 'How it works', 'Come-funziona', '', 'Wie das funktioniert', '', '', '', ''),
(86, 'best_tours_with_us', 'Best tours with us!', 'I tour migliori sono i nostri!', '', 'Die besten Stadtf&uuml;hrungen mit uns!', '', '', '', 'Лучшие туры с нам'),
(87, 'wish_good_luck', 'We wish you good luck ', 'Buona fortuna', '', 'Wir w&uuml;nschen Ihnen viel Gl&uuml;ck', '', '', '', ''),
(88, 'make_best_win', 'Make your best to win', 'Impegnati al massimo per vincere', '', 'Tun Sie Ihr Bestes, um zu gewinnen', '', '', '', ''),
(89, 'sincerely_yours', 'Sincerely yours,', 'Cordiali saluti,', '', 'Mit freundlichen Gr&uuml;&szlig;en,', '', '', '', 'С наилучшими пожеланиями,'),
(90, 'left_for', 'left for', 'per', '', '?', '', '', '', ''),
(91, 'left', 'left', 'lasciato', '', '?', '', '', '', ''),
(92, 'days', 'days', 'giorni', '', 'Tage', '', '', '', ''),
(93, 'review_of', 'Review of', 'Recensione di', '', 'Bewertung von', '', '', '', ''),
(94, 'available_for', 'is available for', '&egrave; disponibile per', '', 'ist ereichbar f&uuml;r', '', '', '', ''),
(95, 'great_job', 'Great job', 'Ottimo lavoro', '', 'gut getan', '', '', '', ''),
(96, 'welcome_your_page', 'Welcome to your page', 'Benvenuti nella nostra pagina', '', 'Herzlich willkommen auf Ihrer Seite', '', '', '', ''),
(97, 'invite_people_your_page', 'Invite people to your page by sharing and liking it on Facebook!', 'Invita le persone alla tua pagina condividendola e mettendo mi piace su Facebook', '', 'Laden Sie Freunde auf Ihre Internetseite ein, indem Sie diese in Facebook teilen und mit &quot;Gef&auml;llt mir&quot; markieren!', '', '', '', ''),
(98, 'people_vote_win_contest', 'Let more people vote for your comment to win the contest!', 'Consenti ad un numero maggiore di persone di votare per il tuo commento per vincere il concorso!', '', '', '', '', '', ''),
(99, 'specify_email', 'Specify your email so we can connect with you.', 'Scrivi la tua email per contattarti', '', '', '', '', '', ''),
(100, 'title_should_match', 'Title should match the same title of the review you have written on TripAdvisor, Google or Facebook!', 'Il titolo deve essere lo stesso di quello della recensione che hai lasciato su TripAdvisor, Google o Facebook!', '', '', '', '', '', ''),
(101, 'review_should_match', 'Review should match the one you have written on TripAdvisor, Google or Facebook.', 'La recensione deve essere uguale a quella che hai lasciato su TripAdvisor, Google o Facebook', '', '', '', '', '', ''),
(102, 'specify_review_platform', 'Please specify the platform you have written your review!', 'Per favore specifica la piattaforma dove hai lasciato la recensione!', '', '', '', '', '', ''),
(103, 'search_title', 'Type the title of review here!', '', '', '', '', '', '', ''),
(104, 'click_share', 'Click to share this post', '', '', '', '', '', '', ''),
(105, 'click_vote_for', 'Click on this post to vote for ', '', '', '', '', '', '', ''),
(106, 'by_attending', 'By attending our free city tour you will get not only positive emotions but chance to win the prize of Tbilisi Free Tours review competition! For more details please visit the link below.', '', '', '', '', '', 'Ücretsiz şehir turumuza katılarak sadece olumlu duygular değil, aynı zaman da Tbilisi Free Tours "yorum yazma" yarışmasının ödülünü kazanma şansınız olacak! Daha fazla bilgi için lütfen aşağıdaki bağlantıyı ziyaret edin.', 'Посещая наш бесплатный тур, вы получаете не только положительные эмоции, но шанс выиграть приз в конкурсе Tbilisi Free Tours. Для получения более подробной информации, пожалуйста, перейдите по ссылке ниже.'),
(107, 'contact_us', 'Contacts', '', '', '', '', '', 'Bize ulaşın', 'Свяжитесь с нами'),
(108, 'everybody_invited', 'Everybody is invited!', '', '', 'Alle werden eingeladen!', '', '', 'Herkes davetlidir!', 'Добро пожаловать!'),
(109, 'traveling_tbilisi', 'Are you traveling in Tbilisi?', '', '', '', '', '', '', ''),
(110, 'great_deal', 'We have a great deal for you.', '', '', '', '', '', '', ''),
(111, 'participate_win', 'Review us, win and ', '', '', '', '', '', '', ''),
(112, 'take_dollars', 'take 100 US Dollars ', '', '', '', '', '', '', ''),
(113, 'as_prize', 'as a prize', '', '', '', '', '', '', ''),
(114, 'how_participate', 'How to participate?', '', '', '', '', '', '', ''),
(115, 'Attend_city_tour', 'Attend to our free walking city tour.', '', '', '', '', '', '', ''),
(116, 'write_feelings_experience', 'Write a review about your feelings and experience regarding our attraction on ', '', '', '', '', '', '', ''),
(117, 'or', 'or', '', '', '', '', '', 'veya', 'или'),
(118, 'and', 'and', '', '', '', '', '', '', ''),
(119, 'fill_form_on', 'We will create a page for you on our platform where people can vote for your review. Here is an example: ', '', '', '', '', '', '', ''),
(120, 'generate_unique_webpage', 'It will generate a unique webpage for your comment.', '', '', '', '', '', '', ''),
(121, 'get_more_votes', 'Get more votes by inviting people to visit your page and win the contest!', '', '', '', '', '', '', ''),
(122, 'the_purpose_contest', 'The purpose of contest', '', '', '', '', '', '', ''),
(123, 'new_field_know_about_us', 'We want more people worldwide to know about us.', '', '', '', '', '', '', ''),
(124, 'spending_our_resources', 'Instead of spending our resources for advertisement on Google and Facebook we decided to organize the ''Review to win'' contest. We encourage more people to write real reviews about Tbilisi Free Tours on our social media accounts letting more people know about us.', '', '', '', '', '', '', ''),
(125, 'paying_to_giants', 'Thus rather than paying to the giants such as Google and Facebook we prefer to share our resources with travelers who visit Tbilisi and attend our free city tour.', '', '', '', '', '', '', ''),
(126, 'fill_and_submit', 'As we see your review at least on one of our social media accounts', '', '', '', '', '', '', ''),
(127, 'as_go_link', 'we will create a page for you on our platform where people can vote for your review. Than we will send the link of your page to you.', '', '', '', '', '', '', ''),
(128, 'for_voting_should_sign', 'For voting one should sign in to Tbilisi Free Tours with Facebook. The reason is to prevent voting for one comment several times from a Facebook account.', '', '', '', '', '', '', ''),
(129, 'note', 'Note', '', '', '', '', '', '', ''),
(130, 'your', 'Your', '', '', '', '', '', 'Sizin', 'Ваш'),
(131, 'after_30_will_closed', 'As we create the page it will be online for 30 days. Means you will have 30 days to get as much votes as you can to win the contest. For that you need to ask people to go to your page and vote for you.', '', '', '', '', '', '', ''),
(132, 'deadline', 'Deadline', '', '', '', '', '', '', ''),
(133, 'registration_deadline', 'The deadline for review is 8th of March (included). Winner will be announced on the 8th of April.', '', '', '', '', '', '', ''),
(134, 'participants_awarded', 'The participant whose review receives highest number of votes will be awarded by Tbilisi Free Tours.', '', '', '', '', '', '', ''),
(135, 'first_place', 'The winner will take', '', '', '', '', '', '', ''),
(136, 'us_dollars', 'US Dollars', '', '', '', '', '', 'Amerikan doları', 'Долларов США'),
(137, 'second_third_places', 'for the second and third places', '', '', '', '', '', '', ''),
(138, 'q_a', 'QA', '', '', '', '', '', '', ''),
(139, 'by_end_will_not_be_Georgia', 'By the end of contest I will not be in Georgia. How are you going to award me if I win?', '', '', '', '', '', '', ''),
(140, 'reward_in_us_currency', 'The main reason why our reward is in US currency is that the winner might not be in Georgia by the time of the end of contest. We will contact with winner and send the prize wherever he/she is.', '', '', '', '', '', '', ''),
(141, 'why_with_facebook', 'Why sign in to Tbilisi Free Tours with Facebook', '', '', '', '', '', '', ''),
(142, 'smart_vote_calculation', 'Our smart vote calculation system cooperates with Facebook in order to avoid voting multiple times for one comment from one Facebook account.', '', '', '', '', '', '', ''),
(143, 'facebook_essential', 'That is why signing in with Facebook is essential', '', '', '', '', '', '', ''),
(144, 'tft_policy', 'I have read the rules and agree with Tbilisi Free Tours policy.', '', '', '', '', '', '', ''),
(145, 'review_to_win_competition_url', 'Review-to-win-competition-by-Tbilisi-Free-Tours', '', '', '', '', '', '', ''),
(146, 'follow_score', 'To follow your score please visit the link below.', '', '', '', '', '', '', ''),
(147, 'contest_participants_url', 'Contest-Participants', '', '', '', '', '', '', ''),
(148, 'contest_participants', 'Contest Participants', '', '', '', '', '', '', ''),
(149, 'attend_to_our', 'Attend to our', '', '', '', '', '', '', ''),
(150, 'free_walking_city_tour', 'Free walking city tour', '', '', '', '', '', '', ''),
(151, 'review_writing_competition_by', 'Review writing competition by Tbilisi Free Tours', '', '', '', '', '', '', ''),
(152, 'attend_write_win', 'Attend to our Free walking city tour, write a review and win the contest!', '', '', '', '', '', '', ''),
(153, 'attend_write_win_100', 'Attend to our Free walking city tour, write a review and win 100 US Dollars!', '', '', '', '', '', '', ''),
(154, 'fb_lang', 'en_GB', '', '', '', '', '', 'tr_TR', 'ru_RU'),
(155, 'tbilisi_free_tours_description', 'Dear Tbilisi travelers! Join our free Tbilisi tour, have 3 hour of fun with amazing & friendly tour guides!', '', '', '', '', '', 'Eğlenceli, Muhteşem ve Ücretsiz! Tiflis"teki En iyi yürüyüş turu. Her gün sabah saat 11:00"de sizi bekliyoruz!', 'Дорогой гость! Начни путешествие по Грузии с нами. Насладись Тбилиси бесплатно с нашими веселыми и професиональными тур гидами!'),
(156, 'be_aware', 'Be aware about the best events in Tbilisi with us!', '', '', '', '', '', 'Tiflis"teki en iyi etkinlikler hakkında bizden okuyun!', 'Будьте в курсе про мероприятиях в Тбилиси с нами!'),
(157, 'find_address', 'Find address', '', '', '', '', '', 'Adresi bul', 'Найти адрес'),
(158, 'map', 'Map', '', '', '', '', '', 'Harita', 'Карта'),
(159, 'events', 'Events', '', '', '', '', '', 'Etkinlikler', 'Мероприятия'),
(160, 'fb_video', 'Video url for Facebook', '', '', '', '', '', 'Facebook için Video URL"si', 'Видеолинк для Facebook'),
(161, 'og_video', 'Video url for Facebook', '', '', '', '', '', 'Facebook için Video URL"si', 'Видеолинк для Facebook'),
(162, 'og_image', 'Image url for Facebook', '', '', '', '', '', 'Facebook için Resim URL"si', 'Линк изображения для Facebook'),
(163, 'og_site_name', 'Site name for Facebook', '', '', '', '', '', 'Facebook için site adı', 'Заглавие сайта для Facebook'),
(164, 'og_url', 'Url for Facebook', '', '', '', '', '', 'Facebook için Url', 'Веб-сайт для Facebook'),
(165, 'description', 'Description', '', '', '', '', '', 'Açıklama', 'Описание'),
(166, 'add_edit_meta_tags', 'Add/edit meta tags', '', '', '', '', '', 'Meta etiketleri ekle/düzenle', 'Добавить/редактировать мета-теги'),
(167, 'CST', 'Caucasus Standard Time', '', '', '', '', '', 'Kafkasya Standart Saati', 'Стандартное Кавказское время'),
(168, 'vents', 'vents/', '', '', '', '', '', 'nlemler/', 'ероприятия/'),
(169, 'want_unpublish', 'Do you really want to unpublish this page?', '', '', '', '', '', 'Bu sayfanın yayında kaldırılmasını gerçekten istiyor musunuz?', 'Вы действительно хотите отменить публикацию этой страницы?'),
(170, 'unpublish', 'Unpublish', '', '', '', '', '', 'Yayından kaldırmak', 'Отменить публикацию'),
(171, 'exists', 'Exists', '', '', '', '', '', 'Var', 'Сушествует'),
(172, 'tbilisi_attractions', 'Tbilisi attractions', '', '', '', '', '', 'Tiflis gözde mekanları', 'достопримечательности Тбилиси'),
(173, 'events_in_tbilisi', 'Events in Tbilisi', '', '', '', '', '', 'Tiflis"deki Etkinlikleri', 'Мероприятия в Тбилиси'),
(174, 'city_tour_tbilisi', 'Free walking tours & Free private tours', '', '', '', '', '', 'En uygun Şehir turu bizimle yapın!', 'Тбилиси Грузия '),
(175, 'search', 'Search', '', '', '', '', '', 'Arama', 'Поиск'),
(176, 'search_event', 'Search for an event', '', '', '', '', '', 'etkinlik arama', 'Поиск мероприятия'),
(177, 'choose_event_type', 'Choose event type', '', '', '', '', '', 'Etkinlik türünü seçin', 'Выберите тип мероприятия'),
(178, 'every', 'Every', '', '', '', '', '', 'Her', 'Каждый'),
(179, 'pm', 'pm', '', '', '', '', '', 'akşam', 'вечера'),
(180, 'am', 'am', '', '', '', '', '', 'sabah ', 'утра'),
(181, 'at', 'at', '', '', '', '', '', 'saat', 'в'),
(182, 'repeat_this_event', 'Repeat this event', '', '', '', '', '', 'Bu etkinliği tekrarla', 'Повторить это мероприятия'),
(183, 'daily', 'Every day', '', '', '', '', '', 'Her gün', 'Каждый день'),
(184, 'weekly', 'Weekly', '', '', '', '', '', 'Haftalık', 'Еженедельно'),
(185, 'monthly', 'Monthly', '', '', '', '', '', 'Aylık', 'Ежемесячно'),
(186, 'georgia', 'Georgia', '', '', '', '', '', 'Gürcistan', 'Грузия'),
(187, 'tbilisi', 'Tbilisi', '', '', '', '', '', 'Tiflis', 'Тбилиси'),
(188, 'start_date', 'Start date', '', '', '', '', '', 'Başlangıç tarihi', 'Начальная дата'),
(189, 'end_date', 'End date', '', '', '', '', '', 'Bitiş tarihi', 'Дата окончания'),
(190, 'end_time', 'End time', '', '', '', '', '', 'Bitiş zamanı', 'Время окончания'),
(191, 'button_name', 'Name of the button', '', '', '', '', '', 'Düğme adı', 'Название кнопки'),
(192, 'button', 'Button', '', '', '', '', '', 'Düğme', 'Кнопка'),
(193, 'delete', 'Delete', '', '', '', '', '', 'Silmek', 'Удалить'),
(194, 'facebook_post', 'Facebook post', '', '', '', '', '', 'Facebook yazısı', 'Facebook пост'),
(195, 'published', 'Published', '', '', '', '', '', 'Yayımlandı', 'Опубликовано'),
(196, 'publish', 'Publish', '', '', '', '', '', 'Yayımlamak', 'Опубликовать'),
(197, 'answers', 'answers', '', '', '', '', '', '', ''),
(198, 'invalid_youtube_link', 'Invalid youtube link', '', '', '', '', '', 'Geçersiz youtube bağlantısı', 'Недействительная ссылка на YouTube'),
(199, 'youtube_link_description', 'Youtube link description is needed in case to find easily the link from database. Once registered it will be impossible to change the description!', '', '', '', '', '', 'Youtube bağlantı açıklaması, veritabanından bağlantıyı kolayca bulmak için gereklidir. Kayıt olduktan sonra açıklama değiştirilemez!', 'Описание ссылку YouTube нужна для того, что при надобности легко найти базы данных. После регистрации описание невозможно будет менять!'),
(200, 'existing_youtube_link', 'Choose from existing youtube links', '', '', '', '', '', 'Mevcut YouTube bağlantılarından seçin', 'Выберите один из существующих YouTube ссылок'),
(201, 'please', 'Please', '', '', '', '', '', 'Lütfen', 'Пожалуйста'),
(202, 'Y_link_exists', 'youtube link exists', '', '', '', '', '', 'Youtube bağlantısı var', 'ссылка YouTube существует'),
(203, 'order', 'Order', '', '', '', '', '', 'Düzen', 'Последовательность'),
(204, 'edit', 'Edit', '', '', '', '', '', 'Düzenlemek', 'Редактировать'),
(205, 'video_title', 'Title of the video', '', '', '', '', '', 'Videonun başlığı', 'Название видео'),
(206, 'title', 'Title', '', '', '', '', '', 'Başlık', 'Заглавие'),
(207, 'change_file_name', 'Change file name', '', '', '', '', '', 'Dosya adını değiştirin', 'Изменените имя файла'),
(208, 'file_exists', 'file exists', '', '', '', '', '', 'dosya var', 'файл существует'),
(209, 'youtube_link', 'Youtube link', '', '', '', '', '', 'Youtube link', 'Ссылка youtube'),
(210, 'please_choose_image_from_list_below', 'Please choose an image from the list below', '', '', '', '', '', 'Lütfen aşağıdaki listeden bir resim seçin', 'Пожалуйста, выберите изображение из списка ниже'),
(211, 'write_image_name', 'Write image name', '', '', '', '', '', 'Resim adını yaz', 'Напишите имя картины'),
(212, 'choose_file_type', 'Choose file type', '', '', '', '', '', 'Dosya türünü seçin', 'Выберите тип файла'),
(213, 'image_link', 'Choose from existing files', '', '', '', '', '', 'Mevcut dosyalar arasından seçim yapın', 'Выберите из существующих файлов'),
(214, 'pc_upload', 'Upload an image from PC', '', '', '', '', '', 'Bilgisaraydan bir resim yükle', 'Загрузить изображение из компиутора'),
(215, 'upload_an_image', 'Upload an image', '', '', '', '', '', 'Bir resim yükle', 'Загрузить изображение'),
(216, 'post_an_url', 'Post an url', '', '', '', '', '', 'Bir url yayınla', 'Поставить линк'),
(217, 'post_url_here', 'Paste url here', '', '', '', '', '', 'Url"yi buraya yapıştır', 'Вставте линк здесь'),
(218, 'select_image_to_upload', 'Select image to upload', '', '', '', '', '', 'Yüklenecek resmi seçin', 'Выберите изображение для загрузки'),
(219, 'exist', 'exist', '', '', '', '', '', 'var', 'есть'),
(220, 'alias', 'Alias', '', '', '', '', '', 'Takma ad bağlantısı', 'Псевдоним линка'),
(221, 'empty_alias_en', 'The alias link for English is empty!', '', '', '', '', '', '', ''),
(222, 'empty_q_en', 'The English translation is empty!', '', '', '', '', '', '', ''),
(223, 'add_edit', 'Add/Edit', '', '', '', '', '', 'Ekle/Düzenle ', 'Добавить/Редактировать'),
(224, 'add_answer', 'Add answer', '', '', '', '', '', 'Cevap ekle', 'Добавить ответ'),
(225, 'tours', 'Tours', '', '', '', '', '', 'Turlar', 'Туры'),
(226, 'catholic_church', 'Catholic church', '', '', '', '', '', '', ''),
(227, 'gudiashvili_square', 'Gudiashvili Square', '', '', '', '', '', '', ''),
(228, 'jewish_museum', 'Jewish museum', '', '', '', '', '', '', ''),
(229, 'rd_theatre', 'Royal District Theatre', '', '', '', '', '', '', ''),
(230, 'church_bethlehem', 'Church of Bethlehem', '', '', '', '', '', '', ''),
(231, 'pagan_temple', 'Pagan temple', '', '', '', '', '', '', ''),
(232, 'invaild_email', 'Invalid email address!', '', '', '', '', '', 'Geçersiz e-posta adresi.', 'Неверный адрес электронной почты.'),
(233, 'contacts', 'Contacts', '', '', 'Kontakte', '', '', 'İletişim', 'Контакты'),
(234, 'about', 'About', 'A proposito', '', '&Uuml;ber uns', '', '', 'Hakkında', 'Инфо'),
(235, 'book_a_free_tour', 'Book a free tour!', '', '', 'Eine kostenlose Stadtf&uuml;hrung buchen', '', '', 'Ücretsiz turu ayırın!', 'Бесплатный тур!'),
(236, 'home', 'Home', '', '', '', '', '', 'Ana Sayfa', 'Главная'),
(237, 'your_request_accepted', 'Your request is accepted', '', '', '', '', '', 'Talebiniz kabul edildi.', 'Ваш запрос принят.'),
(238, 'our_offers', 'Check our offers!', '', '', '', '', '', 'Tekliflerimiz!', 'Сервисы!'),
(239, 'free_walking_tour_in_tbilisi', 'Free walking tour in Tbilisi', '', '', '', '', '', 'Tiflis ücretsiz turu', 'Бесплатный пеший тур в Тбилис'),
(240, 'choose_tour', 'Choose a tour', '', '', '', '', '', 'Bir tur seçin', 'Вуберите тур'),
(241, 'tour_1', 'Classic tour in English at 11:00', '', '', '', '', '', 'Klasik turu - İngilizce saat 11"de', 'Классический тур на английском в 11:00'),
(242, 'tour_2', 'Classic tour in Russian at 18:00', '', '', '', '', '', 'Klasik turu - Rusça saat 18"de', 'Классический тур на русском в 18:00'),
(243, 'tour_3', 'Classic tour in English at 18:00', '', '', '', '', '', 'Klasik turu - İngilizce saat 18"de', 'Классический тур на английском в 18:00'),
(244, 'tour_1_url', 'Old-city-Classic-tour', '', '', '', '', '', '', ''),
(245, 'every_day_11', 'Every day at 11:00 ', '', '', '', '', '', 'Her gün saat 11:00"da ', 'Каждый день в 11:00 '),
(246, 'every_day_18', 'Every day at 18:00', '', '', '', '', '', 'Her gün saat 18:00"da', 'Каждый день в 18:00'),
(247, 'how_find', 'How did you find us?', '', '', '', '', '', 'Bizi nasıl buldunuz?', 'Как нас нашли?'),
(248, 'hello_dear', 'Hello dear', '', '', '', '', '', '', 'Здравствуете'),
(249, 'registration_confirmation', 'Confirmation of registration', '', '', '', '', '', '', ''),
(250, 'booking_thank', 'Thank you for booking your spot on ', '', '', '', '', '', '', 'Благодарим за бронирование Вашего тура к следующей дате:'),
(251, 'will_waiting_for', 'We will be waiting for you in front of the old city council', '', '', '', '', '', '', ''),
(252, 'tour_p_1', 'Dear travelers! We are pleased to present Free daily tour of Old Tbilisi and individual (paid) tours in Tbilisi and other directions. Our tours are sweet pyes that consist of a piece of art, a piece of history, a piece of local taste, a piece of ... and all is presented in unique, creative way. Daily Free walking tour is provided in English every Monday, Wednesday, Friday, in Russian - every Tuesday, Thursday! Individual tours are provided by your order!', '', '', '', '', '', 'Sevgili gezginler, dünyanın her yerindeki güzel insanlar! Tiflis"te ücretsiz yürüyüş turumuza katılın, Tiflis"i keşfetmek, üç saatlık eğlenceli bir zamanı şaşırtıcı ve samimi tur rehberlerimizle geçirin! Sabahları Tiflis"te yapılacak şeyleri düşünmeyin, Tiflis cazibe merkezleri arasındaki en iyilerden biri olan ücretsiz turumuzun tadını çıkarın.', 'Дорогие путешественники, добрые люди со всего света! Присоединяйтесь к нашей обзорной пешей экскурсии по Тбилиси! Насладитесь трехчасовой веселой прогулкой по Старому Городу, узнавайте грузинские легенды, анекдоты, местные шутки и откроете для себя новыие уголки в Тбилиси.'),
(253, 'tour_p_1_1', 'We are happy to invite you to our free walking city tour in Tbilisi.', '', '', '', '', '', 'Ücretsiz Tiflis turumuza buyurun!', 'Рады приветствовать вас в нашем бесплатном пешем туре в городе Тбилиси.'),
(254, 'tour_p_2', 'Come and walk with us through the old and narrow streets of beautiful Tbilisi, learn Georgian legends, see the famous city landmarks, discover not only Tbilisi tourist places but areas that are not shown to the others, get answers to the questions you have about Tbilisi and Georgia!', '', '', '', '', '', 'Gelin, güzel Tiflis"in eski ve dar sokaklarında bizimle yürüyün, Gürcü efsanelerini öğrenin, ünlü şehir simgelerini görün, sadece Tiflis turistik yerlerini değil, başkalarının görmediği  alanları keşfederek, Tiflis ve Gürcistan hakkında sorularınnın cevaplarını bizden öğrenin!', 'Начните Ваше путешествие по Грузии с нашего тура, это прекрасная возможность познакомится с Тбилиси бесплатно, получить огромное количества позитива и информации о том, что делать в Тбилиси.'),
(255, 'tour_covers', 'Tour covers', '', '', '', '', '', 'Gezeceğimiz yerleri', 'Вы увидите'),
(256, 'classic_tour_covers', 'Free ''Old City Classic tour'' covers', '', '', '', '', '', '', 'Во время "Классического тура по Старому городу" Вы увидите'),
(257, 'hidden_treasures_covers', 'Free ''Old City Hidden treasures'' tour covers', '', '', '', '', '', '', ''),
(258, 'old_town', 'Old Town', '', '', '', '', '', 'Eskişehir', 'Старый город'),
(259, 'freedom_square', 'Freedom Square', '', '', '', '', '', 'Özgürlük meydanı', 'Площадь свободы'),
(260, 'old_city_wall', 'Old City Wall', '', '', '', '', '', 'Eski Kent Duvarları', 'Городские стены'),
(261, 'theatre_tower', 'Theatre tower', '', '', '', '', '', 'Tiyatro kulesi', 'Театральная башния'),
(262, 'peace_bridge', 'Peace bridge', '', '', '', '', '', 'Barış köprüsü', 'Мост Мира'),
(263, 'europe_park', 'Europe Park', '', '', '', '', '', 'Avrupa Parkı', 'Парк Европы'),
(264, 'kartlis_deda', 'Kartlis deda (Mother Georgia)', '', '', '', '', '', 'Kartlis deda (Gürcü annesi)', 'Картлис деда (Мать Грузия)'),
(265, 'waterfall_leghvtakhevi', 'Waterfall Leghvtakhevi', '', '', '', '', '', 'Çağlayan Leğvtakhevi', 'Водопад Легвтагеви'),
(266, 'tips', 'Tips ', '', '', '', '', '', 'Ipucu', 'Стоимость'),
(267, 'tips_text', 'There is no additional fee for Tbilisi free walking tour. This tour is provided by professional guides who volunteer their time and passion.', '', '', '', '', '', 'Dünyadaki tüm ücretsiz yürüyüş turlara göre "Tiflis Ücretsiz Turları" ipuçlar üzerine çalışır. Rehberinize ne kadar ipucu atacağınıza karar vermek size aittir.', 'Как все бесплатные туры повсемирно &laquo;Обзорный тур в Тбилиси&raquo; работает на ЧАЕВЫХ. Оценив профессионализм Вашего гида, Вы сами решаете сколько чаевых подарить.'),
(268, 'start_time', 'Start time ', '', '', '', '', '', 'Başlama zamanı', 'Начало'),
(269, 'every_day_at', 'We start our tours everyday at ', '', '', '', '', '', 'Turumuz her g&uuml;n başlıyor', 'Тур начинается каждый день в'),
(270, 'start_english', 'Check our', '', '', '', '', '', 'Saat 11&#039;de (İngilizce)', 'Время, когда Вам удобно,'),
(271, 'start_russian', 'OFFERS!', '', '', '', '', '', 'Saat 18&#039;de (Rus&ccedil;a ve İngilizce)', 'Места, куда Вам угодно!'),
(272, 'choose_language', 'Choose language', '', '', '', '', '', '', 'Выберите язык'),
(273, 'italian_tour', 'For booking a tour in Italian language please', '', '', '', '', '', 'İtalyanca tur rezervasyon i&ccedil;in l&uuml;tfen', 'Для бронирования тура на итальянском языке'),
(274, 'booking_difficulties', 'If you face difficulties with online booking please', '', '', '', '', '', '', 'Если вы столкнулись с трудностями при онлайн-бронировании, пожалуйста,'),
(275, 'leave_your_feedback', 'Click on one of the social media buttons below and leave your feedback!', '', '', '', '', '', '', 'Нажмите на кнопки ниже, чтобы оставить Ваш отзыв'),
(276, 'start_every_day', 'We start every day at 11:00 whether it is rainy, snowy or sunny weather.', '', '', '', '', '', 'Yağışlı, karlı ya da güneşli bir hava olursa her gün saat 11:00"de başlıyoruz.', 'Мы начинаем каждый день в 11:00 утра, несмотря на погодные условия и на количество участников. Насладитесь Тбилиси бесплатно только с нами!'),
(277, 'start_every_day_18', 'We start every day at 18:00 whether it is rainy, snowy or sunny weather.', '', '', '', '', '', '', ''),
(278, 'meed_your_guide', 'Meet Your Guide! ', '', '', '', '', '', 'Rehberinizle tanışın!', 'Познакомьтесь с Вашим гидом!'),
(279, 'guide_wears', 'Your guide is with a badge on which is written ''FREE Tbilisi tours''', '', '', '', '', '', 'Rehberiniz "Free walking tour Tbilisi" yazan bir Tişört giyer.', 'Ваш гид носит бейдж, на котором написано "FREE Tbilisi tours"'),
(280, 'we_start', 'Our meeting point is on Freedom square. Kindly come to the Old City Hall and find your guide in front of the Burberry shop.', '', '', '', '', '', 'Özgürlük Meydanından başlıyoruz. Eski Belediye Sarayına gelebiliriz ve rehberinizi Burberry mağazasının önünde bulabiliriz.', 'Мы встречаемся на площади Свободы. Приходите к зданию старой мэрии и найдите своего гида перед магазином Burberry. АЛЬТЕРНАТИВНО можно встречаться на предложанной Вами месте.'),
(519, 'check_spot', 'Check spot', '', '', '', '', '', '', ''),
(281, 'feel_free_contact', 'Feel free to contact us at any time via Facebook, Whatsapp, Telegram, Viber, send a message or just call:', '', '', '', '', '', 'Facebook, Whatsapp, Viber aracılığıyla istediğiniz zaman bizimle iletişime geçmekten çekinmeyin, bir mesaj gönderin veya sadece arayın:', 'Свяжитесь с нами в любое время через Facebook, WhatsApp, Telegram, Viber, пишите нам или просто звоните:'),
(282, 'tour_reservations', 'PLEASE book your tour in advance to make sure the group does not leave without you! ', '', '', '', '', '', 'Tur rezervasyonu talep edilir, ancak grubunuz 10 kişiyi geçmediği sürece gerekli değildir.', 'ПОЖАЛУЙСТА, забронируете тур заранее, чтобы группа не ушла без Вас!'),
(283, 'useful_tips', 'Useful tips', '', '', 'N&uuml;tzliche Tipps', '', '', 'Faydalı ipuçlar', 'Советы'),
(284, 'make_sure', 'Please make sure to be dressed accordingly to the weather and to wear comfortable shoes on!', '', '', '', '', '', 'Lütfen hava şartlarına göre giydiğinizden ve rahat ayakkabı giydiğinizden emin olun!', 'Пожалуйста оденьтесь  по погоде, возьмите удобную обувь для пешей экскурсии по Тбилиси!'),
(285, 'we_help_you', 'If you are late or get lost no worries. Just connect with us. it&#039;s our pleasure to be helpful for you!', '', '', '', '', '', 'Eğer geç kalırsanız ya da kaybolursanız endişelenmeyin. Sadece bizimle iletişime geçin. Grubumuzu bulup gruba katılmanıza yardımcı olacağız!', 'Если Вы опаздали или потерялись, не беспокойтесь. Свяжитесь с нами. Мы Вам поможем!'),
(286, 'free_wifi', 'There is free wifi in many places in the city. Free wifi can be easily found near bus stops and on metro stations. Just sign in the &#039;Tbilisi loves you&#039; network and be connected to the world!', '', '', '', '', '', 'Şehrin birçok yerinde ücretsiz wifi var. Ücretsiz wifi, otobüs durağının ve metro istasyonlarının yakınında kolayca bulunabilir. Sadece "Tbilisi loves you" ağında oturum açın ve dünyaya bağlanın!', 'Во многих местах города есть бесплатный Wi-Fi. Бесплатный Wi-Fi можно легко найти рядом с остановками и на станциях метро. Просто войдите в сеть «Tbilisi loves you» и подключитесь к миру!'),
(287, 'our_free_wifi', 'Thought there is a free wifi in the city usually you lose connection while walking from one side to another. That''s why we share our own free wifi during walking tour.', '', '', '', '', '', 'Şehrin içinde ücretsiz bir wifi olursa da genellikle bir taraftan diğerine yürürken bağlantısını kaybediyorsunuz. Bu yüzden yürüyüş turu sırasında öz ücretsiz wifi bağlantımızı paylaşıyoruz.', 'Несмотря на то, что в городе много бесплатного Wi-Fi - а, связь теряется когда мы гуляем по городу. Поэтому мы делимся своим бесплатным Wi-Fi - ем во время экскурсии.'),
(288, 'private_free_tour', 'If the time we do our tour does not fit you, it is possible to organise free walking tour out of the schedule if we have free time. It''s pleasure for us to be useful for our guests. Don''t hesitate to ask for private free tour!', '', '', '', '', '', 'Turumuzu yapacağımız zaman size uymuyorsa, boş zamanımız varsa başka bir saatte ücretsiz yürüyüş turu düzenleyebiliriz. Misafirlerimiz için faydalı olmaktan zevk duyuyoruz. Özel ücretsiz tur istemekten çekinmeyin!', 'Если Вас не устраивает времия нашего тура, можно организовать бесплатный пешеходный тур в любой другой час, когда у нас будет свободное время. Нам приятно быть полезными для наших гостей. Не стесняйтесь попросить частный бесплатный тур!'),
(289, 'tour_p_3', 'discover places that are not shown to the others', '', '', '', '', '', 'diğerleri gösterilmeyen yerleri keşfedeceksiniz!', 'откроете для себя места, которые не показывают другим!'),
(290, 'tour_p_4', 'We will start our tour from the heart of Tbilisi - Freedom square.', '', '', '', '', '', 'Turumuz Özgürlük Meydanından başlayacağızş', 'Наш тур начинается с самого сердца Старого Города - с Площади Свободы.'),
(291, 'tour_p_5', 'Your guide will be waiting for you near the fountain in front of the Old Town Hall (pink building with a clock on the top) in Freedom Square.', '', '', '', '', '', 'Rehberiniz, Özgürlük Meydanı"ndaki Eski Belediye Sarayı"nın (üstünde bir saat olan pembe bir bina) önünde Sizi bekliyor.', 'Ваш гид будет ждать вас около фонтана напротив здания старой мерии (розовое здание с часами на вершине) на Площади Свободы.'),
(292, 'tour_p_6', 'Below is the map of the meeting point.', '', '', '', '', '', 'Toplantı noktasının fotoğrafı aşağıdadır.', 'На карте указано место встречи');
INSERT INTO `edit_lang` (`order`, `id`, `en`, `it`, `fr`, `de`, `ar`, `ka`, `tr`, `ru`) VALUES
(293, 'tour_p_7', 'ATTENTION! This is everyday tour. Tour starts every day at 11:00 am despite the weather condition and the amount of participants.', '', '', '', '', '', 'DİKKAT! Bu günlük turudur. Tur  hava koşullarına ve katılımcı sayısına rağmen her gün saat 11:00"de başlıyor. ', 'Внимание! Туры осуществляются каждый день в 11:00 несмотря на погодные условие и количества участников.'),
(294, 'tour_p_8', 'We appreciate our guests and are happy to see you in our city. We think that all our guests should have possibility to explore Tbilisi regardless of their budget.	Though if by the end of the tour you are satisfied with the tour, there would be an opportunity to show your gratitude and tip your guide.', '', '', '', '', '', 'Misafirlerimizi yüksek değerleniyoruz ve Sizi şehirimizde görmek bizi mutlu eder. Tüm konuklarımızın bütçesinden bağımsız olarak Tiflis"i keşfetme fırsatı bulması gerektiğini düşünüyoruz. Tur sonunda turunuzdan memnun kalırsanız, minnettarlığınızı gösterme ve rehberinize bahşiş verme fırsatı bulursanız.', 'Мы ценим наших гостей и рады видеть вас в нашем городе. Мы считаем, что у всех наших гостей должно быть возможность открыть для себя Тбилиси в не зависимости от финансовых возможностей. Тур бесплатный, однако в конце тура, если вы будите довольны нашей работой, у вас будет возможность выразить свое благодарность и подарить чаевые Вашему гиду.'),
(295, 'tour_p_9', 'The tour lasts approximately 3 hours. Your tour guide will be always waiting for you at 11:00 am whether it is rainy, snowy or sunny weather.Please make sure you are dressed accordingly to the weather.', '', '', '', '', '', 'Tur yaklaşık 3 saat sürer. Yağışlı, karlı veya güneşli hava olup olmasa rehberiniz her gün saat 11:00"de Sizi beklemektedir. Lütfen hava şartlarına göre giyin!', 'Продолжительность тура приблизительно три часа. Ваш гид всегда будет ждать вас в 11:00 в не зависимости от погодных условий.'),
(296, 'tour_p_10', 'Waiting forward to seeing you on the tour!', '', '', '', '', '', 'Turda Sizi görmeyi bekliyoruz!', 'С нетерпением ждем встречи с Вами!'),
(297, 'name', 'Name', '', '', '', '', '', 'İsim', 'Имя'),
(298, 'email', 'Email', '', '', '', '', '', 'E-posta', 'Эл. почта'),
(299, 'number_of_people', 'Number of people', '', '', '', '', '', 'İnsanların sayısı', 'Число участников'),
(300, 'country', 'Country', '', '', '', '', '', 'Ülke', 'Страна'),
(301, 'date', 'Date', '', '', '', '', '', 'Tarih', 'Дата'),
(302, 'apply', 'Apply', '', '', '', '', '', 'Başvur', 'Применить'),
(303, 'submit', 'Submit', '', '', '', '', '', 'Gönder', 'Применить'),
(304, 'cancel', 'Cancel', '', '', '', '', '', 'İptal etmek', 'Отмена'),
(305, 'narikala_fortress', 'Narikala Fortress', '', '', '', '', '', 'Narikala Kalesi', 'Крепость Нарикала'),
(306, 'read_more', 'Read more...', '', '', '', '', '', 'Daha fazla okuyun...', 'Читать дальше...'),
(307, 'sulfur_baths', 'Sulfur baths', '', '', '', '', '', 'Sülfür hamamlar', 'Серные бани'),
(308, 'clock_tower', 'Clock tower', '', '', '', '', '', 'Saat kulesi', 'Часовая башня'),
(309, 'you_have_already_registered_for_this_tour', 'You have already registered for this tour', '', '', '', '', '', 'Bu tur için kayıt yapmışsınız.', 'Вы уже зарегистрировались на этот тур'),
(310, 'you_can_not_be_registered_with_a_past_date', 'You can not be registered with a past date', '', '', '', '', '', 'Geçmiş tarih ile kayıt yaptıramazsınız.', 'Вы не можете быть зарегистрированы с прошедшей датой'),
(311, 'telephone', 'Telephone', '', '', '', '', '', 'Telefon', 'Телефон'),
(312, 'message_us', 'Message us', '', '', '', '', '', 'Bize mesaj gönderin', 'Написать письмо'),
(313, 'your_email', 'Your email *', '', '', '', '', '', 'Sizin e-postanız *', 'Ваша эл. почта*'),
(314, 'your_name', 'Your name *', '', '', '', '', '', 'Adınız *', 'Ваше имя *'),
(315, 'subject', 'Subject', '', '', '', '', '', 'Konu', 'Предмет'),
(316, 'your_message', 'Your message', '', '', '', '', '', 'Mesajınız', 'Ваше сообщение'),
(317, 'send', 'Send', '', '', '', '', '', 'Gönder', 'Отправить'),
(318, 'Something_wrong_please_try_again.', 'Something is wrong please try again.', '', '', '', '', '', 'Bir şey yanlıştır. Lütfen tekrar deneyin!', 'Что-то не так, пожалуйста, попробуйте еще раз.'),
(319, 'narikala_fortress_1', 'You feel the history while you are inside the Narikala. Even though the major part of the fortress was destroyed during the earthquake in 19th century, it still has a great view and fairly considered as the pearl of Tbilisi.', '', '', '', '', '', 'Narikala"nın içindeyken eski bir zamanlarda bulduğumuzu hissediyoruz. Kalenin büyük kısmı on dokuzuncu yüzyıldaki deprem yüzünden tahrip olmasına rağmen hala harika bir görüşe sahiptir ve Tiflis"in gerçek bir incisi olarak sayılmaktadır.', 'You feel the history while you are inside the Narikala. Even though the major part of the fortress was destroyed during the earthquake in 19th century, it still has a great view and fairly is considered as the pearl of Tbilisi.'),
(320, 'narikala_fortress_2', 'Narikala is an ancient fortress overlooking Tbilisi, the capital of Georgia, and the Kura River. The fortress consists of two walled sections on a steep hill between the sulphur baths and the botanical gardens of Tbilisi. On the lower court there is the recently restored St Nicholas church. Newly built in 1996&ndash', '', '', '', '', '', 'Narikala, Gürcistan"ın başkenti Tiflis ile Kura Nehri"ne bakan eski bir kaledir. Kale, sülfür hamamlar ve Tiflis"in botanik bahçeleri arasındaki dik bir tepede iki duvarlı kesitten oluşmaktadır. Aşağıda, yakın zamanlarda restore edilmiş Kutsal Nikolos"un kilisesi"dir. Yeni inşa edilen kilise, on üçüncü yüzyılda yangında tahrip edilmiş orijinal kilisenin yerini alıyor.', 'Narikala is an ancient fortress overlooking Tbilisi, the capital of Georgia, and the Kura River. The fortress consists of two walled sections on a steep hill between the sulphur baths and the botanical gardens of Tbilisi. On the lower court there is the recently restored St Nicholas church. Newly built in 1996&ndash'),
(321, 'narikala_fortress_3', 'The fortress was established in the 4th century as Shuris-tsikhe ', '', '', '', '', '', 'Kale dördüncü yüzyılda Şuris-tsikhe (yani "Cüretkâr kalesi") ad ile  kurulmuştur. Yeddinci yüzyılda Emeviler tarafından ve daha sonra Kral David Gareci (yani "Oluşturucu")  tarafından büyük ölçüde genişletilmişti. Moğollar kalenin adını "Narin Kala" (Yani, "Küçük Kale") olarak değiştirmiştiler. Mevcut surların çoğu on altıncı ve on yedinci yüzyıllardan kaldı. 1827"de kalenin bazı kısımları deprem yüzünden hasar gördü ve yıkıldı.', 'The fortress was established in the 4th century as Shuris-tsikhe (i.e., &quot'),
(322, 'narikala_fortress_4', 'Nowadays a lot of restorations are made in Narikala to protect the ancient citadel not from invaders, but from the time. Now it is thousand five hundred years old fortress. That witnessed a lot of rises and falls in history of Georgia.', '', '', '', '', '', 'Günümüzde antik kaleyi işgalcilerden değil zamandan korumak için Narikala"da birçok restorasyon yapılmıştır. Şimdi bu bin beş yüz yıllık ve Gürcistan tarihinde çok fazla yükselişi ve düşüşü gören bir kaledir.', 'Nowadays a lot of restorations are made in Narikala to protect the ancient citadel not  from invaders, but from the time. Now it is  thousand five hundred years old fortress. That witnessed a lot of rises and falls in history of Georgia.'),
(323, 'feedback', 'Feedback', '', '', '', '', '', 'Geri besleme', 'Отзывы'),
(324, 'offers', 'Offers', '', '', '', '', '', 'Teklifler', 'Предложения'),
(325, 'venue', 'Venue', '', '', 'Treffpunkt', '', '', 'Mekân', 'Место встречи'),
(326, 'tft_title', 'Free Tbilis tour', '', '', '', '', '', 'Ücretsiz Tiflis turu', 'Бесплатный обзорный тур в Тбилиси'),
(327, 'tbilisi_free_tours', 'Free Tbilis tour', '', '', '', '', '', 'Ücretsiz Tiflis turu', 'Бесплатный обзорный тур в Тбилиси'),
(328, 'Tbilisi_Free_Tours', 'Free Tbilis tour', '', '', '', '', '', 'Ücretsiz Tiflis turu', 'Бесплатный обзорный тур в Тбилиси'),
(329, 'russian', 'Русский', '', '', '', '', '', 'Русский', 'Русский'),
(330, 'english', 'English', '', '', '', '', '', 'English', 'English'),
(331, 'turkish', 'Türkçe', '', '', '', '', '', 'Türkçe', 'Türkçe'),
(332, 'menu', 'Menu', '', '', '', '', '', 'Menü', 'Меню'),
(333, 'january', 'January', '', '', '', '', '', 'Ocak', 'Январь'),
(334, 'february', 'February', '', '', '', '', '', 'Şubat', 'Февраль'),
(335, 'march', 'March', '', '', '', '', '', 'Mart', 'Март'),
(336, 'april', 'April', '', '', '', '', '', 'Nisan', 'Апрель'),
(337, 'may', 'May', '', '', '', '', '', 'Mayıs', 'Май'),
(338, 'june', 'June', '', '', '', '', '', 'Haziran', 'Июнь'),
(339, 'july', 'July', '', '', '', '', '', 'Temmuz', 'Июль'),
(340, 'august', 'August', '', '', '', '', '', 'Ağustos', 'Август'),
(341, 'september', 'September', '', '', '', '', '', 'Eylül', 'Сентябрь'),
(342, 'october', 'October', '', '', '', '', '', 'Ekim', 'Октября'),
(343, 'november', 'November', '', '', '', '', '', 'Kasım', 'Ноябрь'),
(344, 'december', 'December', '', '', '', '', '', 'Aralık', 'Декабрь'),
(345, 'sun', 'Sun', '', '', '', '', '', 'Paz', 'Вс'),
(346, 'mon', 'Mon', '', '', '', '', '', 'P.tesi', 'Пн'),
(347, 'tue', 'Tue', '', '', '', '', '', 'Salı', 'Вт'),
(348, 'wed', 'Wed', '', '', '', '', '', 'Çarş', 'Ср'),
(349, 'thu', 'Thu', '', '', '', '', '', 'Perş', 'Чт'),
(350, 'fri', 'Fri', '', '', '', '', '', 'Cuma', 'Пт'),
(351, 'sat', 'Sat', '', '', '', '', '', 'C.tesi', 'Сб'),
(352, 'Sun', 'Sun', '', '', '', '', '', 'Paz', 'Вс'),
(353, 'Mon', 'Mon', '', '', '', '', '', 'P.tesi', 'Пн'),
(354, 'Tue', 'Tue', '', '', '', '', '', 'Salı', 'Вт'),
(355, 'Wed', 'Wed', '', '', '', '', '', 'Çarş', 'Ср'),
(356, 'Thu', 'Thu', '', '', '', '', '', 'Perş', 'Чт'),
(357, 'Fri', 'Fri', '', '', '', '', '', 'Cuma', 'Пт'),
(358, 'Sat', 'Sat', '', '', '', '', '', 'C.tesi', 'Сб'),
(359, 'sunday', 'Sunday', '', '', '', '', '', 'Pazar', 'Воскресенье'),
(360, 'monday', 'Monday', '', '', '', '', '', 'Pazartesi', 'Понедельник'),
(361, 'tuesday', 'Tuesday', '', '', '', '', '', 'Salı günü', 'Вторник'),
(362, 'wednesday', 'Wednesday', '', '', '', '', '', 'Çarşamba', 'Среда'),
(363, 'thursday', 'Thursday', '', '', '', '', '', 'Perşembe', 'Четверг'),
(364, 'friday', 'Friday', '', '', '', '', '', 'Cuma günü', 'Пятница'),
(365, 'saturday', 'Saturday', '', '', '', '', '', 'Cumartesi', 'Суббота'),
(366, 'today', 'Today', '', '', '', '', '', 'Bugün', 'Cегодня'),
(367, 'clear', 'Clear', '', '', '', '', '', 'Silmek', 'Очистить'),
(368, 'close', 'Close', '', '', '', '', '', 'Kapat', 'Закрыть'),
(369, 'scroll_down_to_read_more', 'Scroll down to read more', '', '', '', '', '', 'Daha fazla okumak için aşağı kaydırın', 'Прокрутите вниз, чтобы узнать больше'),
(370, 'free_walking_tours', 'Free walking tours', '', '', '', '', '', '', 'Бесплатные пешие экскурсии'),
(371, 'free_tour_in_tbilisi', 'free walking tour in Tbilisi!', '', '', '', '', '', 'Ücretsiz Tiflis Turu', 'Бесплатный пеший тур в Тбилиси!'),
(372, 'meta_description', 'See the famous city landmarks, discover places that are not shown to the others!', '', '', '', '', '', 'Ünlü kent simgelerine bakın, diğerleri gösterilmeyen yerleri keşfedin!', 'See the famous city landmarks, discover places that are not shown to the others!'),
(373, 'book_now', 'Book now', '', '', '', '', '', 'Şimdi ayırın!', 'Забронируйте сейчас'),
(374, 'mtskheta_jvari_uplistsikhe', 'Mtskheta-Jvari-Uplistsikhe', '', '', '', '', '', '', 'Мцхета-Джвари-Уплисцихе'),
(375, 'mtskheta_1', 'The first capital and one of the oldest cities of Georgia, it is located approximately 20 kilometres (12 miles) north of Tbilisi at the confluence of the Aragvi river.', '', '', '', '', '', '', 'The first capital and one of the oldest cities of Georgia, it is located approximately 20 kilometres (12 miles) north of Tbilisi at the confluence of the Aragvi river.'),
(376, 'mtskheta', 'Mtskheta', '', '', '', '', '', '', 'Mtskheta'),
(377, 'jvari', 'Jvari', '', '', '', '', '', '', 'Jvari'),
(378, 'jvari_1', 'Sixth century Georgian Orthodox monastery near Mtskheta.It stands on the rocky mountaintop at the confluence of the Mtkvari and Aragvi rivers, overlooking the town of Mtskheta.', '', '', '', '', '', '', 'Sixth century Georgian Orthodox monastery near Mtskheta.It stands on the rocky mountaintop at the confluence of the Mtkvari and Aragvi rivers, overlooking the town of Mtskheta.'),
(379, 'uplistsikhe', 'Uplistsikhe', '', '', '', '', '', '', 'Uplistsikhe'),
(380, 'uplistsikhe_1', 'Literally means ''the Lord''s'' fortress. It is an ancient rock-hewn town in eastern Georgia. It contains various structures dating from the Early Iron Age to the Late Middle Ages, and is notable for the unique combination of various styles of rock-cut cultures from Anatolia and Iran, as well as the co-existence of pagan and Christian architecture.', '', '', '', '', '', '', 'Literally means "the Lord''s fortress". It is an ancient rock-hewn town in eastern Georgia.  It contains various structures dating from the Early Iron Age to the Late Middle Ages, and is notable for the unique combination of various styles of rock-cut cultures from Anatolia and Iran, as well as the co-existence of pagan and Christian architecture.'),
(381, 'svetitskhoveli', 'Svetitskhoveli', '', '', '', '', '', '', 'Svetitskhoveli'),
(382, 'thank_you_for_registering', 'Thank you for registering ', '', '', '', '', '', 'Kayıt olduğunuz için teşekkürler', 'Спасибо за регистрацию '),
(383, 'see_you_on_the_tour', 'See you on the tour', '', '', '', '', '', 'Turda görüşürüz', 'С нетерпением ждем встречи с вами!'),
(384, 'your_guide_misha', 'Your guide Misha', '', '', '', '', '', 'Rehberiniz Mişa', 'Ваш гид Миша'),
(385, 'old_tbilisi_narikala_fortress', 'Old Tbilisi Narikala Fortress', '', '', '', '', '', 'Eski Tiflis Narikala Kale', 'Старый Тбилиси - Крепость Нарикала'),
(386, 'old_town_hall', 'Old town hall', '', '', '', '', '', '', 'Старая мерия'),
(387, 'read_more_about_tour', 'Read more about tour.....', '', '', '', '', '', '', 'Узнать больше о туре'),
(388, 'free_walking_tours_in_tbilisi', 'Free walking tours in Tbilisi', '', '', '', '', '', '', 'Бесплатные пешие туры в Тбилиси'),
(389, 'sulfur_baths_1', 'The famous sulfur baths are located in the area called Abanotubani - at the eastern bank of the Kura River at the foot of Narikala fortress. ', '', '', '', '', '', '', ''),
(390, 'sulfur_baths_1_1', 'Narikala fortress', '', '', '', '', '', '', ''),
(391, 'sulfur_baths_1_2', 'across Metekhisubani.', '', '', '', '', '', '', ''),
(392, 'sulfur_baths_2', 'The sulfur baths are intimately connected with foundation of Tbilisi. The city was built because of the hot springs (more detailed information about the story of the foundation of Tbilisi you are going to hear in our free walking city tour in Tbilisi). High in sulfur and other minerals, with a constant temperature of 38C to 40C, sulfur water have been used as a therapeutic aid for a range of ailments including skin conditions and arthritis.', '', '', '', '', '', '', ''),
(393, 'sulfur_baths_3', 'The baths were built and destroyed several times during the history, names of some baths were changed as well. The oldest bath, which survived to us, is considered to be the King Heraclius bath, famous since 16th century. Baths have been essential part of life in Tbilisi for centuries. Citizens would spend their leisure time relaxing here, even giving formal dinner-parties in the baths. You can enjoy both the public baths and go local or have your own private bath for a bit extra. There is also the possibility for a scrub down and a massage at a few extra lari.', '', '', '', '', '', '', ''),
(394, 'sulfur_baths_4', 'Alexander Duma and Alexander Pushkin were not the only famous persons to have taken the waters. Pushkin certainly enjoyed the experience: ‘I have never encountered anything more luxurious than this Tbilisi baths’, he wrote. Alexander Duma, who traveled the Caucasus in 1858, left enthusiastic descriptions about Tbilisi and sulfur baths: ‘Two torturer began to break my knuckles. The operation began with the last joint of the finger… The exercises, which, apparently, should have put my parts of body out, were performed amazingly natural and not only without pain, but with a sense of fun… Pouch pouted and let out some lather, which covered from head to toe. I have never experienced feeling better than this one, which was performed by that foam flowing on the body... ’, he wrote.', '', '', '', '', '', '', ''),
(395, 'sulfur_baths_5', 'Ibn Hawqal, a 10th century Arab traveler and writer, wrote in his Book of Roads and Kingdoms that ''the city possesses baths not unlike those of Tiberias, that boil water without fire''. According to various historical sources, by the 13th century Tbilisi had 65 sulfur baths.', '', '', '', '', '', '', ''),
(396, 'mother_georgia', 'Mother Georgia', '', '', '', '', '', 'Gürcistan Anne', 'Мать Грузия'),
(397, 'city_wall', 'City Wall', '', '', '', '', '', 'şehir duvarları', 'Городские стены'),
(398, 'and_a_lot_more', 'AND MUCH MUCH MORE', '', '', '', '', '', 've daha çok zevk alma yerler', 'и много другое'),
(399, 'juma_mosk', 'Juma Mosque', '', '', '', '', '', 'Cuma camisi', ''),
(400, 'Loading...', 'Loading...', '', '', '', '', '', 'Yükleniyor...', 'Загрузка...'),
(401, '_description', 'in Free walking tours in Tbilisi', '', '', '', '', '', '', ''),
(402, 'sulfur_baths_description', 'Sulfur baths in Tbilisi free walking tours', '', '', '', '', '', '', ''),
(403, 'narikala_fortress_description', 'Old Tbilisi Narikala Fortress in Tbilisi free walking tours', '', '', '', '', '', '', ''),
(404, 'juma_mosque_description', 'Juma Mosque in Tbilisi free walking tours', '', '', '', '', '', '', ''),
(405, 'juma_mosque', 'Juma Mosque', '', '', '', '', '', 'Cuma camisi', 'Джума мечеть'),
(406, 'you_just_registered', 'You have just registered for the Free walking tour in Tbilisi! :)', '', '', '', '', '', '', ''),
(407, 'new_message', 'New message', '', '', '', '', '', '', ''),
(408, 'tour_registration_tft', 'Tour registration. TFT', '', '', '', '', '', '', ''),
(409, 'tour_registration', 'Tour registration :)', '', '', '', '', '', '', ''),
(410, 'new_message_tft', 'New Message. TFT', '', '', '', '', '', '', ''),
(411, 'try_to_answer', 'We will message you back very soon', '', '', '', '', '', 'Size çok yakında mesaj vereceğiz', 'Мы свяжемся с Вами очень скоро'),
(412, 'thank_you', 'Thank you ', '', '', '', '', '', 'teşekkür ederiz', 'Спасибо'),
(413, 'reminder', 'Reminder', '', '', '', '', '', '', 'Reminder'),
(414, 'reminderTour1', 'Thank you for booking your free walking tour!', '', '', '', '', '', '', 'Благодарим Вас за бронирование бесплатной пешей экскурсии!'),
(415, 'reminderTour2', 'Your tour starts tomorrow', '', '', '', '', '', '', 'Ваш тур начинается завтра'),
(416, 'reminderTour2_1', 'in front of the Old City Hall (pink building with a clock on the top) in Freedom Square.', '', '', '', '', '', '', 'с Площади Свободы напротив здания старой мерии (розовое здание с часами на вершине) около магазина Burberry.'),
(417, 'reminderTour3', 'The tour takes approximately 3 hours. Please make sure you are dressed accordingly to the weather and have comfortable shoes on.', '', '', '', '', '', '', 'Продолжительность тура приблизительно 2 с половины часа.'),
(418, 'reminderTour4', 'If you are a female, please bring something to cover your head as it is required to get access to the churches.', '', '', '', '', '', '', 'Было бы неплохо иметь с собой одежду для покрытие волос для женшин. Таким образом вы можете свободно зайти в церкови. '),
(419, 'looking_forward', 'Looking forward to seeing you on the tour!', '', '', '', '', '', '', 'Будем рады видеть Вас на туре!'),
(420, 'GST', 'Georgia Standard Time', '', '', '', '', '', '', 'Georgia Standard Time'),
(421, 'dear', 'Dear', '', '', '', '', '', '', 'Здравствуете'),
(422, 'best_regards', 'Best regards!', '', '', '', '', '', '', 'С наилучшими пожеланиями!'),
(423, 'team', 'Team', '', '', '', '', '', '', 'Team'),
(424, 'meeting_point', 'Meeting point', '', '', '', '', '', '', 'Meeting point'),
(425, 'nothing_found', 'Nothing found', '', '', '', '', '', 'Hiçbirşey bulunamadı', 'Nothing found'),
(426, 'remind', 'Remind', '', '', '', '', '', '', 'Remind'),
(427, 'logout', 'Logout', '', '', '', '', '', '', 'Logout'),
(428, 'remind_all', 'Remind all', '', '', '', '', '', '', 'Remind all'),
(429, 'reminder_subject', 'Reminder: You are attending the free walking tour in Tbilisi tomorrow.', '', '', '', '', '', 'Hatırlatma: Yarın Tiflis"te ücretsiz yürüyüş turuna katılıyorsunuz.', 'Reminder: You are attending the free walking tour in Tbilisi tomorrow.'),
(430, 'sent', 'Sent', '', '', '', '', '', '', 'Sent'),
(431, 'id', 'Id', '', '', '', '', '', '', 'Id'),
(432, 'see_the_details', 'Follow the link below to have more detailed information about the meeting point.', '', '', '', '', '', '', 'Для более подробной информации о месте встречи, пожалуйста, перейдите по ссылке ниже.'),
(433, 'details', 'Details', '', '', '', '', '', 'Detaylar', 'Детали'),
(434, 'review', 'Feedback', '', '', '', '', '', '', 'Отзывы'),
(435, 'thanks_for_attending', 'It was a great pleasure for us to have a tour of Tbilisi with you!', '', '', '', '', '', '', 'Было очень приятно прогулятся с Вами по Тбилиси!'),
(436, 'we_hope_you_enjoyed_time_with_us', 'If you enjoyed the tour we kindly ask you to use some minutes of your time to leave a review of the Tour on our page on Tripadvisor by clicking the Tripadvisor button below.', '', '', '', '', '', '', 'Если Вам понравилось тур, уделите, пожалуйста, несколько минут Вашего времени, оставив отзыв на нашей странице в Tripadvisor, нажав на кнопку ниже.'),
(437, 'share_experience', 'Could you, please, take a few minutes to share your experience?', '', '', '', '', '', '', 'Могли бы вы потратить несколько минут и поделиться своим опытом?'),
(438, 'important_opinion', 'Your opinion is very important for us.', '', '', '', '', '', '', 'Ваше мнение очень важно для нас!'),
(439, 'impression', 'Please, feel free to tell about your impression, also let us know if there is something you would like to be in the tour.', '', '', '', '', '', '', 'Please, feel free to tell about your impression, also let us know if there is something you would like to be in the tour.'),
(440, 'do_not_hesitate', 'Don''t hesitate to press the higher grade button, if you feel that our attraction is worth of it.', '', '', '', '', '', '', 'Пожалуйста не колеблетесь нажать на самую высокую оценку, если считаете, что оно того стоит.'),
(441, 'know_about_us', 'Thus you will help more people to know about us and get benefits from our services.', '', '', '', '', '', '', 'Таким образом вы поможете большому количеству людей узнать о нас и получить выгоду от наших услуг.'),
(442, 'tripadvisor_rating', 'To write a review on TripAdvisor, please, click the TripAdvisor button below.', '', '', '', '', '', '', 'Чтобы написать отзыв о нас в TripAdvisor - е, пожалуйста, нажмите на кнопку ниже.'),
(443, 'our_address', 'Our Address', '', '', '', '', '', '', 'Наш адрес'),
(444, 'address_1', 'Freedom Sq., 2 | Old City hall,', '', '', '', '', '', '', 'Площадь Свободы 2,'),
(445, 'address_2', 'Tbilisi 0105, Georgia', '', '', '', '', '', '', 'Тбилиси 0105, Грузия'),
(446, 'all_rights', 'All Rights Reserved', '', '', '', '', '', 'All Rights Reserved', 'Все права защищены'),
(447, 'address', 'Address', '', '', '', '', '', '', 'Адрес'),
(448, 'a_message', 'A message from', '', '', '', '', '', '', 'Письмо от'),
(449, 'hide', 'Hide', '', '', '', '', '', '', 'Закрыть'),
(450, 'error', 'Error', '', '', '', '', '', '', 'Error'),
(451, 'language', 'Language', '', '', '', '', '', 'Dil', 'Язык'),
(452, 'status', 'Status', '', '', '', '', '', 'Status', 'Статус'),
(453, 'customer_status', 'Customer status', '', '', '', '', '', '', ''),
(454, 'add_info_type', 'Add info type', '', '', '', '', '', 'Bilgi tipi ekle', 'Добавить типа информации'),
(455, 'choose_type', 'Choose type', '', '', '', '', '', 'Türünü seçin', 'Выбрать тип'),
(456, 'Transport', 'Transport', 'Trasporti', '', 'Verkehrsmittel', '', '', 'Ulaşım', 'Транспорт'),
(457, 'Events', 'Events', '', '', '', '', '', 'Etkinlikler', 'Мероприятия'),
(458, 'events_alias', 'Events', '', '', '', '', '', 'Etkinlikler', 'Мероприятия'),
(459, 'add_question', 'Add a question', '', '', '', '', '', 'Soru ekle', 'Добавить вопрос'),
(460, 'question', 'Question', '', '', '', '', '', 'Sorun', 'Вопрос'),
(461, 'answer', 'Answer', '', '', '', '', '', 'Cevap', 'Ответ'),
(462, 'type', 'Type', '', '', '', '', '', 'Tür', ''),
(463, 'traveler_review', 'Review of a traveler', '', '', '', '', '', 'Gezginin incelemesi', 'Обзор путешественника'),
(464, 'traveler_name', 'Name of traveler', '', '', '', '', '', 'Gezginin adı', 'Имя путешественника'),
(465, 'add_review', 'Add Review', '', '', '', '', '', 'Inceleme ekle', 'Добавить обзор'),
(466, 'anna1', 'We would like to inform you that tomorrow at 11:00 the free walking tour will not take place due to the absence of our guide, but fortunately the same tour will take part at 12:00 am. ', '', '', '', '', '', '', 'Мы хотим сообщить Вам, что завтра в 11:00 бесплатный пещий тур не состоится из-за отсутствия нашего гида, но, к счастью, такой же тур начнется в 12:00.'),
(467, 'anna2', 'Tour starts in front of the Old Town Hall (pink building with a clock on the top) in Freedom Square: ', '', '', '', '', '', '', 'Экскурсия начинается около Старой мэрии (розовое здание с часами на вершине) на площади Свободы:'),
(468, 'anna3', 'Your tour guide is Anna, who is one of the best tour guides in Tbilisi! ', '', '', '', '', '', '', 'Ваш гид Анна, которая одна из лучших гидов Тбилиси!'),
(469, 'anna4', 'If you have difficulties of finding the spot please fill free to connect to Anna by the number below:', '', '', '', '', '', '', 'Если у вас возникли трудности или вы не можете найти место встречи, пожалуйста свяжитесь с Анной по нижеуказанному номеру:'),
(470, 'book1', 'book-a-free-tour', '', '', '', '', '', 'ucretsiz-turu-ayirin', 'забронируйте-бесплатный-тур'),
(471, 'narikala_fortress_url', 'Narikala-Fortress', '', '', '', '', '', 'Narikala-Kalesi', 'крепость-нарикала'),
(472, 'sulfur_baths_url', 'Sulfur-Baths', '', '', '', '', '', 'Sulfur-Hamamlar', 'серные-бани'),
(473, 'juma_mosque_url', 'Juma-Mosque', '', '', '', '', '', 'Cuma-Camisi', 'джума-мечеть'),
(474, 'offers_url', 'Offers', '', '', '', '', '', 'Tekliflerimiz', 'Сервисы'),
(475, 'about_url', 'About-the-Tour', '', '', '', '', '', 'Tur-Hakkında', 'О-Туре'),
(476, 'venue_url', 'Venue', '', '', '', '', '', 'Mekan', 'Место-Встречи'),
(477, 'contacts_url', 'Contacts', '', '', '', '', '', 'İletişim', 'Контакты'),
(478, 'our_friends_url', 'Our-friends', '', '', '', '', '', '', 'Наши-друзья'),
(479, 'useful_tips_url', 'Useful-tips', '', '', '', '', '', '', 'Советы'),
(480, 'read_reviews_of', 'Read reviews of ', '', '', '', '', '', '"un yorumları TripAdvisor"de okuyun', 'Прочитаете отзывы о '),
(481, 'a_tripAdvisor_traveller', 'A TripAdvisor Traveller', '', '', '', '', '', 'Bir TripAdvisor Gezgini', 'Путешественник TripAdvisor'),
(482, 'on_tripadvisor', 'on TripAdvisor ', '', '', '', '', '', 'TripAdvisor"de', 'в TripAdvisor'),
(483, 'choose', 'Choose', '', '', '', '', '', '', ''),
(484, 'customer_registration', 'Customer registration', '', '', '', '', '', '', ''),
(485, 'how_did_you_find_us?', 'How did you find us?', '', '', '', '', '', '', ''),
(486, 'filters', 'Filters', '', '', '', '', '', '', ''),
(487, 'our_friends', 'Our friends', '', '', 'Unsere Freunde', '', '', '', 'Друзья'),
(488, 'stay_in', 'Stay in', '', '', '', '', '', '', 'Остановитесь в'),
(489, 'useful_tips_description', 'Useful tips from Tbilisi Free Tours team about where to go, what to do, where to stay in Tbilisi!', '', '', '', '', '', '', 'Полезные советы от команды  Тбилиси бесплатные туры: куда идти, что делать, где остановиться в Тбилиси!'),
(490, 'our_friends_description', 'Friends of Free Private Tours of Tbilisi worldwide!', '', '', '', '', '', '', 'Друзья команды Тбилиси бесплатные туры по всему свету!'),
(491, 'start_point', 'The start point of Free Tbilisi Tour!', '', '', '', '', '', 'Ücretsiz Tiflis Turunun başlangıç noktası!', 'Начальная точка бесплатного тура в Тбилиси!'),
(492, 'add_transport_type', 'Add transport type', '', '', '', '', '', 'Nakliye türünü ekle', 'Добавить тип транспорта'),
(493, 'add_transport', 'Add transport', '', '', '', '', '', 'Nakliye ekle', 'Добавить транспорт'),
(494, 'driver', 'Driver', '', '', '', '', '', 'Sürücü', 'Водитель'),
(495, 'choose_number_people', 'Choose number of people', '', '', '', '', '', 'Insan sayısını seçin', 'Выберите количество людей'),
(496, 'car_numbers', 'Car numbers', '', '', '', '', '', 'Araba numaraları', 'Номер машины'),
(497, 'driver_phone', 'Driver phone', '', '', '', '', '', 'Sürücü telefonu', 'Телефон водителя'),
(498, 'Price', 'Price', '', '', '', '', '', 'Fiyat', 'Стоимость'),
(499, 'total_price', 'Total price', '', '', '', '', '', 'Toplam fiyat', 'Итоговая цена'),
(500, 'p_price', 'Price per person', '', '', '', '', '', 'Kişi başı fiyat', 'Цена за человека'),
(501, 'max_passengers', 'Max passengers', '', '', '', '', '', 'Yolcu sayısı', 'Число пассажиров'),
(502, 'per_person', 'Per person', '', '', '', '', '', 'Kişi başına', 'За человека'),
(503, 'choose_language_time', 'Choose language and time', '', '', '', '', '', 'Dil ve zamanı seçin', 'Выберите язык и время'),
(507, 'leave_feedback', 'Leave your feedback', '', '', '', '', '', '', 'Оставить отзыв'),
(508, 'read_feedbacks', 'Read feedbacks of our customers', '', '', '', '', '', '', 'Отзывы от наших гостей'),
(509, 'thank_you_for_contacting', 'Thank you for contacting us!', '', '', '', '', '', '', 'Благодарим за Ваш интерес!'),
(510, 'free_tour', 'Free tour', '', '', '', '', '', '', 'Бесплатный тур'),
(511, 'paid_tours', 'PREMIUM tours', '', '', '', '', '', '', 'Платные туры'),
(512, 'transfers', 'Transfers', '', '', '', '', '', '', 'Трансферы'),
(513, 'transfers_in_georgia', 'Transfers-in-Georgia', '', '', '', '', '', '', 'Трансферы-по-Грузии'),
(514, 'one_day_tours', 'One day tours', '', '', '', '', '', '', 'Туры по Грузии'),
(515, 'tbilisi_tours', 'Tbilisi Tours', '', '', '', '', '', '', 'Туры по Тбилиси'),
(516, 'other_tours_activities', 'Other tours and activities', '', '', '', '', '', '', 'Другие туры и мероприятия'),
(520, 'places_left', 'Places left', '', '', '', '', '', '', ''),
(517, 'tips_text_1', 'Free tour entirely relies on TIPS that participants give to tour guide.', '', '', '', '', '', '', ''),
(518, 'fees', 'Fees', '', '', '', '', '', '', ''),
(521, 'contact_if_n_e', 'Please contact us for a private tour if number of your group is bigger then .....', '', '', '', '', '', '', ''),
(522, 'free_tour_details', 'Free tour details', '', '', '', '', '', '', 'О бесплатном туре'),
(523, 'price', 'Price', '', '', '', '', '', '', 'Стоимость'),
(524, 'text', 'Text', '', '', '', '', '', '', 'Текст'),
(525, 'phone', 'Phone', '', '', '', '', '', '', ''),
(526, 'firstname', 'Firstname', '', '', '', '', '', '', ''),
(527, 'lastname', 'Lastname', '', '', '', '', '', '', ''),
(528, 'choose_price_option', 'Choose price option', '', '', '', '', '', '', ''),
(529, 'select_payment_method', 'Select payment method', '', '', '', '', '', '', ''),
(530, 'en', 'English', '', '', '', '', '', '', ''),
(531, 'ru', 'Russian', '', '', '', '', '', '', ''),
(532, 'back', 'Back', '', '', '', '', '', '', 'Назад');

-- --------------------------------------------------------

--
-- Table structure for table `event`
--

CREATE TABLE IF NOT EXISTS `event` (
  `id` int(20) NOT NULL AUTO_INCREMENT,
  `type_id` int(5) DEFAULT NULL,
  `organisers` varchar(255) NOT NULL,
  `language` varchar(10) NOT NULL,
  `participant_ids` text,
  `date` date DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `event`
--

INSERT INTO `event` (`id`, `type_id`, `organisers`, `language`, `participant_ids`, `date`, `status`) VALUES
(1, 113, '', 'en', '30', '2018-09-25', 1),
(2, 114, '', 'en', '30', '2018-09-25', 1),
(3, 114, '', 'en', '30', '2018-09-26', 1),
(4, 6, '', '', '30,306,307,308', '2018-10-25', 1),
(5, 6, '', '', '308', '2018-11-07', 1),
(6, 5, '', '', '30,309', '2018-10-02', 1),
(7, 6, '', '', '298', '2018-10-24', 1);

-- --------------------------------------------------------

--
-- Table structure for table `event_cross`
--

CREATE TABLE IF NOT EXISTS `event_cross` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `event_id` int(10) DEFAULT NULL,
  `file_url_ids` varchar(255) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=19 ;

--
-- Dumping data for table `event_cross`
--

INSERT INTO `event_cross` (`id`, `event_id`, `file_url_ids`) VALUES
(1, 65, '203,'),
(2, 115, '204,'),
(3, 116, '205,'),
(4, 83, '206,'),
(5, 77, '208,207,'),
(6, 78, '209,210,'),
(7, 114, '211,'),
(8, 88, '212,'),
(9, 118, '213,'),
(10, 117, '214,'),
(11, 64, '215,'),
(12, 120, '216,217,'),
(13, 121, '218,'),
(14, 104, '219,'),
(15, 124, '220,'),
(16, 125, '221,'),
(17, 128, '222,'),
(18, 136, '223,');

-- --------------------------------------------------------

--
-- Table structure for table `event_type`
--

CREATE TABLE IF NOT EXISTS `event_type` (
  `id` int(3) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `event_type`
--

INSERT INTO `event_type` (`id`, `name`, `status`) VALUES
(1, 'tour_1', 1),
(2, 'daily', 0),
(3, 'weekly', 0),
(4, 'monthly', 0),
(5, 'tour_3', 1),
(6, 'tour_2', 1);

-- --------------------------------------------------------

--
-- Table structure for table `event_type1`
--

CREATE TABLE IF NOT EXISTS `event_type1` (
  `id` int(3) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `event_type1`
--

INSERT INTO `event_type1` (`id`, `name`, `status`) VALUES
(1, 'tour', 1);

-- --------------------------------------------------------

--
-- Table structure for table `file_url`
--

CREATE TABLE IF NOT EXISTS `file_url` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` text,
  `description` varchar(255) DEFAULT NULL,
  `type_id` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=304 ;


-- --------------------------------------------------------

--
-- Table structure for table `file_url_type`
--

CREATE TABLE IF NOT EXISTS `file_url_type` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=8 ;

--
-- Dumping data for table `file_url_type`
--

INSERT INTO `file_url_type` (`id`, `name`, `status`) VALUES
(1, 'pc_upload', 1),
(2, 'image_link', 1),
(3, 'youtube_link', 1),
(4, 'facebook_post', 1),
(5, 'button', 1),
(6, 'map', 1),
(7, 'Price', 1);

-- --------------------------------------------------------

--
-- Table structure for table `image_possitioning`
--

CREATE TABLE IF NOT EXISTS `image_possitioning` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `width` int(10) DEFAULT NULL,
  `left` int(10) DEFAULT NULL,
  `top` int(10) DEFAULT NULL,
  `file_url_id` int(10) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=39 ;

--
-- Dumping data for table `image_possitioning`
--

INSERT INTO `image_possitioning` (`id`, `width`, `left`, `top`, `file_url_id`, `status`) VALUES
(18, 202, 61, 51, 203, NULL),
(19, 189, 60, 54, 204, NULL),
(20, 281, 53, 49, 205, NULL),
(21, 218, 40, 61, 206, NULL),
(22, 213, 75, 50, 207, NULL),
(23, 129, 58, 48, 208, NULL),
(24, 297, 58, 53, 209, NULL),
(25, 231, 63, 56, 210, NULL),
(26, 105, 50, 74, 211, NULL),
(27, 280, 63, 52, 212, NULL),
(28, 239, 59, 60, 213, NULL),
(29, 359, 55, 35, 214, NULL),
(30, 211, 44, 79, 215, NULL),
(31, 180, 35, 51, 216, NULL),
(32, 178, 59, 50, 217, NULL),
(33, 192, 66, 53, 218, NULL),
(34, 181, 50, 50, 219, NULL),
(35, 155, 33, 50, 220, NULL),
(36, 101, 50, 54, 221, NULL),
(37, 140, 45, 51, 222, NULL),
(38, 220, 66, 62, 223, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `info_a`
--

CREATE TABLE IF NOT EXISTS `info_a` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `text_en` text,
  `text_tr` text,
  `text_ru` text,
  `text_it` text NOT NULL,
  `text_fr` text NOT NULL,
  `text_de` text NOT NULL,
  `text_ka` text NOT NULL,
  `text_ar` text NOT NULL,
  `file_url` varchar(255) DEFAULT NULL,
  `add_user_id` int(10) DEFAULT NULL,
  `order` int(10) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=479 ;

-- --------------------------------------------------------

--
-- Table structure for table `info_category`
--

CREATE TABLE IF NOT EXISTS `info_category` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `name_en` varchar(255) NOT NULL,
  `name_it` varchar(255) NOT NULL,
  `name_fr` varchar(255) NOT NULL,
  `name_de` varchar(255) NOT NULL,
  `name_ar` varchar(255) NOT NULL,
  `name_tr` varchar(255) NOT NULL,
  `name_ru` varchar(255) NOT NULL,
  `name_ka` varchar(255) NOT NULL,
  `status` int(10) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `info_category`
--

INSERT INTO `info_category` (`id`, `name_en`, `name_it`, `name_fr`, `name_de`, `name_ar`, `name_tr`, `name_ru`, `name_ka`, `status`) VALUES
(1, 'Tbilisi tours', '', '', '', '', '', '', '', 1),
(2, 'Georgia tours', '', '', '', '', '', '', '', 1),
(3, 'Off Road adventures', '', '', '', '', '', '', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `info_q`
--

CREATE TABLE IF NOT EXISTS `info_q` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `text_ru` varchar(255) NOT NULL,
  `text_tr` varchar(255) NOT NULL,
  `text_en` varchar(255) NOT NULL,
  `text_it` varchar(255) NOT NULL,
  `text_fr` varchar(255) NOT NULL,
  `text_de` varchar(255) NOT NULL,
  `text_ka` varchar(255) NOT NULL,
  `text_ar` varchar(255) NOT NULL,
  `type_id` int(10) DEFAULT NULL,
  `answer_ids` text,
  `alias_id` int(100) NOT NULL,
  `add_user_id` int(10) NOT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=116 ;

-- --------------------------------------------------------

--
-- Table structure for table `info_type`
--

CREATE TABLE IF NOT EXISTS `info_type` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `type` varchar(255) DEFAULT NULL,
  `info_category_id` int(10) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=22 ;

--
-- Dumping data for table `info_type`
--

INSERT INTO `info_type` (`id`, `type`, `info_category_id`, `status`) VALUES
(1, 'Transport', NULL, 1),
(2, 'Events', NULL, 1),
(6, 'Attractions', NULL, 1),
(7, 'Other', NULL, 1),
(8, 'Places', NULL, 1),
(9, 'Food', NULL, 1),
(10, 'Restaurants', NULL, 1),
(11, 'Cafes', NULL, 1),
(12, 'Drinks', NULL, 1),
(13, 'Hostels', NULL, 1),
(14, 'Tour', NULL, 1),
(16, 'One day tours', 2, 1),
(17, 'Questions and answers', NULL, 1),
(18, 'Answer tamplates', NULL, 1),
(19, 'Tbilisi tours', NULL, 1),
(20, 'Test (For developers only)', NULL, 1),
(21, 'Transfers', NULL, 1);

-- --------------------------------------------------------

--
-- Table structure for table `language`
--

CREATE TABLE IF NOT EXISTS `language` (
  `id` int(15) NOT NULL AUTO_INCREMENT,
  `language` varchar(255) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `language`
--

INSERT INTO `language` (`id`, `language`, `status`) VALUES
(1, 'English', 1),
(2, 'Türkçe', 1),
(3, 'Русский', 1);

-- --------------------------------------------------------

--
-- Table structure for table `message`
--

CREATE TABLE IF NOT EXISTS `message` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `customer_id` int(10) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `text` text NOT NULL,
  `date` date NOT NULL,
  `status` int(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=127 ;


-- --------------------------------------------------------

--
-- Table structure for table `meta_tags`
--

CREATE TABLE IF NOT EXISTS `meta_tags` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clients_id` int(11) DEFAULT NULL,
  `title_en` varchar(55) DEFAULT NULL,
  `title_tr` varchar(55) DEFAULT NULL,
  `title_ru` varchar(55) DEFAULT NULL,
  `description_en` varchar(255) DEFAULT NULL,
  `description_tr` varchar(255) DEFAULT NULL,
  `description_ru` varchar(255) DEFAULT NULL,
  `og_url_en` text,
  `og_url_tr` text NOT NULL,
  `og_url_ru` text NOT NULL,
  `og_site_name_en` text,
  `og_site_name_tr` text NOT NULL,
  `og_site_name_ru` text NOT NULL,
  `og_image` text,
  `og_video` text,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=47 ;

--
-- Dumping data for table `meta_tags`
--

INSERT INTO `meta_tags` (`id`, `clients_id`, `title_en`, `title_tr`, `title_ru`, `description_en`, `description_tr`, `description_ru`, `og_url_en`, `og_url_tr`, `og_url_ru`, `og_site_name_en`, `og_site_name_tr`, `og_site_name_ru`, `og_image`, `og_video`, `status`) VALUES
(2, 44, 'Tbilisi In Motion -  Tbilisi Free Tours', NULL, NULL, 'A Time Lapse video, that represent unseen view of beautiful city Tbilisi.', NULL, NULL, 'http://tbilisifreetours.com/Tbilisi-In-Motion', '', '', 'Tbilisi Free Tours', '', '', 'http://tbilisifreetours.com/application/images/Free-walking-tour-Tbilisi.jpg', '', 1),
(3, 45, 'Project N2 and Friends @Generator 9.8', NULL, NULL, 'Jazz improvisation', NULL, NULL, 'http://tbilisifreetours.com/Project-N2-and-Friends-@Generator-9.8', '', '', 'Project N2 and Friends @Generator 9.8', '', '', 'http://tbilisifreetours.com/application/images//generator.jpg', '', 1),
(4, 47, 'Karaoke Battle in METRO BAR', 'Karaoke Battle METRO BAR&#039;da', 'Караоке беттл в Метро баре', 'Karaoke evenings continue in Metro bar. In January 19 under the leadership of Dave Cornell.', 'Metro barda Karaoke akşamları devam ediyor. 19 Ocak&#039;ta Dave Cornell &ouml;nderliğinde.', 'Вечера караоке продолжются в Metro баре. 19 января под руководством Дэйва Корнелл.', 'http://tbilisifreetours.com/Karaoke-Battle-in-METRO-BAR', 'http://tbilisifreetours.com/tr/Karaoke-Battle-METRO-BARda', 'http://tbilisifreetours.com/ru/%D0%9A%D0%B0%D1%80%D0%B0%D0%BE%D0%BA%D0%B5-%D0%B1%D0%B5%D1%82%D1%82%D0%BB-%D0%B2-%D0%9C%D0%B5%D1%82%D1%80%D0%BE-%D0%B1%D0%B0%D1%80%D0%B5/', 'http://www.tbilisifreetours.com/Karaoke-Battle-in-METRO-BAR', 'Karaoke Battle METRO BAR&#039;da', 'Караоке беттл в Метро баре', 'http://tbilisifreetours.com/application/images//Karaoke-battle-in-metro-bar-m.jpg', '', 1),
(5, 48, 'The natural born lovers at PAM club', 'Doğal olarak doğan aşıklar PAM kul&uuml;bde', 'Естественнорожденные любители в РАМ клубе', 'For all of you Blues lovers in Tbilisi City , join us on Thursday evening to pass it in crazy bluesy tunes. As always in PAM Club you will get huge drive and energy release. Nothing can B better than time you spend in and with blues.\nFree entry!', 'Tiflis&#039;deki Bluz hayranları i&ccedil;in! Perşembe akşam bize katılın ve m&uuml;hteşem melodilerimizi dinleyin! Her zaman olduğu gibi PAM kul&uuml;p&#039;te bluz dinlemekten daha iyi ne olabilir ki.\nGiriş &uuml;cretsizdir.', 'Для всех любителей Блюза в Тбилиси! Присоединитесь к нам в четверг вечером и насладитесь нашими сумасшедшими блюзовыми мелодиями. Как всегда в РАМ клубе. Ничто не может быть лучше, времени, проведенного слушая блюз.\nВход бесплатный.', 'http://tbilisifreetours.com/The-natural-born-lovers-at-PAM-club', 'http://tbilisifreetours.com/Dogal-dogan-asiklar-PAM-kulubde', 'http://tbilisifreetours.com/%D0%95%D1%81%D1%82%D0%B5%D1%81%D1%82%D0%B2%D0%B5%D0%BD%D0%BD%D0%BE%D1%80%D0%BE%D0%B6%D0%B4%D0%B5%D0%BD%D0%BD%D1%8B%D0%B5-%D0%BB%D1%8E%D0%B1%D0%B8%D1%82%D0%B5%D0%BB%D0%B8-%D0%B2-%D0%A0%D0%90%D0%9C-%D0%BA%D0%BB%D1%83%D0%B1%D0%B5', 'The natural born lovers at PAM club', 'Doğal olarak doğan aşıklar PAM kul&uuml;bde', 'Естественнорожденные любители в РАМ клубе', 'http://tbilisifreetours.com/application/images/PAM-club.jpg', '', 1),
(6, 50, 'Mariam Kaviladze&#039;s Poetry @PAM club', 'Mariam Kaviladze&#039;nin şiiri PAM Kul&uuml;p&#039;te', 'Поэзия Мариама Кавиладзе в PAM клубе', 'We guarantee you an intellectually rich evening, with pleasant background music.\nAlso, in the second part of the evening George Sisauri will read his Georgian poems as well.', 'Zevkli bir arka plan m&uuml;ziği eşliğinde zihinsel olarak zengin bir akşam sizi temin ediyoruz.\nAyrıca akşamın ikinci yarısında George Sisauri &ouml;z G&uuml;rc&uuml; şiirlerini de okuyacak.', 'Мы гарантируем Вам интеллектуально богатый вечер, с приятной фоновой музыкой.\nКроме того, во второй части вечера Гиорги Сисаури будет читать свои грузинские стихотворения.', 'http://tbilisifreetours.com/Mariam-Kaviladzes-Poetry-PAM-club', 'http://tbilisifreetours.com/Mariam-Kaviladzenin-shiiri-PAM%20club', 'http://tbilisifreetours.com/%D0%9F%D0%BE%D1%8D%D0%B7%D0%B8%D1%8F-%D0%9C%D0%B0%D1%80%D0%B8%D0%B0%D0%BC%D0%B0-%D0%9A%D0%B0%D0%B2%D0%B8%D0%BB%D0%B0%D0%B4%D0%B7%D0%B5-PAM-%D0%BA%D0%BB%D1%83%D0%B1%D0%B5', 'Mariam Kaviladze&#039;s Poetry @PAM club', 'Mariam Kaviladze&#039;nin şiiri PAM Kul&uuml;p&#039;te', 'Поэзия Мариама Кавиладзе в PAM клубе', 'http://tbilisifreetours.com/application/images/Mariam-Kaviladzes-Poetry-Pam-club.jpg', '', 1),
(7, 51, 'Domenico Rosa &bull; Riccardo &bull; Cobert &bull; Tomm', 'Domenico Rosa &bull; Riccardo &bull; Cobert &bull; Tomm', 'Domenico Rosa &bull; Riccardo &bull; Cobert &bull; Tomm', 'Domenico Rosa &bull; Riccardo &bull; Cobert &bull; Tomma / / / Berika &bull; Skyra', 'Domenico Rosa &bull; Riccardo &bull; Cobert &bull; Tomma / / / Berika &bull; Skyra', 'Domenico Rosa &bull; Riccardo &bull; Cobert &bull; Tomma / / / Berika &bull; Skyra', 'http://tbilisifreetours.com/Domenico-Rosa-Riccardo-Cobert-Tomma-Berika-Skyra', 'http://tbilisifreetours.com/Domenico-Rosa-Riccardo-Cobert-Tomma-Berika-Skyra-t', 'http://tbilisifreetours.com/Domenico-Rosa-Riccardo-Cobert-Tomma-Berika-Skyra-ru', 'Domenico Rosa &bull; Riccardo &bull; Cobert &bull; Tomma / / / Berika &bull; Skyra', 'Domenico Rosa &bull; Riccardo &bull; Cobert &bull; Tomma / / / Berika &bull; Skyra', 'Domenico Rosa &bull; Riccardo &bull; Cobert &bull; Tomma / / / Berika &bull; Skyra', 'http://tbilisifreetours.com/application/images/ddd.jpg', '', 1),
(8, 52, 'Zura Ramishvili Trio at Jazz Cafe Singer', 'Zura Ramishvili Trio Caz Kafe Singer&#039;de', 'Зура Рамишвили Трио в Джаз кафе Singer', 'Zura Ramishvili/ზურა რამიშვილი (piano/პიანო)\nLevan Deisadze/ლევან დეისაძე (bass / ბასი)\nGio Kapanadze/გიო კაპანაძე (drums / დრამი)', 'Zura Ramişvili (piano)\nLevan Deisadze (bas)\nGio Kapanadze (bavullar)', 'Зура Рамишвили (пиано)\nЛеван Деисадзе (бас )\nГио Капанадзе (барабаны)', 'http://tbilisifreetours.com/Zura-Ramishvili-Trio-Jazz-Cafe-Singer', 'http://tbilisifreetours.com/Zura-Ramishvili-Trio-Caz-Kafe-Singerde', 'http://tbilisifreetours.com/%D0%97%D1%83%D1%80%D0%B0-%D0%A0%D0%B0%D0%BC%D0%B8%D1%88%D0%B2%D0%B8%D0%BB%D0%B8-%D0%A2%D1%80%D0%B8%D0%BE-%D0%94%D0%B6%D0%B0%D0%B7-%D0%BA%D0%B0%D1%84%D0%B5-Singer', 'http://tbilisifreetours.com/Zura-Ramishvili-Trio-Jazz-Cafe-Singer', 'Zura Ramishvili Trio Caz Kafe Singer&#039;de', 'Зура Рамишвили Трио в Джаз кафе Singer', 'http://tbilisifreetours.com/application/images/Jazz-Cafe-Singer.jpg', '', 1),
(9, 54, 'Salsa - Kizomba - Bachata Party', 'Salsa - Kizomba - Ba&ccedil;ata Partisi', 'Вечеринк Сальса - Кизомба - Бачата в Тбилиси', 'Salsa Caliente Tbilisi PRESENTS - Social Dance Party in Tbilisi (SALSA, BACHATA, KIZOMBA...) \nFREE Entrance!', 'Salsa Caliente Tbilisi SUNAR - Tiflis Sosyal Dans Partisi (SALSA, BACHATA, KIZOMBA ...)\nGgiriş &uuml;cretsiz&#039;dir!', 'Salsa Caliente Tbilisi приглашает всех любителей латино-американских и других социальных танцев на вечеринку в Tiflis Brunch! Тех, кто не умеет танцевать, аниматоры на месте обучат самым простым и основным движениям.\nБесплатный Вход', 'http://tbilisifreetours.com/Salsa-Kizomba-Bachata-Party-Tbilisi', 'http://tbilisifreetours.com/Salsa-Kizomba-Bachata-Partisi-Tiflis', 'http://tbilisifreetours.com/%D0%A1%D0%B0%D0%BB%D1%8C%D1%81%D0%B0-%D0%9A%D0%B8%D0%B7%D0%BE%D0%BC%D0%B1%D0%B0-%D0%91%D0%B0%D1%87%D0%B0%D1%82%D0%B0-%D0%A2%D0%B1%D0%B8%D0%BB%D0%B8%D1%81%D0%B8-%D0%92%D0%B5%D1%87%D0%B5%D1%80%D0%B8%D0%BD%D0%BA', 'Salsa - Kizomba - Bachata Party', 'Salsa - Kizomba - Ba&ccedil;ata Partisi', 'Вечеринк Сальса - Кизомба - Бачата в Тбилиси', 'http://tbilisifreetours.com/application/images/Salsa-Caliente.jpg', '', 1),
(10, 40, 'FREE city tour in Tbilisi', '&Uuml;CRETSİZ Tiflis turu', 'Бесплатная экскурсия по Тбилиси', 'See the famous city landmarks, discover places that are not shown to the others...', '&Uuml;nl&uuml; şehir simgelerine bakacaksınız, diğerleri g&ouml;sterilmeyen yerleri keşfedeceksiniz....', 'Знаменитые достопримечательности города, грузинские легенды,  места, которые не показывают другим!', 'http://tbilisifreetours.com/FREE-city-tour-Tbilisi', 'http://tbilisifreetours.com/tr/UCRETSIZ-Tiflis-%C5%9Fehir-turu/', 'http://tbilisifreetours.com/%D0%91%D0%B5%D1%81%D0%BF%D0%BB%D0%B0%D1%82%D0%BD%D0%B0%D1%8F-%D1%8D%D0%BA%D1%81%D0%BA%D1%83%D1%80%D1%81%D0%B8%D1%8F-%D0%BF%D0%BE-%D0%A2%D0%B1%D0%B8%D0%BB%D0%B8%D1%81%D0%B8', 'FREE city tour in Tbilisi', '&Uuml;CRETSİZ Tiflis turu', 'Бесплатная экскурсия по Тбилиси', 'http://tbilisifreetours.com/application/images/hall_pc1.jpg', '', 1),
(11, 63, 'Georgian Folk dance in Tbilisi', 'Tiflis&#039;te G&uuml;rc&uuml; Halk Dansları', 'Грузинские народные танцы в Тбилиси', 'Georgian folk dance and music in Tbilisi.', 'G&uuml;rc&uuml; halk dans ve m&uuml;ziği Tifliste', 'Грузинские народные танцы и музыка в Тбилиси', 'http://tbilisifreetours.com/Georgian-Folk-dance-Tbilisi/', 'http://tbilisifreetours.com/tr/Tifliste-Gurcu-Halk-Danslari/', 'http://tbilisifreetours.com/ru/Грузинские-народные-танецы-Тбилиси/', 'Georgian Folk dance and music in Tbilisi', 'Tiflis&#039;te G&uuml;rc&uuml; Halk Dansları', 'Грузинские народные танцы в Тбилиси', 'http://tbilisifreetours.com/application/images//Georgian-folk-dance.png', '', 1),
(15, 73, 'Mtsvadi - Georgian barbecue', NULL, 'Мцвади - грузинский шашлык', 'Description of traditional Georgian barbecue by Tbilisi Free Tours team for guests of Tbilisi and Georgia', NULL, 'Описание традиционного грузинского шашлыка от команды Tbilisi Free Tours для гостей Грузии и Тбилиси', 'http://tbilisifreetours.com/Georgian-barbecue-Mtsvadi', '', 'http://tbilisifreetours.com/Мтсвади-грузинский-шашлык', 'Mtsvadi - Georgian barbecue', '', 'Мцвади - грузинский шашлык', 'http://tbilisifreetours.com/application/images//mtsvadi.jpg', '', 1),
(12, 65, 'Transport to Gudauri', 'Gudauri&#039;ye ulaşım', 'Транспорт в Гудаури', 'How to get to Gudauri by yourself!', 'Gudauri nasıl gidebileceksiniz?', 'Как добраться до Гудаури самостоятельно!', 'http://tbilisifreetours.com/Transport-to-Gudauri', 'http://tbilisifreetours.com/tr/Gudauriye-ulasim/', 'http://tbilisifreetours.com/ru/%D0%A2%D1%80%D0%B0%D0%BD%D1%81%D0%BF%D0%BE%D1%80%D1%82-%D0%B2-%D0%93%D1%83%D0%B4%D0%B0%D1%83%D1%80%D0%B8/', 'Transport to Gudauri', 'Gudauri&#039;ye ulaşım', 'Транспорт в Гудаури', 'http://tbilisifreetours.com/application/images//didube.jpg', '', 1),
(13, 68, NULL, NULL, 'Какие блюда попробовать в Грузии', NULL, NULL, 'Наилучшее из грузинской кухни', NULL, '', 'http://tbilisifreetours.com/%D0%9A%D0%B0%D0%BA%D0%B8%D0%B5-%D0%B1%D0%BB%D1%8E%D0%B4%D0%B0-%D0%BF%D0%BE%D0%BF%D1%80%D0%BE%D0%B1%D0%BE%D0%B2%D0%B0%D1%82%D1%8C-%D0%B2-%D0%93%D1%80%D1%83%D0%B7%D0%B8%D0%B8', NULL, '', 'Какие блюда попробовать в Грузии', 'http://tbilisifreetours.com/application/images/ojakhuri.jpg', '', 1),
(14, 72, 'Transport to Mtskheta and Jvari', NULL, NULL, 'Transport to Mtskheta and Jvari from Tbilisi Didube bus station. Tbilisi, Georgia', NULL, NULL, 'http://tbilisifreetours.com/Transport-to-Mtskheta-from-Tbilisi', '', '', 'Transport to Mtskheta and Jvari', '', '', 'http://tbilisifreetours.com/application/images//Jvari.png', '', 1),
(16, 74, 'Ojakhuri', NULL, 'Оджахури', 'A brief description of OJAKHURI by Tbilisi Free Tours team for the guests of Tbilisi and Georgia.', NULL, 'Краткое описание ОДЖАХУРИ от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/Ojakhuri', '', 'http://tbilisifreetours.com/Оджахури', 'Ojakhuri', '', 'Оджахури', 'http://tbilisifreetours.com/application/images/ojakhuri.jpg', '', 1),
(17, 75, 'Ostri', NULL, 'Остри', 'Brief description of OSTTRI by Tbilisi Free Tours team for the guests of Tbilisi and Georgia', NULL, 'Краткое описание ОСТРИ от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/Ostri', '', 'http://tbilisifreetours.com/Остри', 'Ostri', '', 'Остри', 'http://tbilisifreetours.com/application/images//ostri1.png', '', 1),
(18, 76, 'Kharcho', NULL, 'Суп Харчо', 'Brief description of Kharcho by Tbilisi Free Tours team for the guests of Tbilisi and Georgia', NULL, 'Краткое описание Харчо от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/Kharcho', '', 'http://tbilisifreetours.com/Суп-Харчо', 'Kharcho', '', 'Суп Харчо', 'http://tbilisifreetours.com/application/images//Kharcho.png', '', 1),
(19, 77, 'Chikhirtma', NULL, 'Чихиртма', 'Brief description of Chikhirtma by Tbilisi Free Tours team for the guests of Tbilisi and Georgia', NULL, 'Краткое описание Чихиртмы от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/Chikhirtma', '', 'http://tbilisifreetours.com/Чихиртма', 'Chikhirtma', '', 'Чихиртма', 'http://tbilisifreetours.com/application/images/chikhirtma.png', '', 1),
(20, 78, 'Lobio', NULL, 'Лобио', 'Brief description of Lobio by Tbilisi Free Tours team for the guests of Tbilisi and Georgia', NULL, 'Краткое описание Лобио от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/Lobio', '', 'http://tbilisifreetours.com/Лобио', 'Lobio', '', 'Лобио', 'http://tbilisifreetours.com/application/images//lobio1.png', '', 1),
(21, 79, 'Ajarian khachapuri', NULL, 'Аджарское хачапури', 'Brief description of Ajarian khachapuri by Tbilisi Free Tours team for the guests of Tbilisi and Georgia', NULL, 'Краткое описание Аджарского хачапури от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/%D0%90jarian-khachapuri', '', 'http://tbilisifreetours.com/Аджарское-хачапури', 'Ajarian khachapuri', '', 'Аджарское хачапури', 'http://tbilisifreetours.com/application/images//ajaruli.png', '', 1),
(22, 80, 'Megrelian khachapuri', NULL, 'Мегрельское Хачапури', 'Brief description of Megrelian khachapuri by Tbilisi Free Tours team for the guests of Tbilisi and Georgia', NULL, 'Краткое описание Мегрельского Хачапури от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/Megrelian-khachapuri', '', 'http://tbilisifreetours.com/Мегрельское-Хачапури', 'Megrelian khachapuri', '', 'Мегрельское Хачапури', 'http://tbilisifreetours.com/application/images//megruli.png', '', 1),
(23, 81, 'Imeretian Khachapuri', NULL, 'Имеретинское Хачапури', 'Brief description of Imeretian Khachapuri by Tbilisi Free Tours team for the guests of Tbilisi and Georgia', NULL, 'Краткое описание Имеретинского Хачапури от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/Imeretian-Khachapuri', '', 'http://tbilisifreetours.com/Имеретинское Хачапури', 'Imeretian Khachapuri', '', 'Имеретинское Хачапури', 'http://tbilisifreetours.com/application/images//imeruli.png', '', 1),
(24, 82, 'Lobiani', NULL, 'Лобиани', 'Brief description of Lobiani by Tbilisi Free Tours team for the guests of Tbilisi and Georgia', NULL, 'Краткое описание Лобиани от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/Lobiani', '', 'http://tbilisifreetours.com/Лобиани', 'Lobiani', '', 'Лобиани', 'http://tbilisifreetours.com/application/images//lobiani.png', '', 1),
(25, 83, 'Khinkali', NULL, 'Хинкали', 'Brief description of Khinkali by Tbilisi Free Tours team for the guests of Tbilisi and Georgia', NULL, 'Краткое описание Хинкали от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/Khinkali', '', 'http://tbilisifreetours.com/Хинкали', 'Khinkali', '', 'Хинкали', 'http://tbilisifreetours.com/application/images//khinkali.png', '', 1),
(26, 84, 'Churchkhela', NULL, 'Чурчхела', 'Brief description of Churchkhela by Tbilisi Free Tours team for the guests of Tbilisi and Georgia', NULL, 'Краткое описание Чурчхелы от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/Churchkhela', '', 'http://tbilisifreetours.com/Чурчхела/', 'Churchkhela', '', 'Чурчхела', 'http://tbilisifreetours.com/application/images//churchkhela.png', '', 1),
(27, 85, 'Machakhela', NULL, 'Мачахела', 'Brief description of Machakhela restaurant by Tbilisi Free Tours team for guests of Tbilisi and Georgia', NULL, 'Краткое описание Ресторана Мачахела от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/Machakhela', '', 'http://tbilisifreetours.com/Ресторан-Мачахела', 'Machakhela', '', 'Ресторан Мачахела', 'http://tbilisifreetours.com/application/images//machakhela1.png', '', 1),
(28, 86, 'Restaurant Pasanauri', NULL, 'Ресторан Пасанаури', 'Brief description of Restaurant Pasanauri by Tbilisi Free Tours team for the guests of Tbilisi and Georgia', NULL, 'Краткое описание  Ресторана Пасанаури от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/Restaurant-Pasanauri', '', 'http://tbilisifreetours.com/Ресторан-Пасанаури/', 'Restaurant Pasanauri', '', 'Ресторан Пасанаури', 'http://tbilisifreetours.com/application/images//pasanauri-restaurant.png', '', 1),
(29, 87, 'Racha Dukhan', NULL, 'Ресторан Рача', 'Brief description of Racha Dukhan by Tbilisi Free Tours team for the guests of Tbilisi and Georgia', NULL, 'Краткое описание Ресторана Рача от команды Tbilisi Free Tours для гостей Тбилиси и Грузии.', 'http://tbilisifreetours.com/Restaurant-Racha', '', 'http://tbilisifreetours.com/Ресторан-Рача', 'Racha Dukhan', '', 'Ресторан Рача', 'http://tbilisifreetours.com/application/images//Racha-dukhan.png', '', 1),
(30, 88, '144 Stairs Cafe', NULL, NULL, 'Brief description of  144 Stairs Cafe by Tbilisi Free Tours team for the guests of Tbilisi and Georgia', NULL, NULL, 'http://tbilisifreetours.com/144-Stairs-Cafe', '', '', '144 Stairs Cafe', '', '', 'http://tbilisifreetours.com/application/images//144-stairs-cafe.png', '', 1),
(31, 89, 'Sofia Melnikova&#039;s Fantastic Douqan', NULL, NULL, 'Brief description of Sofia Melnikova&#039;s Fantastic Douqan by Tbilisi Free Tours team for guests of Tbilisi and Georgia', NULL, NULL, 'http://tbilisifreetours.com/Sofia-Melnikovas-Fantastic-Douqan', '', '', 'Sofia Melnikova&#039;s Fantastic Douqan', '', '', 'http://tbilisifreetours.com/application/images//sofa-melnikovas-fantastic-douqan.png', '', 1),
(32, 90, 'Art-Cafe Home', NULL, NULL, 'Brief description of Art-Cafe Home by Tbilisi Free Tours team for guests of Tbilisi and Georgia', NULL, NULL, 'http://tbilisifreetours.com/Art-Cafe-Home-Tbilisi', '', '', 'Art-Cafe Home', '', '', 'http://tbilisifreetours.com/application/images//art-cafe-home1.png', '', 1),
(33, 91, 'Moulin Electrique', NULL, NULL, 'Brief description of Moulin Electrique Cafe by Tbilisi Free Tours team for guests of Tbilisi and Georgia', NULL, NULL, 'http://tbilisifreetours.com/Moulin-Electrique', '', '', 'Moulin Electrique', '', '', 'http://tbilisifreetours.com/application/images//Moulin-Electrique1.jpg', '', 1),
(34, 92, 'Burger House', NULL, NULL, 'Brief description of Burger House by Tbilisi Free Tours team for guests of Tbilisi and Georgia', NULL, NULL, 'http://tbilisifreetours.com/Burger-House-Tbilisi', '', '', 'Burger House', '', '', 'http://tbilisifreetours.com/application/images//burger-house1.jpg', '', 1),
(35, 93, 'Barbarestan', NULL, NULL, 'Brief description of restaurant Barbarestan by Tbilisi Free Tours team for guests of Tbilisi and Georgia', NULL, NULL, 'http://tbilisifreetours.com/Restaurant-Barbarestan-Tbilisi', '', '', 'Barbarestan', '', '', 'http://tbilisifreetours.com/application/images//barbarestan1.jpg', '', 1),
(36, 94, 'Saint George Hostel', NULL, NULL, 'Brief description of Saint George Hostel by Tbilisi Free Tours team for guests of Tbilisi and Georgia', NULL, NULL, 'http://tbilisifreetours.com/Saint-George-Hostel', '', '', 'Saint George Hostel', '', '', 'http://tbilisifreetours.com/application/images/St-George4-1.jpg', '', 1),
(37, 95, '2nd Tbilisi International Dance Festival', NULL, NULL, '2nd Tbilisi International Dance Festival', NULL, NULL, 'http://tbilisifreetours.com/Second-Tbilisi-International-Dance-Festival', '', '', '2nd Tbilisi International Dance Festival', '', '', 'http://tbilisifreetours.com/application/images//2nd-Tbilisi-International-Dance-Festival.jpg', '', 1),
(38, 97, 'Tbilisi-Mtskheta-Jvari One day tour', NULL, 'Однодневная экскурсия Тбилиси - Мцхета - Джвари', 'We will walk you through the ancient streets of Old City of Tbilisi, Mtskheta, Jvari church introducing Georgian legends and stories....', NULL, 'Откроете для себя сокровище Старого Тбилиси,  Мцхеты, посетите монастырь Джвари на вершине холма!', 'http://tbilisifreetours.com/Tbilisi-Mtskheta-Jvari-One-day-tour', '', 'http://tbilisifreetours.com/Однодневная-экскурсия-Тбилиси-Мцхета-Джвари', 'Tbilisi-Mtskheta-Jvari One day tour', '', 'Однодневная экскурсия Тбилиси - Мцхета - Джвари', 'http://tbilisifreetours.com/application/images/jvari.jpg', '', 1),
(39, 98, 'Kutaisi-Prometheus-caves', NULL, 'Экскурсия в Кутаиси и Пещеру Прометея', 'We are going to Kutaisi, one of the ancient Colchis cities and the second large city of Georgia.', NULL, 'Посетите Кутаиси - Столицу древнего Колхидского царства, насладитесь красотой Пещеры Прометея!', 'http://tbilisifreetours.com/Kutaisi-Prometheus-caves', '', 'http://tbilisifreetours.com/Экскурсия-в-Кутаиси-и-Пещеру-Прометея', 'Kutaisi-Prometheus-caves', '', 'Экскурсия в Кутаиси и Пещеру Прометея', 'http://tbilisifreetours.com/application/images//Prometheus-caves.jpg', '', 1),
(40, 99, 'Kazbegi', NULL, 'Тур в Казбеги', 'We will visit the ancient fortress Ananuri, see the Arch of Friendship, mount Gergeti...', NULL, 'Тур в Казбеги с визитом в крепость Ананури, Арка дружбы, Гергети!', 'http://tbilisifreetours.com/Tour-to-Kazbegi', '', 'http://tbilisifreetours.com/Тур-в-Казбеги', 'One day tour to Kazbegi', '', 'Тур в Казбеги', 'http://tbilisifreetours.com/application/images//Stefantsminda.jpg', '', 1),
(41, 102, 'Review Free Tbilisi Tour', NULL, NULL, 'Guideline of how to review &quot;Free Tbilisi Tour&quot; in various \n socialmedias', NULL, NULL, 'http://tbilisifreetours.com/review', '', '', 'http://tbilisifreetours.com/review', '', '', '', '', 1),
(42, 103, 'Narikala Fortress', NULL, NULL, 'Narikala is an ancient fortress overlooking Tbilisi, the capital of Georgia, and the Kura River.', NULL, NULL, 'http://tbilisifreetours.com/Narikala-Fortress', '', '', 'Narikala Fortress', '', '', 'http://tbilisifreetours.com/application/images//narikala_fortress_1.jpg', '', 1),
(43, 107, 'Tbilisi Full Day Tour', NULL, 'Однодневная экскурсия по Тбилиси', 'Discover old and modern Tbilisi in one day tour: Agmashenebeli Av., Mtatsminda, Narikala fortress, Holy Trinity Cathedral,  Old Tbilisi, Freedom Square ....', NULL, 'Откройте для себя старый и современный Тбилиси: Старый город, собор Святой Троицы, пр. Агмашенебели, Мтацминда.', 'http://tbilisifreetours.com/Tbilisi-Full-Day-Tour', '', 'http://tbilisifreetours.com/Однодневная-экскурсия-по-Тбилиси', 'Tbilisi Full Day Tour', '', 'Однодневная экскурсия по Тбилиси', 'http://tbilisifreetours.com/application/images/Tbilisi-full-day-tour.jpg', '', 1),
(44, 108, 'Private walking tour of Tbilisi', NULL, NULL, 'Get acquainted with the Tbilisi Old city with our private walking tour!', NULL, NULL, 'http://tbilisifreetours.com/Private-walking-tour-of-Tbilisi', '', '', 'Private walking tour of Tbilisi', '', '', 'http://tbilisifreetours.com/application/images//PrivatewalkingtourofTbilisi.jpg', '', 1),
(45, 106, NULL, NULL, 'Однонеяная Экскурсия в Кахети', NULL, NULL, 'Кахети: Алазанская долина - родина вина, Сигнахи -город любви, Монастырь Св. Нино в Бодбе, святой истояник, дегустация кахетинских вин!', NULL, '', 'http://tbilisifreetours.com/Однонеяная-Экскурсия-в-Кахети', NULL, '', 'Однонеяная Экскурсия в Кахети', 'http://tbilisifreetours.com/application/images//Kakheti-Alazani-valley-khareba.jpg', '', 1),
(46, 110, 'Transfers in Georgia', NULL, 'Трансферы по Грузии', 'Transfers to all directions in Georgia: From/to Tbilisi international airport, Kutaisi, Batumi, Kazbegi', NULL, 'Трансферы по всем направлениям в Грузии: от / до международного аэропорта Тбилиси, Кутаиси, Батуми, Казбеги', 'http://tbilisifreetours.com/Transfers-in-Georgia', '', 'http://tbilisifreetours.com/Трансферы-по-Грузии', 'Transfers in Georgia', '', 'Трансферы по Грузии', 'http://tbilisifreetours.com/application/images//transfer.jpg', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `numbers`
--

CREATE TABLE IF NOT EXISTS `numbers` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `event_type_id` int(10) DEFAULT NULL,
  `number` int(10) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=427 ;

--
-- Dumping data for table `numbers`
--

INSERT INTO `numbers` (`id`, `event_type_id`, `number`) VALUES
(1, 2, 1),
(2, 2, 2),
(3, 2, 3),
(4, 2, 4),
(5, 2, 5),
(6, 2, 6),
(7, 2, 7),
(8, 2, 8),
(9, 2, 9),
(10, 2, 10),
(11, 2, 11),
(12, 2, 12),
(13, 2, 13),
(14, 2, 14),
(15, 2, 15),
(16, 2, 16),
(17, 2, 17),
(18, 2, 18),
(19, 2, 19),
(20, 2, 20),
(21, 2, 21),
(22, 2, 22),
(23, 2, 23),
(24, 2, 24),
(25, 2, 25),
(26, 2, 26),
(27, 2, 27),
(28, 2, 28),
(29, 2, 29),
(30, 2, 30),
(31, 2, 31),
(32, 2, 32),
(33, 2, 33),
(34, 2, 34),
(35, 2, 35),
(36, 2, 36),
(37, 2, 37),
(38, 2, 38),
(39, 2, 39),
(40, 2, 40),
(41, 2, 41),
(42, 2, 42),
(43, 2, 43),
(44, 2, 44),
(45, 2, 45),
(46, 2, 46),
(47, 2, 47),
(48, 2, 48),
(49, 2, 49),
(50, 2, 50),
(51, 2, 51),
(52, 2, 52),
(53, 2, 53),
(54, 2, 54),
(55, 2, 55),
(56, 2, 56),
(57, 2, 57),
(58, 2, 58),
(59, 2, 59),
(60, 2, 60),
(61, 2, 61),
(62, 2, 62),
(63, 2, 63),
(64, 2, 64),
(65, 2, 65),
(66, 2, 66),
(67, 2, 67),
(68, 2, 68),
(69, 2, 69),
(70, 2, 70),
(71, 2, 71),
(72, 2, 72),
(73, 2, 73),
(74, 2, 74),
(75, 2, 75),
(76, 2, 76),
(77, 2, 77),
(78, 2, 78),
(79, 2, 79),
(80, 2, 80),
(81, 2, 81),
(82, 2, 82),
(83, 2, 83),
(84, 2, 84),
(85, 2, 85),
(86, 2, 86),
(87, 2, 87),
(88, 2, 88),
(89, 2, 89),
(90, 2, 90),
(91, 2, 91),
(92, 2, 92),
(93, 2, 93),
(94, 2, 94),
(95, 2, 95),
(96, 2, 96),
(97, 2, 97),
(98, 2, 98),
(99, 2, 99),
(100, 2, 100),
(101, 2, 101),
(102, 2, 102),
(103, 2, 103),
(104, 2, 104),
(105, 2, 105),
(106, 2, 106),
(107, 2, 107),
(108, 2, 108),
(109, 2, 109),
(110, 2, 110),
(111, 2, 111),
(112, 2, 112),
(113, 2, 113),
(114, 2, 114),
(115, 2, 115),
(116, 2, 116),
(117, 2, 117),
(118, 2, 118),
(119, 2, 119),
(120, 2, 120),
(121, 2, 121),
(122, 2, 122),
(123, 2, 123),
(124, 2, 124),
(125, 2, 125),
(126, 2, 126),
(127, 2, 127),
(128, 2, 128),
(129, 2, 129),
(130, 2, 130),
(131, 2, 131),
(132, 2, 132),
(133, 2, 133),
(134, 2, 134),
(135, 2, 135),
(136, 2, 136),
(137, 2, 137),
(138, 2, 138),
(139, 2, 139),
(140, 2, 140),
(141, 2, 141),
(142, 2, 142),
(143, 2, 143),
(144, 2, 144),
(145, 2, 145),
(146, 2, 146),
(147, 2, 147),
(148, 2, 148),
(149, 2, 149),
(150, 2, 150),
(151, 2, 151),
(152, 2, 152),
(153, 2, 153),
(154, 2, 154),
(155, 2, 155),
(156, 2, 156),
(157, 2, 157),
(158, 2, 158),
(159, 2, 159),
(160, 2, 160),
(161, 2, 161),
(162, 2, 162),
(163, 2, 163),
(164, 2, 164),
(165, 2, 165),
(166, 2, 166),
(167, 2, 167),
(168, 2, 168),
(169, 2, 169),
(170, 2, 170),
(171, 2, 171),
(172, 2, 172),
(173, 2, 173),
(174, 2, 174),
(175, 2, 175),
(176, 2, 176),
(177, 2, 177),
(178, 2, 178),
(179, 2, 179),
(180, 2, 180),
(181, 2, 181),
(182, 2, 182),
(183, 2, 183),
(184, 2, 184),
(185, 2, 185),
(186, 2, 186),
(187, 2, 187),
(188, 2, 188),
(189, 2, 189),
(190, 2, 190),
(191, 2, 191),
(192, 2, 192),
(193, 2, 193),
(194, 2, 194),
(195, 2, 195),
(196, 2, 196),
(197, 2, 197),
(198, 2, 198),
(199, 2, 199),
(200, 2, 200),
(201, 2, 201),
(202, 2, 202),
(203, 2, 203),
(204, 2, 204),
(205, 2, 205),
(206, 2, 206),
(207, 2, 207),
(208, 2, 208),
(209, 2, 209),
(210, 2, 210),
(211, 2, 211),
(212, 2, 212),
(213, 2, 213),
(214, 2, 214),
(215, 2, 215),
(216, 2, 216),
(217, 2, 217),
(218, 2, 218),
(219, 2, 219),
(220, 2, 220),
(221, 2, 221),
(222, 2, 222),
(223, 2, 223),
(224, 2, 224),
(225, 2, 225),
(226, 2, 226),
(227, 2, 227),
(228, 2, 228),
(229, 2, 229),
(230, 2, 230),
(231, 2, 231),
(232, 2, 232),
(233, 2, 233),
(234, 2, 234),
(235, 2, 235),
(236, 2, 236),
(237, 2, 237),
(238, 2, 238),
(239, 2, 239),
(240, 2, 240),
(241, 2, 241),
(242, 2, 242),
(243, 2, 243),
(244, 2, 244),
(245, 2, 245),
(246, 2, 246),
(247, 2, 247),
(248, 2, 248),
(249, 2, 249),
(250, 2, 250),
(251, 2, 251),
(252, 2, 252),
(253, 2, 253),
(254, 2, 254),
(255, 2, 255),
(256, 2, 256),
(257, 2, 257),
(258, 2, 258),
(259, 2, 259),
(260, 2, 260),
(261, 2, 261),
(262, 2, 262),
(263, 2, 263),
(264, 2, 264),
(265, 2, 265),
(266, 2, 266),
(267, 2, 267),
(268, 2, 268),
(269, 2, 269),
(270, 2, 270),
(271, 2, 271),
(272, 2, 272),
(273, 2, 273),
(274, 2, 274),
(275, 2, 275),
(276, 2, 276),
(277, 2, 277),
(278, 2, 278),
(279, 2, 279),
(280, 2, 280),
(281, 2, 281),
(282, 2, 282),
(283, 2, 283),
(284, 2, 284),
(285, 2, 285),
(286, 2, 286),
(287, 2, 287),
(288, 2, 288),
(289, 2, 289),
(290, 2, 290),
(291, 2, 291),
(292, 2, 292),
(293, 2, 293),
(294, 2, 294),
(295, 2, 295),
(296, 2, 296),
(297, 2, 297),
(298, 2, 298),
(299, 2, 299),
(300, 2, 300),
(301, 2, 301),
(302, 2, 302),
(303, 2, 303),
(304, 2, 304),
(305, 2, 305),
(306, 2, 306),
(307, 2, 307),
(308, 2, 308),
(309, 2, 309),
(310, 2, 310),
(311, 2, 311),
(312, 2, 312),
(313, 2, 313),
(314, 2, 314),
(315, 2, 315),
(316, 2, 316),
(317, 2, 317),
(318, 2, 318),
(319, 2, 319),
(320, 2, 320),
(321, 2, 321),
(322, 2, 322),
(323, 2, 323),
(324, 2, 324),
(325, 2, 325),
(326, 2, 326),
(327, 2, 327),
(328, 2, 328),
(329, 2, 329),
(330, 2, 330),
(331, 2, 331),
(332, 2, 332),
(333, 2, 333),
(334, 2, 334),
(335, 2, 335),
(336, 2, 336),
(337, 2, 337),
(338, 2, 338),
(339, 2, 339),
(340, 2, 340),
(341, 2, 341),
(342, 2, 342),
(343, 2, 343),
(344, 2, 344),
(345, 2, 345),
(346, 2, 346),
(347, 2, 347),
(348, 2, 348),
(349, 2, 349),
(350, 2, 350),
(351, 2, 351),
(352, 2, 352),
(353, 2, 353),
(354, 2, 354),
(355, 2, 355),
(356, 2, 356),
(357, 2, 357),
(358, 2, 358),
(359, 2, 359),
(360, 2, 360),
(361, 2, 361),
(362, 3, 1),
(363, 3, 2),
(364, 3, 3),
(365, 3, 4),
(366, 3, 5),
(367, 3, 6),
(368, 3, 7),
(369, 3, 8),
(370, 3, 9),
(371, 3, 10),
(372, 3, 11),
(373, 3, 12),
(374, 3, 13),
(375, 3, 14),
(376, 3, 15),
(377, 3, 16),
(378, 3, 17),
(379, 3, 18),
(380, 3, 19),
(381, 3, 20),
(382, 3, 21),
(383, 3, 22),
(384, 3, 23),
(385, 3, 24),
(386, 3, 25),
(387, 3, 26),
(388, 3, 27),
(389, 3, 28),
(390, 3, 29),
(391, 3, 30),
(392, 3, 31),
(393, 3, 32),
(394, 3, 33),
(395, 3, 34),
(396, 3, 35),
(397, 3, 36),
(398, 3, 37),
(399, 3, 38),
(400, 3, 39),
(401, 3, 40),
(402, 3, 41),
(403, 3, 42),
(404, 3, 43),
(405, 3, 44),
(406, 3, 45),
(407, 3, 46),
(408, 3, 47),
(409, 3, 48),
(410, 4, 1),
(411, 4, 2),
(412, 4, 3),
(413, 4, 4),
(414, 4, 5),
(415, 4, 6),
(416, 4, 7),
(417, 4, 8),
(418, 4, 9),
(419, 4, 10),
(420, 4, 11),
(421, 4, 12),
(422, 1, 1),
(423, NULL, NULL),
(424, 4, 0),
(425, 3, 0),
(426, 2, 0);

-- --------------------------------------------------------

--
-- Table structure for table `participant_number`
--

CREATE TABLE IF NOT EXISTS `participant_number` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `customer_id` int(5) DEFAULT NULL,
  `event_id` int(3) DEFAULT NULL,
  `number` varchar(20) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=240 ;

--
-- Dumping data for table `participant_number`
--

INSERT INTO `participant_number` (`id`, `customer_id`, `event_id`, `number`, `status`) VALUES
(1, 30, 44, '888', 1),
(2, 47, 44, '888', 1),
(3, 48, 44, '77', 1),
(5, 50, 41, '895', 1),
(6, 51, 41, '8745', 1),
(7, 52, 44, '888', 1),
(8, 53, 45, '54', 1),
(9, 54, 41, '888', 1),
(10, 55, 41, '77', 1),
(11, 56, 41, '7', 1),
(13, 49, 41, '8', 1),
(14, 57, 41, '2000', 1),
(15, 58, 46, '1', 1),
(16, 59, 21, '2', 1),
(17, 60, 21, '2', 1),
(18, 49, 47, '2', 1),
(19, 30, 47, '8', 1),
(20, 30, 48, '445', 1),
(21, 61, 48, '5', 1),
(22, 59, 48, '', 1),
(23, 60, 48, '', 1),
(24, 62, 49, '', 1),
(25, 63, 50, '', 1),
(26, 64, 49, '78', 1),
(27, 65, 49, '888', 1),
(28, 30, 46, '1', 1),
(29, 66, 51, '2', 1),
(30, 67, 52, '1', 1),
(31, 30, 52, '3', 1),
(32, 68, 53, '3', 1),
(33, 71, 54, '555', 1),
(34, 71, 55, '', 1),
(35, 76, 56, '2', 1),
(36, 77, 57, '1', 1),
(37, 78, 58, '2', 1),
(38, 30, 59, '1', 1),
(39, 71, 60, '8', 1),
(40, 82, 61, '2', 1),
(41, 83, 61, '10', 1),
(42, 99, 62, '2', 1),
(43, 100, 63, '1', 1),
(44, 101, 64, '2', 1),
(45, 102, 64, '1', 1),
(46, 30, 65, '8', 1),
(47, 104, 66, '4', 1),
(48, 105, 67, '4', 1),
(49, 106, 68, '2', 1),
(50, 109, 69, '4', 1),
(51, 30, 70, '', 1),
(52, 110, 71, 'lhmb', 1),
(53, 112, 72, '', 1),
(54, 30, 73, '1', 1),
(55, 113, 74, '2', 1),
(56, 114, 75, '5', 1),
(57, 115, 76, '5', 1),
(58, 30, 77, '8', 1),
(59, 116, 78, '', 1),
(60, 30, 79, '', 1),
(61, 30, 80, '8', 1),
(62, 49, 80, '', 1),
(63, 117, 76, '', 1),
(64, 118, 76, '', 1),
(65, 119, 76, '', 1),
(66, 120, 76, '', 1),
(67, 121, 76, '', 1),
(68, 122, 76, '', 1),
(69, 123, 76, '', 1),
(70, 124, 76, '', 1),
(71, 125, 81, '', 1),
(72, 126, 81, '', 1),
(73, 127, 81, '', 1),
(74, 128, 81, '', 1),
(75, 129, 82, '', 1),
(76, 130, 82, '', 1),
(77, 131, 82, '', 1),
(78, 132, 82, '', 1),
(79, 133, 82, '', 1),
(80, 134, 83, '', 1),
(81, 135, 83, '', 1),
(82, 136, 83, '', 1),
(83, 137, 83, '', 1),
(84, 138, 84, '', 1),
(85, 139, 71, '1', 1),
(86, 140, 85, '7', 1),
(87, 141, 86, '', 1),
(88, 108, 87, '', 1),
(89, 142, 87, '', 1),
(90, 143, 87, '', 1),
(91, 144, 87, '', 1),
(92, 145, 87, '', 1),
(93, 147, 88, '1', 1),
(94, 148, 89, '4', 1),
(95, 149, 90, '1', 1),
(96, 150, 91, '7', 1),
(97, 151, 92, '', 1),
(98, 152, 93, '2', 1),
(99, 30, 94, '', 1),
(100, 30, 95, '', 1),
(101, 30, 96, '', 1),
(102, 30, 97, '', 1),
(103, 30, 98, '', 1),
(104, 153, 99, '', 1),
(105, 153, 100, '', 1),
(106, 154, 96, '', 1),
(107, 155, 96, '', 1),
(108, 156, 96, '', 1),
(109, 157, 101, '', 1),
(110, 158, 102, '', 1),
(111, 159, 102, '', 1),
(112, 30, 103, '', 1),
(113, 160, 104, '', 1),
(114, 161, 105, '', 1),
(115, 163, 106, '', 1),
(116, 163, 107, '', 1),
(117, 163, 97, '', 1),
(118, 163, 108, '', 1),
(119, 164, 109, '', 1),
(120, 164, 100, '', 1),
(121, 163, 100, '', 1),
(122, 30, 110, '', 1),
(123, 163, 110, '', 1),
(124, 30, 111, '', 1),
(125, 71, 112, '', 1),
(126, 165, 113, '', 1),
(127, 166, 109, '', 1),
(128, 167, 114, '', 1),
(129, 168, 115, '', 1),
(130, 169, 116, '', 1),
(131, 170, 107, '', 1),
(132, 172, 76, '', 1),
(133, 172, 116, '', 1),
(134, 173, 117, '', 1),
(135, 174, 117, '', 1),
(136, 30, 118, '', 1),
(137, 175, 119, '', 1),
(138, 176, 117, '', 1),
(139, 30, 117, '', 1),
(140, 177, 112, '', 1),
(141, 30, 112, '', 1),
(142, 178, 120, '', 1),
(143, 179, 120, '', 1),
(144, 30, 120, '', 1),
(145, 30, 121, '', 1),
(146, 180, 120, '', 1),
(147, 30, 122, '', 1),
(148, 181, 123, '', 1),
(149, 182, 99, '', 1),
(150, 30, 124, '', 1),
(151, 30, 125, '', 1),
(152, 183, 126, '', 1),
(153, 185, 97, '', 1),
(154, 30, 127, '', 1),
(155, 30, 128, '', 1),
(156, 186, 124, '', 1),
(157, 188, 129, '', 1),
(158, 189, 130, '', 1),
(159, 190, 131, '', 1),
(160, 191, 127, '', 1),
(161, 193, 132, '', 1),
(162, 194, 133, '', 1),
(163, 195, 134, '', 1),
(164, 196, 135, '', 1),
(165, 71, 136, '', 1),
(166, 197, 137, '', 1),
(167, 198, 137, '', 1),
(168, 199, 138, '', 1),
(169, 181, 139, '', 1),
(170, 200, 134, '', 1),
(171, 201, 140, '', 1),
(172, 30, 126, '', 1),
(173, 30, 141, '', 1),
(174, 30, 142, '', 1),
(175, 30, 143, '', 1),
(176, 204, 144, '', 1),
(177, 205, 144, '', 1),
(178, 207, 119, '', 1),
(179, 208, 145, '', 1),
(180, 209, 146, '', 1),
(181, 210, 147, '', 1),
(182, 211, 148, '', 1),
(183, 212, 149, '', 1),
(184, 30, 146, '', 1),
(185, 30, 150, '', 1),
(186, 30, 151, '', 1),
(187, 30, 152, '', 1),
(188, 30, 153, '', 1),
(189, 213, 154, '', 1),
(190, 214, 155, '', 1),
(191, 215, 155, '', 1),
(192, 217, 156, '', 1),
(193, 218, 156, '', 1),
(194, 219, 156, '', 1),
(195, 221, 157, '', 1),
(196, 220, 158, '', 1),
(197, 222, 159, '', 1),
(198, 223, 160, '', 1),
(199, 224, 160, '', 1),
(200, 225, 161, '', 1),
(201, 226, 162, '', 1),
(202, 227, 163, '', 1),
(203, 228, 158, '', 1),
(204, 229, 154, '', 1),
(205, 230, 164, '', 1),
(206, 231, 165, '', 1),
(207, 232, 166, '', 1),
(208, 233, 167, '', 1),
(209, 234, 168, '', 1),
(210, 235, 169, '', 1),
(211, 234, 170, '', 1),
(212, 236, 171, '', 1),
(213, 250, 172, '', 1),
(214, 253, 173, '', 1),
(215, 280, 174, '', 1),
(216, 282, 175, '', 1),
(217, 282, 176, '', 1),
(218, 283, 177, '', 1),
(219, 285, 178, '', 1),
(220, 288, 179, '', 1),
(221, 292, 180, '', 1),
(222, 293, 181, '', 1),
(223, 293, 180, '', 1),
(224, 294, 180, '', 1),
(225, 296, 182, '', 1),
(226, 30, 183, '1', 1),
(227, 298, 183, '1', 1),
(228, 299, 183, '4', 1),
(229, 30, 184, '1', 1),
(230, 300, 184, '1', 1),
(231, 302, 185, '1', 1),
(232, 30, 4, '1', 1),
(233, 306, 4, '1', 1),
(234, 307, 4, '1', 1),
(235, 308, 4, '1', 1),
(236, 308, 5, '1', 1),
(237, 30, 6, '1', 1),
(238, 309, 6, '1', 1),
(239, 298, 7, '1', 1);

-- --------------------------------------------------------

--
-- Table structure for table `permission`
--

CREATE TABLE IF NOT EXISTS `permission` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `name_en` varchar(250) DEFAULT NULL,
  `name_ru` varchar(250) DEFAULT NULL,
  `name_tr` varchar(250) DEFAULT NULL,
  `description_en` text,
  `description_ru` text,
  `description_tr` text,
  `addon` varchar(50) DEFAULT NULL,
  `action` varchar(50) DEFAULT NULL,
  `icon` varchar(50) DEFAULT NULL,
  `type` int(3) DEFAULT NULL,
  `order` int(3) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=23 ;

--
-- Dumping data for table `permission`
--

INSERT INTO `permission` (`id`, `name_en`, `name_ru`, `name_tr`, `description_en`, `description_ru`, `description_tr`, `addon`, `action`, `icon`, `type`, `order`, `status`) VALUES
(1, 'Tour reminder', 'Тур напоминание', 'Tur hatırlatıcısı', NULL, NULL, NULL, 'sysadmin', 'tour_reminder', NULL, 2, 1, 1),
(2, 'Review request', 'Запрос на обзор', 'Yorum isteyi', NULL, NULL, NULL, 'sysadmin', 'review_request', NULL, 2, 1, 1),
(3, 'Reviews', 'Обзоры', 'Yorumlar', NULL, NULL, NULL, 'sysadmin', 'review', NULL, 2, 2, 1),
(4, 'Add review', 'Добавить обзор', 'Yorum ekleme', NULL, NULL, NULL, 'sysadmin', 'review', NULL, 2, 2, 0),
(5, 'Add a topic', 'Добавить вопрос', 'Soru ekleme', NULL, NULL, NULL, 'info', 'add_info_q', NULL, 2, 3, 1),
(6, 'Add topic type', 'Добавить тип информации', 'Bilgi türü ekleme', NULL, NULL, NULL, 'info', 'add_info_type', NULL, 2, 3, 1),
(7, 'Add answer', 'Добавить ответ', 'Cevab ekleme', NULL, NULL, NULL, 'info', 'add_info_a', NULL, 2, 3, 0),
(8, 'Topics', 'Вопросы', 'Sorular', NULL, NULL, NULL, 'info', 'questions', NULL, 2, 3, 1),
(9, 'Question details', 'Детали вопроса', 'Soruyun detayları', NULL, NULL, NULL, 'info', 'question_details', NULL, 2, 3, 0),
(10, 'Event date generator', 'Генератор дата события ', 'Etkinlik tarihi jeneratörü', NULL, NULL, NULL, 'info', 'event_date_generator', NULL, 2, 2, 0),
(11, 'Participants', 'Участники', 'Katılımcılar', NULL, NULL, NULL, 'sysadmin', 'participants', NULL, 2, 2, 0),
(12, 'Confirm', 'Подтвердить', 'Onaylamak', NULL, NULL, NULL, 'sysadmin', 'confirm', NULL, 2, 2, 0),
(13, 'Mailing', 'Отправить почту', 'El posta gönder', NULL, NULL, NULL, 'sysadmin', 'mailing', NULL, 2, 4, 1),
(14, 'Add contest review', 'Add contest review', 'Add contest review', NULL, NULL, NULL, 'sysadmin', 'join', NULL, 2, 2, 0),
(15, 'Customer registration', 'Регистрация клиента', 'Customer egistration', NULL, NULL, NULL, 'sysadmin', 'customer_registration', NULL, 2, 5, 1),
(16, 'Customers', 'Клиенты', 'Customers', NULL, NULL, NULL, 'sysadmin', 'customers', NULL, 2, 5, 1),
(17, 'Add transport type', 'Добавить тип транспорта', 'Nakliye türünü ekle', NULL, NULL, NULL, 'info', 'add_transport_type', NULL, 2, 6, 1),
(18, 'Add transport', 'Добавить транспорт', 'Nakliye ekle', NULL, NULL, NULL, 'info', 'add_transport', NULL, 2, 6, 1),
(19, 'guide', 'гид', 'rehber', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(20, 'Add media files', 'Мероприятие в деталях', 'Etkinlik detayları', NULL, NULL, NULL, 'sysadmin', 'upload_event_file', NULL, 2, 5, 1),
(21, 'Translation', 'Перевот', 'Çevirme', NULL, NULL, NULL, 'sysadmin', 'edit_lang', NULL, 2, 7, 1),
(22, 'Languages', 'Языки', 'Diller', '', NULL, NULL, 'sysadmin', 'languages', NULL, 2, 7, 1);

-- --------------------------------------------------------

--
-- Table structure for table `price`
--

CREATE TABLE IF NOT EXISTS `price` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `text_ar` varchar(255) NOT NULL,
  `text_ru` varchar(255) NOT NULL,
  `text_tr` varchar(255) NOT NULL,
  `text_it` varchar(255) NOT NULL,
  `text_ka` varchar(255) NOT NULL,
  `text_fr` varchar(255) NOT NULL,
  `text_de` varchar(255) NOT NULL,
  `price` varchar(7) NOT NULL,
  `product_id` int(5) NOT NULL,
  `order` int(1) NOT NULL,
  `text_en` varchar(255) NOT NULL,
  `status` int(1) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=67 ;

--
-- Dumping data for table `price`
--

INSERT INTO `price` (`id`, `text_ar`, `text_ru`, `text_tr`, `text_it`, `text_ka`, `text_fr`, `text_de`, `price`, `product_id`, `order`, `text_en`, `status`) VALUES
(35, '', '', '', '', '', '', '', '90', 112, 2, 'PPP', 1),
(34, '', '', '', '', '', '', '', '80', 112, 1, 'FFF', 1),
(31, '', '', '', '', '', '', '', '1', 112, 1, 'A', 1),
(32, '', '', '', '', '', '', '', '2', 112, 2, 'B', 1),
(33, '', '', '', '', '', '', '', '3', 112, 3, 'C', 1),
(30, '', '', '', '', '', '', '', '1', 112, 1, 'AAA', 1),
(36, '', '', '', '', '', '', '', '555', 112, 1, 'Hing', 1),
(37, '', '', '', '', '', '', '', '666', 112, 2, 'VEC', 1),
(38, '', '', '', '', '', '', '', '90', 112, 1, 'PPP', 1),
(39, '', '', '', '', '', '', '', '80', 112, 2, 'FFF', 1),
(40, '', '', '', '', '', '', '', '1', 112, 3, '', 1),
(41, '', '', '', '', '', '', '', '90', 112, 1, 'PPP', 1),
(42, '', '', '', '', '', '', '', '80', 112, 2, 'FFF', 1),
(43, '', '', '', '', '', '', '', '1', 112, 3, '', 1),
(44, '', '', '', '', '', '', '', '2', 112, 4, '', 1),
(45, '', '', '', '', '', '', '', '4', 112, 4, 'D', 1),
(46, '', 'АЛЬФА', '', '', '', '', '', '1', 112, 1, 'A', 1),
(47, '', '', '', '', '', '', '', '2', 112, 2, 'B', 1),
(48, '', '', '', '', '', '', '', '3', 112, 3, 'C', 1),
(49, '', '', '', '', '', '', '', '3', 112, 3, 'C', 1),
(50, '', 'C', '', '', '', '', '', '33888', 112, 2, 'C', 1),
(51, '', 'D', '', '', '', '', '', '4', 112, 3, 'D', 1),
(52, '', 'E', '', '', '', '', '', '5', 112, 4, 'E', 1),
(53, '', 'BB', '', '', '', '', '', '22', 112, 5, 'BB', 1),
(54, '', '', '', '', '', '', '', '5', 112, 1, 'kshdgfjbvm', 1),
(55, '', 'ААГД', '', '', '', '', '', '888', 112, 1, 'uuu', 1),
(56, '', '', '', '', '', '', '', '888888', 112, 1, '', 1),
(57, '', '', '', '', '', '', '', '2', 113, 1, 'For', 1),
(58, '', '', '', '', '', '', '', '3', 113, 2, 'Vor', 1),
(59, '', '', '', '', '', '', '', '20', 110, 1, 'for up to 4 person from Tbilisi IA to city center', 1),
(60, '', '', '', '', '', '', '', '20', 110, 2, 'for up to 4 person from city center to Tbilisi IA', 1),
(61, '', '', '', '', '', '', '', '30', 110, 3, 'for up to 7 person from Tbilisi IA to city center', 1),
(62, '', '', '', '', '', '', '', '30', 110, 3, 'for up to 7 person from  Tbilisi IA to city center', 1),
(63, '', '', '', '', '', '', '', '30', 110, 4, 'for up to 7 person from city center to Tbilisi IA', 1),
(64, '', '', '', '', '', '', '', '1', 114, 1, 'buy', 1),
(65, '', '', '', '', '', '', '', '2', 114, 2, 'buy', 1),
(66, '', '', '', '', '', '', '', '1', 115, 1, 'for a single person', 1);

-- --------------------------------------------------------

--
-- Table structure for table `review`
--

CREATE TABLE IF NOT EXISTS `review` (
  `id` int(7) NOT NULL AUTO_INCREMENT,
  `text` text,
  `date` date DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `language_id` int(1) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=116 ;

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE IF NOT EXISTS `role` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `name_en` varchar(255) DEFAULT NULL,
  `name_ru` varchar(255) DEFAULT NULL,
  `name_tr` varchar(255) DEFAULT NULL,
  `permission_ids` varchar(255) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=3 ;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`id`, `name_en`, `name_ru`, `name_tr`, `permission_ids`, `status`) VALUES
(1, 'owner', 'владелец', 'sahip', '1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16,17,18,19,20,21,22', 1),
(2, 'guide', 'гид', 'rehber', '19,21,22', 1);

-- --------------------------------------------------------

--
-- Table structure for table `sell_history`
--

CREATE TABLE IF NOT EXISTS `sell_history` (
  `id` int(5) NOT NULL AUTO_INCREMENT,
  `event_id` int(10) NOT NULL,
  `payment_method` int(2) NOT NULL,
  `price` varchar(10) NOT NULL,
  `receiver_id` varchar(255) NOT NULL,
  `txn_id` varchar(255) DEFAULT NULL,
  `txn_type` varchar(255) DEFAULT NULL,
  `payer_email` varchar(255) DEFAULT NULL,
  `payer_id` varchar(255) DEFAULT NULL,
  `payment_date` varchar(255) DEFAULT NULL,
  `status` int(1) NOT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=4 ;

--
-- Dumping data for table `sell_history`
--

INSERT INTO `sell_history` (`id`, `event_id`, `payment_method`, `price`, `receiver_id`, `txn_id`, `txn_type`, `payer_email`, `payer_id`, `payment_date`, `status`) VALUES
(1, 1, 3, '3', '', NULL, NULL, NULL, NULL, NULL, 0),
(2, 2, 3, '1', '', NULL, NULL, NULL, NULL, NULL, 0),
(3, 3, 3, '1', '', '', '', '', '', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `social`
--

CREATE TABLE IF NOT EXISTS `social` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `social` varchar(100) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=15 ;

--
-- Dumping data for table `social`
--

INSERT INTO `social` (`id`, `customer_id`, `social`, `status`) VALUES
(3, 71, '1_0_0', 1),
(4, 72, '0_1_1', 1),
(5, 73, '1_1_1', 1),
(6, 49, '1_1_1', 1),
(7, 56, '1_0_1', 1),
(8, 30, '1_0_0', 1),
(9, 75, '0_0_1', 1),
(10, 81, '0_1_0', 1),
(11, 92, '1_0_0', 1),
(12, 94, '1_0_0', 1),
(13, 95, '1_0_0', 1),
(14, 96, '1_0_0', 1);

-- --------------------------------------------------------

--
-- Table structure for table `test`
--

CREATE TABLE IF NOT EXISTS `test` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `name` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=14 ;

--
-- Dumping data for table `test`
--

INSERT INTO `test` (`id`, `name`) VALUES
(1, '<br /><br />custom --- <br />receiver_id --- <br />residence_country --- <br />txn_id --- <br />txn_type --- <br />payer_email --- <br />payer_id --- <br />payment_date --- <br />payment_status --- <br />shipping --- <br /><br />'),
(2, 'custom --- <br />receiver_id --- <br />txn_id --- <br />txn_type --- <br />payer_email --- <br />payer_id --- <br />payment_date --- <br />payment_status --- <br />'),
(3, 'custom --- <br />receiver_id --- <br />txn_id --- <br />txn_type --- <br />payer_email --- <br />payer_id --- <br />payment_date --- <br />payment_status --- <br />'),
(4, 'custom --- <br />receiver_id --- <br />txn_id --- <br />txn_type --- <br />payer_email --- <br />payer_id --- <br />payment_date --- <br />payment_status --- <br />'),
(5, 'custom --- \r\nreceiver_id --- \r\ntxn_id --- \r\ntxn_type --- \r\npayer_email --- \r\npayer_id --- \r\npayment_date --- \r\npayment_status --- \r\n'),
(6, 'custom --- <br />receiver_id --- <br />txn_id --- <br />txn_type --- <br />payer_email --- <br />payer_id --- <br />payment_date --- <br />payment_status --- <br />'),
(7, 'custom --- <br />receiver_id --- <br />txn_id --- <br />txn_type --- <br />payer_email --- <br />payer_id --- <br />payment_date --- <br />payment_status --- <br />'),
(8, 'custom --- <br />receiver_id --- <br />txn_id --- <br />txn_type --- <br />payer_email --- <br />payer_id --- <br />payment_date --- <br />payment_status --- <br />'),
(9, 'custom --- <br />receiver_id --- <br />txn_id --- <br />txn_type --- <br />payer_email --- <br />payer_id --- <br />payment_date --- <br />payment_status --- <br />'),
(10, 'custom --- <br />receiver_id --- <br />txn_id --- <br />txn_type --- <br />payer_email --- <br />payer_id --- <br />payment_date --- <br />payment_status --- <br />'),
(11, 'custom --- <br />receiver_id --- <br />txn_id --- <br />txn_type --- <br />payer_email --- <br />payer_id --- <br />payment_date --- <br />payment_status --- <br />'),
(12, 'custom --- <br />receiver_id --- <br />txn_id --- <br />txn_type --- <br />payer_email --- <br />payer_id --- <br />payment_date --- <br />payment_status --- <br />'),
(13, 'aaaaaaaaaaaaaaa');

-- --------------------------------------------------------

--
-- Table structure for table `transport`
--

CREATE TABLE IF NOT EXISTS `transport` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `type_id` int(10) DEFAULT NULL,
  `people_num` int(3) DEFAULT NULL,
  `driver` varchar(100) DEFAULT NULL,
  `car_numbers` varchar(100) DEFAULT NULL,
  `driver_phone` varchar(100) DEFAULT NULL,
  `photo` varchar(100) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=6 ;


-- --------------------------------------------------------

--
-- Table structure for table `transport_type`
--

CREATE TABLE IF NOT EXISTS `transport_type` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) DEFAULT NULL,
  `description` text,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=7 ;

--
-- Dumping data for table `transport_type`
--

INSERT INTO `transport_type` (`id`, `name`, `description`, `status`) VALUES
(3, 'Nissan x-trail', '', 1),
(4, 'Toyota Voxy', 'Find out the year', 1),
(5, 'Test Transport', '2017', 1),
(6, 'Sprinter', '', 1);

-- --------------------------------------------------------

--
-- Table structure for table `url_details`
--

CREATE TABLE IF NOT EXISTS `url_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `url_en` text,
  `url_tr` text,
  `url_ru` text,
  `name_en` varchar(255) DEFAULT NULL,
  `name_tr` varchar(255) DEFAULT NULL,
  `name_ru` varchar(255) DEFAULT NULL,
  `file_url_id` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=21 ;

--
-- Dumping data for table `url_details`
--

INSERT INTO `url_details` (`id`, `url_en`, `url_tr`, `url_ru`, `name_en`, `name_tr`, `name_ru`, `file_url_id`, `status`) VALUES
(14, 'http://tbilisifreetours.com', NULL, 'http://tbilisifreetours.com/ru', 'FREE walking tour in Tbilisi', NULL, 'БЕСПЛАТНЫЙ пеший тур в Тбилиси', 65, 1),
(15, 'https://www.parrot.com/us/minidrones/parrot-Mambo#parrot-mambo-', NULL, NULL, 'Parrot Mambo', NULL, NULL, 176, 1),
(16, 'https://thedroneracingleague.com/', NULL, NULL, 'Drone championship', NULL, NULL, 177, 1),
(17, 'https://www.tripadvisor.com/Attraction_Review-g294195-d11717070-Reviews-Free_Tbilisi_Tour-Tbilisi.html', NULL, NULL, 'Click on me to review in TripAdvisor!', NULL, NULL, 230, 1),
(18, 'https://search.google.com/local/writereview?placeid=ChIJ3-Hgyu8MREARKLBvd2uvZAM', NULL, NULL, 'Click on me to review on Google!', NULL, NULL, 234, 1),
(19, 'lhjkgvnb', NULL, NULL, ',bm', NULL, NULL, 235, 1),
(20, 'http://tbilisifreetours.com/Contacts', NULL, NULL, 'Contact us', NULL, NULL, 238, 1);

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE IF NOT EXISTS `user` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `firstname_en` varchar(50) DEFAULT NULL,
  `firstname_ru` varchar(50) DEFAULT NULL,
  `firstname_tr` varchar(50) DEFAULT NULL,
  `lastname_en` varchar(50) DEFAULT NULL,
  `lastname_ru` varchar(50) DEFAULT NULL,
  `lastname_tr` varchar(50) DEFAULT NULL,
  `role_id` int(3) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=5 ;


-- --------------------------------------------------------

--
-- Table structure for table `vote`
--

CREATE TABLE IF NOT EXISTS `vote` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `customer_id` int(11) DEFAULT NULL,
  `info_q_id` int(11) DEFAULT NULL,
  `status` int(1) DEFAULT NULL,
  UNIQUE KEY `id` (`id`)
) ENGINE=MyISAM  DEFAULT CHARSET=utf8 AUTO_INCREMENT=60 ;

--
-- Dumping data for table `vote`
--

INSERT INTO `vote` (`id`, `customer_id`, `info_q_id`, `status`) VALUES
(37, 30, 64, 1),
(36, 30, 58, 1),
(35, 30, 59, 1),
(34, 30, 61, 1),
(38, 74, 64, 1),
(42, 79, 64, 1),
(43, 80, 64, 1),
(44, 84, 64, 1),
(45, 85, 64, 1),
(46, 86, 64, 1),
(47, 87, 64, 1),
(48, 88, 64, 1),
(49, 89, 64, 1),
(50, 90, 64, 1),
(51, 91, 64, 1),
(52, 30, 67, 1),
(53, 93, 67, 1),
(54, 30, 71, 1),
(55, 97, 71, 1),
(56, 98, 67, 1),
(57, 30, 70, 1),
(58, 30, 69, 1),
(59, 30, 60, 1);

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
