<?php
$db = new SQLite3('database.db');
$db->exec('DROP TABLE IF EXISTS users');
$db->exec('CREATE TABLE users (id INTEGER PRIMARY KEY AUTOINCREMENT, username TEXT, password TEXT)');
$db->exec("INSERT INTO users (username, password) VALUES ('admin', 'S3cr3t!')");
$db->exec("INSERT INTO users (username, password) VALUES ('kanishka', 'bca_stud')");
$db->exec("INSERT INTO users (username, password) VALUES ('guest', 'guest_00')");
echo "Database setup complete. You can now start the server.";
?>