PRAGMA foreign_keys = ON;

CREATE VIEW IF NOT EXISTS enseignants AS
SELECT id, email, prenom, nom, tel, password
FROM users;

CREATE TABLE lieux (
    id INTEGER PRIMARY KEY,
    nom TEXT NOT NULL,
    commune TEXT NOT NULL,
    adresse TEXT
);

CREATE TABLE classes (
    id INTEGER PRIMARY KEY,
    libelle TEXT NOT NULL,
    annee_scolaire TEXT
);

CREATE TABLE offres (
    id INTEGER PRIMARY KEY,
    libelle TEXT NOT NULL CHECK (length(trim(libelle)) BETWEEN 1 AND 60),
    enseignant_id INTEGER NOT NULL REFERENCES users(id),
    lieu_id INTEGER NOT NULL REFERENCES lieux(id),
    classe_id INTEGER REFERENCES classes(id),
    evenement_le TEXT NOT NULL,
    depart_le TEXT NOT NULL,
    point_rendez_vous TEXT NOT NULL,
    motif TEXT NOT NULL CHECK (motif IN ('examen', 'forum', 'salon', 'autre')),
    precision_motif TEXT,
    places_proposees INTEGER NOT NULL
        CHECK (typeof(places_proposees) = 'integer' AND places_proposees > 0),
    heure_retour_envisagee TEXT,
    commentaire TEXT,
    cree_le TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (depart_le < evenement_le),
    CHECK (motif <> 'autre' OR length(trim(coalesce(precision_motif, ''))) > 0)
);
