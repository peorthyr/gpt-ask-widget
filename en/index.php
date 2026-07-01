<!DOCTYPE html>
<html lang="en">
<head>
    <title>AI Ask Widget — The "ask your AI" button for your website · Matteo Bononi</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Free open-source widget: your visitors ask a question about the page and it opens ready-to-go in their own AI — ChatGPT, Perplexity, Google AI Mode, Grok or Claude. One line of code, zero data collected.">

    <link rel="canonical" href="https://www.matteobononi.it/tools/gpt-ask/en/" />
    <link rel="alternate" hreflang="it" href="https://www.matteobononi.it/tools/gpt-ask/" />
    <link rel="alternate" hreflang="en" href="https://www.matteobononi.it/tools/gpt-ask/en/" />
    <link rel="alternate" hreflang="x-default" href="https://www.matteobononi.it/tools/gpt-ask/en/" />

    <meta property="og:type" content="website" />
    <meta property="og:title" content="AI Ask Widget — The «ask your AI» button for your website" />
    <meta property="og:description" content="Your visitors already have an AI they trust. This free open-source widget lets them use it on your content: question + page URL, in one click." />
    <meta property="og:url" content="https://www.matteobononi.it/tools/gpt-ask/en/" />
    <meta property="og:site_name" content="Matteo Bononi" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:locale:alternate" content="it_IT" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:title" content="AI Ask Widget — The «ask your AI» button for your website" />
    <meta name="twitter:description" content="Free open-source widget: visitor's question + page URL, opened in their favourite AI. One line of code, zero data collected." />

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "SoftwareApplication",
      "name": "AI Ask Widget",
      "applicationCategory": "DeveloperApplication",
      "operatingSystem": "Web",
      "url": "https://www.matteobononi.it/tools/gpt-ask/en/",
      "softwareVersion": "2.1.0",
      "offers": { "@type": "Offer", "price": "0", "priceCurrency": "EUR" },
      "author": { "@type": "Person", "name": "Matteo Bononi", "url": "https://www.matteobononi.it" },
      "description": "Open-source JavaScript widget that lets website visitors ask questions about the current page to their own favourite AI: ChatGPT, Perplexity, Google AI Mode, Grok or Claude.",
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
          "name": "Is AI Ask Widget a chatbot?",
          "acceptedAnswer": { "@type": "Answer", "text": "No. It doesn't answer questions and has no backend: it opens the visitor's question, together with the page URL, in the AI the visitor already uses (ChatGPT, Perplexity, Google AI Mode, Grok or Claude). Their AI answers, in their interface." }
        },
        {
          "@type": "Question",
          "name": "Do my visitors need an AI account?",
          "acceptedAnswer": { "@type": "Answer", "text": "It depends on the AI. ChatGPT and Perplexity answer even without login. Google AI Mode works in a regular browser. Grok requires an X account. For Claude, the widget copies the question to the clipboard and opens claude.ai, ready to paste." }
        },
        {
          "@type": "Question",
          "name": "What data does the widget collect?",
          "acceptedAnswer": { "@type": "Answer", "text": "None. No cookies, no tracking, no external servers: it's 100% client-side JavaScript. The only thing that 'leaves' is the link the visitor explicitly chooses to open towards their AI." }
        },
        {
          "@type": "Question",
          "name": "Does it improve SEO or AI visibility?",
          "acceptedAnswer": { "@type": "Answer", "text": "No, and anyone telling you otherwise is selling you something. User-triggered AI visits feed neither search indexes nor model training. The widget is about engagement and content comprehension, not rankings." }
        },
        {
          "@type": "Question",
          "name": "How heavy is it and what does installation require?",
          "acceptedAnswer": { "@type": "Answer", "text": "About 17KB minified, zero dependencies, zero mandatory configuration: paste one line of code before the closing body tag. No API keys, no backend." }
        },
        {
          "@type": "Question",
          "name": "Why does Claude behave differently?",
          "acceptedAnswer": { "@type": "Answer", "text": "Anthropic removed the URL parameter that allowed pre-filling the chat (October 2025). So the widget copies the question to the clipboard, shows a notice and opens claude.ai: the visitor just pastes it." }
        }
      ]
    }
    </script>

    <?php include("../../../inc/head.tpl"); ?>
    <?php include("../../../inc/schema.tpl"); ?>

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
<?php include("../../../inc/header.tpl"); ?>
<?php include("../../../inc/nav.tpl"); ?>

