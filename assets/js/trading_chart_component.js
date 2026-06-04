(() => {
  document.addEventListener('DOMContentLoaded', async () => {
    const chartContainer = document.getElementById('chart-container');
    const loader = document.getElementById('chart-loader');
    const errorOverlay = document.getElementById('chart-error');
    const timeframeMenu = document.getElementById('chart-menu');
    const tabContainer = document.querySelector('.positions-tabs');

    if (!chartContainer || !timeframeMenu || !tabContainer) {
      // If the main elements aren't on the page, do nothing.
      return;
    }

    const chart = LightweightCharts.createChart(chartContainer, {
      width: chartContainer.clientWidth,
      height: chartContainer.clientHeight,
      layout: { backgroundColor: '#0F172A', textColor: 'rgba(255, 255, 255, 0.9)' },
      grid: { vertLines: { color: '#334155' }, horzLines: { color: '#334155' } },
      crosshair: { mode: LightweightCharts.CrosshairMode.Normal },
      rightPriceScale: { borderColor: '#475569' },
      timeScale: { borderColor: '#475569', timeVisible: true, secondsVisible: false },
    });
    const candleSeries = chart.addCandlestickSeries({ upColor: '#16A34A', downColor: '#EF4444', borderDownColor: '#EF4444', borderUpColor: '#16A34A', wickDownColor: '#EF4444', wickUpColor: '#16A34A' });

    function showLoader(show) { if(loader) loader.style.display = show ? 'flex' : 'none'; }
    function showError(message) { if(errorOverlay) { errorOverlay.textContent = message; errorOverlay.style.display = 'flex'; } }
    function hideError() { if(errorOverlay) errorOverlay.style.display = 'none'; }

    async function fetchData(symbol, interval) {
      showLoader(true);
      hideError();
      try {
        const response = await fetch(`/api/market_data.php?symbol=${symbol}&interval=${interval}`);
        const data = await response.json();
        if (data.error) {
          showError(`Could not load data for ${symbol}: ${data.error}`);
          return [];
        }
        if (data.length === 0) {
          showError(`No data available for ${symbol} at this time.`);
        }
        return data.map(d => ({ ...d, time: d.time }));
      } catch (error) {
        showError('Failed to fetch chart data. Check your connection.');
        return [];
      } finally {
        showLoader(false);
      }
    }

    let currentSymbol = 'EURUSD';
    let currentInterval = '15min';
    const initialData = await fetchData(currentSymbol, currentInterval);
    candleSeries.setData(initialData);
    if (initialData.length > 0) chart.timeScale().fitContent();

    new ResizeObserver(entries => {
      if (entries.length === 0 || entries[0].target !== chartContainer) { return; }
      const newRect = entries[0].contentRect;
      chart.applyOptions({ width: newRect.width, height: newRect.height });
    }).observe(chartContainer);

    timeframeMenu.addEventListener('click', async (e) => {
      const button = e.target.closest('button');
      if (!button) return;

      let needsUpdate = false;
      const timeframe = button.dataset.timeframe;
      const symbol = button.dataset.symbol;

      if (timeframe && timeframe !== currentInterval) {
        currentInterval = timeframe;
        const currentActive = timeframeMenu.querySelector('.active[data-timeframe]');
        if(currentActive) currentActive.classList.remove('active');
        button.classList.add('active');
        needsUpdate = true;
      }
      if (symbol && symbol !== currentSymbol) {
        currentSymbol = symbol;
        const currentActive = timeframeMenu.querySelector('.active[data-symbol]');
        if(currentActive) currentActive.classList.remove('active');
        button.classList.add('active');
        needsUpdate = true;
      }
      if(needsUpdate) {
        const newData = await fetchData(currentSymbol, currentInterval);
        candleSeries.setData(newData);
      }
    });

    tabContainer.addEventListener('click', (e) => {
      const header = e.target.closest('.tab-header');
      if (!header || header.classList.contains('active')) return;

      const currentActiveHeader = tabContainer.querySelector('.tab-header.active');
      const currentActiveContent = tabContainer.querySelector('.tab-content.active');
      if(currentActiveHeader) currentActiveHeader.classList.remove('active');
      if(currentActiveContent) currentActiveContent.classList.remove('active');
      
      header.classList.add('active');
      const tabId = header.dataset.tab;
      document.getElementById(tabId).classList.add('active');
    });
  });
})();
