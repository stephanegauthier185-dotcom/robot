<main class="clients-dashboard">
  <div class="clients-dashboard__inner-full">
    <div class="clients-dashboard__body">
      <div id="chart-menu" class="chart-controls">
        <div class="control-group">
          <span class="control-label">Symbol:</span>
          <button data-symbol="EUR_USD" class="active">EUR/USD</button>
          <button data-symbol="GBP_USD">GBP/USD</button>
          <button data-symbol="USD_JPY">USD/JPY</button>
          <button data-symbol="AUD_USD">AUD/USD</button>
        </div>
        <div class="control-group">
          <span class="control-label">Timeframe:</span>
          <button data-timeframe="5m">5m</button>
          <button data-timeframe="15m" class="active">15m</button>
          <button data-timeframe="1h">1H</button>
          <button data-timeframe="4h">4H</button>
        </div>
      </div>

      <div id="chart-container">
        <iframe id="trading-chart-iframe" src=""></iframe>
      </div>

      <div class="positions-tabs">
        <div class="tab-headers">
          <button class="tab-header active" data-tab="open-positions">Open Positions</button>
          <button class="tab-header" data-tab="closed-positions">Closed Positions</button>
        </div>
        <div class="tab-content active" id="open-positions">
          <div class="cpn-table-container">
            <table class="cpn-table">
              <thead>
                <tr><th>Pair</th><th>Type</th><th>Open Time</th><th>Volume</th><th>Open Price</th></tr>
              </thead>
              <tbody>
                <?php if (empty($open_positions)): ?>
                  <tr><td colspan="5" style="text-align: center;">No open positions.</td></tr>
                <?php else: ?>
                  <?php foreach ($open_positions as $trade): ?>
                    <tr>
                      <td><?= htmlspecialchars($trade['currency_pair']) ?></td>
                      <td><?= htmlspecialchars($trade['trade_type']) ?></td>
                      <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($trade['open_datetime']))) ?></td>
                      <td><?= htmlspecialchars($trade['volume']) ?></td>
                      <td><?= htmlspecialchars(number_format($trade['strike_rate'], 5)) ?></td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
        <div class="tab-content" id="closed-positions">
          <div class="cpn-table-container">
            <table class="cpn-table">
              <thead>
                <tr><th>Pair</th><th>Type</th><th>Open Time</th><th>Close Time</th><th>Volume</th><th>Open Price</th><th>Close Price</th><th>Profit</th><th>Status</th></tr>
              </thead>
              <tbody>
                <?php if (empty($closed_positions)): ?>
                  <tr><td colspan="9" style="text-align: center;">No trading history found.</td></tr>
                <?php else: ?>
                  <?php foreach ($closed_positions as $trade): ?>
                    <tr>
                      <td><?= htmlspecialchars($trade['currency_pair']) ?></td>
                      <td><?= htmlspecialchars($trade['trade_type']) ?></td>
                      <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($trade['open_datetime']))) ?></td>
                      <td><?= htmlspecialchars(date('Y-m-d H:i', strtotime($trade['close_datetime']))) ?></td>
                      <td><?= htmlspecialchars($trade['volume']) ?></td>
                      <td><?= htmlspecialchars(number_format($trade['strike_rate'], 5)) ?></td>
                      <td><?= htmlspecialchars(number_format($trade['closed_rate'], 5)) ?></td>
                      <td style="color: <?= $trade['status'] == 'profit' ? 'green' : 'red'; ?>;"><?= htmlspecialchars(number_format($trade['profit'], 2)) ?> €</td>
                      <td><span class="status-badge status-<?= htmlspecialchars($trade['status']) ?>"><?= ucfirst(htmlspecialchars($trade['status'])) ?></span></td>
                    </tr>
                  <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>

          <div class="totals-summary">
            <div class="total-item">
              <span class="total-label">Total Profit:</span>
              <span class="total-value <?= ($totalProfit >= 0) ? 'profit' : 'loss' ?>"><?= number_format($totalProfit ?? 0, 2) ?> EUR</span>
            </div>
            <div class="total-item">
              <span class="total-label">Total Volume:</span>
              <span class="total-value"><?= number_format($totalVolume ?? 0, 2) ?></span>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</main>

