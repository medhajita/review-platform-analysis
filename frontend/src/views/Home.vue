<template>
  <div class="home">
    <section class="hero">
      <div class="hero-text">
        <p class="label-xs hero-eyebrow">◆ Review intelligence</p>
        <h1 class="hero-title">
          Read between<br/>
          <em class="hero-accent">the lines</em> of<br/>
          every review.
        </h1>
        <p class="hero-desc">
          Collect user feedback, let the AI extract sentiment, topics and scoring —
          then see your product through your users' eyes.
        </p>
        <div class="hero-actions">
          <router-link to="/register" class="cta-primary">Create an account →</router-link>
          <router-link to="/login" class="cta-ghost">I already have one</router-link>
        </div>

        <ul class="hero-meta">
          <li><span>01</span> Instant analysis</li>
          <li><span>02</span> Per-user dashboard</li>
          <li><span>03</span> Sentiment + topics</li>
        </ul>
      </div>

      <aside class="hero-card">
        <div class="preview-head">
          <span class="dot dot--r"></span>
          <span class="dot dot--y"></span>
          <span class="dot dot--g"></span>
          <span class="preview-title label-xs">review-preview</span>
        </div>
        <div class="preview-body">
          <p class="preview-quote">"Shipping is fast, support replies in minutes. The UI feels friendly — would recommend."</p>
          <div class="preview-tags">
            <span class="tag tag--pos">positive</span>
            <span class="tag">support</span>
            <span class="tag">speed</span>
            <span class="tag">ux</span>
          </div>
          <div class="preview-score">
            <div class="score-bar"><span style="width: 84%"></span></div>
            <span class="score-num">84 / 100</span>
          </div>
        </div>
      </aside>
    </section>

    <section class="features">
      <article class="feature">
        <span class="feature-num">I.</span>
        <h3 class="feature-title">Instant analysis</h3>
        <p class="feature-desc">Drop a review, get sentiment, score and topics extracted in a single request.</p>
      </article>
      <article class="feature">
        <span class="feature-num">II.</span>
        <h3 class="feature-title">Your reviews, yours only</h3>
        <p class="feature-desc">Each account sees strictly its own data — reviews, stats, history.</p>
      </article>
      <article class="feature">
        <span class="feature-num">III.</span>
        <h3 class="feature-title">Topics that matter</h3>
        <p class="feature-desc">Surface what users keep mentioning — price, support, speed, bugs.</p>
      </article>
    </section>
  </div>
</template>

<style scoped>
.home {
  display: flex;
  flex-direction: column;
  gap: 5rem;
  padding-top: 1.5rem;
}

/* ── Hero ── */
.hero {
  display: grid;
  grid-template-columns: 1.2fr 1fr;
  gap: 3rem;
  align-items: center;
}

.hero-eyebrow {
  color: var(--amber);
  margin-bottom: 1.25rem;
  display: block;
}

.hero-title {
  font-family: var(--font-display);
  font-size: clamp(2.4rem, 6.5vw, 4.2rem);
  font-weight: 500;
  line-height: 1.02;
  letter-spacing: -0.035em;
  color: var(--text-h);
}

.hero-accent {
  font-style: italic;
  font-weight: 400;
  color: var(--coral);
}

.hero-desc {
  font-size: 1rem;
  color: var(--text);
  max-width: 460px;
  line-height: 1.75;
  margin: 1.5rem 0 2rem;
}

