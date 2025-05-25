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
    status_ INTEGER DEFAULT 0,      -- 0: pending, 1: in_progress, 2: completed
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id_),
    FOREIGN KEY (service_id) REFERENCES services(id_) ON DELETE CASCADE,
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
    FOREIGN KEY (service_id) REFERENCES services(id_) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id_ INTEGER PRIMARY KEY AUTOINCREMENT,
    service_request_id INTEGER NOT NULL,
    reviewer_id INTEGER NOT NULL,
    rating_ INTEGER CHECK (rating_ BETWEEN 1 AND 5),
    comment_ TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (service_request_id) REFERENCES service_requests(id_) ON DELETE CASCADE,
    FOREIGN KEY (reviewer_id) REFERENCES users(id_)
);

-- gallery of service's images
CREATE TABLE service_media (
    id_ INTEGER PRIMARY KEY AUTOINCREMENT,
    service_id INTEGER NOT NULL,
    media_url TEXT NOT NULL,
    FOREIGN KEY (service_id) REFERENCES services(id_) ON DELETE CASCADE
);

CREATE TABLE basket (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    user_id INTEGER NOT NULL,
    service_id INTEGER NOT NULL,
    quantity INTEGER NOT NULL DEFAULT 1,
    added_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id_),
    FOREIGN KEY (service_id) REFERENCES services(id_) ON DELETE CASCADE
);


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



--POPULATE

--Categories
INSERT INTO categories (name_) VALUES ('Programming & Tech');
INSERT INTO categories (name_) VALUES ('Graphics & Design');
INSERT INTO categories (name_) VALUES ('Writing & Translation');
INSERT INTO categories (name_) VALUES ('Video & Animation');
INSERT INTO categories (name_) VALUES ('Music & Audio');
INSERT INTO categories (name_) VALUES ('Digital Marketing');
INSERT INTO categories (name_) VALUES ('Business & Finance');
INSERT INTO categories (name_) VALUES ('SEO Services');

-- Users
INSERT INTO users (username_, name_, email_, password_, is_admin, profile_picture) VALUES 
('john_doe', 'John Doe', 'john.doe@example.com', 'password123', 1, '../images/usersprofile_8_1747389526.png'),
('jane_smith', 'Jane Smith', 'jane.smith@example.com', 'password456', 0, '../images/usersprofile_8_1747673675.png'),
('mike_brown', 'Mike Brown', 'mike.brown@example.com', 'password789', 0, NULL),
('susan_white', 'Susan White', 'susan.white@example.com', 'password321', 0, NULL),
('emma_jones', 'Emma Jones', 'emma.jones@example.com', 'password654', 0, NULL),
('david_clark', 'David Clark', 'david.clark@example.com', 'password987', 0, NULL);

--Services
INSERT INTO services (user_id, category_id, title_, description_, price_, delivery_time, media_url, is_featured) VALUES 
(1, 1, 'Custom Website Development', 'I will create a custom website tailored to your needs.', 500.00, 7, '../images/featured-1.png', 1),
(2, 2, 'Logo Design and Drawings', 'I will design a professional logo for your business.', 150.00, 3, '../images/featured-2.png', 1),
(3, 8, 'SEO Optimization', 'Want to better your site visibility? I can make it happen with my SEO services.', 300.00, 5, '../images/featured-3.png', 1),
(4, 6, 'Social Media Management', 'Tailored social media management just for you. Grow your audience now!', 400.00, 10, '../images/featured-4.png', 1),
(5, 4, 'Video Editing', 'I will take away the boring part of making your own videos, just leave the editing to me.', 200.00, 4, '../images/featured-5.png', 1),
(6, 5, 'Music Production', 'Helping new musicians is my passion. Turn your sound into something legendary with my professional music production.', 350.00, 14, '../images/featured-6.png', 1),
(1, 1, 'API Development', 'I will build robust REST APIs for your application.', 250.00, 5, '../images/Async-API.png', 0),
(2, 2, 'Business Card Design', 'Professional business card design for your brand.', 60.00, 2, '../images/business_cards.jpg', 0),
(3, 3, 'Proofreading & Editing', 'I will proofread and edit your documents for clarity and grammar.', 80.00, 3, '../images/proofread.png', 0),
(4, 4, 'Animated Explainer Video', 'Custom animated explainer videos for your business.', 350.00, 7, '../images/Explainer.jpg', 0),
(5, 5, 'Podcast Intro Music', 'Catchy intro music for your podcast.', 5.00, 2, '../images/intro.jpg', 0),
(6, 6, 'Instagram Marketing', 'Grow your Instagram audience with targeted marketing.', 180.00, 6, '../images/insta.jpg', 0),
(1, 7, 'Business Plan Writing', 'I will write a detailed business plan for your startup.', 400.00, 10, '../images/plan.jpg', 0);



