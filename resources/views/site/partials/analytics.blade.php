{{-- Tracking tools: each loads only when switched on in settings and its ID is valid. --}}
@php
    $ga4 = settings('seo.ga4_on') && preg_match('/^G-[A-Z0-9]{4,20}$/i', (string) settings('seo.ga4')) ? settings('seo.ga4') : null;
    $gtm = settings('seo.gtm_on') && preg_match('/^GTM-[A-Z0-9]{4,20}$/i', (string) settings('seo.gtm')) ? settings('seo.gtm') : null;
    $snap = settings('seo.snap_on') && preg_match('/^[a-f0-9\-]{8,64}$/i', (string) settings('seo.snap_pixel')) ? settings('seo.snap_pixel') : null;
@endphp
@if ($ga4)
<script async src="https://www.googletagmanager.com/gtag/js?id={{ $ga4 }}"></script>
<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config',@js($ga4));</script>
@endif
@if ($gtm)
<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer',@js($gtm));</script>
@endif
@if ($snap)
<script>(function(e,t,n){if(e.snaptr)return;var a=e.snaptr=function(){a.handleRequest?a.handleRequest.apply(a,arguments):a.queue.push(arguments)};a.queue=[];var s='script';var r=t.createElement(s);r.async=!0;r.src=n;var u=t.getElementsByTagName(s)[0];u.parentNode.insertBefore(r,u);})(window,document,'https://sc-static.net/scevent.min.js');snaptr('init',@js($snap));snaptr('track','PAGE_VIEW');</script>
@endif