.hero-actions {
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.cta-primary {
  display: inline-flex;
  align-items: center;
  padding: 0.85rem 1.5rem;
  background: var(--text-h);
  color: var(--bg);
  font-family: var(--font-mono);
  font-size: 0.9rem;
  font-weight: 600;
  border-radius: 999px;
  text-decoration: none;
  transition: transform 0.15s, opacity 0.15s;
}
.cta-primary:hover { opacity: 0.9; transform: translateY(-1px); }

.cta-ghost {
  display: inline-flex;
  align-items: center;
  padding: 0.85rem 1.5rem;
  color: var(--text-h);
  font-family: var(--font-mono);
  font-size: 0.9rem;
  font-weight: 500;
  border: 1px solid var(--border);
  border-radius: 999px;
  text-decoration: none;
  background: var(--surface);
  transition: border-color 0.15s, color 0.15s;
}
.cta-ghost:hover { border-color: var(--text-h); color: var(--text-h); }

.hero-meta {
  list-style: none;
  display: flex;
  flex-wrap: wrap;
  gap: 1.5rem;
  margin-top: 2.5rem;
  padding-top: 1.5rem;
  border-top: 1px dashed var(--border);
}
.hero-meta li {
  font-family: var(--font-mono);
  font-size: 0.82rem;
  color: var(--text);
  display: flex;
  align-items: baseline;
  gap: 0.45rem;
}
.hero-meta span {
  font-family: var(--font-display);
  font-style: italic;
  font-size: 0.75rem;
  color: var(--coral);
}

/* ── Hero card preview ── */
.hero-card {
  background: var(--surface);
  border-radius: var(--radius-xl);
  box-shadow: var(--shadow-lg);
  overflow: hidden;
  transform: rotate(1.2deg);
}
.preview-head {
  display: flex;
  align-items: center;
  gap: 0.4rem;
  padding: 0.85rem 1rem;
  background: var(--bg-2);
  border-bottom: 1px solid var(--border-soft);
}
.dot { width: 10px; height: 10px; border-radius: 50%; }
.dot--r { background: #e88079; }
.dot--y { background: #e8c06b; }
.dot--g { background: #8cbf8c; }
.preview-title {
  margin-left: auto;
  color: var(--text-2);
  font-size: 0.65rem;
}

.preview-body { padding: 1.75rem; display: flex; flex-direction: column; gap: 1.25rem; }
.preview-quote {
  font-family: var(--font-display);
  font-size: 1.15rem;
  font-style: italic;
  line-height: 1.5;
  color: var(--text-h);
}
.preview-tags { display: flex; flex-wrap: wrap; gap: 0.4rem; }
.tag {
  font-family: var(--font-mono);
  font-size: 0.72rem;
  padding: 0.2rem 0.6rem;
  border-radius: 999px;
  background: var(--bg-2);
  color: var(--text);
  border: 1px solid var(--border-soft);
}
.tag--pos { background: var(--green-dim); color: var(--green); border-color: transparent; }

.preview-score {
  display: flex;
  align-items: center;
  gap: 0.85rem;
  padding-top: 0.5rem;
  border-top: 1px dashed var(--border);
}
.score-bar {
  flex: 1;
  height: 6px;
  background: var(--bg-2);
  border-radius: 3px;
  overflow: hidden;
}
.score-bar span {
  display: block;
  height: 100%;
  background: linear-gradient(90deg, var(--amber), var(--coral));
  border-radius: 3px;
}
.score-num {
  font-family: var(--font-mono);
  font-size: 0.8rem;
  font-weight: 600;
  color: var(--text-h);
}

/* ── Features ── */
.features {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 1.25rem;
}
.feature {
  background: var(--surface);
  border: 1px solid var(--border-soft);
  border-radius: var(--radius-lg);
  padding: 1.75rem;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  transition: transform 0.2s, box-shadow 0.2s;
}
.feature:hover { transform: translateY(-2px); box-shadow: var(--shadow); }

.feature-num {
  font-family: var(--font-display);
  font-style: italic;
  font-size: 1.4rem;
  color: var(--coral);
  margin-bottom: 0.4rem;
}
.feature-title {
  font-size: 1.1rem;
  font-weight: 600;
  color: var(--text-h);
}
.feature-desc {
  font-size: 0.88rem;
  color: var(--text);
  line-height: 1.65;
}

@media (max-width: 840px) {
  .hero { grid-template-columns: 1fr; }
  .hero-card { transform: none; }
  .features { grid-template-columns: 1fr; }
}
</style>
