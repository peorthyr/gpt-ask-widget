<!DOCTYPE html>
<html>
<head>
    <title>AI Ask Widget - Rendi i tuoi contenuti interrogabili dalle AI · Matteo Bononi</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Un widget open-source che permette agli utenti di chiedere a ChatGPT, Claude, Perplexity, Gemini o Grok di spiegare esattamente la pagina che stanno leggendo.">
    <?php include("../../inc/head.tpl"); ?>
    <?php include("../../inc/schema.tpl"); ?>

    <style>
        /* Override .post height constraint while keeping centering */
        .wrapper:not(.post) .inner {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            width: 100%;
        }

        .wrapper:not(.post) .inner .box {
            width: 100%;
            max-width: 1200px;
        }
        .wrapper{
            padding: 0 !important;
        }

        /* Hero Section - più compatto */
        #hero {
            background: linear-gradient(135deg, rgba(185, 66, 245, 0.15) 0%, rgba(90, 90, 90, 0.1) 100%);
            padding: 4em 0 3em;
            text-align: center;
            position: relative;
        }

        #hero .inner {
            max-width: 900px;
            margin: 0 auto;
        }

        #hero h1 {
            font-size: 3em;
            line-height: 1.2;
            margin-bottom: 0.5em;
            font-weight: 700;
        }

        #hero .subtitle {
            font-size: 1.3em;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 2em;
            line-height: 1.6;
        }

        #hero .cta-buttons {
            display: flex;
            gap: 1em;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 2em;
        }

        /* Trust Indicators */
        .trust-bar {
            display: flex;
            gap: 3em;
            justify-content: center;
            flex-wrap: wrap;
            padding: 2em 0;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 2em;
        }

        .trust-item {
            text-align: center;
        }

        .trust-item .number {
            font-size: 2em;
            font-weight: 700;
            color: #b942f5;
            display: block;
        }

        .trust-item .label {
            font-size: 0.9em;
            color: rgba(255, 255, 255, 0.6);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Features Grid */
        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2.5em;
            margin: 4em 0;
        }

        .feature-card {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.05) 0%, rgba(255, 255, 255, 0.02) 100%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 16px;
            padding: 2.5em;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
            backdrop-filter: blur(10px);
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            border-radius: 16px;
            padding: 1px;
            background: linear-gradient(135deg, rgba(185, 66, 245, 0.4), rgba(121, 40, 202, 0.2), rgba(185, 66, 245, 0.1));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask-composite: exclude;
            opacity: 0;
            transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .feature-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(185, 66, 245, 0.15) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            pointer-events: none;
        }

        .feature-card:hover {
            background: linear-gradient(135deg, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0.04) 100%);
            border-color: rgba(185, 66, 245, 0.3);
            transform: translateY(-8px) scale(1.02);
            box-shadow: 
                0 20px 40px rgba(185, 66, 245, 0.15),
                0 0 0 1px rgba(185, 66, 245, 0.1) inset,
                0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-card:hover::after {
            opacity: 1;
        }

        .feature-card .icon {
            font-size: 2.5em;
            margin-bottom: 0.8em;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, rgba(185, 66, 245, 0.3), rgba(121, 40, 202, 0.2));
            border-radius: 14px;
            position: relative;
            z-index: 1;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 0 4px 15px rgba(185, 66, 245, 0.2);
        }

        .feature-card:hover .icon {
            background: linear-gradient(135deg, rgba(185, 66, 245, 0.5), rgba(121, 40, 202, 0.4));
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 8px 25px rgba(185, 66, 245, 0.4);
        }

        .feature-card h3 {
            font-size: 1.4em;
            margin-bottom: 0.8em;
            color: #fff;
            font-weight: 600;
            position: relative;
            z-index: 1;
            transition: color 0.3s ease;
        }

        .feature-card:hover h3 {
            color: #b942f5;
        }

        .feature-card p {
            color: rgba(255, 255, 255, 0.7);
            line-height: 1.7;
            position: relative;
            z-index: 1;
            transition: color 0.3s ease;
        }

        .feature-card:hover p {
            color: rgba(255, 255, 255, 0.85);
        }

        .feature-card code {
            background: rgba(185, 66, 245, 0.15);
            padding: 0.2em 0.5em;
            border-radius: 4px;
            font-size: 0.9em;
            border: 1px solid rgba(185, 66, 245, 0.3);
        }

        /* Two columns layout */
        .two-columns {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3em;
            margin: 3em 0;
        }

        .column-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 2.5em;
        }

        .column-card h3 {
            font-size: 1.8em;
            margin-bottom: 1.2em;
            display: flex;
            align-items: center;
            gap: 0.5em;
        }

        .column-card ul {
            list-style: none;
            padding: 0;
        }

        .column-card ul li {
            padding: 0.8em 0;
            padding-left: 2.5em;
            position: relative;
            color: rgba(255, 255, 255, 0.8);
            line-height: 1.6;
        }

        .column-card ul li::before {
            position: absolute;
            left: 0;
            font-weight: 700;
            font-size: 1.2em;
        }

        .column-card.does ul li::before {
            content: '✓';
            color: #4ade80;
        }

        .column-card.doesnt ul li::before {
            content: '✗';
            color: #f87171;
        }

        /* How it works flow */
        .flow-diagram {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 2em;
            margin: 3em 0;
            flex-wrap: wrap;
        }

        .flow-step {
            background: rgba(255, 255, 255, 0.05);
            border: 2px solid rgba(185, 66, 245, 0.3);
            border-radius: 12px;
            padding: 2em;
            text-align: center;
            min-width: 200px;
            flex: 1;
            max-width: 280px;
        }

        .flow-step .step-number {
            display: inline-block;
            background: #b942f5;
            color: #fff;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            line-height: 40px;
            font-weight: 700;
            margin-bottom: 1em;
        }

        .flow-step .step-icon {
            font-size: 2.5em;
            margin-bottom: 0.5em;
            color: #b942f5;
        }

        .flow-step h4 {
            font-size: 1.2em;
            margin-bottom: 0.5em;
        }

        .flow-arrow {
            font-size: 2em;
            color: #b942f5;
        }

        /* Code Snippet Section */
        .install-section {
            background: rgba(0, 0, 0, 0.3);
            border-radius: 12px;
            padding: 3em;
            margin: 4em 0;
            text-align: center;
        }

        .install-section h3 {
            font-size: 2em;
            margin-bottom: 1em;
        }

        .code-wrapper {
            background: #0a0a0a;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            padding: 2em;
            margin: 2em auto;
            max-width: 800px;
            position: relative;
            text-align: left;
        }

        .code-wrapper .code-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1em;
            padding-bottom: 1em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .code-wrapper .code-label {
            color: rgba(255, 255, 255, 0.5);
            font-size: 0.85em;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .code-wrapper code {
            color: #fff;
            font-family: 'Courier New', monospace;
            font-size: 14px;
            line-height: 1.8;
            display: block;
            overflow-x: auto;
        }

        .code-wrapper .copy-button {
            background: rgba(185, 66, 245, 0.2);
            color: #b942f5;
            border: 1px solid #b942f5;
            padding: 0 1.5em;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9em;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .code-wrapper .copy-button:hover {
            background: #b942f5;
            color: #fff;
        }

        /* Privacy badge */
        .privacy-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5em;
            background: rgba(74, 222, 128, 0.1);
            border: 1px solid rgba(74, 222, 128, 0.3);
            padding: 0.8em 1.5em;
            border-radius: 8px;
            font-size: 0.95em;
            color: rgba(255, 255, 255, 0.9);
        }

        .privacy-badge i {
            color: #4ade80;
        }

        /* CTA Section */
        .final-cta {
            background: linear-gradient(135deg, rgba(185, 66, 245, 0.2) 0%, rgba(121, 40, 202, 0.1) 100%);
            border-radius: 12px;
            padding: 4em;
            text-align: center;
            margin: 5em 0;
        }

        .final-cta h2 {
            font-size: 2.5em;
            margin-bottom: 0.8em;
        }

        .final-cta p {
            font-size: 1.3em;
            color: rgba(255, 255, 255, 0.8);
            margin-bottom: 2em;
        }

        /* Demo callout */
        .demo-callout {
            background: rgba(185, 66, 245, 0.1);
            border: 2px dashed rgba(185, 66, 245, 0.4);
            border-radius: 12px;
            padding: 2em;
            text-align: center;
            margin: 2em 0;
        }

        .demo-callout .arrow-down {
            font-size: 3em;
            color: #b942f5;
            animation: bounce 2s infinite;
        }

        @keyframes bounce {
            0%, 20%, 50%, 80%, 100% {
                transform: translateY(0);
            }
            40% {
                transform: translateY(-10px);
            }
            60% {
                transform: translateY(-5px);
            }
        }

        /* Responsive */
        @media screen and (max-width: 980px) {
            #hero h1 {
                font-size: 2.5em;
            }

            #hero .subtitle {
                font-size: 1.2em;
            }

            .two-columns {
                grid-template-columns: 1fr;
                gap: 2em;
            }

            .flow-diagram {
                flex-direction: column;
            }

            .flow-arrow {
                transform: rotate(90deg);
            }

            .trust-bar {
                gap: 1.5em;
            }

            .final-cta {
                padding: 3em 2em;
            }

            .final-cta h2 {
                font-size: 2em;
            }
        }

        @media screen and (max-width: 736px) {
            #hero h1 {
                font-size: 2em;
            }

            #hero .subtitle {
                font-size: 1em;
            }

            #hero .cta-buttons {
                flex-direction: column;
                align-items: stretch;
            }

            .feature-card {
                padding: 2em;
            }

            .install-section {
                padding: 2em 1.5em;
            }

            .code-wrapper {
                padding: 1.5em;
            }

            .column-card {
                padding: 2em 1.5em;
            }
        }
        .some-padding{
            padding-top: 4em !important;
            padding-bottom: 4em !important;
        }
    </style>
