<style>
  .eq-about-page { background: var(--eq-cream, #f7f2e9); }
  .eq-about-page * { box-sizing: border-box; }
  .eq-about-page main { color: var(--eq-charcoal); }
  .eq-about-hero { padding: clamp(2rem, 4vw, 3.25rem) 0; background: var(--eq-navy); color: #fff; text-align: left; }
  .eq-about-hero__inner { max-width: 1000px; }
  .eq-about-kicker { display: block; margin-bottom: .55rem; color: #e4ba6e; font-size: .8rem; font-weight: 700; letter-spacing: .13em; text-transform: uppercase; }
  .eq-about-hero h1 { max-width: 780px; margin: 0; color: #fff; font: 500 clamp(2.2rem, 4.4vw, 3.6rem)/1.15 var(--font-display); }
  .eq-about-hero__lead { max-width: 740px; margin: .85rem 0 0; color: #e6eeed; font-size: 1.1rem; line-height: 1.7; }
  .eq-about-quick { display: flex; flex-wrap: wrap; gap: .5rem; margin-top: 1.25rem; }
  .eq-about-quick a { display: inline-flex; align-items: center; justify-content: center; min-height: 2.45rem; padding: .4rem .9rem; border: 1px solid rgba(255,255,255,.38); border-radius: 999px; color: #fff; font-size: .9rem; font-weight: 600; text-decoration: none; }
  .eq-about-quick a:hover, .eq-about-quick a:focus-visible { background: #fff; color: var(--eq-navy); }
  .eq-about-section { padding: clamp(2rem, 4vw, 3.2rem) 0; scroll-margin-top: 90px; }
  .eq-about-section--tint { background: #f0ede5; }
  .eq-about-head { display: flex; align-items: end; justify-content: space-between; flex-wrap: wrap; gap: .75rem; margin-bottom: 1.15rem; }
  .eq-about-head span { display: block; margin-bottom: .35rem; color: var(--eq-gold-dark); font-size: .8rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
  .eq-about-head h2 { margin: 0; color: var(--eq-navy); font: 500 clamp(1.75rem, 2.7vw, 2.25rem)/1.2 var(--font-display); }
  .eq-about-head a, .eq-about-link { color: var(--eq-navy); font-size: .94rem; font-weight: 600; text-underline-offset: 3px; }
  .eq-about-intro { max-width: 850px; margin: 0 0 1.2rem; color: var(--eq-charcoal); font-size: 1.08rem; line-height: 1.7; }
  .eq-about-values { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .85rem; }
  .eq-about-value { min-width: 0; padding: 1.15rem; border: 1px solid var(--eq-line); border-radius: 10px; background: #fff; }
  .eq-about-value h3 { margin: 0 0 .4rem; color: var(--eq-navy); font: 600 1.2rem/1.3 var(--font-display); }
  .eq-about-value p { margin: 0; color: var(--eq-charcoal-soft); font-size: 1rem; line-height: 1.6; }
  .eq-about-brands { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .85rem; }
  .eq-about-brand { display: flex; flex-direction: column; min-width: 0; padding: 1.35rem; border: 1px solid var(--eq-line); border-radius: 10px; background: #fff; }
  .eq-about-brand__status { align-self: flex-start; margin-bottom: .5rem; color: var(--eq-gold-dark); font-size: .78rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
  .eq-about-brand h3 { margin: 0 0 .4rem; color: var(--eq-navy); font: 600 1.5rem/1.25 var(--font-display); }
  .eq-about-brand p { flex: 1; margin: 0 0 .85rem; color: var(--eq-charcoal-soft); font-size: 1rem; line-height: 1.6; }
  .eq-about-brand a { align-self: flex-start; }
  .eq-about-contact { display: grid; grid-template-columns: minmax(0, .85fr) minmax(0, 1.15fr); gap: 1rem; align-items: start; }
  .eq-about-contact-card, .eq-about-form-card { min-width: 0; padding: clamp(1.1rem, 2.4vw, 1.5rem); border: 1px solid var(--eq-line); border-radius: 10px; background: #fff; }
  .eq-about-contact-card h3, .eq-about-form-card h3 { margin: 0 0 .5rem; color: var(--eq-navy); font: 600 1.45rem/1.25 var(--font-display); }
  .eq-about-contact-card > p, .eq-about-form-card > p { margin: 0 0 1rem; color: var(--eq-charcoal-soft); font-size: 1rem; line-height: 1.6; }
  .eq-about-contact-options { display: grid; gap: .55rem; }
  .eq-about-contact-option { min-width: 0; padding: .75rem .9rem; border: 1px solid var(--eq-line); border-radius: 8px; background: #faf9f6; }
  .eq-about-contact-option strong { display: block; margin-bottom: .12rem; color: var(--eq-navy); font-size: .9rem; }
  .eq-about-contact-option a { color: var(--eq-charcoal); font-size: 1rem; font-weight: 600; overflow-wrap: anywhere; text-underline-offset: 2px; }
  .eq-about-contact-option span { display: block; margin-top: .15rem; color: var(--eq-charcoal-soft); font-size: .9rem; line-height: 1.45; }
  .eq-about-form-row { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: .75rem; }
  .eq-about-field { display: grid; gap: .3rem; margin-bottom: .8rem; }
  .eq-about-field label { color: var(--eq-charcoal); font-size: .95rem; font-weight: 600; }
  .eq-about-field input, .eq-about-field select, .eq-about-field textarea { width: 100%; min-width: 0; padding: .65rem .75rem; border: 1px solid var(--eq-line); border-radius: 7px; background: #fff; color: var(--eq-charcoal); font: inherit; font-size: 1rem; }
  .eq-about-field textarea { min-height: 6rem; resize: vertical; }
  .eq-about-field input:focus-visible, .eq-about-field select:focus-visible, .eq-about-field textarea:focus-visible { outline: 2px solid var(--eq-gold-dark); outline-offset: 1px; }
  .eq-about-submit { min-height: 2.75rem; }
  .eq-about-faq-list { display: grid; gap: .55rem; max-width: 980px; }
  .eq-about-faq { padding: 0 1rem; border: 1px solid var(--eq-line); border-radius: 8px; background: #fff; }
  .eq-about-faq summary { padding: .9rem 0; color: var(--eq-navy); font-size: 1.05rem; font-weight: 600; line-height: 1.4; cursor: pointer; }
  .eq-about-faq summary:focus-visible { outline: 2px solid var(--eq-gold-dark); outline-offset: 2px; }
  .eq-about-faq p { margin: 0 0 .95rem; color: var(--eq-charcoal-soft); font-size: 1rem; line-height: 1.65; }
  .eq-about-faq a { color: var(--eq-navy); text-underline-offset: 2px; }
  @media (max-width: 900px) {
    .eq-about-contact { grid-template-columns: minmax(0, 1fr); }
  }
  @media (max-width: 768px) {
    .eq-about-hero { padding: 1.8rem 0 1.55rem; }
    .eq-about-hero h1 { font-size: clamp(1.9rem, 7vw, 2.35rem); }
    .eq-about-hero__lead { font-size: 1rem; line-height: 1.6; }
    .eq-about-quick { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .eq-about-quick a { min-width: 0; padding: .4rem .55rem; font-size: .88rem; }
    .eq-about-section { padding: 1.65rem 0; }
    .eq-about-values, .eq-about-brands { grid-template-columns: minmax(0, 1fr); gap: .65rem; }
    .eq-about-value, .eq-about-brand { padding: 1rem; }
    .eq-about-intro { font-size: 1rem; line-height: 1.6; }
  }
  @media (max-width: 480px) {
    .eq-about-hero { padding: 1.5rem 0 1.3rem; }
    .eq-about-section { padding: 1.4rem 0; }
    .eq-about-head h2 { font-size: 1.7rem; }
    .eq-about-value p, .eq-about-brand p, .eq-about-faq p { font-size: .98rem; }
    .eq-about-form-row { grid-template-columns: minmax(0, 1fr); gap: 0; }
    .eq-about-contact-card, .eq-about-form-card { padding: 1rem; }
  }
</style>
