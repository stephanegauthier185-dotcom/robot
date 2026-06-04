const probe = () => {
  const targetNode = document.getElementById('app');

  if (!targetNode) {
    console.log('Probe: #app element not found.');
    return;
  }

  console.log('Probe: #app element found. Attaching MutationObserver.');

  const callback = (mutationsList, observer) => {
    for(const mutation of mutationsList) {
      if (mutation.type === 'childList') {
        if (mutation.addedNodes.length > 0) {
          console.warn('Probe WARNING: DOM nodes were ADDED to #app by an external script.');
        }
        if (mutation.removedNodes.length > 0) {
          console.warn('Probe WARNING: DOM nodes were REMOVED from #app by an external script.');
        }
      }
    }
  };

  const observer = new MutationObserver(callback);
  const config = { childList: true, subtree: true };
  observer.observe(targetNode, config);

  console.log('Probe: Observer is now watching #app.');
};

// Run the probe as soon as the script is executed.
probe();
