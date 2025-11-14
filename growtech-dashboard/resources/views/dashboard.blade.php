<!DOCTYPE html>
<html lang="ru">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Grow Tech Exchange Panel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <style>
  :root{
    --bg:#0b1437;--panel:#111c44;--panel2:#0f1a3a;--text:#e6ecff;--muted:#9bb0ff;--accent:#3b82f6;
    --radius:16px;--pad:20px;--gap:20px;--shadow:0 10px 25px rgba(0,0,0,.35);
    /* единые размеры для KPI и Канбана */
    --metrics-title-size:13px;
    --metrics-num-size:24px;
  }
  body{background:radial-gradient(1000px 600px at 10% 0%,#0e1a4b 0%,#0b1437 40%),#0b1437;color:var(--text);margin:0;font:14px/1.5 Inter,system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif}
  header{position:sticky;top:0;z-index:5;background:linear-gradient(180deg,rgba(17,28,68,.9),rgba(17,28,68,.6));backdrop-filter:blur(8px);border-bottom:1px solid rgba(59,130,246,.2);padding:16px 24px}
  header h1{margin:0;font-size:18px;color:#cfe1ff;letter-spacing:.4px}
  .container{max-width:1280px;margin:24px auto;padding:0 24px}
  .container > * + *{margin-top:26px}
  .hero{height:160px;background:radial-gradient(600px 260px at 20% 40%,rgba(76,110,245,.35),rgba(76,110,245,0) 70%),radial-gradient(500px 220px at 40% 20%,rgba(88,130,255,.25),rgba(88,130,255,0) 70%),radial-gradient(700px 280px at 60% 40%,rgba(40,90,220,.25),rgba(40,90,220,0) 70%);filter:blur(.2px);margin-bottom:10px;border-bottom:1px solid rgba(59,130,246,.15)}
  .panel{background:linear-gradient(180deg,var(--panel),var(--panel2));border:1px solid rgba(59,130,246,.2);border-radius:var(--radius);padding:24px;box-shadow:var(--shadow)}
  .section-title{margin:0 0 14px;font-size:16px;color:#cfe1ff;font-weight:700}
  .kpi-panel{display:grid;grid-template-columns:repeat(5,minmax(0,1fr));gap:var(--gap)}
  .kpi-card{background:linear-gradient(180deg,var(--panel),var(--panel2));border:1px solid rgba(59,130,246,.2);border-radius:var(--radius);padding:var(--pad);box-shadow:var(--shadow);min-width:0}
  .kpi-card h3{margin:0 0 8px;color:var(--muted);font-weight:500;font-size:var(--metrics-title-size)}
  .kpi-num{white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block;max-width:100%;font-size:var(--metrics-num-size);font-weight:800;color:#fff}
  .kanban-item{font-size:1rem;}
  .kanban-panel{}
  .status-details{display:none;margin-top:12px}
  .status-details.open{display:block;animation:fadeIn .22s ease-out}
  @keyframes fadeIn{from{opacity:0;transform:translateY(-4px)}to{opacity:1;transform:translateY(0)}}
  table{width:100%;border-collapse:collapse;overflow:hidden;border-radius:14px}
  thead th{background:rgba(59,130,246,.18);color:#d9e6ff;font-weight:600;text-align:left;padding:12px 14px;font-size:13px}
  tbody td{padding:12px 14px;border-bottom:1px solid rgba(59,130,246,.15);word-break:break-word}
  tbody tr:hover{background:rgba(59,130,246,.08)}
  .total-row td{font-weight:700;color:#fff;background:rgba(59,130,246,.12)}
  .ai-panel{position:relative;overflow:hidden}
  .ai-panel::before,.ai-panel::after{content:"";position:absolute;inset:0;border-radius:var(--radius);padding:2px;background:conic-gradient(from 0deg,rgba(59,130,246,.0),rgba(59,130,246,.6),rgba(59,130,246,.0));-webkit-mask:linear-gradient(#000 0 0) content-box,linear-gradient(#000 0 0);-webkit-mask-composite:xor;mask-composite:exclude;animation:spin 6s linear infinite}
  .ai-panel::after{filter:blur(10px);opacity:.7}
  @keyframes spin{to{transform:rotate(1turn)}}
  .ai-bolt{position:absolute;inset:0;pointer-events:none;opacity:.9;mix-blend-mode:screen}
  .ai-bolt rect{animation:dash 5s linear infinite,flicker 2.2s ease-in-out infinite;stroke-width:2}
  @keyframes dash{to{stroke-dashoffset:-320}}
  @keyframes flicker{0%,100%{opacity:.65}50%{opacity:1}85%{opacity:.8}}
  .managers-table{width:100%;border-collapse:collapse;border-radius:14px;overflow:hidden}
  .managers-table thead th{background:rgba(59,130,246,.18);color:#d9e6ff;font-weight:600;text-align:left;padding:12px 14px;font-size:13px}
  .managers-table tbody td{padding:12px 14px;border-bottom:1px solid rgba(59,130,246,.15)}
  .managers-total td{font-weight:700;background:rgba(59,130,246,.12)}
  @media (max-width:1200px){.kpi-panel{grid-template-columns:repeat(3,1fr)}}
  @media (max-width:800px){.kpi-panel{grid-template-columns:repeat(2,1fr)}}
  @media (max-width:520px){.kpi-panel{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <header><h1>Daily Exchange Operations Dashboard</h1></header>
  <div class="container">
    <div class="panel">
      <h2 class="section-title">Итого за день</h2>
      <div class="kpi-panel">
        <div class="kpi-card"><h3>Все входящие</h3><span class="kpi-num">{{ number_format($kpi['incoming_today']) }}</span></div>
        <div class="kpi-card"><h3>В работе</h3><span class="kpi-num">{{ number_format($kpi['in_work_now']) }}</span></div>
        <div class="kpi-card"><h3>Закрытые</h3><span class="kpi-num">{{ number_format($kpi['closed_today']) }}</span></div>
        <div class="kpi-card"><h3>Подвисшие (&gt;2ч)</h3><span class="kpi-num">{{ number_format($kpi['abandoned']) }}</span></div>
        <div class="kpi-card"><h3>Доход за сутки</h3><span class="kpi-num">${{ number_format($kpi['income_today'],0) }}</span></div>
      </div>
    </div>

    <div class="panel kanban-panel" id="kanban">
      <h2 class="section-title">Статусы заявок (канбан)</h2>
      <div class="kpi-panel">
        @foreach($statuses as $status)
          @php
            $name  = $status['name'];
            $total = $statusData[$name] ?? 0;
            $break = $statusBreakdown[$name] ?? [];
          @endphp
          <div class="kpi-card kanban-item" data-status="{{ e($name) }}" role="button" tabindex="0" aria-expanded="false">
            <h3>{{ $name }}</h3>
            <span class="kpi-num">{{ number_format($total) }}</span>

            <div class="status-details">
              <table>
                <tbody>
                @forelse($break as $opType => $val)
                  <tr>
                    <td>{{ $opType }}</td>
                    <td style="text-align:right">{{ number_format($val) }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="2" style="color:#9bb0ff">Нет данных</td>
                  </tr>
                @endforelse
                </tbody>
              </table>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    <div class="panel table-panel">
      <h2 class="section-title">Детализация по типам операций</h2>
      <table>
        <thead><tr><th>Тип операции</th><th>Входящие</th><th>В работе</th><th>Закрытые</th><th>Доход, $</th></tr></thead>
        <tbody>
          @foreach($operationsData as $type => $data)
          <tr>
            <td>{{ $type }}</td>
            <td>{{ number_format($data['incoming']) }}</td>
            <td>{{ number_format($data['in_work']) }}</td>
            <td>{{ number_format($data['closed']) }}</td>
            <td>${{ number_format($data['income'],0) }}</td>
          </tr>
          @endforeach
          <tr class="total-row">
            <td>ИТОГО</td>
            <td>{{ number_format($totalIncoming) }}</td>
            <td>{{ number_format($totalInWork) }}</td>
            <td>{{ number_format($totalClosed) }}</td>
            <td>${{ number_format($totalIncome,0) }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="panel">
      <h2 class="section-title">Менеджеры</h2>
      <table class="managers-table">
        <thead>
          <tr>
            <th>Менеджер</th>
            <th>Входящие</th>
            <th>В работе</th>
            <th>Закрытые</th>
            <th>Подвисшие</th>
            <th>Доход, $</th>
          </tr>
        </thead>
        <tbody>
          @php $sumInc=0;$sumWork=0;$sumClosed=0;$sumAb=0;$sumIncome=0; @endphp
          @foreach($managers as $m)
            @php
              $sumInc+=$m['incoming'];
              $sumWork+=$m['in_work'];
              $sumClosed+=$m['closed'];
              $sumAb+=$m['abandoned'];
              $sumIncome+=$m['income'];
            @endphp
            <tr>
              <td>{{ $m['name'] }}</td>
              <td>{{ number_format($m['incoming']) }}</td>
              <td>{{ number_format($m['in_work']) }}</td>
              <td>{{ number_format($m['closed']) }}</td>
              <td>{{ number_format($m['abandoned']) }}</td>
              <td>${{ number_format($m['income'],0) }}</td>
            </tr>
          @endforeach
          <tr class="managers-total">
            <td>ИТОГО</td>
            <td>{{ number_format($sumInc) }}</td>
            <td>{{ number_format($sumWork) }}</td>
            <td>{{ number_format($sumClosed) }}</td>
            <td>{{ number_format($sumAb) }}</td>
            <td>${{ number_format($sumIncome,0) }}</td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="panel ai-panel">
      <h2 class="section-title">AI аналитика</h2>
      <svg class="ai-bolt" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true" xmlns="http://www.w3.org/2000/svg">
        <defs>
          <linearGradient id="aiGrad" x1="0%" y1="0%" x2="100%" y2="0%">
            <stop offset="0%" stop-color="#60a5fa"/>
            <stop offset="50%" stop-color="#93c5fd"/>
            <stop offset="100%" stop-color="#3b82f6"/>
          </linearGradient>
          <filter id="aiGlow">
            <feGaussianBlur stdDeviation="1.2" result="b"/>
            <feMerge>
              <feMergeNode in="b"/>
              <feMergeNode in="SourceGraphic"/>
            </feMerge>
          </filter>
        </defs>
        <rect x="1.2" y="1.2" width="97.6" height="97.6" rx="8" ry="8" fill="none" stroke="url(#aiGrad)" stroke-width="1.6" stroke-dasharray="6 10" stroke-linecap="round" filter="url(#aiGlow)"/>
      </svg>
      <div>
        <p>Тип операции с самым большим доходом: <strong>{{ $ai['top_operation'] ?? '—' }}</strong></p>
        <p>Лучший менеджер по доходу: <strong>{{ $ai['best_manager'] ?? '—' }}</strong></p>
      </div>
    </div>
  </div>

  <script>
  document.addEventListener('click', e => {
    const card = e.target.closest('#kanban .kpi-card');
    if(!card) return;
    document.querySelectorAll('#kanban .status-details.open').forEach(el=>{
      if(!card.contains(el)) el.classList.remove('open');
    });
    const det = card.querySelector('.status-details');
    if(det) det.classList.toggle('open');
  });

  // Single-expand: клик по карточке статуса
  document.addEventListener('click', (e) => {
    const card = e.target.closest('#kanban .kpi-card');
    if (!card) return;

    const det = card.querySelector('.status-details');
    if (!det) return;

    document.querySelectorAll('#kanban .status-details.open').forEach(el => {
      if (el !== det) el.classList.remove('open');
    });

    det.classList.toggle('open');
    card.setAttribute('aria-expanded', det.classList.contains('open'));
  });

  // Раскрытие по Enter/Space для доступности
  document.addEventListener('keydown', (e) => {
    if ((e.key === 'Enter' || e.key === ' ') && e.target.matches('#kanban .kpi-card')) {
      e.preventDefault();
      e.target.click();
    }
  });
  </script>
</body>
</html>