<style>
  .clients-dashboard__body {
    display: flex;
    flex-direction: column;
    height: calc(100vh - 90px); /* Full viewport height minus header/padding */
  }
  .chart-controls { 
    padding: 8px; 
    background-color: #0F172A; 
    display: flex; 
    gap: 20px; 
    flex-shrink: 0; 
  }
  .control-group { display: flex; align-items: center; gap: 8px; }
  .control-label { font-size: 0.9em; color: #94a3b8; }
  .chart-controls button { background-color: #334155; color: #F8FAFC; border: 1px solid #475569; padding: 5px 10px; border-radius: 4px; cursor: pointer; }
  .chart-controls button.active { background-color: #3B82F6; border-color: #3B82F6; }
  
  #chart-container {
    flex-grow: 1; /* Takes up all available space */
    min-height: 300px; /* Minimum height */
  }
  #trading-chart-iframe { width: 100%; height: 100%; border: none; }

  .positions-tabs { 
    flex-shrink: 0; /* Prevents this from shrinking */
    background-color: #0F172A;
    padding-top: 10px;
  }
  .cpn-table-container { max-height: 250px; overflow-y: auto; }
  .cpn-table { width: 100%; border-collapse: collapse; }
  .cpn-table th, .cpn-table td { padding: 10px 12px; border-bottom: 1px solid #334155; text-align: left; color: #cbd5e1; }
  .cpn-table th { background-color: #1E293B; position: sticky; top: 0; }
  .status-badge { padding: 4px 8px; border-radius: 15px; color: white; font-size: 0.8em; }
  .status-profit { background-color: #16a34a; }
  .status-loss { background-color: #dc3545; }
  .tab-headers { display: flex; border-bottom: 1px solid #334155; }
  .tab-header { background: none; border: none; color: #94a3b8; padding: 10px 15px; cursor: pointer; font-size: 1rem; border-bottom: 2px solid transparent; }
  .tab-header.active { color: #3B82F6; border-bottom-color: #3B82F6; font-weight: bold; }
  .tab-content { display: none; padding-top: 1px; }
  .tab-content.active { display: block; }

  .totals-summary {
    padding: 15px;
    background-color: #1E293B;
    border-top: 1px solid #334155;
    display: flex;
    gap: 30px;
    justify-content: flex-end;
  }
  .total-item {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
  }
  .total-label {
    font-size: 0.9em;
    color: #94a3b8;
    margin-bottom: 4px;
  }
  .total-value {
    font-size: 1.2em;
    font-weight: bold;
    color: #f8fafc;
  }
  .total-value.profit {
    color: #22c55e;
  }
  .total-value.loss {
    color: #ef4444;
  }
</style>

<script>
  (() => {
    document.addEventListener('DOMContentLoaded', () => {
      const iframe = document.getElementById('trading-chart-iframe');
      const chartMenu = document.getElementById('chart-menu');
      const tabContainer = document.querySelector('.positions-tabs');

      if (!iframe || !chartMenu || !tabContainer) {
        console.error('A critical component for the trading page is missing.');
        return;
      }

      let currentSymbol = 'EUR_USD';
      let currentTimeframe = '15m';
      const baseUrl = 'https://chart.grfastnp.xyz/chin/production/index.html';
      const themeParams = 'primary=%233b82f6&layout-background=%230F172A&app-background=%230F172A&content-primary=%23f8fafc&surface1=%231e293b';

      function updateIframeSrc() {
        const params = new URLSearchParams({
          symbol_id: `${currentSymbol.replace('_','')}_fix`,
          symbol_name: currentSymbol.replace('_','/'),
          timeframe: currentTimeframe,
        });
        iframe.src = `${baseUrl}?${params.toString()}&${themeParams}`;
      }

      updateIframeSrc();

      chartMenu.addEventListener('click', (e) => {
        const button = e.target.closest('button');
        if (!button) return;

        let needsUpdate = false;
        const timeframe = button.dataset.timeframe;
        const symbol = button.dataset.symbol;

        if (timeframe && timeframe !== currentTimeframe) {
          currentTimeframe = timeframe;
          chartMenu.querySelector('.active[data-timeframe]').classList.remove('active');
          button.classList.add('active');
          needsUpdate = true;
        }
        if (symbol && symbol !== currentSymbol) {
          currentSymbol = symbol;
          chartMenu.querySelector('.active[data-symbol]').classList.remove('active');
          button.classList.add('active');
          needsUpdate = true;
        }
        if (needsUpdate) {
          updateIframeSrc();
        }
      });

      tabContainer.addEventListener('click', (e) => {
        const header = e.target.closest('.tab-header');
        if (!header || header.classList.contains('active')) return;

        tabContainer.querySelector('.tab-header.active').classList.remove('active');
        tabContainer.querySelector('.tab-content.active').classList.remove('active');
        
        header.classList.add('active');
        document.getElementById(header.dataset.tab).classList.add('active');
      });
    });
  })();
</script>
