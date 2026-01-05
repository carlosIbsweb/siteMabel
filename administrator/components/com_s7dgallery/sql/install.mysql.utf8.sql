CREATE TABLE IF NOT EXISTS `#__s7dgallery` (
`id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT,

`asset_id` INT(10) UNSIGNED NOT NULL DEFAULT '0',

`titulo` VARCHAR(255)  NOT NULL ,
`images` VARCHAR(255)  NOT NULL ,
`catid` INT(11)  NOT NULL ,
`ordering` INT(11)  NOT NULL ,
`state` TINYINT(1)  NOT NULL ,
`checked_out` INT(11)  NOT NULL ,
`checked_out_time` DATETIME NOT NULL DEFAULT '0000-00-00 00:00:00',
`acesso` INT(11)  NOT NULL ,
`created_by` INT(11)  NOT NULL ,
`idioma` VARCHAR(5)  NOT NULL ,
`data` DATETIME NOT NULL ,
`revisado` DATETIME NOT NULL ,
`capa` VARCHAR(255)  NOT NULL ,
PRIMARY KEY (`id`)
) DEFAULT COLLATE=utf8_general_ci;

