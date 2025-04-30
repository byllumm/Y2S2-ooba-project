PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS services;
DROP TABLE IF EXISTS service_requests;
DROP TABLE IF EXISTS transactions;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS service_media;
DROP TABLE IF EXISTS promotional_services;

CREATE TABLE users (
    id_ INTEGER PRIMARY KEY AUTOINCREMENT,
    username_ TEXT UNIQUE NOT NULL,     -- it isn't the primary key since the users can edit it
    name_ TEXT NOT NULL,
    email_ TEXT UNIQUE NOT NULL,
    password_ TEXT UNIQUE NOT NULL,
    is_admin INTEGER DEFAULT 0,         -- 0: Regular user, 1: Admin
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id_ INTEGER PRIMARY KEY AUTOINCREMENT,
    name_ TEXT UNIQUE NOT NULL
);

CREATE TABLE services (
    id_ INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,           -- freelancer ID
    category_id INTEGER NOT NULL,
    title_ TEXT NOT NULL,
    description_ TEXT NOT NULL,
    price_ NUMERIC(10, 2) NOT NULL,
    delivery_time INTEGER NOT NULL,     -- in days
    media_url TEXT NOT NULL,            -- for thumbnail
    is_featured INTEGER DEFAULT 0,      -- 0: normal, 1: featured
    featured_until DATETIME,
    FOREIGN KEY (user_id) REFERENCES users(id_),
    FOREIGN KEY (category_id) REFERENCES categories(id_)
);

CREATE TABLE service_requests (
    id_ INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,       -- client's id
    service_id INTEGER NOT NULL,
    transaction_id INTEGER NOT NULL,
    custom_description TEXT,        -- client specific instructions
    status_ INTEGER DEFAULT 0,      -- 0: pending, 1: in_progress, 2: completed, 3: removed
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id_),
    FOREIGN KEY (service_id) REFERENCES services(id_),
    FOREIGN KEY (transaction_id) REFERENCES transactions(id_)
);

-- track payments
CREATE TABLE transactions (
    id_ INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,           -- client's id
    total_amount NUMERIC(10, 2) NOT NULL,
    tax_amount REAL DEFAULT 0.00,
    final_amount REAL NOT NULL,
    payment_status INTEGER DEFAULT 0,   -- 0: oending, 1: completed
    FOREIGN KEY (user_id) REFERENCES users(id_)
);

-- for client-freelancer communication
CREATE TABLE messages (
    id_ INTEGER PRIMARY KEY AUTOINCREMENT,
    sender_id INTEGER NOT NULL,
    service_request_id INTEGER NOT NULL,
    message_ TEXT NOT NULL,
    send_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(user_id),
    FOREIGN KEY (service_request_id) REFERENCES service_requests(id_)
);

CREATE TABLE reviews (
    id_ INTEGER PRIMARY KEY AUTOINCREMENT,
    service_request_id INTEGER NOT NULL,
    reviewer_id INTEGER NOT NULL,
    rating_ INTEGER CHECK (rating_ BETWEEN 1 AND 5),
    comment_ TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_request_id) REFERENCES service_requests(id_),
    FOREIGN KEY (reviewer_id) REFERENCES users(id_)
);

-- gallery of service's images
CREATE TABLE service_media (
    id_ INTEGER PRIMARY KEY AUTOINCREMENT,
    service_id INTEGER NOT NULL,
    media_url TEXT NOT NULL,
    FOREIGN KEY (service_id) REFERENCES services(id_)
);

-- for featured services on the main page
CREATE TABLE promotional_services (
    id_ INTEGER PRIMARY KEY AUTOINCREMENT,
    service_id INTEGER NOT NULL,
    amount_ NUMERIC(10, 2) NOT NULL,
    paid_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    featured_until DATETIME NOT NULL,
    FOREIGN KEY (service_id) REFERENCES services(id_)
);


INSERT INTO categories (name_) VALUES ('Programming & Tech');
INSERT INTO categories (name_) VALUES ('Graphics & Design');
INSERT INTO categories (name_) VALUES ('Writing & Translation');
INSERT INTO categories (name_) VALUES ('Video & Animation');
INSERT INTO categories (name_) VALUES ('Music & Audio');
INSERT INTO categories (name_) VALUES ('Digital Marketing');
INSERT INTO categories (name_) VALUES ('Business & Finance');
INSERT INTO categories (name_) VALUES ('SEO Services');