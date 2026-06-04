const layoutProbe = () => {
  const chartContainer = document.getElementById('chart-container');
  const tabsContainer = document.querySelector('.positions-tabs');

  if (!chartContainer || !tabsContainer) {
    console.log('Layout Probe: Target elements not found.');
    return;
  }

  console.log('Layout Probe: Watching for style changes on chart and tabs containers.');

  const callback = (mutationsList, observer) => {
    for(const mutation of mutationsList) {
      if (mutation.type === 'attributes' && mutation.attributeName === 'style') {
        console.error('LAYOUT PROBE ALARM: The style attribute was directly modified by a script!', {
          element: mutation.target,
          newStyle: mutation.target.style.cssText
        });
      }
    }
  };

  const observer = new MutationObserver(callback);
  const config = { attributes: true, attributeFilter: ['style'], subtree: true };

  observer.observe(chartContainer, config);
  observer.observe(tabsContainer, config);
};

// Run as soon as possible
layoutProbe();