<!-- ============ HERO ============ -->
<section id="gaw-hero" class="wrapper">
    <div class="gaw-lang-switch"><a href="../" hreflang="it" lang="it">Italiano</a></div>
    <div class="inner">
        <span class="gaw-eyebrow"><span class="dot"></span>Open source · Free · Zero data collected</span>

        <h1>Every visitor already has an AI they trust.<br/><em>Let it read your page.</em></h1>

        <p class="gaw-sub">
            AI Ask Widget adds an <strong>"ask your AI"</strong> button to your site:
            visitors type a question and it opens ready-to-go in <strong>their</strong> AI,
            with your page URL as context. No copy-pasting, no chatbot to train,
            no data passing through you.
        </p>

        <div class="gaw-ai-row" aria-label="Supported AIs">
            <span class="gaw-ai-pill"><span class="d" style="background:#10a37f"></span>ChatGPT</span>
            <span class="gaw-ai-pill"><span class="d" style="background:#20808d"></span>Perplexity</span>
            <span class="gaw-ai-pill"><span class="d" style="background:#4285f4"></span>Google AI Mode</span>
            <span class="gaw-ai-pill"><span class="d" style="background:#1da1f2"></span>Grok</span>
            <span class="gaw-ai-pill"><span class="d" style="background:#cc785c"></span>Claude</span>
        </div>

        <div class="gaw-cta-row">
            <a href="#install" class="gaw-btn gaw-btn-primary">Copy the code — 30 seconds</a>
            <a href="#demo" class="gaw-btn gaw-btn-ghost">Try it below ↓</a>
        </div>

        <div class="gaw-trust">
            <span><b>1</b> line of code</span>
            <span><b>5</b> AIs supported</span>
            <span><b>~17KB</b> zero dependencies</span>
            <span><b>$0</b> forever</span>
            <span><b>0</b> cookies &amp; trackers</span>
        </div>
    </div>
</section>

<!-- ============ WHY ============ -->
<section class="wrapper">
    <div class="inner"><div class="box gaw-section">
        <h2 class="gaw-h2">Why <em>their</em> AI, not yet another chatbot?</h2>
        <p class="gaw-lead">
            A chatbot on your site is a stranger starting from zero. Your visitor's AI already knows them:
            their level, their language, how they like things explained.
            All you have to do is introduce it to your content.
        </p>

        <div class="gaw-cards">
            <div class="gaw-card">
                <span class="n">/01</span>
                <h3>Explanations that fit</h3>
                <p>"Explain it like I'm 10", "adapt this to my online store", "translate it": every visitor gets the version of your content they actually need. Without you writing a single extra line.</p>
            </div>
            <div class="gaw-card">
                <span class="n">/02</span>
                <h3>Zero friction</h3>
                <p>Your visitors would do it anyway: select, copy, open ChatGPT, paste, add the link. The widget turns five steps into one — and the conversation starts with your page as context.</p>
            </div>
            <div class="gaw-card">
                <span class="n">/03</span>
                <h3>Zero infrastructure</h3>
                <p>No API keys, no backend, no token bills. It's a bridge, not a service: client-side JavaScript composing a link. That's why it can stay free forever.</p>
            </div>
        </div>
    </div></div>
</section>

<!-- ============ DEMO ============ -->
<section id="demo" class="wrapper">
    <div class="inner"><div class="box gaw-section-tight">
        <h2 class="gaw-h2">Don't take our word for it: <em>try it</em></h2>
        <p class="gaw-lead">The widget is live on this page, bottom centre.</p>
        <div class="gaw-demo">
            <p class="big">Click the button below and ask anything about this page</p>
            <p>For example: "Does this widget make sense for my site?" — your AI will get the question plus this page's URL, and can answer by actually reading it.</p>
            <div class="arrow" aria-hidden="true">↓</div>
        </div>
        <p style="text-align:center; font-size:0.9em; color:var(--gaw-text-dim); margin-top:1.5em;">
            Can't see the button? You probably have an aggressive ad-blocker or JavaScript disabled.
        </p>
    </div></div>
</section>

<!-- ============ HOW ============ -->
<section class="wrapper">
    <div class="inner"><div class="box gaw-section">
        <h2 class="gaw-h2">How it works</h2>
        <p class="gaw-lead">Three steps, no magic. And we'll tell you where the limits are, too.</p>

        <div class="gaw-steps">
            <div class="gaw-step">
                <h4>The visitor asks</h4>
                <p>They click the button, pick a suggested question or write their own.</p>
            </div>
            <div class="gaw-step">
                <h4>The widget composes the prompt</h4>
                <p>Question + page URL (+ the optional "AI persona" you configured). All inside the visitor's browser.</p>
            </div>
            <div class="gaw-step">
                <h4>Their AI answers</h4>
                <p>ChatGPT, Perplexity, Google AI Mode or Grok opens with the question already sent. For Claude, the question is copied ready to paste.</p>
            </div>
        </div>
    </div></div>
