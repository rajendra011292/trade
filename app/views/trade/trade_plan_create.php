<?php
// Ensure user is logged in and has necessary permissions
if (!isset($_SESSION['user_id'])) {
    header('Location: /login');
    exit();
}
?>

<div class="min-h-screen bg-gray-50 py-8 px-4 sm:px-6 lg:px-8">
  <div class="max-w-5xl mx-auto">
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
        Trade Planning Form
      </h2>
      <p class="mt-3 text-xl text-gray-500">
        Plan your trades with precision and confidence
      </p>
    </div>
    
    <div class="bg-white shadow overflow-hidden sm:rounded-lg">
      <form id="tradePlanForm" action="/trade/save" method="POST" class="space-y-8 p-6 sm:p-8">
        <?= \App\Core\CSRF::getTokenField() ?>
        <!-- 1. Trade Details -->
        <div class="space-y-6">
          <div class="flex items-center">
            <div class="flex-shrink-0 h-10 w-10 rounded-full bg-blue-100 flex items-center justify-center">
              <span class="text-blue-600 font-semibold">1</span>
            </div>
            <h3 class="ml-3 text-lg font-semibold text-gray-800">Trade Details</h3>
            <div class="ml-4 flex-1 h-px bg-gray-200"></div>
          </div>
          
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="space-y-1">
              <label for="symbol" class="block text-sm font-medium text-gray-700">Stock Symbol <span class="text-red-500">*</span></label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-chart-line text-gray-400"></i>
                </div>
                <input type="text" id="symbol" name="symbol" required 
                  class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md"
                  placeholder="e.g., TCS">
              </div>
            </div>
            
            <div class="space-y-1">
              <label for="sector" class="block text-sm font-medium text-gray-700">Sector</label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="fas fa-industry text-gray-400"></i>
                </div>
                <input type="text" id="sector" name="sector" 
                  class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md"
                  placeholder="e.g., IT">
              </div>
            </div>
            
            <div class="space-y-1">
              <label for="date" class="block text-sm font-medium text-gray-700">Planned Date <span class="text-red-500">*</span></label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <i class="far fa-calendar text-gray-400"></i>
                </div>
                <input type="date" id="date" name="trade_date" required
                  class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 sm:text-sm border-gray-300 rounded-md">
              </div>
            </div>
            
            <div class="space-y-1">
              <label for="side" class="block text-sm font-medium text-gray-700">Trade Side <span class="text-red-500">*</span></label>
              <div class="relative">
                <select id="side" name="side" required
                  class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                  <option value="long">Long (Buy)</option>
                  <option value="short">Short (Sell)</option>
                </select>
              </div>
              <p class="mt-1 text-xs text-gray-500">Calculations adapt to side.</p>
            </div>
            
            <div class="space-y-1">
              <label for="setup" class="block text-sm font-medium text-gray-700">Setup <span class="text-red-500">*</span></label>
              <div class="relative">
                <select id="setup" name="setup" required
                  class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                  <option value="">Select Setup</option>
                  <option value="breakout">Breakout</option>
                  <option value="pullback">Pullback</option>
                  <option value="reversal">Reversal</option>
                  <option value="range">Range Trade</option>
                </select>
              </div>
            </div>
            
            <div class="space-y-1">
              <label for="timeframe" class="block text-sm font-medium text-gray-700">Timeframe <span class="text-red-500">*</span></label>
              <div class="relative">
                <select id="timeframe" name="timeframe" required
                  class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md">
                  <option value="">Select Timeframe</option>
                  <option value="1min">1 Minute</option>
                  <option value="5min">5 Minutes</option>
                  <option value="15min">15 Minutes</option>
                  <option value="1hour">1 Hour</option>
                  <option value="4hour">4 Hours</option>
                  <option value="daily">Daily</option>
                  <option value="weekly">Weekly</option>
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
            <div class="ml-4 flex-1 h-px bg-gray-200"></div>
          </div>
          
          <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="space-y-1">
              <label for="entry" class="block text-sm font-medium text-gray-700">Entry Price <span class="text-red-500">*</span></label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <span class="text-gray-500 sm:text-sm">₹</span>
                </div>
                <input type="number" id="entry" name="entry_price" inputmode="decimal" step="0.01" required
                  class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md"
                  placeholder="3825.50">
              </div>
            </div>
            
            <div class="space-y-1">
              <label for="stop" class="block text-sm font-medium text-gray-700">Stop Loss <span class="text-red-500">*</span></label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <span class="text-gray-500 sm:text-sm">₹</span>
                </div>
                <input type="number" id="stop" name="stop_loss" inputmode="decimal" step="0.01" required
                  class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md"
                  placeholder="3740.00">
              </div>
            </div>
            
            <div class="space-y-1">
              <label for="target" class="block text-sm font-medium text-gray-700">Target Price <span class="text-red-500">*</span></label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <span class="text-gray-500 sm:text-sm">₹</span>
                </div>
                <input type="number" id="target" name="target_price" inputmode="decimal" step="0.01" required
                  class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md"
                  placeholder="4000.00">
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
            <div class="ml-4 flex-1 h-px bg-gray-200"></div>
          </div>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-1">
              <label for="capitalAllocated" class="block text-sm font-medium text-gray-700">
                Capital Allocated (₹) <span class="text-red-500">*</span>
              </label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <span class="text-gray-500 sm:text-sm">₹</span>
                </div>
                <input type="number" id="capitalAllocated" name="capital_allocated" inputmode="decimal" step="1" required
                  class="focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md"
                  placeholder="150000">
              </div>
              <p class="mt-1 text-xs text-gray-500">Max money you allow for this trade.</p>
            </div>
            
            <div class="space-y-1">
              <label for="riskPct" class="block text-sm font-medium text-gray-700">
                Risk per Trade (%) <span class="text-red-500">*</span>
              </label>
              <div class="relative rounded-md shadow-sm">
                <input type="number" id="riskPct" name="risk_percent" inputmode="decimal" step="0.1" value="1.0" min="0.1" max="100" required
                  class="focus:ring-blue-500 focus:border-blue-500 block w-full pr-3 py-2 sm:text-sm border-gray-300 rounded-md text-right">
                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                  <span class="text-gray-500 sm:text-sm">%</span>
                </div>
              </div>
              <p class="mt-1 text-xs text-gray-500">Percent of capital allocated you're willing to risk.</p>
            </div>
            
            <div class="space-y-1">
              <label for="positionSize" class="block text-sm font-medium text-gray-700">
                Position Size (Qty)
              </label>
              <input type="number" id="positionSize" name="position_size" readonly
                class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full py-2 sm:text-sm border-gray-300 rounded-md">
              <p class="mt-1 text-xs text-gray-500">Uses min(risk-based size, capital-based size).</p>
            </div>
            
            <div class="space-y-1">
              <label for="capitalUsed" class="block text-sm font-medium text-gray-700">
                Capital Used (₹)
              </label>
              <div class="relative rounded-md shadow-sm">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                  <span class="text-gray-500 sm:text-sm">₹</span>
                </div>
                <input type="number" id="capitalUsed" name="capital_used" readonly
                  class="bg-gray-50 focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 pr-3 py-2 sm:text-sm border-gray-300 rounded-md">
              </div>
              <p class="mt-1 text-xs text-gray-500">= Qty × Entry. Capped by Capital Allocated.</p>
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
                  <p id="riskPerShare" class="text-lg font-semibold text-gray-900">—</p>
                </div>
              </div>
            </div>
            
            <div class="bg-white p-4 rounded-lg shadow border border-gray-100">
              <div class="flex items-center">
                <div class="flex-shrink-0 bg-green-100 rounded-md p-2">
                  <i class="fas fa-wallet text-green-600"></i>
                </div>
                <div class="ml-4">
                  <p class="text-xs font-medium text-gray-500">Risk Amount (₹)</p>
                  <p id="riskAmount" class="text-lg font-semibold text-gray-900">—</p>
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
                  <p id="rr" class="text-lg font-semibold text-gray-900">—</p>
                </div>
              </div>
            </div>
            
            <div class="bg-white p-4 rounded-lg shadow border border-gray-100">
              <div class="flex items-center">
                <div class="flex-shrink-0 bg-purple-100 rounded-md p-2">
                  <i class="fas fa-coins text-purple-600"></i>
                </div>
                <div class="ml-4">
                  <p class="text-xs font-medium text-gray-500">Potential P/L (₹)</p>
                  <p id="pl" class="text-lg font-semibold text-gray-900">—</p>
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
            <div class="ml-4 flex-1 h-px bg-gray-200"></div>
          </div>
          
          <div class="space-y-6">
            <div class="space-y-1">
              <label for="rationale" class="block text-sm font-medium text-gray-700">
                Reason / Context <span class="text-red-500">*</span>
              </label>
              <div class="mt-1">
                <textarea id="rationale" name="rationale" rows="3" required
                  class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border border-gray-300 rounded-md"
                  placeholder="Why this trade? Trend, level, pattern, volume, catalyst…"></textarea>
              </div>
            </div>
            
            <div class="space-y-1">
              <label for="conditions" class="block text-sm font-medium text-gray-700">
                Conditions to Enter <span class="text-red-500">*</span>
              </label>
              <div class="mt-1">
                <textarea id="conditions" name="entry_conditions" rows="3" required
                  class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border border-gray-300 rounded-md"
                  placeholder="E.g., Breakout above 3850 with 2× avg volume, Nifty supportive…"></textarea>
              </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div class="space-y-1">
                <label for="confidence" class="block text-sm font-medium text-gray-700">
                  Confidence Level (1-10) <span class="text-red-500">*</span>
                </label>
                <input type="number" id="confidence" name="confidence" min="1" max="10" required
                  class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                <p class="mt-1 text-xs text-gray-500">Rate your confidence in this trade (1=low, 10=high)</p>
                <div class="mt-2">
                  <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500">Low</span>
                    <span class="text-xs text-gray-500">High</span>
                  </div>
                  <input type="range" id="confidenceRange" min="1" max="10" value="5" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                </div>
              </div>
              
              <div class="space-y-1">
                <label for="emotion" class="block text-sm font-medium text-gray-700">
                  Emotion Level (1-10) <span class="text-red-500">*</span>
                </label>
                <input type="number" id="emotion" name="emotion" min="1" max="10" required
                  class="focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md">
                <p class="mt-1 text-xs text-gray-500">Rate your emotional state (1=calm, 10=excited)</p>
                <div class="mt-2">
                  <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500">Calm</span>
                    <span class="text-xs text-gray-500">Excited</span>
                  </div>
                  <input type="range" id="emotionRange" min="1" max="10" value="5" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer">
                </div>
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
            <div class="ml-4 flex-1 h-px bg-gray-200"></div>
          </div>
          
          <div class="bg-blue-50 p-4 rounded-lg">
            <p class="text-sm text-blue-700 mb-4">
              <i class="fas fa-info-circle mr-1"></i> Please confirm all items before submitting the trade plan.
            </p>
            
            <div class="space-y-3">
              <div class="flex items-start">
                <div class="flex items-center h-5">
                  <input id="check1" name="checklist[]" type="checkbox" value="htf_trend" required
                    class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                  <label for="check1" class="font-medium text-gray-700">HTF trend aligned</label>
                  <p class="text-gray-500">Higher timeframe trend supports the trade direction</p>
                </div>
              </div>
              
              <div class="flex items-start">
                <div class="flex items-center h-5">
                  <input id="check2" name="checklist[]" type="checkbox" value="volume_confirmation" required
                    class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                  <label for="check2" class="font-medium text-gray-700">Volume confirmation</label>
                  <p class="text-gray-500">Volume supports the trade setup and entry</p>
                </div>
              </div>
              
              <div class="flex items-start">
                <div class="flex items-center h-5">
                  <input id="check3" name="checklist[]" type="checkbox" value="risk_reward" required
                    class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                  <label for="check3" class="font-medium text-gray-700">Favorable Risk/Reward</label>
                  <p class="text-gray-500">Risk/Reward ratio is at least 1:2 or better</p>
                </div>
              </div>
              
              <div class="flex items-start">
                <div class="flex items-center h-5">
                  <input id="check4" name="checklist[]" type="checkbox" value="no_event_risk" required
                    class="focus:ring-blue-500 h-4 w-4 text-blue-600 border-gray-300 rounded">
                </div>
                <div class="ml-3 text-sm">
                  <label for="check4" class="font-medium text-gray-700">No major event risk</label>
                  <p class="text-gray-500">No earnings reports, economic events, or other major announcements pending</p>
                </div>
              </div>
            </div>
          </div>
        </div>

      <!-- 6. Submit Button -->
        <div class="pt-5">
          <div class="flex justify-end space-x-3">
            <button type="reset" class="bg-white py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
              Reset Form
            </button>
            <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
              <i class="far fa-save mr-2"></i> Save Trade Plan
            </button>
          </div>
        </div>

      <script>
