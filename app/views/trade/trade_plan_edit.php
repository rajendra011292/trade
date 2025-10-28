<?php
// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit();
}

// Decode checklist if it's JSON
$checklist = json_decode($plan['checklist'] ?? '[]', true);

// Check if we're in edit mode
$isEditMode = isset($_GET['edit']) && $_GET['edit'] == '1';
?>

<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
  <div class="max-w-5xl mx-auto">
    <div class="mb-6">
      <a href="/trade/view?id=<?= $plan['id'] ?>" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
        <i class="fas fa-arrow-left mr-2"></i> Back to Plan Details
      </a>
    </div>

    <div class="text-center mb-8">
      <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
        <?= $isEditMode ? 'Edit' : 'Manage' ?> Trade Plan
      </h2>
      <p class="mt-3 text-xl text-gray-500">
        <?= $isEditMode ? 'Modify your trade plan details' : 'Review and manage your planned trade for' ?> <?= htmlspecialchars($plan['symbol']) ?>
      </p>
    </div>

    <!-- Adjustment History -->
    <?php if (!empty($plan['adjustment_reason'])): ?>
    <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 mt-6">
      <div class="flex">
        <div class="flex-shrink-0">
          <i class="fas fa-edit text-yellow-400"></i>
        </div>
        <div class="ml-3">
          <p class="text-sm text-yellow-700">
            <strong>Last Adjustment:</strong> <?= htmlspecialchars($plan['adjustment_reason']) ?>
          </p>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
      <form id="planForm" action="" method="POST">
        <?= \App\Core\CSRF::getTokenField() ?>
        <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">

        <!-- 1. Trade Details -->
        <div class="space-y-6">
          <div class="flex items-center">
            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
              <span class="text-blue-600 font-semibold">1</span>
            </div>
            <h3 class="ml-3 text-lg font-semibold text-gray-800">Trade Details</h3>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Stock Symbol</label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-chart-line text-gray-400"></i>
                </div>
                <input type="text" name="symbol" value="<?= htmlspecialchars($plan['symbol']) ?>" readonly
                  class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md editable-field">
              </div>
            </div>

            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Sector</label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-industry text-gray-400"></i>
                </div>
                <input type="text" name="sector" value="<?= htmlspecialchars($plan['sector'] ?? '') ?>" readonly
                  class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md editable-field">
              </div>
            </div>

            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Planned Date</label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="far fa-calendar text-gray-400"></i>
                </div>
                <input type="date" name="trade_date" value="<?= htmlspecialchars($plan['trade_date']) ?>" readonly
                  class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md editable-field">
              </div>
            </div>

            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Trade Side</label>
              <div class="relative">
                <select name="side" disabled
                  class="bg-gray-50 mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                  <option value="long" <?= $plan['side'] === 'long' ? 'selected' : '' ?>>Long (Buy)</option>
                  <option value="short" <?= $plan['side'] === 'short' ? 'selected' : '' ?>>Short (Sell)</option>
                </select>
              </div>
            </div>

            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Setup</label>
              <div class="relative">
                <select name="setup" disabled
                  class="bg-gray-50 mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                  <option value="breakout" <?= $plan['setup'] === 'breakout' ? 'selected' : '' ?>>Breakout</option>
                  <option value="pullback" <?= $plan['setup'] === 'pullback' ? 'selected' : '' ?>>Pullback</option>
                  <option value="reversal" <?= $plan['setup'] === 'reversal' ? 'selected' : '' ?>>Reversal</option>
                  <option value="range" <?= $plan['setup'] === 'range' ? 'selected' : '' ?>>Range Trade</option>
                </select>
              </div>
            </div>

            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Timeframe</label>
              <div class="relative">
                <select name="timeframe" disabled
                  class="bg-gray-50 mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                  <option value="1min" <?= $plan['timeframe'] === '1min' ? 'selected' : '' ?>>1 Minute</option>
                  <option value="5min" <?= $plan['timeframe'] === '5min' ? 'selected' : '' ?>>5 Minutes</option>
                  <option value="15min" <?= $plan['timeframe'] === '15min' ? 'selected' : '' ?>>15 Minutes</option>
                  <option value="1hour" <?= $plan['timeframe'] === '1hour' ? 'selected' : '' ?>>1 Hour</option>
                  <option value="4hour" <?= $plan['timeframe'] === '4hour' ? 'selected' : '' ?>>4 Hours</option>
                  <option value="daily" <?= $plan['timeframe'] === 'daily' ? 'selected' : '' ?>>Daily</option>
                  <option value="weekly" <?= $plan['timeframe'] === 'weekly' ? 'selected' : '' ?>>Weekly</option>
                </select>
              </div>
            </div>
          </div>
        </div>

        <!-- 2. Entry/Exit Plan -->
        <div class="space-y-6">
          <div class="flex items-center">
            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
              <span class="text-blue-600 font-semibold">2</span>
            </div>
            <h3 class="ml-3 text-lg font-semibold text-gray-800">Entry & Exit Plan</h3>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Entry Price</label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <span class="text-gray-500 sm:text-sm">₹</span>
                </div>
                <input type="number" name="entry_price" value="<?= htmlspecialchars($plan['entry_price']) ?>" readonly
                  class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md editable-field">
              </div>
            </div>

            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Stop Loss</label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <span class="text-gray-500 sm:text-sm">₹</span>
                </div>
                <input type="number" name="stop_loss" value="<?= htmlspecialchars($plan['stop_loss']) ?>" readonly
                  class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md editable-field">
              </div>
            </div>

            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Target Price</label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <span class="text-gray-500 sm:text-sm">₹</span>
                </div>
                <input type="number" name="target_price" value="<?= htmlspecialchars($plan['target_price']) ?>" readonly
                  class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md editable-field">
              </div>
            </div>
          </div>
        </div>

        <!-- 3. Risk Management -->
        <div class="space-y-6">
          <div class="flex items-center">
            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
              <span class="text-blue-600 font-semibold">3</span>
            </div>
            <h3 class="ml-3 text-lg font-semibold text-gray-800">Risk Management</h3>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Capital Allocated</label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <span class="text-gray-500 sm:text-sm">₹</span>
                </div>
                <input type="number" name="capital_allocated" value="<?= htmlspecialchars($plan['capital_allocated']) ?>" readonly
                  class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md editable-field">
              </div>
            </div>

            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Risk per Trade (%)</label>
              <div class="relative rounded-md shadow-sm">
                <input type="number" name="risk_percent" value="<?= htmlspecialchars($plan['risk_percent']) ?>" readonly
                  class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full pr-3 py-2 sm:text-sm border-gray-300 rounded-md text-right editable-field">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                  <span class="text-gray-500 sm:text-sm">%</span>
                </div>
              </div>
            </div>

            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Position Size (Qty)</label>
              <input type="number" name="position_size" value="<?= htmlspecialchars($plan['position_size']) ?>" readonly
                class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full py-2 sm:text-sm border-gray-300 rounded-md editable-field">
            </div>

            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Capital Used</label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <span class="text-gray-500 sm:text-sm">₹</span>
                </div>
                <input type="number" name="capital_used" value="<?= htmlspecialchars($plan['capital_used']) ?>" readonly
                  class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md editable-field">
              </div>
            </div>
          </div>

          <!-- Risk Metrics -->
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-6">
            <div class="bg-white p-4 rounded-lg shadow border border-gray-100">
              <div class="flex items-center">
                <div class="flex-shrink-0 bg-blue-100 rounded-md p-2">
                  <i class="fas fa-chart-line text-blue-600"></i>
                </div>
                <div class="ml-4">
                  <p class="text-xs font-medium text-gray-500">Risk / Share</p>
                  <p class="text-lg font-semibold text-gray-900">₹<?= number_format(abs($plan['entry_price'] - $plan['stop_loss']), 2) ?></p>
                </div>
              </div>
            </div>

            <div class="bg-white p-4 rounded-lg shadow border border-gray-100">
              <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-md p-2">
                  <i class="fas fa-wallet text-green-600"></i>
                </div>
                <div class="ml-4">
                  <p class="text-xs font-medium text-gray-500">Risk Amount</p>
                  <p class="text-lg font-semibold text-gray-900">₹<?= number_format($plan['capital_allocated'] * $plan['risk_percent'] / 100, 2) ?></p>
                </div>
              </div>
            </div>

            <div class="bg-white p-4 rounded-lg shadow border border-gray-100">
              <div class="flex items-center">
                <div class="flex-shrink-0 bg-yellow-100 rounded-md p-2">
                  <i class="fas fa-balance-scale text-yellow-600"></i>
                </div>
                <div class="ml-4">
                  <p class="text-xs font-medium text-gray-500">Risk/Reward Ratio</p>
                  <p class="text-lg font-semibold text-gray-900"><?= $plan['risk_reward_ratio'] ? number_format($plan['risk_reward_ratio'], 2) . ':1' : 'N/A' ?></p>
                </div>
              </div>
            </div>

            <div class="bg-white p-4 rounded-lg shadow border border-gray-100">
              <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-100 rounded-md p-2">
                  <i class="fas fa-coins text-purple-600"></i>
                </div>
                <div class="ml-4">
                  <p class="text-xs font-medium text-gray-500">Potential P/L</p>
                  <p class="text-lg font-semibold text-gray-900">₹<?= number_format($plan['position_size'] * ($plan['target_price'] - $plan['entry_price']), 2) ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- 4. Trade Thesis -->
        <div class="space-y-6">
          <div class="flex items-center">
            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
              <span class="text-blue-600 font-semibold">4</span>
            </div>
            <h3 class="ml-3 text-lg font-semibold text-gray-800">Trade Thesis</h3>
          </div>

          <div class="space-y-6">
            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Reason / Context</label>
              <div class="mt-1">
                <textarea name="rationale" rows="3" readonly
                  class="bg-gray-50 shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border border-gray-300 rounded-md editable-field"><?= htmlspecialchars($plan['rationale'] ?? '') ?></textarea>
              </div>
            </div>

            <div class="space-y-1">
              <label class="block text-sm font-medium text-gray-700">Conditions to Enter</label>
              <div class="mt-1">
                <textarea name="entry_conditions" rows="3" readonly
                  class="bg-gray-50 shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border border-gray-300 rounded-md editable-field"><?= htmlspecialchars($plan['entry_conditions'] ?? '') ?></textarea>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Confidence Level</label>
                <input type="number" name="confidence" value="<?= htmlspecialchars($plan['confidence']) ?>" readonly
                  class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md editable-field">
              </div>

              <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Emotion Level</label>
                <input type="number" name="emotion" value="<?= htmlspecialchars($plan['emotion']) ?>" readonly
                  class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md editable-field">
              </div>
            </div>
          </div>
        </div>

        <!-- 5. Pre-Trade Checklist -->
        <div class="space-y-6">
          <div class="flex items-center">
            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
              <span class="text-blue-600 font-semibold">5</span>
            </div>
            <h3 class="ml-3 text-lg font-semibold text-gray-800">Pre-Trade Checklist</h3>
          </div>

          <div class="bg-blue-50 p-4 rounded-lg">
            <div class="space-y-3">
              <div class="flex items-start">
                <div class="flex items-center h-5">
                  <input name="checklist[]" value="htf_trend" type="checkbox" disabled <?= in_array('htf_trend', $checklist) ? 'checked' : '' ?>
                    class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                  <label class="font-medium text-gray-700">HTF trend aligned</label>
                  <p class="text-gray-500">Higher timeframe trend supports the trade direction</p>
                </div>
              </div>

              <div class="flex items-start">
                <div class="flex items-center h-5">
                  <input name="checklist[]" value="volume_confirmation" type="checkbox" disabled <?= in_array('volume_confirmation', $checklist) ? 'checked' : '' ?>
                    class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                  <label class="font-medium text-gray-700">Volume confirmation</label>
                  <p class="text-gray-500">Volume supports the trade setup and entry</p>
                </div>
              </div>

              <div class="flex items-start">
                <div class="flex items-center h-5">
                  <input name="checklist[]" value="risk_reward" type="checkbox" disabled <?= in_array('risk_reward', $checklist) ? 'checked' : '' ?>
                    class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                  <label class="font-medium text-gray-700">Favorable Risk/Reward</label>
                  <p class="text-gray-500">Risk/Reward ratio is at least 1:2 or better</p>
                </div>
              </div>

              <div class="flex items-start">
                <div class="flex items-center h-5">
                  <input name="checklist[]" value="no_event_risk" type="checkbox" disabled <?= in_array('no_event_risk', $checklist) ? 'checked' : '' ?>
                    class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                  <label class="font-medium text-gray-700">No major event risk</label>
                  <p class="text-gray-500">No earnings reports, economic events, or other major announcements pending</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Reason for Adjustment (shown when editing) -->
        <div class="space-y-6 adjustment-reason" style="display: none;">
          <div class="flex items-center">
            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-yellow-100 flex items-center justify-center">
              <span class="text-yellow-600 font-semibold">!</span>
            </div>
            <h3 class="ml-3 text-lg font-semibold text-gray-800">Reason for Adjustment</h3>
          </div>

          <div class="space-y-1">
            <label class="block text-sm font-medium text-gray-700">Adjustment Reason <span class="text-red-500">*</span></label>
            <textarea name="adjustment_reason" rows="3"
              class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border border-gray-300 rounded-md"
              placeholder="Explain why you're adjusting this trade plan..."></textarea>
          </div>
        </div>

        <!-- Action Buttons -->
        <?php $planStatus = $plan['status'] ?? 'planned'; ?>
        <?php if (!in_array($planStatus, ['canceled', 'executed'])): ?>
        <div class="pt-5">
          <div class="flex justify-end space-x-3">
            <button type="button" id="adjustBtn" onclick="enableEditMode()" style="background-color: #d97706; color: white; padding: 8px 16px; border-radius: 6px; border: 1px solid transparent; font-size: 14px; font-weight: 500; cursor: pointer;">
              <i class="fas fa-edit mr-2"></i> Adjust
            </button>
            <button type="button" id="saveBtn" onclick="saveAdjustment()" style="display: none;" class="bg-green-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
              <i class="fas fa-save mr-2"></i> Save Changes
            </button>
            <button type="button" id="cancelBtn" onclick="cancelEdit()" style="display: none;" class="bg-gray-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500">
              <i class="fas fa-times mr-2"></i> Cancel Edit
            </button>
            <button type="button" id="cancelPlanBtn" onclick="cancelPlan()" class="bg-red-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
              <i class="fas fa-times mr-2"></i> Cancel Plan
            </button>
            <button type="button" id="executeBtn" onclick="executePlan()" class="bg-green-600 py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
              <i class="fas fa-play mr-2"></i> Execute
            </button>
          </div>
        </div>
        <?php else: ?>
        <div class="pt-5">
          <div class="text-center py-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
              <?php
              switch($planStatus) {
                case 'executed':
                  echo 'bg-green-100 text-green-800';
                  break;
                case 'canceled':
                  echo 'bg-red-100 text-red-800';
                  break;
                default:
                  echo 'bg-blue-100 text-blue-800';
              }
              ?>">
              This plan has been <?= $planStatus ?>
            </span>
          </div>
        </div>
        <?php endif; ?>
      </form>
    </div>
  </div>
