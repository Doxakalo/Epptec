<?php
require_once __DIR__ .'/../init/db.php';

$db = new Db();

$sqlStatements = [

    "CREATE TABLE IF NOT EXISTS client (
        id_client INT PRIMARY KEY AUTO_INCREMENT,
        first_name VARCHAR(50),
        last_name VARCHAR(50)
    )",

    "CREATE TABLE IF NOT EXISTS account (
        id_account INT PRIMARY KEY AUTO_INCREMENT,
        id_client INT NOT NULL,
        account_number VARCHAR(20) UNIQUE,
        FOREIGN KEY (id_client) REFERENCES client(id_client) ON DELETE CASCADE
    )",

    "CREATE TABLE IF NOT EXISTS transaction_type (
        id_type INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(50)
    )",

    "CREATE TABLE IF NOT EXISTS transactions (
        id_transaction INT PRIMARY KEY AUTO_INCREMENT,
        id_account INT,
        amount DECIMAL(10,2),
        transaction_date DATE,
        id_type INT,
        FOREIGN KEY (id_account) REFERENCES account(id_account),
        FOREIGN KEY (id_type) REFERENCES transaction_type(id_type)
    )",

    "CREATE TABLE IF NOT EXISTS balance (
        id_balance INT PRIMARY KEY AUTO_INCREMENT,
        id_account INT,
        balance_date DATE,
        principal DECIMAL(10,2),
        interest DECIMAL(10,2),
        fees DECIMAL(10,2),
        FOREIGN KEY (id_account) REFERENCES account(id_account)
    )"
];

foreach ($sqlStatements as $sql) {
    try {
        $db->query($sql);
    } catch (PDOException $e) {
        echo " Chyba při vytváření tabulky: " . $e->getMessage() . "<br>";
    }
}
?>