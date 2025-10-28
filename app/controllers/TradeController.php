<?php

namespace App\Controllers;

use App\Models\TradePlan;
use App\Core\Database;

class TradeController
{
    private $db;
    private $tradePlanModel;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->tradePlanModel = new TradePlan($this->db);
    }

    public function planTrade()
    {
        // Handle form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (isset($_POST['csrf_token']) && \App\Core\CSRF::verifyToken($_POST['csrf_token'])) {
            try {
                $tradeId = $this->tradePlanModel->create($_POST);

                if ($tradeId) {
                    $_SESSION['success_message'] = 'Trade plan saved successfully!';
                    header('Location: /trade/plans');
                    exit();
                } else {
                    throw new \Exception('Failed to save trade plan');
                }
            } catch (\Exception $e) {
                $_SESSION['error_message'] = 'Error saving trade plan: ' . $e->getMessage();
                header('Location: ' . $_SERVER['HTTP_REFERER']);
                exit();
            }
        }
        }

        // Set the title and page title

        $page_title = 'Plan Your Trade';

        // Display success/error messages if any
        $success_message = $_SESSION['success_message'] ?? '';
        $error_message = $_SESSION['error_message'] ?? '';

        // Clear the messages after displaying
        unset($_SESSION['success_message']);
        unset($_SESSION['error_message']);

        // Start output buffering
        ob_start();
        // Include the view file
        include __DIR__ . '/../views/trade/trade_plan_create.php';
        // Get the view content
        $content = ob_get_clean();

        // Include the base layout which will handle the view rendering
        require_once __DIR__ . '/../views/layouts/main.php';
    }

    public function viewPlans()
    {
        // Fetch user's trade plans
        $plans = $this->tradePlanModel->getAllForUser($_SESSION['user_id']);

        // Set the title
        $title = 'My Trade Plans';
        $page_title = 'View Planned Trades';
        
        // Start output buffering
        ob_start();
        // Include the view file
        include __DIR__ . '/../views/trade/trade_plans_list.php';
        // Get the view content
        $content = ob_get_clean();
        
        // Include the base layout which will handle the view rendering
        require_once __DIR__ . '/../views/layouts/main.php';
    }

    public function viewPlan()
    {
        $planId = $_GET['id'] ?? null;
        
        if (!$planId) {
            header('Location: /trade/plans');
            exit();
        }

        $plan = $this->tradePlanModel->getById($planId, $_SESSION['user_id']);

        if (!$plan) {
            header('Location: /trade/plans');
            exit();
        }

        // Set the title
        $title = 'Manage Trade Plan - ' . htmlspecialchars($plan['symbol']);
        $page_title = 'Manage Trade Plan';
        
        // Check if we're in edit mode
        $isEditMode = isset($_GET['edit']) && $_GET['edit'] == '1';
        
        // Start output buffering
        ob_start();
        // Include the appropriate view file
        if ($isEditMode) {
            include __DIR__ . '/../views/trade/trade_plan_edit.php';
        } else {
            include __DIR__ . '/../views/trade/trade_plan_show.php';
        }
        // Get the view content
        $content = ob_get_clean();
        
        // Include the base layout which will handle the view rendering
        require_once __DIR__ . '/../views/layouts/main.php';
    }

    public function adjustPlan()
    {
        $planId = $_POST['plan_id'] ?? null;
        $userId = $_SESSION['user_id'];

        if (!$planId) {
            $_SESSION['error_message'] = 'Plan ID is required';
            header('Location: /trade/plans');
            exit();
        }

        // Get current plan data
        $currentPlan = $this->tradePlanModel->getById($planId, $userId);
        if (!$currentPlan) {
            $_SESSION['error_message'] = 'Plan not found';
            header('Location: /trade/plans');
            exit();
        }

        // Update plan with new data
        $updateData = $_POST;
        $updateData['id'] = $planId;
        $updateData['user_id'] = $userId;

        // Remove CSRF token and plan_id from update data
        unset($updateData['csrf_token'], $updateData['plan_id']);

        // Update the plan (we'll add this method to the model)
        if ($this->tradePlanModel->updatePlan($planId, $userId, $updateData)) {
            $_SESSION['success_message'] = 'Trade plan adjusted successfully';
        } else {
            $_SESSION['error_message'] = 'Failed to adjust trade plan';
        }

        header('Location: /trade/view?id=' . $planId);
        exit();
    }

    public function cancelPlan()
    {
        $planId = $_POST['plan_id'] ?? null;
        $userId = $_SESSION['user_id'];

        if (!$planId) {
            $_SESSION['error_message'] = 'Plan ID is required';
            header('Location: /trade/plans');
            exit();
        }

        if ($this->tradePlanModel->updateStatus($planId, $userId, 'canceled')) {
            $_SESSION['success_message'] = 'Trade plan canceled successfully';
        } else {
            $_SESSION['error_message'] = 'Failed to cancel trade plan';
        }

        header('Location: /trade/plans');
        exit();
    }

    public function executePlan()
    {
        $planId = $_POST['plan_id'] ?? null;
        $userId = $_SESSION['user_id'];

        if (!$planId) {
            $_SESSION['error_message'] = 'Plan ID is required';
            header('Location: /trade/plans');
            exit();
        }

        // Get plan data
        $plan = $this->tradePlanModel->getById($planId, $userId);
        if (!$plan) {
            $_SESSION['error_message'] = 'Plan not found';
            header('Location: /trade/plans');
            exit();
        }

        // Update plan status to executed
        $statusUpdated = $this->tradePlanModel->updateStatus($planId, $userId, 'executed');

        // Create position record
        $positionCreated = $this->tradePlanModel->createPosition($plan);

        if ($statusUpdated && $positionCreated) {
            $_SESSION['success_message'] = 'Trade plan executed successfully - position opened';
        } else {
            $_SESSION['error_message'] = 'Failed to execute trade plan';
        }

        header('Location: /trade/plans');
        exit();
    }
}