// Wait for the DOM to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
  console.log('DOM loaded, initializing trade calculator...');
  
  // Helper function to get element by ID
  const el = id => document.getElementById(id);
  
  // Format numbers to currency
  const formatCurrency = (value, decimals = 2) => {
    const num = parseFloat(value) || 0;
    return '₹' + num.toFixed(decimals).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
  };
  
  // Add debug logging
  const debugLog = (message, data) => {
    console.log(`[TradeCalc] ${message}`, data || '');
  };
  
  // Calculate position size and risk metrics
  const calculateMetrics = () => {
    debugLog('Calculating metrics...');
    try {
      // Get input values with debug logging
      const entry = parseFloat(el('entry')?.value) || 0;
      const stop = parseFloat(el('stop')?.value) || 0;
      const target = parseFloat(el('target')?.value) || 0;
      const capital = parseFloat(el('capitalAllocated')?.value) || 0;
      const riskPct = parseFloat(el('riskPct')?.value) || 1;
      const side = el('side')?.value || 'long';
      
      debugLog('Input values:', { entry, stop, target, capital, riskPct, side });
      
      // Get display elements with fallbacks
      const riskPerShareEl = el('riskPerShare') || { textContent: '' };
      const riskAmountEl = el('riskAmount') || { textContent: '' };
      const positionSizeEl = el('positionSize') || { value: '' };
      const capitalUsedEl = el('capitalUsed') || { value: '' };
      const riskRewardEl = el('rr') || { textContent: '—' };
      
      // Get or create P&L display elements
      const plElement = el('pl');
      let potentialPLLongEl = el('potentialPLLong');
      let potentialPLShortEl = el('potentialPLShort');
      
      // If the main P/L element exists but not the detailed ones, create them
      if (plElement && !potentialPLLongEl) {
        // Create a container for long/short P/L
        const plDetails = document.createElement('div');
        plDetails.className = 'mt-1 text-sm';
        plDetails.innerHTML = `
          <div>Long: <span id="potentialPLLong" class="font-medium text-green-600">—</span></div>
          <div>Short: <span id="potentialPLShort" class="font-medium text-red-600">—</span></div>
        `;
        
        // Insert after the main P/L element
        plElement.parentNode.insertBefore(plDetails, plElement.nextSibling);
        
        // Get references to the new elements
        potentialPLLongEl = el('potentialPLLong');
        potentialPLShortEl = el('potentialPLShort');
      }
      
      if (entry === 0 || stop === 0) return;
      
      // Calculate risk per share and risk amount
      const riskPerShare = Math.abs(entry - stop);
      const riskAmount = (capital * riskPct) / 100;
      
      debugLog('Risk calculations:', { riskPerShare, riskAmount });
      
      // Calculate position size
      let positionSize = 0;
      if (riskPerShare > 0) {
        positionSize = Math.floor(riskAmount / riskPerShare);
      }
      
      // Calculate capital used
      let capitalUsed = positionSize * entry;
      
      // Ensure we don't exceed allocated capital
      if (capital > 0 && capitalUsed > capital) {
        positionSize = Math.floor(capital / entry);
        capitalUsed = positionSize * entry;
      }
      
      debugLog('Position calculations:', { positionSize, capitalUsed });
      
      // Calculate potential profit/loss
      let potentialPLLong = positionSize * (target - entry);
      let potentialPLShort = positionSize * (entry - target);
      
      // Calculate risk/reward ratio
      let riskReward = 0;
      if (riskPerShare > 0 && target > 0) {
        riskReward = Math.abs((target - entry) / riskPerShare);
      }
      
      debugLog('P&L and Risk/Reward:', { 
        potentialPLLong, 
        potentialPLShort, 
        riskReward 
      });
      
      // Update UI elements
      riskPerShareEl.textContent = formatCurrency(riskPerShare);
      riskAmountEl.textContent = formatCurrency(riskAmount);
      
      // Update position size and capital used
      positionSizeEl.value = positionSize > 0 ? positionSize : '';
      capitalUsedEl.value = capitalUsed > 0 ? capitalUsed.toFixed(2) : '';
      
      // Update risk/reward ratio
      riskRewardEl.textContent = riskReward > 0 ? `${riskReward.toFixed(2)} : 1` : '—';
      
      // Update potential P&L
      if (potentialPLLongEl) {
        potentialPLLongEl.textContent = formatCurrency(potentialPLLong);
        potentialPLLongEl.className = `font-medium ${potentialPLLong >= 0 ? 'text-green-600' : 'text-red-600'}`;
      }
      
      if (potentialPLShortEl) {
        potentialPLShortEl.textContent = formatCurrency(potentialPLShort);
        potentialPLShortEl.className = `font-medium ${potentialPLShort >= 0 ? 'text-green-600' : 'text-red-600'}`;
      }
      
      // Update the main P/L element based on the selected trade side
      if (plElement) {
        const plValue = side === 'long' ? potentialPLLong : potentialPLShort;
        plElement.textContent = formatCurrency(plValue);
        plElement.className = `text-lg font-semibold ${plValue >= 0 ? 'text-green-600' : 'text-red-600'}`;
      }
      
      debugLog('UI updated with values', {
        riskPerShare: riskPerShareEl.textContent,
        riskAmount: riskAmountEl.textContent,
        positionSize: positionSizeEl.value,
        capitalUsed: capitalUsedEl.value,
        riskReward: riskRewardEl.textContent
      });
      
      debugLog('Calculation complete');
    } catch (error) {
      console.error('Error in calculateMetrics:', error);
      debugLog('Error in calculation', error.message);
    }
  };

  // Add event listeners for real-time calculations
  const calculateInputs = ['entry', 'stop', 'target', 'capitalAllocated', 'riskPct', 'side'];
  
  calculateInputs.forEach(inputId => {
    const input = el(inputId);
    if (input) {
      debugLog(`Adding event listeners to: ${inputId}`);
      input.addEventListener('input', calculateMetrics);
      input.addEventListener('change', calculateMetrics);
    } else {
      console.warn(`Element not found: ${inputId}`);
    }
  });
  
  // Initial calculation
  debugLog('Running initial calculation...');
  calculateMetrics();

  // Set default date to today
  const dateInput = el('date');
  if (dateInput && !dateInput.value) {
    const today = new Date();
    const yyyy = today.getFullYear();
    const mm = String(today.getMonth() + 1).padStart(2, '0');
    const dd = String(today.getDate()).padStart(2, '0');
    dateInput.value = `${yyyy}-${mm}-${dd}`;
  }
  
  // Initial calculation
  calculateMetrics();
  
  // Form submission
  const form = el('tradePlanForm');
  if (form) {
    form.addEventListener('submit', function(e) {
      // Validate required fields
      const requiredInputs = form.querySelectorAll('[required]');
      let isValid = true;
      
      requiredInputs.forEach(input => {
        if (!input.value.trim()) {
          isValid = false;
          input.classList.add('border-red-500');
        } else {
          input.classList.remove('border-red-500');
        }
      });
      
      if (!isValid) {
        e.preventDefault();
        alert('Please fill in all required fields.');
      } else {
        console.log('Form submitted');
      }
    });
  }
  
  console.log('Trade plan calculator initialized');
});
</script>
  </div>

</div>
