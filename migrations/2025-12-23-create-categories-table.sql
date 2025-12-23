-- Enable foreign keys in SQLite
PRAGMA foreign_keys = ON;

CREATE TABLE categories (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    icon VARCHAR(50),
    parentId INTEGER DEFAULT NULL,
    userId INTEGER NOT NULL,
    FOREIGN KEY (parentId) REFERENCES categories (id) ON DELETE SET NULL,
    FOREIGN KEY (userId) REFERENCES users (id) ON DELETE CASCADE
);
