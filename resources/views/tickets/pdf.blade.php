<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <title>GRADIN — {{ $code }}</title>
  <style>
    @page { margin: 0; }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: DejaVu Sans, sans-serif;
      color: #f4efe6;
      background: #090908;
    }
    .page {
      width: 100%;
      min-height: 100%;
      padding: 36px 40px 48px;
      background: #090908;
    }
    .hero {
      border: 1px solid rgba(198, 163, 106, 0.45);
      padding: 28px 30px 24px;
      background: #12110f;
    }
    .brand {
      letter-spacing: 0.35em;
      text-transform: uppercase;
      font-size: 11px;
      color: #c6a36a;
      margin: 0 0 10px;
    }
    .title {
      margin: 0;
      font-size: 34px;
      font-weight: 700;
      letter-spacing: 0.02em;
      color: #f4efe6;
    }
    .subtitle {
      margin: 8px 0 0;
      color: #a39a8c;
      font-size: 13px;
    }
    .grid {
      width: 100%;
      margin-top: 22px;
      border-collapse: collapse;
    }
    .grid td {
      vertical-align: top;
      padding: 14px 16px 14px 0;
      border-top: 1px solid rgba(244, 239, 230, 0.12);
    }
    .label {
      display: block;
      font-size: 10px;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: #c6a36a;
      margin-bottom: 6px;
    }
    .value {
      font-size: 16px;
      color: #f4efe6;
    }
    .code-box {
      margin-top: 26px;
      padding: 18px 20px;
      background: #c6a36a;
      color: #12110f;
    }
    .code-box .label { color: #3a2f1d; }
    .code-box .value {
      font-size: 28px;
      letter-spacing: 0.28em;
      font-weight: 700;
      color: #12110f;
    }
    .price {
      font-size: 28px;
      color: #e8d3a4;
      font-weight: 700;
    }
    .footer {
      margin-top: 28px;
      font-size: 11px;
      color: #7d7468;
      line-height: 1.55;
    }
    .badge {
      display: inline-block;
      margin-top: 12px;
      padding: 6px 10px;
      border: 1px solid rgba(198, 163, 106, 0.55);
      color: #e8d3a4;
      font-size: 10px;
      letter-spacing: 0.2em;
      text-transform: uppercase;
    }
  </style>
</head>
<body>
  <div class="page">
    <div class="hero">
      <p class="brand">GRADIN</p>
      <h1 class="title">{{ $home }} — {{ $away }}</h1>
      <p class="subtitle">{{ $when }} · {{ $place }}</p>
      @if ($vip)
        <span class="badge">Loge VIP</span>
      @else
        <span class="badge">{{ $sport }}</span>
      @endif
    </div>

    <table class="grid">
      <tr>
        <td width="50%">
          <span class="label">Spectateur</span>
          <span class="value">{{ $guest }}</span>
        </td>
        <td width="50%">
          <span class="label">E-mail</span>
          <span class="value">{{ $email }}</span>
        </td>
      </tr>
      <tr>
        <td>
          <span class="label">Tribune</span>
          <span class="value">{{ $stand }}</span>
        </td>
        <td>
          <span class="label">Secteur</span>
          <span class="value">{{ $sector }}</span>
        </td>
      </tr>
      <tr>
        <td>
          <span class="label">Bloc · Rang · Siège</span>
          <span class="value">{{ $block }} · {{ $row }} · {{ $seat }}</span>
        </td>
        <td>
          <span class="label">Prix</span>
          <span class="price">{{ $price === null ? '—' : $price.' DH' }}</span>
        </td>
      </tr>
    </table>

    <div class="code-box">
      <span class="label">Code d'accès</span>
      <div class="value">{{ $code }}</div>
    </div>

    <p class="footer">
      Présentez ce billet à l'entrée, 45 minutes avant le début.
      Réservé le {{ $createdAt }}. GRADIN — billetterie immersive.
    </p>
  </div>
</body>
</html>