--Transactions (Cada user fez 1 compra)
INSERT INTO transactions (user_id, total_amount, tax_amount, final_amount, payment_status) VALUES 
(1, 450.00, 103.50, 553.50, 1),
(2, 500.00, 115.00, 615.00, 1),
(3, 550.00, 126.50, 676.50, 1), 
(4, 650.00, 149.50, 799.50, 1),
(5, 700.00, 161.00, 861.00, 1),
(6, 700.00, 161.00, 861.00, 1); 

-- Service requests
INSERT INTO service_requests (user_id, service_id, transaction_id, custom_description, status_, created_at) VALUES 
(1, 2, 1, 'Need a logo for my startup', 0, CURRENT_TIMESTAMP),
(1, 3, 1, 'SEO for my website', 0, CURRENT_TIMESTAMP),

(2, 1, 2, 'Custom website development needed', 0, CURRENT_TIMESTAMP),

(3, 5, 3, 'Edit my promotional videos', 0, CURRENT_TIMESTAMP),
(3, 6, 3, 'Music production for my podcast', 0, CURRENT_TIMESTAMP),

(4, 1, 4, 'Website for my portfolio', 0, CURRENT_TIMESTAMP),
(4, 2, 4, 'Logo design for restaurant', 0, CURRENT_TIMESTAMP),

(5, 3, 5, 'SEO optimization for e-commerce', 0, CURRENT_TIMESTAMP),
(5, 4, 5, 'Instagram management needed', 0, CURRENT_TIMESTAMP),

(6, 1, 6, 'Modern website design', 0, CURRENT_TIMESTAMP),
(6, 5, 6, 'Wedding video editing', 0, CURRENT_TIMESTAMP);

--Reviews
INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at) VALUES 
(1, 1, 4, 'Good logo design, delivered on time. Could have been more creative.', CURRENT_TIMESTAMP);

INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at) VALUES 
(2, 1, 5, 'Amazing SEO work! My website traffic increased by 150%.', CURRENT_TIMESTAMP);

INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at) VALUES 
(3, 2, 2, 'Website had several bugs and poor mobile optimization. Disappointing.', CURRENT_TIMESTAMP);

INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at) VALUES 
(4, 3, 5, 'Incredible video editing! Made my promotional videos look professional.', CURRENT_TIMESTAMP);

INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at) VALUES 
(5, 3, 3, 'Music quality was okay but not what I expected for the price.', CURRENT_TIMESTAMP);

INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at) VALUES 
(6, 4, 4, 'Good website development. Professional work but took longer than expected.', CURRENT_TIMESTAMP);

INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at) VALUES 
(7, 4, 5, 'Perfect logo for my restaurant! Creative and exactly what I wanted.', CURRENT_TIMESTAMP);

INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at) VALUES 
(8, 5, 1, 'Terrible SEO service. No improvement in rankings and poor communication.', CURRENT_TIMESTAMP);

INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at) VALUES 
(9, 5, 4, 'Good social media management. Engagement increased and followers grew.', CURRENT_TIMESTAMP);

INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at) VALUES 
(10, 6, 5, 'Outstanding website design! Modern, responsive and exactly what I needed.', CURRENT_TIMESTAMP);

INSERT INTO reviews (service_request_id, reviewer_id, rating_, comment_, created_at) VALUES 
(11, 6, 1, 'Poor video editing with bad transitions and audio sync issues. Very disappointed.', CURRENT_TIMESTAMP);

--Basket
INSERT INTO basket (user_id, service_id, quantity) VALUES 
(1, 4, 1), 
(1, 6, 1), 
(2, 3, 1),  
(6, 4, 1);  



--Service media
INSERT INTO service_media (service_id, media_url) VALUES 
(1, '../images/service-image-1.png'),
(1, '../images/service-image-2.png'),
(1, '../images/service-image-3.png'),
(2, '../images/service-movie-1.mp4'),
(2, '../images/featured-2.png'),
(3, '../images/featured-3.png'),
(4, '../images/featured-4.png'),
(5, '../images/featured-5.png'),
(6, '../images/featured-6.png'),
(7, '../images/Async-API.png'),
(8, '../images/business_cards.jpg'),
(9, '../images/proofread.png'),
(10, '../images/Explainer.jpg'),
(11, '../images/intro.jpg'),
(12, '../images/insta.jpg'),
(13, '../images/plan.jpg');

