CREATE DATABASE IF NOT EXISTS `db_agenda`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE `db_agenda`;

CREATE TABLE IF NOT EXISTS `persona` (
  `cod_persona` INT(11) NOT NULL AUTO_INCREMENT,
  `ci_persona` VARCHAR(20) NOT NULL,
  `nom_persona` VARCHAR(100) NOT NULL,
  `ape_persona` VARCHAR(100) NOT NULL,
  `clave_persona` VARCHAR(100) NOT NULL,
  `correo_persona` VARCHAR(150) NOT NULL,
  PRIMARY KEY (`cod_persona`),
  UNIQUE KEY `uk_ci_persona` (`ci_persona`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `contacto` (
  `cod_contacto` INT(11) NOT NULL AUTO_INCREMENT,
  `nom_contacto` VARCHAR(100) NOT NULL,
  `ape_contacto` VARCHAR(100) NOT NULL,
  `tel_contacto` VARCHAR(30) NOT NULL,
  `correo_contacto` VARCHAR(150) DEFAULT NULL,
  `persona_cod_persona` INT(11) NOT NULL,
  PRIMARY KEY (`cod_contacto`),
  KEY `fk_contacto_persona` (`persona_cod_persona`),
  CONSTRAINT `fk_contacto_persona`
    FOREIGN KEY (`persona_cod_persona`) REFERENCES `persona` (`cod_persona`)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `persona` (`cod_persona`, `ci_persona`, `nom_persona`, `ape_persona`, `clave_persona`, `correo_persona`) VALUES
  (1, '1803610920', 'fausto', 'viscaino', '123', 'fausto@hotmail.com'),
  (2, '123456789', 'Maria', 'Chunchun', '456', 'maria@hotmail.com');
