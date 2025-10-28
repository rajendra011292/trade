-- SQL file for creating the trade_plans table with all fields from the plan trade form
-- This table includes all the form inputs plus user_id and timestamps

CREATE TABLE trade_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    symbol VARCHAR(10) NOT NULL,
    sector VARCHAR(100),
    trade_date DATE NOT NULL,
    side ENUM('long', 'short') NOT NULL,
    setup ENUM('breakout', 'pullback', 'reversal', 'range') NOT NULL,
    timeframe ENUM('1min', '5min', '15min', '1hour', '4hour', 'daily', 'weekly') NOT NULL,
    entry_price DECIMAL(15,2) NOT NULL,
    stop_loss DECIMAL(15,2) NOT NULL,
    target_price DECIMAL(15,2) NOT NULL,
    capital_allocated DECIMAL(15,2) NOT NULL,
    risk_percent DECIMAL(5,2) NOT NULL,
    position_size DECIMAL(15,2),
    capital_used DECIMAL(15,2),
    rationale TEXT,
    entry_conditions TEXT,
    confidence TINYINT UNSIGNED NOT NULL CHECK (confidence >= 1 AND confidence <= 10),
    emotion TINYINT UNSIGNED NOT NULL CHECK (emotion >= 1 AND emotion <= 10),
    checklist JSON,
    user_id INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_user_id (user_id),
    INDEX idx_trade_date (trade_date)
    -- FOREIGN KEY (user_id) REFERENCES users(id) -- Uncomment if users table exists
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
