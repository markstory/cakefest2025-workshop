CREATE TABLE users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    email VARCHAR NOT NULL UNIQUE,
    email_verified BOOLEAN NOT NULL DEFAULT false,
    password VARCHAR NOT NULL,
    name VARCHAR,
    last_active DATETIME,
    created DATETIME,
    modified DATETIME,
    UNIQUE(email)
);
CREATE TABLE organizations (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    slug VARCHAR NOT NULL UNIQUE,
    name VARCHAR,
    created DATETIME,
    modified DATETIME,
    UNIQUE(slug)
);
CREATE TABLE organization_members (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    organization_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    role VARCHAR NOT NULL DEFAULT 'member',
    created DATETIME,
    modified DATETIME,
    FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE,
    UNIQUE(organization_id, user_id)
);
CREATE TABLE projects (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    organization_id INTEGER NOT NULL,
    slug VARCHAR NOT NULL,
    name VARCHAR,
    created DATETIME,
    modified DATETIME,
    UNIQUE(organization_id, slug),
    FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE
);
CREATE TABLE labels (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    organization_id INTEGER NOT NULL,
    slug VARCHAR NOT NULL,
    color VARCHAR,
    created DATETIME,
    modified DATETIME,
    FOREIGN KEY(organization_id) REFERENCES organizations(id) ON DELETE CASCADE
);
CREATE TABLE issues (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    project_id INTEGER NOT NULL,
    assigned_user_id INTEGER,
    slug VARCHAR NOT NULL,
    title VARCHAR,
    description TEXT,
    created DATETIME,
    modified DATETIME,
    UNIQUE(project_id, slug),
    FOREIGN KEY(project_id) REFERENCES projects(id) ON DELETE CASCADE
);
CREATE TABLE issues_labels (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    issue_id INTEGER NOT NULL,
    label_id INTEGER NOT NULL,
    created DATETIME,
    modified DATETIME,
    FOREIGN KEY(label_id) REFERENCES labels(id) ON DELETE CASCADE,
    FOREIGN KEY(issue_id) REFERENCES issues(id) ON DELETE CASCADE
);
-- created for each label, comment and assignment
CREATE TABLE issue_activities (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    issue_id INTEGER NOT NULL,
    activity_type VARCHAR NOT NULL,
    created DATETIME,
    modified DATETIME,
    FOREIGN KEY(issue_id) REFERENCES issues(id) ON DELETE CASCADE
);
CREATE TABLE issue_comments (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    issue_id INTEGER NOT NULL,
    user_id INTEGER NOT NULL,
    description TEXT,
    created DATETIME,
    modified DATETIME,
    FOREIGN KEY(issue_id) REFERENCES issues(id) ON DELETE CASCADE
);
