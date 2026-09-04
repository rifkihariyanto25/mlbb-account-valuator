

<?php $__env->startSection('title', 'MLBB Account Valuator'); ?>

<?php $__env->startSection('content'); ?>

<div class="pv-root">

  
  <header class="pv-hero">
    <div class="pv-hero-bg"></div>
    <div class="pv-hero-inner">
      <p class="pv-kicker">🎮 Machine Learning · Random Forest Regressor</p>
      <h1 class="pv-title">MLBB Account<br><span class="pv-gradient-text">Valuator</span></h1>
      <p class="pv-desc">
        Estimasi harga jual akun Mobile Legends berdasarkan rank,
        koleksi skin, dan statistik permainan menggunakan model
        Random Forest dengan akurasi R² 92.00%.
      </p>
      <div class="pv-badge-row">
        <span class="pv-badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
          92.00% Accuracy
        </span>
        <span class="pv-badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
          Random Forest
        </span>
        <span class="pv-badge">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/></svg>
          Laravel · Python
        </span>
      </div>
    </div>
  </header>

  
  <main class="pv-main">

    
    <div class="pv-form-col">

      
      <section class="pv-card">
        <div class="pv-card-hd">
          <span class="pv-step">01</span>
          <div>
            <h2 class="pv-card-title">Rank tertinggi</h2>
            <p class="pv-card-sub">Pilih rank terakhir musim ini</p>
          </div>
        </div>

        <input type="hidden" id="rankCategory">

        <div class="pv-rank-scroll">
          <?php $__currentLoopData = $ranks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rank): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <button type="button" class="pv-rank-pill" data-rank="<?php echo e($rank['rank_name']); ?>">
            <img src="<?php echo e($rank['rank_image']); ?>" alt="<?php echo e($rank['rank_name']); ?>" loading="lazy">
            <span><?php echo e($rank['rank_name']); ?></span>
          </button>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <p class="pv-field-err" id="rankErr" style="display:none">Pilih rank terlebih dahulu.</p>

        <div class="pv-inline-fields">
          <div class="pv-field" id="tierField">
            <label for="rankTier">Tier</label>
            <select id="rankTier" name="rankTier">
              <option value="">— opsional</option>
              <option value="V">V</option>
              <option value="IV">IV</option>
              <option value="III">III</option>
              <option value="II">II</option>
              <option value="I">I</option>
            </select>
          </div>
          <div class="pv-field" id="starField" style="display:none">
            <label for="stars">Bintang</label>
            <input type="number" id="stars" name="stars" min="0" placeholder="mis. 500">
          </div>
        </div>
      </section>

      
      <section class="pv-card">
        <div class="pv-card-hd">
          <span class="pv-step">02</span>
          <div>
            <h2 class="pv-card-title">Level koleksi</h2>
            <p class="pv-card-sub">Tingkat koleksi skin akunmu</p>
          </div>
        </div>
        <div class="pv-field" style="margin-top:0">
          <select id="koleksi" name="koleksi">
            <option value="">Lewati (opsional)</option>
            <optgroup label="Kolektor Pemula">
              <option>Kolektor Pemula I</option><option>Kolektor Pemula II</option><option>Kolektor Pemula III</option>
            </optgroup>
            <optgroup label="Kolektor Ahli">
              <option>Kolektor Ahli I</option><option>Kolektor Ahli II</option><option>Kolektor Ahli III</option><option>Kolektor Ahli IV</option><option>Kolektor Ahli V</option>
            </optgroup>
            <optgroup label="Kolektor Senior">
              <option>Kolektor Senior I</option><option>Kolektor Senior II</option><option>Kolektor Senior III</option><option>Kolektor Senior IV</option><option>Kolektor Senior V</option>
            </optgroup>
            <optgroup label="Kolektor Mahir">
              <option>Kolektor Mahir I</option><option>Kolektor Mahir II</option><option>Kolektor Mahir III</option><option>Kolektor Mahir IV</option><option>Kolektor Mahir V</option>
            </optgroup>
            <optgroup label="Kolektor Terhormat">
              <option>Kolektor Terhormat I</option><option>Kolektor Terhormat II</option><option>Kolektor Terhormat III</option><option>Kolektor Terhormat IV</option><option>Kolektor Terhormat V</option>
            </optgroup>
            <optgroup label="Kolektor Ternama">
              <option>Kolektor Ternama I</option><option>Kolektor Ternama II</option><option>Kolektor Ternama III</option><option>Kolektor Ternama IV</option><option>Kolektor Ternama V</option>
            </optgroup>
            <optgroup label="Kolektor Juragan">
              <option>Kolektor Juragan</option><option>Kolektor Juragan I</option><option>Kolektor Juragan II</option><option>Kolektor Juragan III</option><option>Kolektor Juragan IV</option><option>Kolektor Juragan V</option>
            </optgroup>
            <optgroup label="Kolektor Sultan"><option>Kolektor Sultan</option></optgroup>
          </select>
        </div>
      </section>

      
      <section class="pv-card">
        <div class="pv-card-hd">
          <span class="pv-step">03</span>
          <div>
            <h2 class="pv-card-title">Statistik akun</h2>
            <p class="pv-card-sub">Data permainan keseluruhan</p>
          </div>
        </div>
        <div class="pv-stats-grid">
          <div class="pv-field pv-field-wide">
            <label for="jumlah_skin">Total skin</label>
            <input type="number" id="jumlah_skin" name="jumlah_skin" min="0" value="0" placeholder="mis. 300" required>
          </div>
          <div class="pv-field">
            <label for="winrate">Winrate (%)</label>
            <input type="number" id="winrate" name="winrate" min="0" max="100" step="0.01" value="50.0" placeholder="55.5" required>
          </div>
          <div class="pv-field">
            <label for="total_match">Total match</label>
            <input type="number" id="total_match" name="total_match" min="0" value="0" placeholder="mis. 3000" required>
          </div>
        </div>
      </section>

      <button type="button" class="pv-cta" id="predictBtn">
        <span>Hitung estimasi harga</span>
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" aria-hidden="true">
          <path d="M3 8h10M9 4l4 4-4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
      </button>
    </div>

    
    <div class="pv-result-col">

      <div class="pv-result-panel" id="resultPanel">

        
        <div id="stEmpty" class="pv-result-empty">
          <div class="pv-empty-icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
              <circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/>
            </svg>
          </div>
          <p>Lengkapi form dan tekan hitung<br>untuk melihat estimasi harga.</p>
        </div>

        
        <div id="stLoad" class="pv-result-loading" style="display:none">
          <div class="pv-loader"><div class="pv-loader-ring"></div></div>
          <p>Menganalisis…</p>
        </div>

        
        <div id="stResult" class="pv-result-data" style="display:none">
          <div class="pv-result-price-wrap">
            <p class="pv-result-label">Estimasi harga pasar</p>
            <div class="pv-result-price" id="pVal">—</div>
            <p class="pv-result-meta">Random Forest · R² 92.00%</p>
          </div>
          <div class="pv-score-list">
            <div class="pv-score-row">
              <span class="pv-score-name">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                Skor rank
              </span>
              <span class="pv-score-val" id="sRank">—</span>
            </div>
            <div class="pv-score-row">
              <span class="pv-score-name">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 14l-4-4 1.41-1.41L12 13.17l6.59-6.59L20 8l-8 8z"/></svg>
                Skor koleksi
              </span>
              <span class="pv-score-val" id="sKol">—</span>
            </div>
            <div class="pv-score-row">
              <span class="pv-score-name">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Skor winrate
              </span>
              <span class="pv-score-val" id="sWin">—</span>
            </div>
            <div class="pv-score-row">
              <span class="pv-score-name">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                Skor match
              </span>
              <span class="pv-score-val" id="sMat">—</span>
            </div>
          </div>
        </div>
      </div>

      
      <div id="stErr" class="pv-error" style="display:none">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <span id="errMsg">Terjadi kesalahan.</span>
      </div>

      
      <div class="pv-tech-card">
        <p class="pv-tech-title">Model info</p>
        <div class="pv-tech-row">
          <span class="pv-tech-key">Algoritma</span>
          <span class="pv-tech-val">Random Forest Regressor</span>
        </div>
        <div class="pv-tech-row">
          <span class="pv-tech-key">Akurasi</span>
          <span class="pv-tech-val pv-accent">92.00% R²</span>
        </div>
        <div class="pv-tech-row">
          <span class="pv-tech-key">Stack</span>
          <span class="pv-tech-val">Laravel · Python · scikit-learn</span>
        </div>
      </div>
    </div>
  </main>