</div>

<script>
<?php if ($isEditMode): ?>
// Automatically enable edit mode when page loads
document.addEventListener('DOMContentLoaded', function() {
  enableEditMode();
});
<?php endif; ?>

let originalData = {};

function enableEditMode() {
  // Store original values
  const form = document.getElementById('planForm');
  const formData = new FormData(form);
  originalData = {};
  for (let [key, value] of formData.entries()) {
    originalData[key] = value;
  }

  // Make fields editable
  document.querySelectorAll('.editable-field').forEach(field => {
    field.removeAttribute('readonly');
    field.classList.remove('bg-gray-50');
    field.classList.add('bg-white');
  });

  // Enable select fields
  document.querySelectorAll('select').forEach(select => {
    select.removeAttribute('disabled');
    select.classList.remove('bg-gray-50');
    select.classList.add('bg-white');
  });

  // Enable checkboxes
  document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
    checkbox.removeAttribute('disabled');
  });

  // Enable textareas
  document.querySelectorAll('textarea').forEach(textarea => {
    textarea.removeAttribute('readonly');
    textarea.classList.remove('bg-gray-50');
    textarea.classList.add('bg-white');
  });

  // Show adjustment reason section
  document.querySelector('.adjustment-reason').style.display = 'block';

  // Toggle buttons
  document.getElementById('adjustBtn').style.display = 'none';
  document.getElementById('saveBtn').style.display = 'inline-block';
  document.getElementById('cancelBtn').style.display = 'inline-block';
}

