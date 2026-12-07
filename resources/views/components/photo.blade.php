@props(['article', 'classe' => null])
@php
    $source = $article->urlPhoto() ?? 'data:image/svg+xml;charset=utf-8,'.rawurlencode(
        '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400"><defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1">'
        .'<stop offset="0" stop-color="#7ec8f0"/><stop offset="1" stop-color="#fff3b0"/></linearGradient></defs>'
        .'<rect width="400" height="400" fill="url(#g)"/><text x="200" y="240" font-size="130" text-anchor="middle">'.\App\Models\Categorie::emojiDe($article->categorie).'</text></svg>');
@endphp
<img src="{{ $source }}" alt="{{ $article->nom }}" loading="lazy" @if($classe) class="{{ $classe }}" @endif>
