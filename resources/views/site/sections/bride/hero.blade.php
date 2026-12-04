@include('site.sections.shared.page-hero', ['ctas' => '<div class="ctas in">'
    .($section->get('btn_label') ? '<a class="btn btn-light" href="#bride-form"><svg><use href="#wa"/></svg>'.e($section->get('btn_label')).'</a>' : '')
    .($section->get('btn2_label') ? '<a class="btn btn-ghost" href="#package">'.e($section->get('btn2_label')).'</a>' : '')
    .'</div>'])
