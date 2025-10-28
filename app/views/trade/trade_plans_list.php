<?php
// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit();
}
?>

<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
  <div class="max-w-7xl mx-auto">
    <!-- Flash Messages -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="mb-6 rounded-md p-4 bg-green-50 text-green-700">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-check-circle h-5 w-5 text-green-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium">
                        <?= htmlspecialchars($_SESSION['success_message']) ?>
                    </p>
                </div>
            </div>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="mb-6 rounded-md p-4 bg-red-50 text-red-700">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-exclamation-circle h-5 w-5 text-red-400"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium">
                        <?= htmlspecialchars($_SESSION['error_message']) ?>
                    </p>
                </div>
            </div>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <div class="text-center mb-8">
      <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">
        My Trade Plans
      </h2>
      <p class="mt-3 text-xl text-gray-500">
        View and manage your planned trades
      </p>
    </div>

    <div class="mb-6">
      <a href="/trade/plan" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
        <i class="fas fa-plus mr-2"></i> Plan New Trade
      </a>
    </div>

    <?php if (empty($plans)): ?>
      <div class="text-center py-12">
        <i class="fas fa-chart-line text-gray-400 text-6xl mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900 mb-2">No trade plans yet</h3>
        <p class="text-gray-500 mb-4">Start by planning your first trade.</p>
        <a href="/trade/plan" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
          Plan Your First Trade
        </a>
      </div>
    <?php else: ?>
      <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <div class="px-4 py-5 sm:p-6">
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
              <thead class="bg-gray-50">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Symbol</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Side</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Entry</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stop</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Target</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">R/R Ratio</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                <?php foreach ($plans as $plan): ?>
                  <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                      <?= htmlspecialchars($plan['symbol']) ?>
                      <?php if (!empty($plan['sector'])): ?>
                        <br><span class="text-xs text-gray-500">(<?= htmlspecialchars($plan['sector']) ?>)</span>
                      <?php endif; ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= $plan['side'] === 'long' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>">
                        <?= ucfirst($plan['side']) ?>
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      ₹<?= number_format($plan['entry_price'], 2) ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      ₹<?= number_format($plan['stop_loss'], 2) ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      ₹<?= number_format($plan['target_price'], 2) ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      <?= $plan['risk_reward_ratio'] ? number_format($plan['risk_reward_ratio'], 2) . ':1' : 'N/A' ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      <?= date('M d, Y', strtotime($plan['trade_date'])) ?>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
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
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                      <?php if (($plan['status'] ?? 'planned') === 'planned'): ?>
                        <a href="/trade/view?id=<?= $plan['id'] ?>" class="text-blue-600 hover:text-blue-900 mr-3">Manage Plan</a>
                      <?php else: ?>
                        <span class="text-gray-400 cursor-not-allowed">Completed</span>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>