</head>

<body>
<?php include("../../inc/header.tpl"); ?>
<?php include("../../inc/nav.tpl"); ?>

<!-- Hero Section -->
<section id="hero" class="wrapper some-padding">
    <div class="inner">
        <h1>Rendi i tuoi contenuti <br/><strong>interrogabili dalle AI</strong></h1>
        <p class="subtitle">Un widget open-source che permette agli utenti di chiedere a ChatGPT, Claude, Perplexity, Gemini o Grok di spiegare esattamente la pagina che stanno leggendo.</p>
        
        <div class="cta-buttons">
            <a href="#demo" class="button special"><i class="fa fa-eye"></i> Vedi demo</a>
            <a href="#install" class="button alt"><i class="fa fa-rocket"></i> Installazione (30 secondi)</a>
        </div>

        <div class="trust-bar">
            <div class="trust-item">
                <span class="number">5 AI</span>
                <span class="label">Supportate</span>
            </div>
            <div class="trust-item">
                <span class="number">~12KB</span>
                <span class="label">Ultra leggero</span>
            </div>
            <div class="trust-item">
                <span class="number">30 sec</span>
                <span class="label">Setup</span>
            </div>
            <div class="trust-item">
                <span class="number">0€</span>
                <span class="label">Free</span>
            </div>
            <div class="trust-item">
                <span class="number">Open</span>
                <span class="label">Source</span>
            </div>
        </div>
    </div>
