<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Laravel × Rust · Processing Lab</title>
  <style>
    :root{font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif;color:#dfe8f4;background:#080e1b}
    *{box-sizing:border-box}body{margin:0;background:radial-gradient(ellipse at 90% 0%,#152c41 0%,#080e1b 53%);min-height:100vh}
    main{max-width:1040px;margin:auto;padding:65px 20px 80px}.eyebrow{color:#51d1b3;font-size:13px;font-weight:800;letter-spacing:2px;text-transform:uppercase}
    h1{font-size:clamp(36px,5vw,62px);letter-spacing:-2px;margin:14px 0}h1 span{color:#5ce1c5}p{color:#94a6bd;line-height:1.7}
    .lead{max-width:650px;font-size:17px}.grid{display:grid;grid-template-columns:1fr 1fr;gap:22px;margin-top:45px}
    section{background:#111c2e;border:1px solid #26384f;border-radius:18px;padding:26px;box-shadow:0 15px 38px #0002}
    section h2{font-size:22px;margin:0 0 6px}label{display:block;margin:24px 0 9px;color:#b0c0d3;font-weight:600;font-size:13px}
    textarea,input{width:100%;color:#f3f8fc;background:#0a1424;border:1px solid #344961;border-radius:10px;padding:14px;font:inherit;outline:none}
    textarea:focus,input:focus{border-color:#5ce1c5}textarea{min-height:143px;resize:vertical}button{border:0;border-radius:10px;padding:13px 19px;color:#071a23;font-weight:800;background:#65e5c7;cursor:pointer;margin-top:16px}
    button:hover{background:#a5f9e6}.result{background:#0a1424;border:1px solid #31455c;border-radius:12px;padding:15px;margin-top:20px}
    .stats{display:grid;grid-template-columns:repeat(2,1fr);gap:10px;margin-top:12px}.stat{background:#17263b;border-radius:8px;padding:13px}
    .stat small{color:#95a9c1;display:block}.stat strong{font-size:24px}.pill{color:#5ce1c5;font-weight:700}.error{background:#542632;padding:14px;border-radius:10px;margin-top:15px;color:#ffe0e5}
    footer{border-top:1px solid #23354c;margin-top:45px;padding-top:20px;color:#7f94ad;font-size:13px}
    @media(max-width:720px){.grid{grid-template-columns:1fr}main{padding-top:35px}}
  </style>
</head>
<body><main>
  <div class="eyebrow">Full-stack microservice demo</div>
  <h1>Laravel <span>×</span> Rust</h1>
  <p class="lead">A small processing lab showing how Laravel orchestrates requests while a dedicated Rust service does the compute work. Two runtimes. One clean interface.</p>
  @if($errors->any())<div class="error" role="alert">{{ $errors->first() }}</div>@endif
  <div class="grid">
    <section>
      <h2>Text intelligence</h2><p>Explore word counts, character counts and the most common terms in a paragraph.</p>
      <form method="post" action="{{ route('analyze') }}">@csrf
        <label for="text">Your text</label>
        <textarea id="text" name="text" maxlength="10000" required placeholder="Paste some text to analyze...">{{ old('text', 'Rust powers fast processing. Laravel powers great web experiences. Rust and Laravel work together.') }}</textarea>
        <button type="submit">Analyze text</button>
      </form>
      @if(session('text_result'))
      @php($result = session('text_result'))
      <div class="result"><span class="pill">Processing complete</span>
        <div class="stats"><div class="stat"><small>Words</small><strong>{{ $result['word_count'] }}</strong></div><div class="stat"><small>Characters</small><strong>{{ $result['character_count'] }}</strong></div></div>
        <p>Top terms</p>
        @forelse($result['top_words'] as $item)<div>{{ $item['word'] }} <span class="pill">× {{ $item['count'] }}</span></div>@empty<p>No words found.</p>@endforelse
      </div>@endif
    </section>
    <section>
      <h2>Numeric analytics</h2><p>Pass a comma-separated dataset to Rust for statistical calculations.</p>
      <form method="post" action="{{ route('statistics') }}">@csrf
        <label for="numbers">Dataset</label><input id="numbers" name="numbers" required value="{{ old('numbers', '12, 24, 18, 42, 35, 19, 27') }}" placeholder="12, 24, 18, 42">
        <button type="submit">Calculate statistics</button>
      </form>
      @if(session('number_result'))
      @php($result = session('number_result'))
      <div class="result"><span class="pill">Processing complete</span>
        <div class="stats">
          <div class="stat"><small>Samples</small><strong>{{ $result['count'] }}</strong></div>
          <div class="stat"><small>Mean</small><strong>{{ number_format($result['mean'], 2) }}</strong></div>
          <div class="stat"><small>Median</small><strong>{{ number_format($result['median'], 2) }}</strong></div>
          <div class="stat"><small>Range</small><strong>{{ number_format($result['max'] - $result['min'], 2) }}</strong></div>
        </div>
      </div>@endif
    </section>
  </div>
  <footer>Laravel 13 · Rust / Axum · Docker Compose · Built to demonstrate service-to-service communication</footer>
</main></body></html>
