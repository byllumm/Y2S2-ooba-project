rm database.db 
sqlite3 database.db < marketplace.sql
php rehash_passwords.php