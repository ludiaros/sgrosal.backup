DROP TABLE IF EXISTS `pots_casts`;
CREATE TABLE `pots_casts` (
  `cast_id` int(11) NOT NULL,
  `cast_description` varchar(64) NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO `pots_casts` (`cast_id`, `cast_description`, `status`) VALUES
(1, 'JARDINERA 90x30', 2),
(2, 'BALDE LISO 64X53', 2),
(3, 'MOYO 56X51X32', 2);
DROP TABLE IF EXISTS `pots_casts_assignation`;
CREATE TABLE `pots_casts_assignation` (
  `worker_id` int(11) NOT NULL,
  `cast_id` int(11) NOT NULL,
  `assigned` int(11) NOT NULL,
  `available` int(11) NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO `pots_casts_assignation` (`worker_id`, `cast_id`, `assigned`, `available`, `status`) VALUES
(1, 1, 2, 0, 2),
(1, 2, 3, 3, 2),
(1, 3, 4, 4, 2),
(103, 1, 2, 0, 2),
(103, 2, 3, 3, 2),
(103, 3, 4, 4, 2);
DROP TABLE IF EXISTS `pots_casts_used`;
CREATE TABLE `pots_casts_used` (
  `product_id` varchar(20) NOT NULL,
  `cast_id` int(11) NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO `pots_casts_used` (`product_id`, `cast_id`, `status`) VALUES
('101490000000000', 1, 2),
('101500000000000', 2, 2),
('101510000000000', 3, 2);
DROP TABLE IF EXISTS `pots_production_orders`;
CREATE TABLE `pots_production_orders` (
  `order_id` int(11) NOT NULL,
  `product_id` varchar(20) NOT NULL,
  `observations` varchar(64) DEFAULT NULL,
  `worker_id` int(11) NOT NULL,
  `cast_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime DEFAULT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
INSERT INTO `pots_production_orders` (`order_id`, `product_id`, `observations`, `worker_id`, `cast_id`, `quantity`, `start_date`, `end_date`, `status`) VALUES
(1, '101490000000000', '', 1, 1, 2, '2022-05-04 00:06:14', NULL, 2),
(2, '101490000000000', '', 103, 1, 2, '2022-05-04 00:06:14', NULL, 2);
DROP TABLE IF EXISTS `pots_requests`;
CREATE TABLE `pots_requests` (
  `request_id` int(11) NOT NULL,
  `product_id` varchar(20) COLLATE utf8mb4_bin NOT NULL,
  `observations` varchar(64) COLLATE utf8mb4_bin NOT NULL,
  `price` float NOT NULL,
  `quantity` int(11) NOT NULL,
  `making` int(11) NOT NULL,
  `completed` int(11) NOT NULL,
  `created_by` int(11) NOT NULL,
  `creation_date` datetime NOT NULL,
  `status` smallint(6) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;
INSERT INTO `pots_requests` (`request_id`, `product_id`, `observations`, `price`, `quantity`, `making`, `completed`, `created_by`, `creation_date`, `status`) VALUES
(1, '101490000000000', '', 0, 10, 4, 0, 1, '2022-05-03 19:38:32', 100),
(2, '101500000000000', '', 0, 10, 0, 0, 1, '2022-05-03 19:38:41', 100),
(3, '101510000000000', '', 0, 10, 0, 0, 1, '2022-05-03 19:38:44', 100),
(4, '101490000000000', 'test', 0, 5, 0, 0, 1, '2022-05-03 20:35:18', 100);
ALTER TABLE `pots_casts` ADD PRIMARY KEY (`cast_id`);
ALTER TABLE `pots_casts_assignation` ADD UNIQUE KEY `worker_id` (`worker_id`,`cast_id`,`status`);
ALTER TABLE `pots_production_orders` ADD PRIMARY KEY (`order_id`);
ALTER TABLE `pots_requests` ADD PRIMARY KEY (`request_id`);
ALTER TABLE `pots_casts` MODIFY `cast_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
ALTER TABLE `pots_production_orders` MODIFY `order_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
ALTER TABLE `pots_requests` MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;