</div>

<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --bg:           #f8f9fc;
  --surface:      #ffffff;
  --surface2:     #f5f7fb;
  --border:       #e5e8f0;
  --accent:       #6366f1;
  --accent-dark:  #4f46e5;
  --accent-light: #818cf8;
  --text:         #1f2937;
  --text-muted:   #6b7280;
  --text-dim:     #9ca3af;
  --danger:       #ef4444;
  --radius-sm:    10px;
  --radius:       16px;
}

.pv-root {
  background: linear-gradient(135deg, #f8f9fc 0%, #f3f4f9 100%);
  min-height: 100vh;
  font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
  color: var(--text);
}

/* HERO */
.pv-hero {
  position: relative;
  overflow: hidden;
  padding: 5rem 2rem 4rem;
  border-bottom: 1px solid var(--border);
}
.pv-hero-bg {
  position: absolute; inset: 0;
  background: linear-gradient(135deg, rgba(99,102,241,.08) 0%, rgba(139,92,246,.04) 50%, rgba(168,85,247,.06) 100%);
  pointer-events: none;
}
.pv-hero::before {
  content: '';
  position: absolute; top: -50%; right: -10%;
  width: 500px; height: 500px;
  background: radial-gradient(circle, rgba(99,102,241,.1) 0%, transparent 70%);
  border-radius: 50%; pointer-events: none;
}
.pv-hero-inner { max-width: 860px; margin: 0 auto; position: relative; z-index: 1; }

.pv-kicker {
  font-size: 12px; letter-spacing: .08em; color: var(--accent);
  font-weight: 600; margin-bottom: 1.5rem; display: inline-block;
  padding: .4rem .875rem;
  background: rgba(99,102,241,.1); border-radius: 100px;
  border: 1px solid rgba(99,102,241,.2);
}
.pv-title {
  font-size: clamp(2.6rem, 6vw, 4rem); font-weight: 800;
  line-height: 1.1; letter-spacing: -.02em; margin-bottom: 1.5rem;
}
.pv-gradient-text {
  background: linear-gradient(135deg, var(--accent) 0%, #8b5cf6 100%);
  -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
}
.pv-desc {
  font-size: 16px; color: var(--text-muted); line-height: 1.8;
  max-width: 52ch; margin-bottom: 2rem;
}
.pv-badge-row { display: flex; gap: .75rem; flex-wrap: wrap; align-items: center; }
.pv-badge {
  font-size: 13px; padding: .5rem 1rem;
  border: 1px solid var(--border); border-radius: 100px;
  color: var(--text-muted); font-weight: 500;
  background: rgba(99,102,241,.05);
  display: inline-flex; align-items: center; gap: .5rem;
  transition: all .2s;
}
.pv-badge:hover { border-color: var(--accent); color: var(--accent); background: rgba(99,102,241,.12); transform: translateY(-2px); }

/* LAYOUT */
.pv-main {
  max-width: 860px; margin: 0 auto;
  padding: 3rem 2rem 4rem;
  display: grid; grid-template-columns: 1fr 320px;
  gap: 2.5rem; align-items: start;
}
@media (max-width: 720px) {
  .pv-hero { padding: 3.5rem 1.5rem 2.5rem; }
  .pv-main { grid-template-columns: 1fr; gap: 1.5rem; padding: 2rem 1.5rem 3rem; }
  .pv-stats-grid { grid-template-columns: 1fr; }
}

/* CARDS */
.pv-card {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: var(--radius); padding: 2rem; margin-bottom: 1.5rem;
  box-shadow: 0 2px 8px rgba(0,0,0,.04);
  transition: border-color .2s, box-shadow .2s, transform .2s;
}
.pv-card:hover { border-color: rgba(99,102,241,.3); box-shadow: 0 12px 24px rgba(99,102,241,.1); transform: translateY(-2px); }

.pv-card-hd { display: flex; align-items: flex-start; gap: 1rem; margin-bottom: 1.75rem; }
.pv-step {
  font-size: 11px; font-weight: 700; letter-spacing: .06em;
  color: var(--accent); background: rgba(99,102,241,.1);
  border: 1px solid rgba(99,102,241,.2); border-radius: 8px;
  padding: .375rem .625rem; flex-shrink: 0; margin-top: 2px;
  font-family: 'JetBrains Mono', monospace;
}
.pv-card-title { font-size: 16px; font-weight: 700; margin-bottom: .4rem; }
.pv-card-sub { font-size: 13px; color: var(--text-muted); }

/* RANK GRID */
.pv-rank-scroll {
  display: grid; grid-template-columns: repeat(5, 1fr);
  gap: .75rem; margin-bottom: 1rem;
}
@media (max-width: 480px) { .pv-rank-scroll { grid-template-columns: repeat(4, 1fr); } }

.pv-rank-pill {
  display: flex; flex-direction: column; align-items: center;
  gap: .5rem; padding: .875rem .5rem;
  background: var(--surface2); border: 2px solid var(--border);
  border-radius: var(--radius-sm); cursor: pointer;
  transition: all .2s; text-align: center;
  font-family: inherit; font-size: inherit; color: inherit;
  appearance: none; -webkit-appearance: none;
}
.pv-rank-pill:hover { border-color: var(--accent-light); background: rgba(99,102,241,.05); transform: translateY(-4px); box-shadow: 0 8px 16px rgba(99,102,241,.15); }
.pv-rank-pill.active { border-color: var(--accent); background: rgba(99,102,241,.1); box-shadow: 0 8px 20px rgba(99,102,241,.2); transform: translateY(-4px); }
.pv-rank-pill img { width: 42px; height: 42px; object-fit: contain; pointer-events: none; }
.pv-rank-pill span { font-size: 10px; color: var(--text-dim); font-weight: 600; line-height: 1.2; }
.pv-rank-pill.active span { color: var(--accent); font-weight: 700; }

/* FORM */
.pv-field-err { font-size: 13px; color: var(--danger); margin-top: .5rem; font-weight: 500; }
.pv-inline-fields { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.pv-stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.pv-field-wide { grid-column: 1 / -1; }
.pv-field { display: flex; flex-direction: column; gap: .5rem; margin-top: 1rem; }
.pv-field label { font-size: 13px; font-weight: 600; color: var(--text); }

select, input[type=number] {
  width: 100%; padding: .75rem 1rem;
  background: var(--surface2); border: 1.5px solid var(--border);
  border-radius: var(--radius-sm); color: var(--text);
  font-size: 14px; font-weight: 500; font-family: inherit;
  transition: border-color .2s, box-shadow .2s; appearance: none; -webkit-appearance: none;
}
select {
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2.5'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E");
  background-repeat: no-repeat; background-position: right 1rem center; padding-right: 2.75rem;
}
select:focus, input:focus { outline: none; border-color: var(--accent); box-shadow: 0 0 0 3px rgba(99,102,241,.1); }
select option { background: var(--surface); }

/* CTA */
.pv-cta {
  width: 100%; margin-top: 1.75rem; padding: 1rem 1.75rem;
  background: linear-gradient(135deg, var(--accent) 0%, #8b5cf6 100%);
  color: #fff; border: none; border-radius: var(--radius-sm);
  font-size: 15px; font-weight: 700; font-family: inherit; cursor: pointer;
  display: flex; align-items: center; justify-content: center; gap: .625rem;
  box-shadow: 0 4px 16px rgba(99,102,241,.3);
  transition: transform .2s, box-shadow .2s, opacity .2s;
  appearance: none; -webkit-appearance: none;
}
.pv-cta:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(99,102,241,.4); }
.pv-cta:active { transform: scale(.98); }

/* RESULT PANEL */
.pv-result-panel {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: var(--radius); overflow: hidden; margin-bottom: 1.5rem;
  box-shadow: 0 2px 8px rgba(0,0,0,.04);
}
.pv-result-empty {
  padding: 4rem 1.5rem; text-align: center; color: var(--text-dim);
  display: flex; flex-direction: column; align-items: center; justify-content: center;
}
.pv-empty-icon {
  width: 64px; height: 64px; border: 2px solid var(--border); border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  margin: 0 auto 1.5rem; background: var(--surface2);
}
.pv-result-empty p { font-size: 14px; line-height: 1.7; color: var(--text-muted); }

.pv-result-loading {
  padding: 3.5rem 1.5rem; text-align: center; color: var(--text-muted);
  display: flex; flex-direction: column; align-items: center; justify-content: center;
}
.pv-loader { width: 44px; height: 44px; margin: 0 auto 1.25rem; }
.pv-loader-ring {
  width: 100%; height: 100%;
  border: 3px solid var(--border); border-top-color: var(--accent);
  border-radius: 50%; animation: pvspin .8s linear infinite;
}
@keyframes pvspin { to { transform: rotate(360deg); } }
.pv-result-loading p { font-size: 14px; font-weight: 500; }

.pv-result-data { animation: pvfadein .3s ease; }
@keyframes pvfadein { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }

.pv-result-price-wrap {
  padding: 2rem 1.5rem;
  background: linear-gradient(135deg, rgba(99,102,241,.05) 0%, rgba(139,92,246,.05) 100%);
  border-bottom: 1px solid var(--border);
}
.pv-result-label { font-size: 11px; font-weight: 700; letter-spacing: .1em; color: var(--text-dim); text-transform: uppercase; margin-bottom: .75rem; }
.pv-result-price {
  font-size: 2.8rem; font-weight: 800; letter-spacing: -.03em;
  background: linear-gradient(135deg, var(--accent) 0%, #8b5cf6 100%);
  -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
  line-height: 1; margin-bottom: .75rem;
}
.pv-result-meta { font-size: 12px; color: var(--text-dim); font-weight: 500; }

.pv-score-list { padding: 0; }
.pv-score-row {
  display: flex; align-items: center; justify-content: space-between;
  padding: 1rem 1.5rem; border-bottom: 1px solid var(--border);
  transition: background .15s;
}
.pv-score-row:last-child { border-bottom: none; }
.pv-score-row:hover { background: rgba(99,102,241,.04); }
.pv-score-name { display: flex; align-items: center; gap: .625rem; font-size: 14px; color: var(--text-muted); font-weight: 500; }
.pv-score-name svg { color: var(--accent); flex-shrink: 0; }
.pv-score-val { font-size: 16px; font-weight: 700; color: var(--accent); font-family: 'JetBrains Mono', ui-monospace, monospace; }

/* ERROR */
.pv-error {
  display: flex; gap: .75rem; align-items: flex-start;
  padding: 1rem 1.25rem;
  background: rgba(239,68,68,.08); border: 1.5px solid rgba(239,68,68,.3);
  border-radius: var(--radius-sm); font-size: 14px; color: var(--danger);
  margin-bottom: 1.5rem; font-weight: 500;
}
.pv-error svg { flex-shrink: 0; margin-top: 2px; }

/* TECH CARD */
.pv-tech-card {
  background: var(--surface); border: 1px solid var(--border);
  border-radius: var(--radius); padding: 1.5rem;
  box-shadow: 0 2px 8px rgba(0,0,0,.04);
  transition: border-color .2s, box-shadow .2s, transform .2s;
}
.pv-tech-card:hover { border-color: rgba(99,102,241,.3); box-shadow: 0 8px 16px rgba(99,102,241,.1); transform: translateY(-2px); }
.pv-tech-title { font-size: 11px; font-weight: 700; letter-spacing: .1em; color: var(--text-dim); text-transform: uppercase; margin-bottom: 1.25rem; }
.pv-tech-row { display: flex; justify-content: space-between; align-items: baseline; font-size: 13px; padding: .75rem 0; border-bottom: 1px solid var(--border); gap: 1rem; }
.pv-tech-row:last-child { border-bottom: none; }
.pv-tech-key { color: var(--text-muted); font-weight: 500; flex-shrink: 0; }
.pv-tech-val { color: var(--text); text-align: right; font-size: 12px; font-weight: 600; }
.pv-accent { background: linear-gradient(135deg, var(--accent) 0%, #8b5cf6 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const mythicRanks = ['Mythic', 'Mythical Honor', 'Mythical Glory', 'Mythical Immortal'];

  const rankScrollContainer = document.querySelector('.pv-rank-scroll');
  const rankTierSelect      = document.getElementById('rankTier');
  const tierField           = document.getElementById('tierField');
  const starField           = document.getElementById('starField');
  const rankErr             = document.getElementById('rankErr');
  const rankCategory        = document.getElementById('rankCategory');

  // ── Rank pill selection ──────────────────────
  if (rankScrollContainer) {
    rankScrollContainer.addEventListener('click', function (e) {
      const pill = e.target.closest('.pv-rank-pill');
      if (!pill) return;

      rankScrollContainer.querySelectorAll('.pv-rank-pill').forEach(p => p.classList.remove('active'));
      pill.classList.add('active');
      rankCategory.value = pill.dataset.rank;
      rankErr.style.display = 'none';

      const isMythic = mythicRanks.includes(pill.dataset.rank);
      if (isMythic) {
        tierField.style.display = 'none';
        rankTierSelect.disabled = true;
        rankTierSelect.value    = '';
        starField.style.display = 'flex';
      } else {
        starField.style.display = 'none';
        tierField.style.display = 'flex';
        rankTierSelect.disabled = false;
      }
    });
  }

  // ── State helper ─────────────────────────────
  function setState(id) {
    document.getElementById('stEmpty').style.display  = id === 'stEmpty'  ? 'flex'  : 'none';
    document.getElementById('stLoad').style.display   = id === 'stLoad'   ? 'flex'  : 'none';
    document.getElementById('stResult').style.display = id === 'stResult' ? 'block' : 'none';
  }

  // ── Animate price counter ────────────────────
  function animatePrice(finalPrice) {
    const priceEl  = document.getElementById('pVal');
    const numPrice = parseInt(finalPrice.replace(/[^0-9]/g, ''), 10);
    if (!numPrice) { priceEl.textContent = finalPrice; return; }

    let current = 0;
    const increment = Math.ceil(numPrice / 30);
    const interval  = setInterval(() => {
      current += increment;
      if (current >= numPrice) {
        priceEl.textContent = finalPrice;
        clearInterval(interval);
      } else {
        priceEl.textContent = 'Rp ' + current.toLocaleString('id-ID');
      }
    }, 30);
  }

  // ── Predict button ───────────────────────────
  document.getElementById('predictBtn').addEventListener('click', async function () {
    const active = document.querySelector('.pv-rank-pill.active');
    const errBar = document.getElementById('stErr');
    errBar.style.display = 'none';

    if (!active) {
      rankErr.style.display = 'block';
      return;
    }

    let rankStr = active.dataset.rank;
    const tier  = rankTierSelect.value;
    const stars = document.getElementById('stars')?.value;
    if (tier)  rankStr += ' ' + tier;
    else if (stars) rankStr += ' (' + stars + ' Bintang)';

    setState('stLoad');

    const body = {
      rank:        rankStr,
      koleksi:     document.getElementById('koleksi').value,
      jumlah_skin: document.getElementById('jumlah_skin').value,
      winrate:     document.getElementById('winrate').value,
      total_match: document.getElementById('total_match').value,
    };

    try {
      const res    = await fetch('<?php echo e(route("prediction.predict")); ?>', {
        method:  'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>' },
        body:    JSON.stringify(body)
      });
      const result = await res.json();

      if (result.success) {
        animatePrice(result.formatted_price);
        const sc = result.calculated_scores || {};
        document.getElementById('sRank').textContent = sc.score_rank        ?? '—';
        document.getElementById('sKol').textContent  = sc.score_koleksi     ?? '—';
        document.getElementById('sWin').textContent  = sc.score_winrate     ?? '—';
        document.getElementById('sMat').textContent  = sc.score_total_match ?? '—';
        setState('stResult');
        document.getElementById('stResult').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      } else {
        setState('stEmpty');
        document.getElementById('errMsg').textContent = result.error || 'Prediksi gagal.';
        errBar.style.display = 'flex';
      }
    } catch (e) {
      setState('stEmpty');
      document.getElementById('errMsg').textContent = 'Gagal terhubung ke server: ' + e.message;
      errBar.style.display = 'flex';
    }
  });
});
</script>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\src\xampp\htdocs\compro\Comput\resources\views/prediction/index.blade.php ENDPATH**/ ?>