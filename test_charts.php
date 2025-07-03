<?php
require_once 'app/symfony/vendor/autoload.php';

use Symfony\Component\Dotenv\Dotenv;

$dotenv = new Dotenv();
$dotenv->load('app/symfony/.env');

// Configuration de la base de données
$host = $_ENV['DATABASE_HOST'] ?? 'localhost';
$port = $_ENV['DATABASE_PORT'] ?? '3306';
$dbname = $_ENV['DATABASE_NAME'] ?? 'church_manager';
$username = $_ENV['DATABASE_USER'] ?? 'root';
$password = $_ENV['DATABASE_PASSWORD'] ?? '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "=== DIAGNOSTIC DES DONNÉES CHARTS ===\n\n";

    // 1. Vérifier les budgets pour 2025
    echo "1. BUDGETS 2025:\n";
    $stmt = $pdo->query("
        SELECT 
            YEAR(created_at) as year,
            MONTH(created_at) as month,
            COUNT(*) as count,
            SUM(amount) as total
        FROM budget 
        WHERE YEAR(created_at) = 2025 
        AND entity_id = 1
        GROUP BY YEAR(created_at), MONTH(created_at)
        ORDER BY month
    ");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo sprintf(
            "  Mois %d: %d budgets, Total: %.2f€\n",
            $row['month'],
            $row['count'],
            $row['total']
        );
    }

    // 2. Vérifier les donations pour 2025
    echo "\n2. DONATIONS 2025:\n";
    $stmt = $pdo->query("
        SELECT 
            YEAR(d.date_donation) as year,
            MONTH(d.date_donation) as month,
            COUNT(*) as count,
            SUM(d.amount) as total
        FROM donation d
        JOIN worship w ON d.worship_id = w.id
        WHERE YEAR(d.date_donation) = 2025 
        AND w.entity_id = 1
        GROUP BY YEAR(d.date_donation), MONTH(d.date_donation)
        ORDER BY month
    ");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo sprintf(
            "  Mois %d: %d donations, Total: %.2f€\n",
            $row['month'],
            $row['count'],
            $row['total']
        );
    }

    // 3. Vérifier toutes les années disponibles
    echo "\n3. ANNÉES DISPONIBLES:\n";
    $stmt = $pdo->query("
        SELECT DISTINCT YEAR(created_at) as year, 'budget' as type
        FROM budget 
        WHERE entity_id = 1 AND created_at IS NOT NULL
        UNION
        SELECT DISTINCT YEAR(d.date_donation) as year, 'donation' as type
        FROM donation d
        JOIN worship w ON d.worship_id = w.id
        WHERE w.entity_id = 1 AND d.date_donation IS NOT NULL
        ORDER BY year DESC
    ");

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo sprintf("  Année %d (%s)\n", $row['year'], $row['type']);
    }

    // 4. Vérifier s'il y a des données NULL
    echo "\n4. VÉRIFICATION DES DATES NULL:\n";
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM budget WHERE created_at IS NULL AND entity_id = 1");
    $budgetNull = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    echo "  Budgets avec created_at NULL: $budgetNull\n";

    $stmt = $pdo->query("
        SELECT COUNT(*) as count 
        FROM donation d
        JOIN worship w ON d.worship_id = w.id
        WHERE d.date_donation IS NULL AND w.entity_id = 1
    ");
    $donationNull = $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    echo "  Donations avec date_donation NULL: $donationNull\n";
} catch (Exception $e) {
    echo "Erreur: " . $e->getMessage() . "\n";
}
