<?php
// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit();
}
?>

<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
  <div class="max-w-4xl mx-auto">
    <div class="mb-6">
      <a href="/trade/plans" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
        <i class="fas fa-arrow-left mr-2"></i> Back to Plans
      </a>
    </div>

    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
      <!-- Header -->
      <div class="bg-gradient-to-r from-blue-600 to-blue-800 px-6 py-4">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-2xl font-bold text-white">Trade Plan: <?= htmlspecialchars($plan['symbol']) ?></h1>
            <p class="text-blue-100 mt-1">Manage your trading strategy</p>
          </div>
          <div class="text-right">
            <div class="text-blue-100 text-sm">Status</div>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
              <?php
              switch($plan['status'] ?? 'planned') {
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
              <?= ucfirst($plan['status'] ?? 'planned') ?>
            </span>
          </div>
        </div>
      </div>

      <div class="px-6 py-6">
        <!-- Adjustment History -->
        <?php if (!empty($plan['adjustment_reason'])): ?>
        <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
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

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
          <!-- Trade Details Card -->
          <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
              <i class="fas fa-chart-line text-blue-600 mr-2"></i>
              Trade Details
            </h3>
            <dl class="space-y-3">
              <div class="flex justify-between">
                <dt class="text-sm font-medium text-gray-600">Symbol</dt>
                <dd class="text-sm text-gray-900 font-semibold"><?= htmlspecialchars($plan['symbol']) ?></dd>
              </div>
              <div class="flex justify-between">
                <dt class="text-sm font-medium text-gray-600">Sector</dt>
                <dd class="text-sm text-gray-900"><?= htmlspecialchars($plan['sector'] ?: 'N/A') ?></dd>
              </div>
              <div class="flex justify-between">
                <dt class="text-sm font-medium text-gray-600">Trade Date</dt>
                <dd class="text-sm text-gray-900"><?= date('M d, Y', strtotime($plan['trade_date'])) ?></dd>
              </div>
              <div class="flex justify-between">
                <dt class="text-sm font-medium text-gray-600">Side</dt>
                <dd class="text-sm">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                    <?= $plan['side'] === 'long' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                    <?= ucfirst($plan['side']) ?>
                  </span>
                </dd>
              </div>
              <div class="flex justify-between">
                <dt class="text-sm font-medium text-gray-600">Setup</dt>
                <dd class="text-sm text-gray-900"><?= htmlspecialchars($plan['setup']) ?></dd>
              </div>
              <div class="flex justify-between">
                <dt class="text-sm font-medium text-gray-600">Timeframe</dt>
                <dd class="text-sm text-gray-900"><?= htmlspecialchars($plan['timeframe']) ?></dd>
              </div>
            </dl>
          </div>

          <!-- Entry/Exit Card -->
          <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
              <i class="fas fa-exchange-alt text-green-600 mr-2"></i>
              Entry & Exit
            </h3>
            <dl class="space-y-3">
              <div class="flex justify-between">
                <dt class="text-sm font-medium text-gray-600">Entry Price</dt>
                <dd class="text-sm text-gray-900 font-semibold">₹<?= number_format($plan['entry_price'], 2) ?></dd>
              </div>
              <div class="flex justify-between">
                <dt class="text-sm font-medium text-gray-600">Stop Loss</dt>
                <dd class="text-sm text-gray-900">₹<?= number_format($plan['stop_loss'], 2) ?></dd>
              </div>
              <div class="flex justify-between">
                <dt class="text-sm font-medium text-gray-600">Target Price</dt>
                <dd class="text-sm text-gray-900 font-semibold">₹<?= number_format($plan['target_price'], 2) ?></dd>
              </div>
              <div class="flex justify-between">
                <dt class="text-sm font-medium text-gray-600">Risk/Reward</dt>
                <dd class="text-sm text-gray-900">
                  <?= $plan['risk_reward_ratio'] ? number_format($plan['risk_reward_ratio'], 2) . ':1' : 'N/A' ?>
                </dd>
              </div>
            </dl>
          </div>
        </div>

        <!-- Risk Management Card -->
        <div class="bg-gray-50 rounded-lg p-6 mb-6">
          <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-shield-alt text-purple-600 mr-2"></i>
            Risk Management
          </h3>
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="text-center">
              <div class="text-2xl font-bold text-gray-900">₹<?= number_format($plan['capital_allocated'], 0) ?></div>
              <div class="text-xs text-gray-600">Capital Allocated</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-gray-900"><?= $plan['risk_percent'] ?>%</div>
              <div class="text-xs text-gray-600">Risk per Trade</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-gray-900">₹<?= number_format($plan['position_size'], 0) ?></div>
              <div class="text-xs text-gray-600">Position Size</div>
            </div>
            <div class="text-center">
              <div class="text-2xl font-bold text-gray-900">₹<?= number_format($plan['capital_used'], 2) ?></div>
              <div class="text-xs text-gray-600">Capital Used</div>
            </div>
          </div>
        </div>

        <!-- Trade Thesis -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
          <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
              <i class="fas fa-lightbulb text-yellow-600 mr-2"></i>
              Rationale
            </h3>
            <p class="text-sm text-gray-700 leading-relaxed">
              <?= nl2br(htmlspecialchars($plan['rationale'] ?? 'No rationale provided')) ?>
            </p>
          </div>

          <div class="bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
              <i class="fas fa-bullseye text-red-600 mr-2"></i>
              Entry Conditions
            </h3>
            <p class="text-sm text-gray-700 leading-relaxed">
              <?= nl2br(htmlspecialchars($plan['entry_conditions'] ?? 'No entry conditions specified')) ?>
            </p>
          </div>
        </div>

        <!-- Pre-Trade Checklist -->
        <div class="bg-gray-50 rounded-lg p-6 mb-6">
          <h3 class="text-lg font-semibold text-gray-900 mb-4 flex items-center">
            <i class="fas fa-check-circle text-green-600 mr-2"></i>
            Pre-Trade Checklist
          </h3>
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php
            $checklist = json_decode($plan['checklist'] ?? '[]', true);
            $checklistItems = [
              'htf_trend' => 'HTF trend aligned',
              'volume_confirmation' => 'Volume confirmation',
              'risk_reward' => 'Favorable Risk/Reward',
              'no_event_risk' => 'No major event risk'
            ];
            ?>
            <?php foreach ($checklistItems as $key => $label): ?>
            <div class="flex items-center">
              <div class="flex-shrink-0">
                <?php if (in_array($key, $checklist)): ?>
                  <i class="fas fa-check-circle text-green-500"></i>
                <?php else: ?>
                  <i class="fas fa-times-circle text-red-500"></i>
                <?php endif; ?>
              </div>
              <div class="ml-3">
                <p class="text-sm font-medium text-gray-700 <?= in_array($key, $checklist) ? 'text-green-700' : 'text-red-700' ?>">
                  <?= $label ?>
                </p>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Action Buttons -->
        <?php $planStatus = $plan['status'] ?? 'planned'; ?>
        <?php if (!in_array($planStatus, ['canceled', 'executed'])): ?>
        <div class="flex justify-center space-x-4">
          <button type="button" onclick="adjustPlan()" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-yellow-600 hover:bg-yellow-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500">
            <i class="fas fa-edit mr-2"></i>
            Adjust Plan
          </button>
          <button type="button" onclick="cancelPlan()" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
            <i class="fas fa-times mr-2"></i>
            Cancel Plan
          </button>
          <button type="button" onclick="executePlan()" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
            <i class="fas fa-play mr-2"></i>
            Execute Trade
          </button>
        </div>
        <?php else: ?>
        <div class="text-center py-4">
          <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-medium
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
        <?php endif; ?>
      </div>
    </div>

    <!-- Hidden Form for Actions -->
    <form id="actionForm" method="POST" style="display: none;">
      <?= \App\Core\CSRF::getTokenField() ?>
      <input type="hidden" name="plan_id" value="<?= $plan['id'] ?>">
    </form>
  </div>
</div>

<script>
function adjustPlan() {
  window.location.href = '/trade/view?id=<?= $plan['id'] ?>&edit=1';
}

function cancelPlan() {
  if (confirm('Are you sure you want to cancel this trade plan? This action cannot be undone.')) {
    const form = document.getElementById('actionForm');
    form.action = '/trade/cancel';
    form.submit();
  }
}

function executePlan() {
  if (confirm('Are you sure you want to execute this trade plan? This will open a position.')) {
    const form = document.getElementById('actionForm');
    form.action = '/trade/execute';
    form.submit();
  }
}
</script>