function cancelEdit() {
  // Restore original values
  const form = document.getElementById('planForm');
  for (let key in originalData) {
    const element = form.querySelector(`[name="${key}"]`);
    if (element) {
      if (element.type === 'checkbox') {
        element.checked = originalData[key] === 'on';
      } else {
        element.value = originalData[key];
      }
    }
  }

  // Make fields readonly again
  document.querySelectorAll('.editable-field').forEach(field => {
    field.setAttribute('readonly', 'readonly');
    field.classList.add('bg-gray-50');
    field.classList.remove('bg-white');
  });

  // Disable select fields
  document.querySelectorAll('select').forEach(select => {
    select.setAttribute('disabled', 'disabled');
    select.classList.add('bg-gray-50');
    select.classList.remove('bg-white');
  });

  // Disable checkboxes
  document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
    checkbox.setAttribute('disabled', 'disabled');
  });

  // Disable textareas
  document.querySelectorAll('textarea').forEach(textarea => {
    textarea.setAttribute('readonly', 'readonly');
    textarea.classList.add('bg-gray-50');
    textarea.classList.remove('bg-white');
  });

  // Hide adjustment reason section
  document.querySelector('.adjustment-reason').style.display = 'none';

  // Toggle buttons
  document.getElementById('adjustBtn').style.display = 'inline-block';
  document.getElementById('saveBtn').style.display = 'none';
  document.getElementById('cancelBtn').style.display = 'none';
}

function saveAdjustment() {
  const form = document.getElementById('planForm');
  const reasonField = form.querySelector('[name="adjustment_reason"]');

  if (!reasonField.value.trim()) {
    alert('Please provide a reason for the adjustment.');
    reasonField.focus();
    return;
  }

  // Set form action to adjust
  form.action = '/trade/adjust';

  // Submit the form
  form.submit();
}

function cancelPlan() {
  if (confirm('Are you sure you want to cancel this trade plan? This action cannot be undone.')) {
    const form = document.getElementById('planForm');
    form.action = '/trade/cancel';
    form.submit();
  }
}

function executePlan() {
  if (confirm('Are you sure you want to execute this trade plan? This will open a position.')) {
    const form = document.getElementById('planForm');
    form.action = '/trade/execute';
    form.submit();
  }
}
</script>
