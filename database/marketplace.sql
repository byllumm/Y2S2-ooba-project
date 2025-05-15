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
    profile_picture TEXT,
    description_ TEXT,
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
    avg_rating REAL DEFAULT 0.0,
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
    payment_status INTEGER DEFAULT 0,   -- 0: pending, 1: completed
    FOREIGN KEY (user_id) REFERENCES users(id_)
);

-- for client-freelancer communication
CREATE TABLE messages (
    id_ INTEGER PRIMARY KEY AUTOINCREMENT,
    sender_id INTEGER NOT NULL,
    receiver_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    message_ TEXT NOT NULL,
    send_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id_),
    FOREIGN KEY (receiver_id) REFERENCES users(id_),
    FOREIGN KEY (service_id) REFERENCES services(id_)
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

CREATE TABLE basket (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL DEFAULT 1,
    added_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id_),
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

-- Insert 6 users
INSERT INTO users (username_, name_, email_, password_, is_admin) VALUES 
('john_doe', 'John Doe', 'john.doe@example.com', 'password123', 0),
('jane_smith', 'Jane Smith', 'jane.smith@example.com', 'password456', 0),
('mike_brown', 'Mike Brown', 'mike.brown@example.com', 'password789', 0),
('susan_white', 'Susan White', 'susan.white@example.com', 'password321', 0),
('emma_jones', 'Emma Jones', 'emma.jones@example.com', 'password654', 0),
('david_clark', 'David Clark', 'david.clark@example.com', 'password987', 0);

-- Insert 6 services (1 per user)
INSERT INTO services (user_id, category_id, title_, description_, price_, delivery_time, media_url, is_featured) VALUES 
(1, 1, 'Custom Website Development', 'I will create a custom website tailored to your needs.', 500.00, 7, '../images/featured-1.png', 1),
(2, 2, 'Logo Design', 'I will design a professional logo for your business.', 150.00, 3, '../images/featured-2.png', 1),
(3, 8, 'SEO Optimization', 'Want to better your site visibility? I can make it happen with my SEO services.', 300.00, 5, '../images/featured-3.png', 1),
(4, 6, 'Social Media Management', 'Tailored social media management just for you. Grow your audience now!', 400.00, 10, '../images/featured-4.png', 1),
(5, 4, 'Video Editing', 'I will take away the boring part of making your own videos, just leave the editing to me.', 200.00, 4, '../images/featured-5.png', 1),
(6, 5, 'Music Production', 'Helping new musicians is my passion. Turn your sound into something legendary with my professional music production.', 350.00, 14, '../images/featured-6.png', 1);

-- Trigger to update avg_rating after a new review is inserted
CREATE TRIGGER update_avg_rating_after_insert
AFTER INSERT ON reviews
BEGIN
    UPDATE services
    SET avg_rating = (
        SELECT AVG(rating_)
        FROM reviews
        WHERE service_request_id IN (
            SELECT id_
            FROM service_requests
            WHERE service_requests.service_id = services.id_
        )
    )
    WHERE id_ = (
        SELECT service_id
        FROM service_requests
        WHERE id_ = NEW.service_request_id
    );
END;

-- Trigger to update avg_rating after an existing review is updated
CREATE TRIGGER update_avg_rating_after_update
AFTER UPDATE ON reviews
BEGIN
    UPDATE services
    SET avg_rating = (
        SELECT AVG(rating_)
        FROM reviews
        WHERE service_request_id IN (
            SELECT id_
            FROM service_requests
            WHERE service_requests.service_id = services.id_
        )
    )
    WHERE id_ = (
        SELECT service_id
        FROM service_requests
        WHERE id_ = NEW.service_request_id
    );
END;


--Testing the trigger
-- Insert a transaction
INSERT INTO transactions (user_id, total_amount, tax_amount, final_amount, payment_status)
VALUES (1, 500.00, 50.00, 550.00, 1);

-- Insert a service request
INSERT INTO service_requests (user_id, service_id, transaction_id, custom_description, status_, created_at)
VALUES (1, 1, 1, 'Custom website request', 1, CURRENT_TIMESTAMP);

INSERT INTO service_requests (user_id, service_id, transaction_id, custom_description, status_, created_at)
VALUES (1, 3, 1, 'Custom website request', 1, CURRENT_TIMESTAMP);

-- Insert a review
INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at)
VALUES (1, 2, 5, 'Excellent service! Highly recommended.', CURRENT_TIMESTAMP);
INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at)
VALUES (1, 2, 2, 'Bad service...', CURRENT_TIMESTAMP);
INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at)
VALUES (1, 2, 4, 'Great service! Would recommended.', CURRENT_TIMESTAMP);
INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at)
VALUES (2, 2, 4, 'Excellent service! Recommended.', CURRENT_TIMESTAMP);

--SERVICE MEDIA
INSERT INTO service_media (service_id, media_url) VALUES 
(1, '../images/service-image-1.png'),
(1, '../images/service-image-2.png'),
(1, '../images/service-image-3.png');