PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS prets;
DROP TABLE IF EXISTS equipements;

CREATE TABLE equipements (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    reference   TEXT NOT NULL UNIQUE,
    designation TEXT NOT NULL,
    etat        TEXT NOT NULL DEFAULT 'Disponible'
                CHECK (etat IN ('Disponible', 'Prêté', 'En panne'))
);

CREATE TABLE prets (
    id                    INTEGER PRIMARY KEY AUTOINCREMENT,
    equipement_id         INTEGER NOT NULL REFERENCES equipements(id),
    emprunteur            TEXT NOT NULL,
    email                 TEXT NOT NULL,
    date_sortie           TEXT NOT NULL,
    date_retour_prevue    TEXT NOT NULL,
    date_retour_effective TEXT,
    remarques             TEXT
);
