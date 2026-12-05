{{--
  Home-page loader: the logo on the cream background, a soft light sweeping across it and a thin line filling.
  Self-contained (inline CSS/JS) so it paints instantly. Shown at least 0.5 s (no flash), at most 1.5 s.
  Switch: Settings → Site design → "Loading screen".
--}}
@php($loaderLogo = \App\Support\ImageStore::url(settings('design.logo_dark', 'images/brand/logo-dark.png'), 480))
<style>
  #preloader{position:fixed;inset:0;z-index:200;display:grid;place-items:center;background:var(--cream,#F7F2EC);transition:opacity .6s cubic-bezier(.22,.61,.36,1),visibility .6s}
  #preloader.is-done{opacity:0;visibility:hidden}
  #preloader .pl{display:grid;justify-items:center;gap:26px}
  #preloader .pl-logo{position:relative;width:min(230px,58vw);aspect-ratio:400/175;opacity:0;transform:translateY(10px) scale(.96);animation:plIn .8s cubic-bezier(.22,.61,.36,1) .05s forwards}
  #preloader .pl-logo img{display:block;width:100%;height:100%;object-fit:contain}
  /* the light only travels over the logo's own strokes */
  #preloader .pl-logo::after{content:"";position:absolute;inset:0;background:linear-gradient(110deg,transparent 30%,rgba(255,255,255,.95) 48%,rgba(255,255,255,.95) 52%,transparent 70%) no-repeat;background-size:250% 100%;background-position:150% 0;
    -webkit-mask:var(--pl-logo) center/contain no-repeat;mask:var(--pl-logo) center/contain no-repeat;animation:plShine 1.8s ease-in-out .5s infinite}
  #preloader .pl-bar{width:120px;height:2px;border-radius:2px;background:var(--sand,#EFE6DB);overflow:hidden}
  #preloader .pl-bar i{display:block;height:100%;width:0;background:var(--taupe,#7B6B57);border-radius:inherit;animation:plFill 1.4s cubic-bezier(.22,.61,.36,1) .2s forwards}
  @keyframes plIn{to{opacity:1;transform:none}}
  @keyframes plShine{0%{background-position:150% 0}60%,100%{background-position:-50% 0}}
  @keyframes plFill{to{width:100%}}
  @media (prefers-reduced-motion:reduce){#preloader *{animation:none!important}#preloader .pl-logo{opacity:1;transform:none}#preloader .pl-bar i{width:100%}}
  .no-motion #preloader *{animation:none!important}.no-motion #preloader .pl-logo{opacity:1;transform:none}.no-motion #preloader .pl-bar i{width:100%}
</style>
<noscript><style>#preloader{display:none}</style></noscript>
<div id="preloader" aria-hidden="true" style="--pl-logo:url('{{ $loaderLogo }}')">
  <div class="pl">
    <div class="pl-logo"><img src="{{ $loaderLogo }}" alt="" width="400" height="175" fetchpriority="high"></div>
    <div class="pl-bar"><i></i></div>
  </div>
</div>
<script>
(function () {
  var el = document.getElementById('preloader'), start = Date.now(), done = false;
  if (!el) return;
  function hide() {
    if (done) return; done = true;
    setTimeout(function () {
      el.classList.add('is-done');
      setTimeout(function () { el.remove(); }, 650);
    }, Math.max(0, 500 - (Date.now() - start)));
  }
  window.addEventListener('load', hide);
  setTimeout(hide, 1500); // never hold the page longer than this
})();
</script>