</section>

<!-- Demo Section -->
<section id="demo" class="wrapper">
    <div class="inner">
        <article class="box">
            <header style="text-align: center;">
                <h2>Demo live</h2>
                <p>Il widget è già attivo su questa pagina</p>
            </header>

            <div class="content">
                <div class="demo-callout">
                    <p style="font-size: 1.2em; color: rgba(255, 255, 255, 0.9); margin-bottom: 1em;">
                        <strong>Guarda in basso al centro dello schermo</strong>
                    </p>
                    <p style="font-size: 1em; color: rgba(255, 255, 255, 0.7); margin-bottom: 1.5em;">
                        Clicca sul widget, scegli un'AI, e chiedi qualcosa su questa pagina.<br/>
                        <em style="color: #b942f5;">L'AI riceverà l'URL e il contesto di questa landing.</em>
                    </p>
                    <div class="arrow-down">↓</div>
                </div>

                <p style="text-align: center; font-size: 1em; color: rgba(255, 255, 255, 0.6); margin-top: 2em;">
                    <em>Se non vedi il widget, probabilmente hai un ad-blocker attivo o JavaScript disabilitato.</em>
                </p>
            </div>
        </article>
    </div>
</section>

<!-- What It Does / Doesn't -->
<section id="what" class="wrapper">
    <div class="inner">
        <article class="box">
            <header style="text-align: center; margin-bottom: 3em;">
                <h2>Cosa fa (e cosa NON fa)</h2>
            </header>
            
            <div class="content">
                <div class="two-columns">
                    <div class="column-card does">
                        <h3><i class="fa fa-check-circle" style="color: #4ade80;"></i> Cosa fa</h3>
                        <ul>
                            <li>Passa il contesto reale della pagina all'AI</li>
                            <li>Riduce copy/paste per gli utenti</li>
                            <li>Aumenta engagement con contenuti complessi</li>
                            <li>Rende il contenuto AI-ready</li>
                            <li>Supporta 5 AI diverse (ChatGPT, Claude, Perplexity, Gemini, Grok)</li>
                            <li>Si installa in una riga di codice</li>
                        </ul>
                    </div>

                    <div class="column-card doesnt">
                        <h3><i class="fa fa-times-circle" style="color: #f87171;"></i> Cosa NON fa</h3>
                        <ul>
                            <li>Non indicizza il tuo sito</li>
                            <li>Non migliora il ranking SEO</li>
                            <li>Non salva dati degli utenti</li>
                            <li>Non è un chatbot</li>
                            <li>Non risponde direttamente alle domande</li>
                            <li>Non richiede backend o API key</li>
                        </ul>
                    </div>
                </div>

                <div style="background: rgba(255, 165, 0, 0.1); border-left: 4px solid #ffa500; padding: 2em; margin-top: 3em; border-radius: 8px;">
                    <p style="font-size: 1.05em; line-height: 1.8; color: rgba(255, 255, 255, 0.85);">
                        <strong><i class="fa fa-lightbulb-o" style="color: #ffa500;"></i> In sintesi:</strong> 
                        È un ponte tra i tuoi contenuti e le AI. Quando un utente fa una domanda, l'AI riceve l'URL della pagina 
                        e <em>può</em> visitarla per acquisire il contesto. Questo è tutto. Semplice, trasparente, sperimentale.
                    </p>
                </div>
            </div>
        </article>
    </div>
