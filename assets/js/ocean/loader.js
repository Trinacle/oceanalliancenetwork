// Ocean Alliance Network: loader for the animated ocean backdrop.
//
// Kept tiny and separate, so the page never waits on the 3D library.
// The CSS photo shows first. Once the page has loaded and the browser is
// idle, the scene bundle loads, and the photo fades out as the scene
// starts to draw. Visitors who ask for less motion, or who have no
// WebGL, simply keep the photo.
(function () {
  var bg = document.getElementById('ocean-bg');
  var canvas = document.getElementById('ocean-canvas');
  if (!bg || !canvas || !window.matchMedia) return;

  var asked = new URLSearchParams(window.location.search).get('ocean');
  if (asked === 'off') return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
  var connection = navigator.connection || null;
  if (connection && connection.saveData) return;

  // Which look: ?ocean=surface|reef|twilight to preview any page, else the page's own class.
  var looks = ['surface', 'reef', 'twilight'];
  var own = (document.body.className.match(/ocean-(surface|reef|twilight)/) || [])[1] || 'surface';
  var look = asked && looks.indexOf(asked) > -1 ? asked : own;

  function idle(fn) {
    if ('requestIdleCallback' in window) {
      window.requestIdleCallback(fn, { timeout: 2500 });
    } else {
      window.setTimeout(fn, 1500);
    }
  }

  function go() {
    var version = canvas.dataset.build ? '?v=' + encodeURIComponent(canvas.dataset.build) : '';
    import('./ocean.bundle.min.js' + version)
      .then(function (scene) { return scene.start(canvas, look, canvas.dataset.assets || ''); })
      .catch(function () { /* the photo stays */ });
  }

  if (document.readyState === 'complete') {
    idle(go);
  } else {
    window.addEventListener('load', function () { idle(go); }, { once: true });
  }
})();
