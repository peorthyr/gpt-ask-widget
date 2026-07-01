<!DOCTYPE html>
<html lang="it">
<head>
    <title>AI Ask Widget — Il bottone "chiedilo alla tua AI" per il tuo sito · Matteo Bononi</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Widget open-source gratuito: i tuoi visitatori fanno una domanda sulla pagina e questa si apre già pronta nella loro AI — ChatGPT, Perplexity, Google AI Mode, Grok o Claude. Una riga di codice, zero dati raccolti.">

    <link rel="canonical" href="https://www.matteobononi.it/tools/gpt-ask/" />
    <link rel="alternate" hreflang="it" href="https://www.matteobononi.it/tools/gpt-ask/" />
    <link rel="alternate" hreflang="en" href="https://www.matteobononi.it/tools/gpt-ask/en/" />
    <link rel="alternate" hreflang="x-default" href="https://www.matteobononi.it/tools/gpt-ask/en/" />

    <meta property="og:type" content="website" />
    <meta property="og:title" content="AI Ask Widget — Il bottone «chiedilo alla tua AI» per il tuo sito" />
    <meta property="og:description" content="I tuoi visitatori hanno già un'AI di fiducia. Questo widget gratuito e open-source gliela fa usare sui tuoi contenuti: domanda + URL della pagina, in un click." />
    <meta property="og:url" content="https://www.matteobononi.it/tools/gpt-ask/" />
    <meta property="og:site_name" content="Matteo Bononi" />
    <meta property="og:locale" content="it_IT" />
    <meta property="og:locale:alternate" content="en_US" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:title" content="AI Ask Widget — Il bottone «chiedilo alla tua AI» per il tuo sito" />
    <meta name="twitter:description" content="Widget open-source gratuito: domanda del visitatore + URL della pagina, aperti nella sua AI preferita. Una riga di codice, zero dati raccolti." />

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "SoftwareApplication",
      "name": "AI Ask Widget",
      "applicationCategory": "DeveloperApplication",
      "operatingSystem": "Web",
      "url": "https://www.matteobononi.it/tools/gpt-ask/",
      "softwareVersion": "2.1.0",
      "offers": { "@type": "Offer", "price": "0", "priceCurrency": "EUR" },
      "author": { "@type": "Person", "name": "Matteo Bononi", "url": "https://www.matteobononi.it" },
      "description": "Widget JavaScript open-source che permette ai visitatori di un sito di fare domande sulla pagina corrente alla propria AI preferita: ChatGPT, Perplexity, Google AI Mode, Grok o Claude.",
      "license": "https://opensource.org/licenses/MIT"
    }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "AI Ask Widget è un chatbot?",
          "acceptedAnswer": { "@type": "Answer", "text": "No. Non risponde alle domande e non ha un backend: apre la domanda del visitatore, insieme all'URL della pagina, nell'AI che il visitatore già usa (ChatGPT, Perplexity, Google AI Mode, Grok o Claude). È l'AI dell'utente a rispondere, nella sua interfaccia." }
        },
        {
          "@type": "Question",
          "name": "I miei visitatori devono avere un account AI?",
          "acceptedAnswer": { "@type": "Answer", "text": "Dipende dall'AI. ChatGPT e Perplexity rispondono anche senza login. Google AI Mode funziona con un normale browser. Grok richiede un account X. Per Claude il widget copia la domanda negli appunti e apre claude.ai, pronta da incollare." }
        },
        {
          "@type": "Question",
          "name": "Che dati raccoglie il widget?",
          "acceptedAnswer": { "@type": "Answer", "text": "Nessuno. Niente cookie, niente tracciamento, niente server esterni: è JavaScript 100% client-side. L'unica cosa che 'esce' è il link che il visitatore sceglie esplicitamente di aprire verso la sua AI." }
        },
        {
          "@type": "Question",
          "name": "Migliora la SEO o la visibilità nelle AI?",
          "acceptedAnswer": { "@type": "Answer", "text": "No, e chi ti dice il contrario ti sta vendendo qualcosa. Le visite generate dall'AI su richiesta dell'utente non alimentano né gli indici di ricerca né il training dei modelli. Il widget serve a engagement e comprensione dei contenuti, non al ranking." }
        },
        {
          "@type": "Question",
          "name": "Quanto pesa e cosa serve per installarlo?",
          "acceptedAnswer": { "@type": "Answer", "text": "Circa 17KB minificato, zero dipendenze, zero configurazione obbligatoria: si installa incollando una riga di codice prima della chiusura del body. Nessuna API key, nessun backend." }
        },
        {
          "@type": "Question",
          "name": "Perché con Claude il comportamento è diverso?",
          "acceptedAnswer": { "@type": "Answer", "text": "Anthropic ha rimosso il parametro che permetteva di pre-compilare la chat via URL (ottobre 2025). Il widget quindi copia la domanda negli appunti, mostra un avviso e apre claude.ai: al visitatore basta incollare." }
        }
      ]
    }
    </script>

    <?php include("../../inc/head.tpl"); ?>
    <?php include("../../inc/schema.tpl"); ?>

    <style>
        :root {
            --gaw-purple: #b942f5;
            --gaw-purple-deep: #7928ca;
            --gaw-teal: #2dd4bf;
            --gaw-ink: #0b0b10;
            --gaw-text: rgba(255, 255, 255, 0.82);
            --gaw-text-dim: rgba(255, 255, 255, 0.55);
        }

        .wrapper:not(.post) .inner {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            width: 100%;
        }
        .wrapper:not(.post) .inner .box {
            width: 100%;
            max-width: 1100px;
        }
        .wrapper { padding: 0 !important; }

        .gaw-section { padding: 5em 1.5em; position: relative; }
        .gaw-section-tight { padding: 3.5em 1.5em; }

        /* ---------- HERO ---------- */
        #gaw-hero {
            position: relative;
            text-align: center;
            padding: 6em 1.5em 4em;
            overflow: hidden;
            background:
                radial-gradient(ellipse 60% 45% at 50% -5%, rgba(185, 66, 245, 0.28), transparent 70%),
                radial-gradient(ellipse 40% 35% at 85% 25%, rgba(45, 212, 191, 0.10), transparent 70%),
                radial-gradient(ellipse 45% 40% at 10% 40%, rgba(121, 40, 202, 0.18), transparent 70%);
        }
        #gaw-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.035) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.035) 1px, transparent 1px);
            background-size: 56px 56px;
            mask-image: radial-gradient(ellipse 70% 60% at 50% 0%, #000 30%, transparent 75%);
            -webkit-mask-image: radial-gradient(ellipse 70% 60% at 50% 0%, #000 30%, transparent 75%);
            pointer-events: none;
        }
        #gaw-hero .inner { max-width: 880px; margin: 0 auto; position: relative; }

        .gaw-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 0.6em;
            font-size: 0.8em;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--gaw-text-dim);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 999px;
            padding: 0.55em 1.3em;
            margin-bottom: 2.2em;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(8px);
        }
        .gaw-eyebrow .dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--gaw-teal);
            box-shadow: 0 0 12px var(--gaw-teal);
        }

        #gaw-hero h1 {
            font-size: clamp(2.2em, 5.5vw, 3.6em);
            line-height: 1.12;
            font-weight: 800;
            letter-spacing: -0.02em;
            margin-bottom: 0.5em;
        }
        #gaw-hero h1 em {
            font-style: normal;
            background: linear-gradient(100deg, var(--gaw-purple) 10%, #e879f9 50%, var(--gaw-teal) 95%);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        #gaw-hero .gaw-sub {
            font-size: clamp(1.05em, 2vw, 1.25em);
            color: var(--gaw-text);
            line-height: 1.7;
            max-width: 46em;
            margin: 0 auto 2.2em;
        }
        #gaw-hero .gaw-sub strong { color: #fff; }

        .gaw-ai-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.6em;
            justify-content: center;
            margin-bottom: 2.4em;
        }
        .gaw-ai-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.55em;
            font-size: 0.88em;
            color: var(--gaw-text);
            border: 1px solid rgba(255, 255, 255, 0.13);
            background: rgba(255, 255, 255, 0.04);
            border-radius: 999px;
            padding: 0.45em 1.1em;
        }
        .gaw-ai-pill .d { width: 9px; height: 9px; border-radius: 50%; }

        .gaw-cta-row {
            display: flex;
            gap: 1em;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 2.5em;
        }
        .gaw-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.6em;
            border-radius: 10px;
            padding: 0.9em 1.9em;
            font-weight: 700;
            font-size: 1em;
            text-decoration: none !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border: 0;
            cursor: pointer;
        }
        .gaw-btn-primary {
            background: linear-gradient(120deg, var(--gaw-purple), var(--gaw-purple-deep));
            color: #fff !important;
            box-shadow: 0 8px 30px rgba(185, 66, 245, 0.35);
        }
        .gaw-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 12px 40px rgba(185, 66, 245, 0.5); }
        .gaw-btn-ghost {
            background: rgba(255, 255, 255, 0.05);
            color: #fff !important;
            border: 1px solid rgba(255, 255, 255, 0.18);
        }
        .gaw-btn-ghost:hover { transform: translateY(-2px); background: rgba(255, 255, 255, 0.1); }

        .gaw-trust {
            display: flex;
            gap: 2.5em;
            justify-content: center;
            flex-wrap: wrap;
            padding-top: 2em;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 0.92em;
            color: var(--gaw-text-dim);
        }
        .gaw-trust b { color: #fff; font-weight: 700; margin-right: 0.35em; }

        /* ---------- SECTION HEADERS ---------- */
        .gaw-h2 {
            font-size: clamp(1.7em, 3.5vw, 2.4em);
            font-weight: 800;
            letter-spacing: -0.015em;
            text-align: center;
            margin-bottom: 0.5em;
            line-height: 1.2;
        }
        .gaw-h2 em {
            font-style: normal;
            color: var(--gaw-purple);
        }
        .gaw-lead {
            text-align: center;
            color: var(--gaw-text);
            font-size: 1.1em;
            line-height: 1.7;
            max-width: 44em;
            margin: 0 auto 3em;
        }

        /* ---------- WHY CARDS ---------- */
        .gaw-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(270px, 1fr));
            gap: 1.5em;
        }
        .gaw-card {
            background: linear-gradient(160deg, rgba(255,255,255,0.05), rgba(255,255,255,0.015));
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            padding: 2.2em 2em;
            transition: transform 0.3s ease, border-color 0.3s ease;
        }
        .gaw-card:hover { transform: translateY(-6px); border-color: rgba(185, 66, 245, 0.45); }
        .gaw-card .n {
            font-family: 'Courier New', monospace;
            font-size: 0.85em;
            color: var(--gaw-purple);
            letter-spacing: 0.15em;
            display: block;
            margin-bottom: 1em;
        }
        .gaw-card h3 { font-size: 1.25em; font-weight: 700; margin-bottom: 0.6em; color: #fff; }
        .gaw-card p { color: var(--gaw-text); line-height: 1.7; margin: 0; }

        /* ---------- DEMO ---------- */
        .gaw-demo {
            text-align: center;
            border: 1px dashed rgba(185, 66, 245, 0.5);
            border-radius: 18px;
            padding: 2.8em 2em;
            background: rgba(185, 66, 245, 0.06);
            max-width: 720px;
            margin: 0 auto;
        }
        .gaw-demo .big { font-size: 1.25em; color: #fff; font-weight: 700; margin-bottom: 0.6em; }
        .gaw-demo p { color: var(--gaw-text); margin-bottom: 0; }
        .gaw-demo .arrow {
            font-size: 2.2em;
            color: var(--gaw-purple);
            margin-top: 0.4em;
            animation: gaw-bounce 2s infinite;
        }
        @keyframes gaw-bounce {
            0%, 20%, 50%, 80%, 100% { transform: translateY(0); }
            40% { transform: translateY(-9px); }
            60% { transform: translateY(-4px); }
        }

        /* ---------- STEPS ---------- */
        .gaw-steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 1.5em;
            counter-reset: gawstep;
        }
        .gaw-step {
            position: relative;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 18px;
            padding: 2.4em 1.8em 1.8em;
        }
        .gaw-step::before {
            counter-increment: gawstep;
            content: counter(gawstep, decimal-leading-zero);
            position: absolute;
            top: -0.62em;
            left: 1.4em;
            font-family: 'Courier New', monospace;
            font-weight: 700;
            font-size: 1em;
            color: #fff;
            background: linear-gradient(120deg, var(--gaw-purple), var(--gaw-purple-deep));
            border-radius: 8px;
            padding: 0.15em 0.6em;
        }
        .gaw-step h4 { font-size: 1.1em; color: #fff; margin-bottom: 0.5em; }
        .gaw-step p { color: var(--gaw-text); font-size: 0.95em; line-height: 1.65; margin: 0; }

        /* ---------- DOES / DOESN'T ---------- */
        .gaw-cols {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5em;
        }
        @media (max-width: 900px) { .gaw-cols { grid-template-columns: 1fr; } }
        .gaw-col {
            border-radius: 18px;
            padding: 2.2em 2em;
            border: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.03);
        }
        .gaw-col h3 { font-size: 1.3em; margin-bottom: 1em; color: #fff; }
        .gaw-col ul { list-style: none; padding: 0; margin: 0; }
        .gaw-col li {
            padding: 0.6em 0 0.6em 2em;
            position: relative;
            color: var(--gaw-text);
            line-height: 1.6;
        }
        .gaw-col li::before { position: absolute; left: 0; font-weight: 700; }
        .gaw-col.does li::before { content: '✓'; color: #4ade80; }
        .gaw-col.doesnt li::before { content: '✗'; color: #f87171; }

        .gaw-honest {
            border-left: 3px solid var(--gaw-teal);
            background: rgba(45, 212, 191, 0.06);
            border-radius: 0 14px 14px 0;
            padding: 1.6em 2em;
            margin-top: 2em;
            color: var(--gaw-text);
            line-height: 1.75;
        }
        .gaw-honest strong { color: #fff; }

        /* ---------- CODE ---------- */
        .gaw-code {
            background: #0a0a0f;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 14px;
            max-width: 760px;
            margin: 0 auto;
            text-align: left;
            overflow: hidden;
        }
        .gaw-code-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8em 1.4em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.03);
        }
        .gaw-code-head .lbl {
            font-size: 0.78em;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--gaw-text-dim);
        }
        .gaw-copy-btn {
            background: rgba(185, 66, 245, 0.15);
            color: var(--gaw-purple);
            border: 1px solid rgba(185, 66, 245, 0.6);
            padding: 0.4em 1.2em;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.85em;
            font-weight: 700;
            transition: all 0.2s ease;
        }
        .gaw-copy-btn:hover { background: var(--gaw-purple); color: #fff; }
        .gaw-code code {
            display: block;
            padding: 1.4em;
            color: #e2e8f0;
            font-family: 'Courier New', monospace;
            font-size: 0.92em;
            line-height: 1.8;
            overflow-x: auto;
            white-space: pre;
        }
        .gaw-code code .attr { color: var(--gaw-teal); }
        .gaw-code code .val { color: #e879f9; }

        .gaw-after-code {
            text-align: center;
            color: var(--gaw-text);
            font-size: 1.1em;
            margin-top: 1.6em;
        }
        .gaw-after-code strong { color: #fff; }

        /* ---------- OPTIONS TABLE ---------- */
        .gaw-opts {
            max-width: 820px;
            margin: 0 auto;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            overflow: hidden;
        }
        .gaw-opt {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 1em;
            padding: 1em 1.5em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.07);
            align-items: baseline;
        }
        .gaw-opt:last-child { border-bottom: 0; }
        .gaw-opt:nth-child(odd) { background: rgba(255, 255, 255, 0.02); }
        @media (max-width: 700px) { .gaw-opt { grid-template-columns: 1fr; gap: 0.2em; } }
        .gaw-opt code {
            font-family: 'Courier New', monospace;
            color: var(--gaw-teal);
            font-size: 0.92em;
        }
        .gaw-opt span { color: var(--gaw-text); font-size: 0.95em; line-height: 1.6; }

        /* ---------- FAQ ---------- */
        .gaw-faq { max-width: 780px; margin: 0 auto; }
        .gaw-faq details {
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 14px;
            margin-bottom: 0.8em;
            background: rgba(255, 255, 255, 0.03);
            overflow: hidden;
        }
        .gaw-faq summary {
            cursor: pointer;
            padding: 1.2em 1.5em;
            font-weight: 700;
            color: #fff;
            list-style: none;
            position: relative;
            padding-right: 3em;
        }
        .gaw-faq summary::-webkit-details-marker { display: none; }
        .gaw-faq summary::after {
            content: '+';
            position: absolute;
            right: 1.3em;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gaw-purple);
            font-size: 1.4em;
            font-weight: 400;
            transition: transform 0.2s ease;
        }
        .gaw-faq details[open] summary::after { transform: translateY(-50%) rotate(45deg); }
        .gaw-faq .a {
            padding: 0 1.5em 1.3em;
            color: var(--gaw-text);
            line-height: 1.75;
        }

        /* ---------- FINAL CTA ---------- */
        .gaw-final {
            text-align: center;
            border-radius: 22px;
            padding: 4em 2em;
            background:
                radial-gradient(ellipse 70% 90% at 50% 110%, rgba(185, 66, 245, 0.3), transparent 70%),
                rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(185, 66, 245, 0.25);
        }
        .gaw-final h2 { font-size: clamp(1.8em, 3.5vw, 2.5em); font-weight: 800; margin-bottom: 0.4em; }
        .gaw-final p { color: var(--gaw-text); font-size: 1.15em; margin-bottom: 1.8em; }
        .gaw-final .fine {
            margin-top: 2.2em;
            font-size: 0.92em;
            color: var(--gaw-text-dim);
        }
        .gaw-final .fine a { color: var(--gaw-purple); }

        .gaw-lang-switch {
            position: absolute;
            top: 1.2em;
            right: 1.5em;
            font-size: 0.85em;
            z-index: 2;
        }
        .gaw-lang-switch a {
            color: var(--gaw-text-dim);
            text-decoration: none;
            border: 1px solid rgba(255,255,255,0.15);
            border-radius: 999px;
            padding: 0.35em 1em;
        }
        .gaw-lang-switch a:hover { color: #fff; border-color: var(--gaw-purple); }

        @media (max-width: 736px) {
            #gaw-hero { padding: 4.5em 1.2em 3em; }
            .gaw-section { padding: 3.5em 1.2em; }
            .gaw-trust { gap: 1.2em; }
        }
    </style>
</head>

<body>
<?php include("../../inc/header.tpl"); ?>
<?php include("../../inc/nav.tpl"); ?>

<!-- ============ HERO ============ -->
<section id="gaw-hero" class="wrapper">
    <div class="gaw-lang-switch"><a href="en/" hreflang="en" lang="en">English</a></div>
    <div class="inner">
        <span class="gaw-eyebrow"><span class="dot"></span>Open source · Gratis · Zero dati raccolti</span>

        <h1>Ogni tuo visitatore ha già un'AI di fiducia.<br/><em>Falle leggere la tua pagina.</em></h1>

        <p class="gaw-sub">
            AI Ask Widget aggiunge al tuo sito un bottone <strong>"chiedilo alla tua AI"</strong>:
            il visitatore scrive una domanda e questa si apre già pronta nella <strong>sua</strong> AI,
            con l'URL della pagina come contesto. Niente copia-incolla, niente chatbot da addestrare,
            nessun dato che passa da te.
        </p>

        <div class="gaw-ai-row" aria-label="AI supportate">
            <span class="gaw-ai-pill"><span class="d" style="background:#10a37f"></span>ChatGPT</span>
            <span class="gaw-ai-pill"><span class="d" style="background:#20808d"></span>Perplexity</span>
            <span class="gaw-ai-pill"><span class="d" style="background:#4285f4"></span>Google AI Mode</span>
            <span class="gaw-ai-pill"><span class="d" style="background:#1da1f2"></span>Grok</span>
            <span class="gaw-ai-pill"><span class="d" style="background:#cc785c"></span>Claude</span>
        </div>

        <div class="gaw-cta-row">
            <a href="#install" class="gaw-btn gaw-btn-primary">Copia il codice — 30 secondi</a>
            <a href="#demo" class="gaw-btn gaw-btn-ghost">Provalo qui sotto ↓</a>
        </div>

        <div class="gaw-trust">
            <span><b>1</b> riga di codice</span>
            <span><b>5</b> AI supportate</span>
            <span><b>~17KB</b> zero dipendenze</span>
            <span><b>0€</b> per sempre</span>
            <span><b>0</b> cookie e tracker</span>
        </div>
    </div>
</section>

<!-- ============ WHY ============ -->
<section class="wrapper">
    <div class="inner"><div class="box gaw-section">
        <h2 class="gaw-h2">Perché la <em>loro</em> AI e non l'ennesimo chatbot?</h2>
        <p class="gaw-lead">
            Un chatbot sul tuo sito è uno sconosciuto che parte da zero. L'AI del tuo visitatore invece
            lo conosce già: sa che livello ha, che lingua parla, come vuole le spiegazioni.
            Tu devi solo mettere in contatto lei e i tuoi contenuti.
        </p>

        <div class="gaw-cards">
            <div class="gaw-card">
                <span class="n">/01</span>
                <h3>Spiegazioni su misura</h3>
                <p>"Spiegamelo come se avessi 10 anni", "adattalo al mio e-commerce", "traducimelo": ogni visitatore ottiene la versione dei tuoi contenuti che serve a lui. Senza che tu scriva una riga in più.</p>
            </div>
            <div class="gaw-card">
                <span class="n">/02</span>
                <h3>Zero attrito</h3>
                <p>Il visitatore lo farebbe comunque: seleziona, copia, apre ChatGPT, incolla, aggiunge il link. Il widget riduce cinque passaggi a uno — e la conversazione parte già con la tua pagina come contesto.</p>
            </div>
            <div class="gaw-card">
                <span class="n">/03</span>
                <h3>Zero infrastruttura</h3>
                <p>Niente API key, niente backend, niente costi per token. È un ponte, non un servizio: JavaScript client-side che compone un link. Per questo può essere gratuito per sempre.</p>
            </div>
        </div>
    </div></div>
</section>

<!-- ============ DEMO ============ -->
<section id="demo" class="wrapper">
    <div class="inner"><div class="box gaw-section-tight">
        <h2 class="gaw-h2">Non crederci: <em>provalo</em></h2>
        <p class="gaw-lead">Il widget è attivo su questa pagina, in basso al centro.</p>
        <div class="gaw-demo">
            <p class="big">Clicca il bottone qui sotto e chiedi qualcosa su questa pagina</p>
            <p>Ad esempio: "Ha senso questo widget per il mio sito?" — la tua AI riceverà la domanda e l'URL di questa landing, e potrà risponderti leggendola davvero.</p>
            <div class="arrow" aria-hidden="true">↓</div>
        </div>
        <p style="text-align:center; font-size:0.9em; color:var(--gaw-text-dim); margin-top:1.5em;">
            Non vedi il bottone? Probabilmente hai un ad-blocker aggressivo o JavaScript disabilitato.
        </p>
    </div></div>
</section>

<!-- ============ HOW ============ -->
<section class="wrapper">
    <div class="inner"><div class="box gaw-section">
        <h2 class="gaw-h2">Come funziona</h2>
        <p class="gaw-lead">Tre passaggi, nessuna magia. E ti diciamo anche dove sono i limiti.</p>

        <div class="gaw-steps">
            <div class="gaw-step">
                <h4>Il visitatore chiede</h4>
                <p>Clicca il bottone, sceglie una domanda suggerita o ne scrive una sua.</p>
            </div>
            <div class="gaw-step">
                <h4>Il widget compone il prompt</h4>
                <p>Domanda + URL della pagina (+ eventuale "persona AI" che hai configurato tu). Tutto nel browser del visitatore.</p>
            </div>
            <div class="gaw-step">
                <h4>La sua AI risponde</h4>
                <p>Si apre ChatGPT, Perplexity, Google AI Mode o Grok con la domanda già inviata. Per Claude, la domanda viene copiata pronta da incollare.</p>
            </div>
        </div>
    </div></div>
</section>

<!-- ============ DOES / DOESN'T ============ -->
<section class="wrapper">
    <div class="inner"><div class="box gaw-section">
        <h2 class="gaw-h2">Cosa fa. E cosa <em>non</em> fa.</h2>
        <p class="gaw-lead">Questa sezione esiste perché il 90% dei tool AI ti promette il contrario di quello che può mantenere.</p>

        <div class="gaw-cols">
            <div class="gaw-col does">
                <h3>✓ Cosa fa</h3>
                <ul>
                    <li>Passa la tua pagina come contesto all'AI del visitatore</li>
                    <li>Elimina il copia-incolla tra sito e AI</li>
                    <li>Suggerisce domande per abbassare la barriera del primo uso</li>
                    <li>Copia il prompt pronto per qualsiasi AI, anche via app</li>
                    <li>Si adatta a lingua (5 lingue), colore e posizione del tuo sito</li>
                    <li>Emette un evento JavaScript per misurare l'uso in GA4, se lo vuoi tu</li>
                </ul>
            </div>
            <div class="gaw-col doesnt">
                <h3>✗ Cosa non fa</h3>
                <ul>
                    <li>Non migliora il ranking: né su Google, né nelle risposte delle AI</li>
                    <li>Non risponde alle domande: risponde l'AI del visitatore</li>
                    <li>Non raccoglie dati, non imposta cookie, non chiama server</li>
                    <li>Non richiede API key, backend o configurazione</li>
                    <li>Non garantisce che l'AI legga la pagina: dipende dall'AI scelta</li>
                    <li>Non sostituisce un supporto clienti umano</li>
                </ul>
            </div>
        </div>

        <div class="gaw-honest">
            <strong>La verità scomoda, gratis:</strong> le visite che le AI fanno alla tua pagina su richiesta
            dell'utente non alimentano né gli indici di ricerca né il training dei modelli. Chi ti vende
            "visibilità AI" tramite un bottone ti sta vendendo fumo. Questo widget serve ad altro:
            far capire meglio i tuoi contenuti a chi li sta già leggendo.
        </div>
    </div></div>
</section>

<!-- ============ INSTALL ============ -->
<section id="install" class="wrapper">
    <div class="inner"><div class="box gaw-section">
        <h2 class="gaw-h2">Installazione: <em>una riga</em>, davvero</h2>
        <p class="gaw-lead">Incollala prima della chiusura di <code>&lt;/body&gt;</code>. Nessun account, nessuna API key, nessun passaggio due.</p>

        <div class="gaw-code">
            <div class="gaw-code-head">
                <span class="lbl">HTML — copia e incolla</span>
                <button class="gaw-copy-btn" onclick="gawCopy(this)">Copia codice</button>
            </div>
            <code>&lt;script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js"
        <span class="attr">data-brand</span>=<span class="val">"Chiedilo alla tua AI"</span>
        <span class="attr">data-ai</span>=<span class="val">"chatgpt,perplexity,gemini"</span>
        defer&gt;&lt;/script&gt;</code>
        </div>

        <p class="gaw-after-code"><strong>Fatto.</strong> Il widget è attivo, nella lingua del tuo sito.</p>
    </div></div>
</section>

<!-- ============ CUSTOMIZE ============ -->
<section class="wrapper">
    <div class="inner"><div class="box gaw-section-tight">
        <h2 class="gaw-h2">Personalizzazione</h2>
        <p class="gaw-lead">Tutto via attributi <code>data-*</code>, zero JavaScript da scrivere.</p>

        <div class="gaw-opts">
            <div class="gaw-opt"><code>data-ai</code><span>Quali AI mostrare: <b>chatgpt</b>, <b>perplexity</b>, <b>gemini</b> (Google AI Mode), <b>grok</b>, <b>claude</b> — una o più, separate da virgola</span></div>
            <div class="gaw-opt"><code>data-brand</code><span>Testo del bottone (es. "Chiedi all'AI", "Ask about this article")</span></div>
            <div class="gaw-opt"><code>data-language</code><span>en, it, es, fr, de — se non la imposti, usa la lingua della pagina</span></div>
            <div class="gaw-opt"><code>data-questions</code><span>Domande suggerite personalizzate (CSV o JSON)</span></div>
            <div class="gaw-opt"><code>data-context-prefix</code><span>Istruzioni premesse al prompt: dai all'AI una "persona" (es. "Rispondi come un senior developer")</span></div>
            <div class="gaw-opt"><code>data-color</code><span>Colore esadecimale senza # (default: quello della prima AI)</span></div>
            <div class="gaw-opt"><code>data-position</code><span>center, right o left</span></div>
            <div class="gaw-opt"><code>data-analytics</code><span>"true" per inviare l'evento <code>ai_ask_send</code> al dataLayer (GA4/GTM)</span></div>
        </div>

        <p style="text-align:center; margin-top:2em;">
            <a href="examples.php" style="color:var(--gaw-purple);">→ Tutti gli esempi pronti da copiare</a>
        </p>
    </div></div>
</section>

<!-- ============ FAQ ============ -->
<section class="wrapper">
    <div class="inner"><div class="box gaw-section">
        <h2 class="gaw-h2">Domande oneste, risposte oneste</h2>
        <div class="gaw-faq" style="margin-top:2.5em;">
            <details>
                <summary>È un chatbot?</summary>
                <div class="a">No. Non risponde e non ha un backend: apre la domanda del visitatore, con l'URL della pagina, nell'AI che lui già usa. Risponde la sua AI, nella sua interfaccia, con la sua cronologia e le sue preferenze.</div>
            </details>
            <details>
                <summary>I miei visitatori devono avere un account AI?</summary>
                <div class="a">Dipende dall'AI. <b>ChatGPT e Perplexity rispondono anche senza login</b> — l'abbiamo verificato. Google AI Mode funziona con un normale browser. Grok richiede un account X. Per Claude il widget copia la domanda negli appunti e apre claude.ai, pronta da incollare.</div>
            </details>
            <details>
                <summary>Che dati raccogliete?</summary>
                <div class="a">Nessuno. Niente cookie, niente fingerprint, niente server esterni: è JavaScript 100% client-side. L'unica cosa che "esce" è il link che il visitatore sceglie esplicitamente di aprire. Se vuoi misurare l'uso del widget, puoi attivare tu un evento nel <i>tuo</i> Google Analytics con <code>data-analytics="true"</code>.</div>
            </details>
            <details>
                <summary>Migliora la SEO o la "visibilità AI" del mio sito?</summary>
                <div class="a">No. Le visite che le AI fanno su richiesta dell'utente (ChatGPT-User e simili) non alimentano né gli indici di ricerca né il training dei modelli. Se vuoi lavorare sulla visibilità nelle AI servono contenuti citabili, dati strutturati e accessibilità ai crawler — un lavoro diverso. Il widget serve a engagement e comprensione, e te lo diciamo chiaramente.</div>
            </details>
            <details>
                <summary>Perché con Claude il comportamento è diverso?</summary>
                <div class="a">Anthropic ha rimosso il parametro che permetteva di pre-compilare la chat via URL (ottobre 2025). Il widget quindi copia la domanda negli appunti, avvisa il visitatore e apre claude.ai: basta incollare con Ctrl+V. Appena Anthropic ripristinerà un metodo diretto, lo adotteremo.</div>
            </details>
            <details>
                <summary>Quanto pesa? Rallenta il sito?</summary>
                <div class="a">~17KB minificato, zero dipendenze esterne, caricato con <code>defer</code>: non blocca il rendering. Per confronto: una sola foto di un tipico slider ne pesa venti volte tanto.</div>
            </details>
            <details>
                <summary>È davvero open source?</summary>
                <div class="a">Sì, licenza MIT: <a href="https://github.com/peorthyr/gpt-ask-widget" style="color:var(--gaw-purple);">codice su GitHub</a>. Puoi leggerlo, modificarlo, self-hostarlo. Il badge "Powered by" si disattiva con un attributo, senza trucchi.</div>
            </details>
        </div>
    </div></div>
</section>

<!-- ============ FINAL CTA ============ -->
<section class="wrapper">
    <div class="inner"><div class="box gaw-section-tight">
        <div class="gaw-final">
            <h2>30 secondi. 0 euro. 0 promesse gonfiate.</h2>
            <p>Se non ti convince, lo togli con la stessa riga con cui l'hai messo.</p>
            <a href="#install" class="gaw-btn gaw-btn-primary">Copia il codice</a>
            <p class="fine">
                Fatto da <a href="https://www.matteobononi.it">Matteo Bononi</a> ·
                <a href="https://github.com/peorthyr/gpt-ask-widget">GitHub</a> ·
                <a href="examples.php">Esempi</a> ·
                <a href="en/" hreflang="en" lang="en">English version</a>
            </p>
        </div>
    </div></div>
</section>

<?php include("../../inc/footer.tpl"); ?>
<?php include("../../inc/cookies.tpl"); ?>
<?php include("../../inc/scripts.tpl"); ?>

<!-- Il widget, attivo su questa pagina -->
<script src="js/ai-ask.min.js"
        data-brand="Chiedilo alla tua AI"
        data-ai="chatgpt,perplexity,gemini,grok,claude"
        data-language="it"
        data-context-prefix="[CONTESTO: questa è la landing di AI Ask Widget, un widget open-source che apre le domande dei visitatori nella loro AI preferita con l'URL della pagina come contesto. Aiuta l'utente a capire se e come usarlo sul suo sito. Rispondi in modo pratico.] "
        data-default-question="Ha senso questo widget per il mio sito?"
        data-color="b942f5"
        data-analytics="true"
        defer></script>

<script>
    function gawCopy(btn) {
        var code = btn.closest('.gaw-code').querySelector('code');
        navigator.clipboard.writeText(code.innerText).then(function() {
            var original = btn.innerHTML;
            btn.innerHTML = '✓ Copiato!';
            setTimeout(function() { btn.innerHTML = original; }, 2000);
        });
    }
</script>

</body>
</html>