</section>

<!-- How It Works -->
<section id="how" class="wrapper">
    <div class="inner">
        <article class="box">
            <header style="text-align: center; margin-bottom: 3em;">
                <h2>Come funziona</h2>
                <p>Meccanica semplice in 3 step</p>
            </header>
            
            <div class="content">
                <div class="flow-diagram">
                    <div class="flow-step">
                        <div class="step-number">1</div>
                        <div class="step-icon"><i class="fa fa-user"></i></div>
                        <h4>L'utente fa una domanda</h4>
                        <p style="color: rgba(255, 255, 255, 0.7); font-size: 0.95em;">
                            Clicca sul widget e scrive la sua domanda
                        </p>
                    </div>

                    <div class="flow-arrow">→</div>

                    <div class="flow-step">
                        <div class="step-number">2</div>
                        <div class="step-icon"><i class="fa fa-link"></i></div>
                        <h4>Il widget passa URL + contesto</h4>
                        <p style="color: rgba(255, 255, 255, 0.7); font-size: 0.95em;">
                            L'AI riceve la domanda e l'URL della pagina
                        </p>
                    </div>

                    <div class="flow-arrow">→</div>

                    <div class="flow-step">
                        <div class="step-number">3</div>
                        <div class="step-icon"><i class="fa fa-brain"></i></div>
                        <h4>L'AI risponde in nuova tab</h4>
                        <p style="color: rgba(255, 255, 255, 0.7); font-size: 0.95em;">
                            ChatGPT, Claude, Perplexity, Gemini o Grok aprono con il contesto pronto
                        </p>
                    </div>
                </div>

                <div style="text-align: center; margin-top: 3em;">
                    <div class="privacy-badge">
                        <i class="fa fa-lock"></i>
                        <strong>Privacy by design</strong> — Nessun dato raccolto, nessun server esterno
                    </div>
                </div>
            </div>
        </article>
    </div>
