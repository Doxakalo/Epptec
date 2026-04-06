<?php
require_once __DIR__ .'/../init/db.php';

$db = new Db();

$sqlStatements = [

    "INSERT INTO client (first_name, last_name) VALUES
        ('Jan', 'Novák'),
        ('Petr', 'Svoboda'),
        ('Eva', 'Nováková'),
        ('Martin', 'Dvořák'),
        ('Lucie', 'Černá'),
        ('Tomáš', 'Procházka'),
        ('Anna', 'Kučerová'),
        ('David', 'Veselý'),
        ('Kateřina', 'Horáková'),
        ('Marek', 'Němec'),
        ('Jana', 'Pokorná'),
        ('Filip', 'Malý'),
        ('Tereza', 'Králová'),
        ('Ondřej', 'Růžička'),
        ('Veronika', 'Benešová')",

    "INSERT INTO account (id_client, account_number) VALUES
        (1, 'Account1'),
        (2, 'Account2'),
        (3, 'Account3'),
        (4, 'Account4'),
        (5, 'Account5'),
        (6, 'Account6'),
        (7, 'Account7'),
        (8, 'Account8'),
        (9, 'Account9'),
        (10, 'Account10'),
        (11, 'Account11'),
        (12, 'Account12'),
        (13, 'Account13'),
        (14, 'Account14'),
        (15, 'Account15')",

    "INSERT INTO transaction_type (name) VALUES
        ('vklad'),
        ('výběr'),
        ('převod')",

    "INSERT INTO transactions (id_account, amount, transaction_date, id_type) VALUES
        (1, 1000, '2025-03-01', 1),
        (2, -500, '2025-03-02', 2),
        (3, 2000, '2025-03-03', 1),
        (4, -1500, '2025-03-04', 2),
        (5, 3000, '2025-03-05', 1),
        (6, -700, '2025-03-06', 2),
        (7, 4000, '2025-03-07', 1),
        (8, -2000, '2025-03-08', 2),
        (9, 1500, '2025-03-09', 1),
        (10, -900, '2025-03-10', 2)",

    "INSERT INTO balance (id_account, balance_date, principal, interest, fees) VALUES
        (1, '2025-03-31', 5000, 200, 50),
        (2, '2025-03-31', 12000, 500, 100),
        (3, '2025-03-31', 8000, 300, 80),
        (4, '2025-03-31', 15000, 700, 150),
        (5, '2025-03-31', 2000, 100, 20),
        (6, '2025-03-31', 3000, 150, 30),
        (7, '2025-03-31', 18000, 800, 200),
        (8, '2025-03-31', 22000, 900, 250),
        (9, '2025-03-31', 7000, 250, 60),
        (10, '2025-03-31', 9000, 400, 90),
        (11, '2025-03-31', 11000, 500, 120),
        (12, '2025-03-31', 4000, 200, 40),
        (13, '2025-03-31', 25000, 1000, 300),
        (14, '2025-03-31', 6000, 300, 70),
        (15, '2025-03-31', 14000, 600, 130)"
];

foreach ($sqlStatements as $sql) {
    try {
        $db->query($sql);
    } catch (PDOException $e) {
        echo "Chyba při vkládání dat: " . $e->getMessage() . "<br>";
    }
}
?>