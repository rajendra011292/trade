<?php

namespace App\Models;

use PDO;

class TradePlan
{
    private $db;
    private $table = 'trade_plans';

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create($data)
    {
        $query = "INSERT INTO {$this->table} 
                 (symbol, sector, trade_date, side, setup, timeframe, entry_price, stop_loss, target_price, capital_allocated, risk_percent, position_size, capital_used, risk_reward_ratio, rationale, entry_conditions, confidence, emotion, checklist, user_id, created_at) 
                 VALUES 
                 (:symbol, :sector, :trade_date, :side, :setup, :timeframe, :entry_price, :stop_loss, :target_price, :capital_allocated, :risk_percent, :position_size, :capital_used, :risk_reward_ratio, :rationale, :entry_conditions, :confidence, :emotion, :checklist, :user_id, NOW())";

        $stmt = $this->db->prepare($query);

        // Bind parameters
        $entry = $data['entry_price'] ?? 0;
        $stop = $data['stop_loss'] ?? 0;
        $target = $data['target_price'] ?? 0;
        $risk = abs($entry - $stop);
        $reward = abs($target - $entry);
        $riskRewardRatio = $risk > 0 ? $reward / $risk : null;

        $params = [
            ':symbol' => $data['symbol'] ?? null,
            ':sector' => $data['sector'] ?? null,
            ':trade_date' => $data['trade_date'] ?? null,
            ':side' => $data['side'] ?? null,
            ':setup' => $data['setup'] ?? null,
            ':timeframe' => $data['timeframe'] ?? null,
            ':entry_price' => $entry,
            ':stop_loss' => $stop,
            ':target_price' => $target,
            ':capital_allocated' => $data['capital_allocated'] ?? null,
            ':risk_percent' => $data['risk_percent'] ?? null,
            ':position_size' => $data['position_size'] ?? null,
            ':capital_used' => $data['capital_used'] ?? null,
            ':risk_reward_ratio' => $riskRewardRatio,
            ':rationale' => $data['rationale'] ?? null,
            ':entry_conditions' => $data['entry_conditions'] ?? null,
            ':confidence' => $data['confidence'] ?? null,
            ':emotion' => $data['emotion'] ?? null,
            ':checklist' => json_encode($data['checklist'] ?? []),
            ':user_id' => $_SESSION['user_id'] ?? null
        ];

        try {
            $stmt->execute($params);
            return $this->db->lastInsertId();
        } catch (\PDOException $e) {
            // Log error
            error_log("Error saving trade plan: " . $e->getMessage());
            return false;
        }
    }

    public function getAllForUser($userId)
    {
        $query = "SELECT * FROM {$this->table} WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $userId, $status)
    {
        $query = "UPDATE {$this->table} SET status = :status WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute([':status' => $status, ':id' => $id, ':user_id' => $userId]);
    }

    public function updatePlan($id, $userId, $data)
    {
        $query = "UPDATE {$this->table} SET 
                  symbol = :symbol, sector = :sector, trade_date = :trade_date, side = :side, 
                  setup = :setup, timeframe = :timeframe, entry_price = :entry_price, 
                  stop_loss = :stop_loss, target_price = :target_price, 
                  capital_allocated = :capital_allocated, risk_percent = :risk_percent, 
                  position_size = :position_size, capital_used = :capital_used, 
                  rationale = :rationale, entry_conditions = :entry_conditions, 
                  confidence = :confidence, emotion = :emotion, checklist = :checklist,
                  adjustment_reason = :adjustment_reason
                  WHERE id = :id AND user_id = :user_id";

        $stmt = $this->db->prepare($query);
        $params = [
            ':symbol' => $data['symbol'] ?? null,
            ':sector' => $data['sector'] ?? null,
            ':trade_date' => $data['trade_date'] ?? null,
            ':side' => $data['side'] ?? null,
            ':setup' => $data['setup'] ?? null,
            ':timeframe' => $data['timeframe'] ?? null,
            ':entry_price' => $data['entry_price'] ?? null,
            ':stop_loss' => $data['stop_loss'] ?? null,
            ':target_price' => $data['target_price'] ?? null,
            ':capital_allocated' => $data['capital_allocated'] ?? null,
            ':risk_percent' => $data['risk_percent'] ?? null,
            ':position_size' => $data['position_size'] ?? null,
            ':capital_used' => $data['capital_used'] ?? null,
            ':rationale' => $data['rationale'] ?? null,
            ':entry_conditions' => $data['entry_conditions'] ?? null,
            ':confidence' => $data['confidence'] ?? null,
            ':emotion' => $data['emotion'] ?? null,
            ':checklist' => json_encode($data['checklist'] ?? []),
            ':adjustment_reason' => $data['adjustment_reason'] ?? null,
            ':id' => $id,
            ':user_id' => $userId
        ];

        return $stmt->execute($params);
    }

    public function createPosition($planData)
    {
        $positionTable = 'positions';
        $query = "INSERT INTO {$positionTable} 
                 (plan_id, symbol, side, entry_price, position_size, stop_loss, target_price, capital_allocated, risk_percent, user_id) 
                 VALUES 
                 (:plan_id, :symbol, :side, :entry_price, :position_size, :stop_loss, :target_price, :capital_allocated, :risk_percent, :user_id)";

        $stmt = $this->db->prepare($query);
        $params = [
            ':plan_id' => $planData['id'],
            ':symbol' => $planData['symbol'],
            ':side' => $planData['side'],
            ':entry_price' => $planData['entry_price'],
            ':position_size' => $planData['position_size'],
            ':stop_loss' => $planData['stop_loss'],
            ':target_price' => $planData['target_price'],
            ':capital_allocated' => $planData['capital_allocated'],
            ':risk_percent' => $planData['risk_percent'],
            ':user_id' => $planData['user_id']
        ];

        $stmt->execute($params);
        return $this->db->lastInsertId();
    }

    public function getById($id, $userId)
    {
        $query = "SELECT * FROM {$this->table} WHERE id = :id AND user_id = :user_id";
        $stmt = $this->db->prepare($query);
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