</section>

<!-- Why Use It Now -->
<section id="why" class="wrapper">
    <div class="inner">
        <article class="box">
            <header style="text-align: center; margin-bottom: 3em;">
                <h2>Perché usarlo ora</h2>
            </header>
            
            <div class="content">
                <div class="features-grid" style="grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); max-width: 1000px; margin: 0 auto;">
                    <div class="feature-card">
                        <i class="fa fa-comments icon"></i>
                        <h3>Engagement</h3>
                        <p>Gli utenti interagiscono con i tuoi contenuti in modo nuovo. Possono fare domande specifiche, adattare le info al loro caso d'uso, esplorare in modo attivo.</p>
                    </div>

                    <div class="feature-card">
                        <i class="fa fa-robot icon"></i>
                        <h3>AI-ready content</h3>
                        <p>Rendi esplicito che i tuoi contenuti sono pronti per essere interrogati dalle AI. Early positioning per un web sempre più AI-native.</p>
                    </div>

                    <div class="feature-card">
                        <i class="fa fa-flask icon"></i>
                        <h3>Familiarità AI (early)</h3>
                        <p>Non è SEO, è branding. Mostri che sei early su AI e contenuti interrogabili. Un differenziatore umano, non tecnico.</p>
                    </div>
                </div>
            </div>
        </article>
    </div>
</section>

<!-- Installation -->
<section id="install" class="wrapper">
    <div class="inner">
        <article class="box">
            <header style="text-align: center;">
                <h2>Installazione</h2>
                <p>Una riga di codice. Nessun backend, nessuna API key, nessuna configurazione.</p>
            </header>
            <div class="content">
            <div class="code-wrapper">
                <div class="code-header">
                    <span class="code-label">Copia e incolla nel tuo &lt;head&gt; o prima del &lt;/body&gt;</span>
                    <button class="copy-button" onclick="copyInstallCode(this)">📋 Copia codice</button>
                </div>
                <code>&lt;script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.js"
        data-brand="Your Brand"
        defer&gt;&lt;/script&gt;</code>
            </div>

            <p style="font-size: 1.2em; color: rgba(255, 255, 255, 0.85); text-align: center; margin-top: 2em;">
                <strong>Fatto.</strong> Il widget è attivo. 🎉
            </p>
            </div>
        </article>
    </div>
</section>

