-- ═══════════════════════════════════════════════════════════
-- PSPS Réseau Santé — Base de données
-- Collège des Trois-Sapins — Infomaniak MySQL 8
-- ═══════════════════════════════════════════════════════════

SET NAMES utf8mb4;
SET time_zone = '+01:00';

-- Utilisateurs
CREATE TABLE IF NOT EXISTS utilisateurs (
  id          INT AUTO_INCREMENT PRIMARY KEY,
  nom         VARCHAR(100) NOT NULL,
  prenom      VARCHAR(100) NOT NULL,
  email       VARCHAR(150) UNIQUE NOT NULL,
  login       VARCHAR(80) UNIQUE NOT NULL,
  password    VARCHAR(255) NOT NULL,
  role        ENUM('mediateur','doyen','psy','infirmiere','enseignant') NOT NULL,
  actif       TINYINT DEFAULT 1,
  created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Situations élèves
CREATE TABLE IF NOT EXISTS situations (
  id                INT AUTO_INCREMENT PRIMARY KEY,
  code              VARCHAR(30) UNIQUE NOT NULL,
  prenom            VARCHAR(100) NOT NULL,
  classe            VARCHAR(20) NOT NULL,
  nature            VARCHAR(100) NOT NULL,
  statut            ENUM('Ouvert','En cours','Veille','Urgent','Fermé') DEFAULT 'Ouvert',
  porteur_id        INT,
  acteurs           TEXT,
  resume            TEXT,
  note_psy          TEXT,
  note_infirmiere   TEXT,
  note_doyen        TEXT,
  prochain_pas      VARCHAR(255),
  date_prochain_pas DATE,
  visible_enseignant TINYINT DEFAULT 0,
  visible_direction  TINYINT DEFAULT 0,
  date_ouverture    DATE DEFAULT (CURDATE()),
  date_fermeture    DATE,
  created_at        DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at        DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  FOREIGN KEY (porteur_id) REFERENCES utilisateurs(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Journal chronologique
CREATE TABLE IF NOT EXISTS journal (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  situation_id     INT NOT NULL,
  auteur_id        INT NOT NULL,
  type             ENUM('action','note','statut','rdv','seance') NOT NULL,
  texte            TEXT NOT NULL,
  confidentiel_psy TINYINT DEFAULT 0,
  confidentiel_inf TINYINT DEFAULT 0,
  confidentiel_doy TINYINT DEFAULT 0,
  cache_enseignant TINYINT DEFAULT 0,
  date_entree      DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (situation_id) REFERENCES situations(id),
  FOREIGN KEY (auteur_id)    REFERENCES utilisateurs(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- RDV
CREATE TABLE IF NOT EXISTS rdv (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  situation_id  INT NOT NULL,
  auteur_id     INT NOT NULL,
  journal_id    INT,
  titre         VARCHAR(255) NOT NULL,
  date_rdv      DATE NOT NULL,
  heure         TIME NOT NULL,
  duree         VARCHAR(20) DEFAULT '1 heure',
  lieu          VARCHAR(255),
  participants  TEXT,
  notes         TEXT,
  created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (situation_id) REFERENCES situations(id),
  FOREIGN KEY (auteur_id)    REFERENCES utilisateurs(id),
  FOREIGN KEY (journal_id)   REFERENCES journal(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tâches
CREATE TABLE IF NOT EXISTS taches (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  quoi          TEXT NOT NULL,
  qui_id        INT,
  qui_nom       VARCHAR(150),
  echeance      DATE,
  faite         TINYINT DEFAULT 0,
  date_faite    DATE,
  situation_id  INT,
  seance_id     INT,
  source        ENUM('séance','fiche','direct') DEFAULT 'direct',
  created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (qui_id)      REFERENCES utilisateurs(id),
  FOREIGN KEY (situation_id) REFERENCES situations(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Séances
CREATE TABLE IF NOT EXISTS seances (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  type_seance   VARCHAR(100) NOT NULL,
  date_seance   DATE NOT NULL,
  heure_debut   TIME,
  heure_fin     TIME,
  lieu          VARCHAR(255),
  animateur_id  INT,
  redacteur_id  INT,
  statut        ENUM('brouillon','enregistree','archivee') DEFAULT 'brouillon',
  prochaine_date DATE,
  prochaine_heure TIME,
  prochain_lieu  VARCHAR(255),
  created_at    DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (animateur_id)  REFERENCES utilisateurs(id),
  FOREIGN KEY (redacteur_id)  REFERENCES utilisateurs(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS seance_presences (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  seance_id  INT NOT NULL,
  user_id    INT NOT NULL,
  statut     ENUM('present','excuse','absent') DEFAULT 'absent',
  FOREIGN KEY (seance_id) REFERENCES seances(id),
  FOREIGN KEY (user_id)   REFERENCES utilisateurs(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS seance_situations (
  id            INT AUTO_INCREMENT PRIMARY KEY,
  seance_id     INT NOT NULL,
  situation_id  INT NOT NULL,
  discussion    TEXT,
  FOREIGN KEY (seance_id)    REFERENCES seances(id),
  FOREIGN KEY (situation_id) REFERENCES situations(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS seance_points (
  id         INT AUTO_INCREMENT PRIMARY KEY,
  seance_id  INT NOT NULL,
  ordre      INT DEFAULT 0,
  titre      VARCHAR(255) NOT NULL,
  notes      TEXT,
  FOREIGN KEY (seance_id) REFERENCES seances(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Planification annuelle
CREATE TABLE IF NOT EXISTS planification (
  id                  INT AUTO_INCREMENT PRIMARY KEY,
  type_seance         VARCHAR(100),
  date_prevue         DATE NOT NULL,
  heure_debut         TIME,
  heure_fin           TIME,
  lieu                VARCHAR(255),
  participants        TEXT,
  note_odj            TEXT,
  invitation_envoyee  TINYINT DEFAULT 0,
  annulee             TINYINT DEFAULT 0,
  created_at          DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ═══ DONNÉES DE DÉMARRAGE ═══════════════════════════════════
-- Comptes (mot de passe = "psps2026" pour tous — À CHANGER)
INSERT INTO utilisateurs (nom, prenom, email, login, password, role) VALUES
('Rochon',   'Antoine',  'a.rochon@college3sapins.ch',   'a.rochon',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mediateur'),
('Müller',   'Léa',      'l.muller@college3sapins.ch',   'l.muller',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'mediateur'),
('Bernard',  'Chloé',    'c.bernard@college3sapins.ch',  'c.bernard',  '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'psy'),
('Klein',    'Nadia',    'n.klein@college3sapins.ch',    'n.klein',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'infirmiere'),
('Moret',    'Isabelle', 'i.moret@college3sapins.ch',    'i.moret',    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'doyen'),
('Durand',   'Pierre',   'p.durand@college3sapins.ch',   'p.durand',   '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'enseignant');
-- NB: hash ci-dessus = password_hash("psps2026", PASSWORD_DEFAULT) de Laravel/PHP demo
-- Générez les vrais hash avec: php -r "echo password_hash('VotreMotDePasse', PASSWORD_DEFAULT);"
