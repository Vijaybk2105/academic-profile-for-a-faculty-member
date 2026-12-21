-- Academic Profile Website - SQLite Database Schema
-- Compatible with SQLite 3.x via PHP PDO

PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS enquiries (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    full_name TEXT NOT NULL CHECK (length(trim(full_name)) BETWEEN 2 AND 100),
    email TEXT NOT NULL CHECK (length(trim(email)) BETWEEN 5 AND 150),
    phone TEXT NOT NULL CHECK (length(trim(phone)) BETWEEN 7 AND 20),
    subject TEXT NOT NULL CHECK (length(trim(subject)) BETWEEN 3 AND 150),
    message TEXT NOT NULL CHECK (length(trim(message)) BETWEEN 10 AND 2000),
    created_at TEXT NOT NULL DEFAULT (datetime('now')),
    status TEXT NOT NULL DEFAULT 'New' CHECK (status IN ('New', 'Reviewed', 'Resolved', 'Archived'))
);

CREATE INDEX IF NOT EXISTS idx_enquiries_created_at ON enquiries (created_at DESC);
CREATE INDEX IF NOT EXISTS idx_enquiries_status ON enquiries (status);
CREATE INDEX IF NOT EXISTS idx_enquiries_email ON enquiries (email);

CREATE TABLE IF NOT EXISTS publications (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL CHECK (length(trim(title)) > 0),
    authors TEXT NOT NULL CHECK (length(trim(authors)) > 0),
    publication_type TEXT NOT NULL CHECK (publication_type IN (
        'International Journal',
        'National Journal',
        'Conference',
        'Research Paper',
        'Book Chapter'
    )),
    journal_name TEXT NOT NULL CHECK (length(trim(journal_name)) > 0),
    publication_year INTEGER NOT NULL CHECK (publication_year BETWEEN 1990 AND 2100),
    doi TEXT DEFAULT NULL,
    publication_url TEXT DEFAULT NULL,
    UNIQUE (title, publication_year)
);

CREATE INDEX IF NOT EXISTS idx_publications_year ON publications (publication_year DESC);
CREATE INDEX IF NOT EXISTS idx_publications_type ON publications (publication_type);

CREATE TABLE IF NOT EXISTS patents (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    patent_title TEXT NOT NULL CHECK (length(trim(patent_title)) > 0),
    patent_number TEXT NOT NULL UNIQUE CHECK (length(trim(patent_number)) > 0),
    inventors TEXT NOT NULL CHECK (length(trim(inventors)) > 0),
    filing_date TEXT NOT NULL,
    publication_date TEXT DEFAULT NULL,
    status TEXT NOT NULL CHECK (status IN ('Granted', 'Published', 'Under Review', 'Filed')),
    description TEXT NOT NULL CHECK (length(trim(description)) > 0)
);

CREATE INDEX IF NOT EXISTS idx_patents_status ON patents (status);
CREATE INDEX IF NOT EXISTS idx_patents_filing_date ON patents (filing_date DESC);

CREATE TABLE IF NOT EXISTS achievements (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    title TEXT NOT NULL CHECK (length(trim(title)) > 0),
    organisation TEXT NOT NULL CHECK (length(trim(organisation)) > 0),
    achievement_year INTEGER NOT NULL CHECK (achievement_year BETWEEN 1990 AND 2100),
    description TEXT NOT NULL CHECK (length(trim(description)) > 0),
    category TEXT NOT NULL CHECK (category IN (
        'Award',
        'Research',
        'Certification',
        'Workshop & Conference',
        'Leadership'
    )),
    UNIQUE (title, organisation, achievement_year)
);

CREATE INDEX IF NOT EXISTS idx_achievements_year ON achievements (achievement_year DESC);
CREATE INDEX IF NOT EXISTS idx_achievements_category ON achievements (category);