</section>

<!-- ============ DOES / DOESN'T ============ -->
<section class="wrapper">
    <div class="inner"><div class="box gaw-section">
        <h2 class="gaw-h2">What it does. And what it <em>doesn't</em>.</h2>
        <p class="gaw-lead">This section exists because 90% of AI tools promise the opposite of what they can deliver.</p>

        <div class="gaw-cols">
            <div class="gaw-col does">
                <h3>✓ What it does</h3>
                <ul>
                    <li>Passes your page as context to the visitor's AI</li>
                    <li>Kills the copy-paste dance between site and AI</li>
                    <li>Suggests questions to lower the first-use barrier</li>
                    <li>Copies a ready-made prompt for any AI, even mobile apps</li>
                    <li>Adapts to your site's language (5 languages), colour and position</li>
                    <li>Fires a JavaScript event so you can measure usage in GA4 — if you choose to</li>
                </ul>
            </div>
            <div class="gaw-col doesnt">
                <h3>✗ What it doesn't do</h3>
                <ul>
                    <li>Doesn't improve rankings: not on Google, not in AI answers</li>
                    <li>Doesn't answer questions: the visitor's AI does</li>
                    <li>Doesn't collect data, set cookies or call servers</li>
                    <li>Doesn't need API keys, backends or configuration</li>
                    <li>Doesn't guarantee the AI reads the page: depends on the AI chosen</li>
                    <li>Doesn't replace human customer support</li>
                </ul>
            </div>
        </div>

        <div class="gaw-honest">
            <strong>The uncomfortable truth, free of charge:</strong> AI visits to your page triggered by a user
            feed neither search indexes nor model training. Anyone selling you "AI visibility" through a button
            is selling smoke. This widget is for something else: helping people who are already reading
            your content understand it better.
        </div>
    </div></div>
</section>

<!-- ============ INSTALL ============ -->
<section id="install" class="wrapper">
    <div class="inner"><div class="box gaw-section">
        <h2 class="gaw-h2">Installation: <em>one line</em>, for real</h2>
        <p class="gaw-lead">Paste it before the closing <code>&lt;/body&gt;</code> tag. No account, no API key, no step two.</p>

        <div class="gaw-code">
            <div class="gaw-code-head">
                <span class="lbl">HTML — copy &amp; paste</span>
                <button class="gaw-copy-btn" onclick="gawCopy(this)">Copy code</button>
            </div>
            <code>&lt;script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js"
        <span class="attr">data-brand</span>=<span class="val">"Ask your AI"</span>
        <span class="attr">data-ai</span>=<span class="val">"chatgpt,perplexity,gemini"</span>
        defer&gt;&lt;/script&gt;</code>
        </div>

        <p class="gaw-after-code"><strong>Done.</strong> The widget is live, in your site's language.</p>
    </div></div>
</section>

<!-- ============ CUSTOMIZE ============ -->
<section class="wrapper">
    <div class="inner"><div class="box gaw-section-tight">
        <h2 class="gaw-h2">Customisation</h2>
        <p class="gaw-lead">Everything via <code>data-*</code> attributes, zero JavaScript to write.</p>

        <div class="gaw-opts">
            <div class="gaw-opt"><code>data-ai</code><span>Which AIs to show: <b>chatgpt</b>, <b>perplexity</b>, <b>gemini</b> (Google AI Mode), <b>grok</b>, <b>claude</b> — one or more, comma-separated</span></div>
            <div class="gaw-opt"><code>data-brand</code><span>Button text (e.g. "Ask your AI", "Ask about this article")</span></div>
            <div class="gaw-opt"><code>data-language</code><span>en, it, es, fr, de — defaults to your page's language</span></div>
            <div class="gaw-opt"><code>data-questions</code><span>Custom suggested questions (CSV or JSON)</span></div>
            <div class="gaw-opt"><code>data-context-prefix</code><span>Instructions prepended to the prompt: give the AI a "persona" (e.g. "Answer as a senior developer")</span></div>
            <div class="gaw-opt"><code>data-color</code><span>Hex colour without # (default: the first AI's colour)</span></div>
            <div class="gaw-opt"><code>data-position</code><span>center, right or left</span></div>
            <div class="gaw-opt"><code>data-analytics</code><span>"true" to push the <code>ai_ask_send</code> event to the dataLayer (GA4/GTM)</span></div>
        </div>

        <p style="text-align:center; margin-top:2em;">
            <a href="../examples.php" style="color:var(--gaw-purple);">→ All the ready-to-copy examples</a>
        </p>
    </div></div>