<!-- Customization -->
<section id="customize" class="wrapper">
    <div class="inner">
        <article class="box">
            <header style="text-align: center; margin-bottom: 3em;">
                <h2>Personalizzazione</h2>
                <p>Flessibile ma semplice</p>
            </header>

            <div class="content">
                <p style="font-size: 1.1em; line-height: 1.8; color: rgba(255, 255, 255, 0.8); margin-bottom: 2em; text-align: center;">
                    Configura tutto via attributi <code>data-*</code>. Nessun JavaScript custom richiesto.
                </p>

                <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.1); border-radius: 12px; padding: 2.5em; margin: 2em 0;">
                    <h3 style="margin-top: 0;">Opzioni principali:</h3>
                    <ul style="list-style: none; padding: 0;">
                        <li style="padding: 0.8em 0; border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
                            <code>data-ai</code> — Scegli quale AI usare: <strong>chatgpt</strong>, <strong>claude</strong>, <strong>perplexity</strong>, <strong>gemini</strong>, <strong>grok</strong> (o combinazioni separate da virgola)
                        </li>
                        <li style="padding: 0.8em 0; border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
                            <code>data-language</code> — Lingua dell'interfaccia: <strong>en</strong>, <strong>it</strong>, <strong>es</strong>, <strong>fr</strong>, <strong>de</strong>
                        </li>
                        <li style="padding: 0.8em 0; border-bottom: 1px solid rgba(255, 255, 255, 0.05);">
                            <code>data-color</code> — Colore personalizzato (hex senza #)
                        </li>
                        <li style="padding: 0.8em 0;">
                            <code>data-questions</code> — Domande suggerite personalizzate (CSV o JSON)
                        </li>
                    </ul>
                </div>

                <h4 style="margin-top: 3em; margin-bottom: 1.5em;">Esempi:</h4>

                <div class="code-wrapper">
                    <div class="code-header">
                        <span class="code-label">Tutte le 5 AI</span>
                    </div>
                    <code>&lt;script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.js"
        data-ai="chatgpt,claude,perplexity,gemini,grok"
        defer&gt;&lt;/script&gt;</code>
                </div>

                <div class="code-wrapper">
                    <div class="code-header">
                        <span class="code-label">Solo Claude in italiano</span>
                    </div>
                    <code>&lt;script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.js"
        data-ai="claude"
        data-language="it"
        defer&gt;&lt;/script&gt;</code>
                </div>

                <p style="text-align: center; margin-top: 2em;">
                    <a href="examples.php" style="color: #b942f5; text-decoration: underline;">→ Vedi tutte le opzioni nella documentazione</a>
                </p>
            </div>
        </article>
    </div>
</section>

<!-- Final CTA -->
<section class="wrapper">
    <div class="inner">
        <article class="box final-cta">
            <header style="text-align: center;">
                <h2>Pronto a provarlo?</h2>
            </header>
            <div class="content" style="text-align: center;">
            <p>Sperimentale, open-source, senza promesse. Ma forse utile.</p>
            <a href="#install" class="button primary"><i class="fa fa-rocket"></i> Copia il codice</a>
            <p style="margin-top: 2em; font-size: 0.95em; color: rgba(255, 255, 255, 0.6);">
                Made by <a href="https://www.matteobononi.it" style="color: #b942f5; text-decoration: underline;">Matteo Bononi</a> · 
                <a href="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.js" style="color: #b942f5; text-decoration: underline;" target="_blank">Codice sorgente</a> · 
                <a href="#formMe" style="color: #b942f5; text-decoration: underline;">Contatti</a>
            </p>
            </div>
        </article>
    </div>
</section>

<!-- Footer -->
<?php include("../../inc/footer.tpl"); ?>
<?php include("../../inc/cookies.tpl"); ?>
<?php include("../../inc/scripts.tpl"); ?>

<!-- Load the widget on this page -->
<script src="js/ai-ask.js" 
        data-brand="Chiedilo all'AI!" 
        data-ai="chatgpt,claude,perplexity,gemini,grok"
        data-language="it" 
        data-context-prefix="[CONTESTO: Questa è la landing page di AI Ask Widget, un widget multi-AI. Aiuta l'utente a capire come implementare e personalizzare il widget sul suo sito per usare ChatGPT, Claude, Perplexity, Gemini o Grok. Rispondi in modo pratico e operativo.] Accedi al sito: "
        data-default-question="Ha senso usare questo widget sul mio sito?"
        data-color="b942f5"
        defer></script>

<script>
    function copyInstallCode(btn) {
        const codeBlock = btn.parentElement.nextElementSibling;
        const text = codeBlock.innerText;
        navigator.clipboard.writeText(text).then(() => {
            const original = btn.innerHTML;
            btn.innerHTML = '✓ Copiato!';
            setTimeout(() => {
                btn.innerHTML = original;
            }, 2000);
        });
    }
</script>

</body>
</html>
