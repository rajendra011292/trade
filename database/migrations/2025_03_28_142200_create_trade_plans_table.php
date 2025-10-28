<?php

namespace Database\Migrations;

use App\Core\Database;
use PDOException;

class Migration20250328142200CreateTradePlansTable
{
    public function up()
    {
        try {
            $db = Database::getInstance()->getConnection();

            // First, check if table exists
            $tableExists = $db->query("SHOW TABLES LIKE 'trade_plans'")->rowCount() > 0;

            if ($tableExists) {
                echo "Table 'trade_plans' already exists. Skipping migration.\n";
                return;
            }

            echo "Creating table 'trade_plans'...\n";

            $sql = "CREATE TABLE `trade_plans` (
            `id` int(11) NOT NULL AUTO_INCREMENT,
            `symbol` varchar(10) NOT NULL,
            `sector` varchar(100),
            `trade_date` date NOT NULL,
            `side` enum('long', 'short') NOT NULL,
            `setup` enum('breakout', 'pullback', 'reversal', 'range') NOT NULL,
            `timeframe` enum('1min', '5min', '15min', '1hour', '4hour', 'daily', 'weekly') NOT NULL,
            `entry_price` decimal(15,2) NOT NULL,
            `stop_loss` decimal(15,2) NOT NULL,
            `target_price` decimal(15,2) NOT NULL,
            `capital_allocated` decimal(15,2) NOT NULL,
            `risk_percent` decimal(5,2) NOT NULL,
            `position_size` decimal(15,2),
            `capital_used` decimal(15,2),
            `risk_reward_ratio` decimal(10,2),
            `rationale` text,
            `entry_conditions` text,
            `confidence` tinyint unsigned NOT NULL,
            `emotion` tinyint unsigned NOT NULL,
            `checklist` json,
            `user_id` int(11) NOT NULL,
            `created_at` datetime DEFAULT current_timestamp(),
            `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
            PRIMARY KEY (`id`),
            KEY `idx_user_id` (`user_id`),
            KEY `idx_trade_date` (`trade_date`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;";

            $db->exec($sql);
            echo "Table 'trade_plans' created successfully.\n";
        } catch (PDOException $e) {
            echo "Error creating table: " . $e->getMessage() . "\n";
            throw $e; // Re-throw to be caught by the migration runner
        }
    }

    public function down()
    {
        try {
            $db = Database::getInstance()->getConnection();
            echo "Dropping table 'trade_plans'...\n";
            $db->exec("DROP TABLE IF EXISTS `trade_plans`");
            echo "Table 'trade_plans' dropped successfully.\n";
        } catch (PDOException $e) {
            echo "Error dropping table: " . $e->getMessage() . "\n";
            throw $e; // Re-throw to be caught by the migration runner
        }
    }
}