</section>

<!-- ============ FAQ ============ -->
<section class="wrapper">
    <div class="inner"><div class="box gaw-section">
        <h2 class="gaw-h2">Honest questions, honest answers</h2>
        <div class="gaw-faq" style="margin-top:2.5em;">
            <details>
                <summary>Is it a chatbot?</summary>
                <div class="a">No. It doesn't answer and has no backend: it opens the visitor's question, with the page URL, in the AI they already use. Their AI answers, in their interface, with their history and preferences.</div>
            </details>
            <details>
                <summary>Do my visitors need an AI account?</summary>
                <div class="a">Depends on the AI. <b>ChatGPT and Perplexity answer even without login</b> — we verified it. Google AI Mode works in a regular browser. Grok requires an X account. For Claude, the widget copies the question to the clipboard and opens claude.ai, ready to paste.</div>
            </details>
            <details>
                <summary>What data do you collect?</summary>
                <div class="a">None. No cookies, no fingerprinting, no external servers: it's 100% client-side JavaScript. The only thing that "leaves" is the link the visitor explicitly opens. If you want to measure widget usage, you can enable an event in <i>your</i> Google Analytics with <code>data-analytics="true"</code>.</div>
            </details>
            <details>
                <summary>Does it improve my SEO or "AI visibility"?</summary>
                <div class="a">No. User-triggered AI visits (ChatGPT-User and the like) feed neither search indexes nor model training. If you want AI visibility, you need citable content, structured data and crawler accessibility — different work entirely. This widget is for engagement and comprehension, and we say so plainly.</div>
            </details>
            <details>
                <summary>Why does Claude behave differently?</summary>
                <div class="a">Anthropic removed the URL parameter that allowed pre-filling the chat (October 2025). So the widget copies the question to the clipboard, notifies the visitor and opens claude.ai: just paste with Ctrl+V. As soon as Anthropic restores a direct method, we'll adopt it.</div>
            </details>
            <details>
                <summary>How heavy is it? Will it slow down my site?</summary>
                <div class="a">~17KB minified, zero external dependencies, loaded with <code>defer</code>: it doesn't block rendering. For scale: a single photo in a typical slider weighs twenty times more.</div>
            </details>
            <details>
                <summary>Is it really open source?</summary>
                <div class="a">Yes, MIT licensed: <a href="https://github.com/peorthyr/gpt-ask-widget" style="color:var(--gaw-purple);">code on GitHub</a>. Read it, fork it, self-host it. The "Powered by" badge turns off with one attribute, no tricks.</div>
            </details>
        </div>
    </div></div>
</section>

<!-- ============ FINAL CTA ============ -->
<section class="wrapper">
    <div class="inner"><div class="box gaw-section-tight">
        <div class="gaw-final">
            <h2>30 seconds. $0. 0 inflated promises.</h2>
            <p>If it doesn't win you over, remove it with the same line you added it with.</p>
            <a href="#install" class="gaw-btn gaw-btn-primary">Copy the code</a>
            <p class="fine">
                Made by <a href="https://www.matteobononi.it">Matteo Bononi</a> ·
                <a href="https://github.com/peorthyr/gpt-ask-widget">GitHub</a> ·
                <a href="../examples.php">Examples</a> ·
                <a href="../" hreflang="it" lang="it">Versione italiana</a>
            </p>
        </div>
    </div></div>
</section>

<?php include("../../../inc/footer.tpl"); ?>
<?php include("../../../inc/cookies.tpl"); ?>
<?php include("../../../inc/scripts.tpl"); ?>

<!-- The widget, live on this page -->
<script src="../js/ai-ask.min.js"
        data-brand="Ask your AI"
        data-ai="chatgpt,perplexity,gemini,grok,claude"
        data-language="en"
        data-context-prefix="[CONTEXT: this is the landing page of AI Ask Widget, an open-source widget that opens visitors' questions in their favourite AI with the page URL as context. Help the user understand whether and how to use it on their site. Be practical.] "
        data-default-question="Does this widget make sense for my site?"
        data-color="b942f5"
        data-analytics="true"
        defer></script>

<script>
    function gawCopy(btn) {
        var code = btn.closest('.gaw-code').querySelector('code');
        navigator.clipboard.writeText(code.innerText).then(function() {
            var original = btn.innerHTML;
            btn.innerHTML = '✓ Copied!';
            setTimeout(function() { btn.innerHTML = original; }, 2000);
        });
    }
</script>

</body>
</html>
