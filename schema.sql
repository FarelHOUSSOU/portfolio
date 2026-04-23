-- ============================================================
-- Schéma de base de données — Portfolio HOUSSOU Farel
-- Base : portfolio
-- Encodage : utf8mb4 (support complet Unicode + emoji)
-- ============================================================

CREATE DATABASE IF NOT EXISTS `portfolio`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `portfolio`;

-- ── Table des messages de contact ────────────────────────────
CREATE TABLE IF NOT EXISTS `contacts` (
    `id`            INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    `prenom`        VARCHAR(100)     NOT NULL,
    `nom`           VARCHAR(100)     NOT NULL,
    `email`         VARCHAR(255)     NOT NULL,
    `type_projet`   VARCHAR(50)      NOT NULL,
    `budget`        VARCHAR(50)      DEFAULT NULL,
    `message`       TEXT             NOT NULL,
    `statut`        ENUM('nouveau','lu','repondu','archive')
                                     NOT NULL DEFAULT 'nouveau',
    `ip`            VARCHAR(45)      DEFAULT NULL,
    `date_creation` DATETIME         NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_statut` (`statut`),
    INDEX `idx_date`   (`date_creation`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- ── Table des réponses envoyées ───────────────────────────────
CREATE TABLE IF NOT EXISTS `reponses_contacts` (
    `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `contact_id`    INT UNSIGNED  NOT NULL,
    `sujet`         VARCHAR(255)  NOT NULL,
    `contenu`       TEXT          NOT NULL,
    `date_reponse`  DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_contact` (`contact_id`),
    CONSTRAINT `fk_reponse_contact`
        FOREIGN KEY (`contact_id`)
        REFERENCES `contacts`(`id`)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;

-- ── Table des administrateurs ─────────────────────────────────
CREATE TABLE IF NOT EXISTS `admin` (
    `id`            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    `nom`           VARCHAR(100)  NOT NULL,
    `email`         VARCHAR(255)  NOT NULL,
    `mot_de_passe`  VARCHAR(255)  NOT NULL,
    `date_creation` DATETIME      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    UNIQUE KEY `uk_email` (`email`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;
