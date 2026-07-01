<!DOCTYPE html>
<html lang="it">
<head>
    <title>Esempi e Configurazione - AI Ask Widget · Matteo Bononi</title>
    <link rel="canonical" href="https://www.matteobononi.it/tools/gpt-ask/examples.php" />
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="Guida completa agli esempi di configurazione e personalizzazione del widget AI Ask Widget per ChatGPT, Claude, Perplexity, Gemini e Grok.">
    <?php include("../../inc/head.tpl"); ?>
    <?php include("../../inc/schema.tpl"); ?>

    <style>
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

        .wrapper {
            padding: 4em 0 !important;
        }

        /* Code blocks */
        .code-wrapper {
            background: #0a0a0a;
            border: 1px solid rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            padding: 1.5em;
            margin: 1.5em 0;
            position: relative;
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
            font-weight: 600;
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
            padding: 0.5em 1.5em;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.85em;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .code-wrapper .copy-button:hover {
            background: #b942f5;
            color: #fff;
        }

        /* Config table */
        .config-table {
            width: 100%;
            border-collapse: collapse;
            margin: 2em 0;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            overflow: hidden;
        }

        .config-table thead tr {
            background: rgba(185, 66, 245, 0.2);
        }

        .config-table th {
            padding: 1.2em;
            text-align: left;
            font-weight: 700;
            border-bottom: 2px solid rgba(185, 66, 245, 0.3);
            font-size: 0.95em;
        }

        .config-table td {
            padding: 1.2em;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            vertical-align: top;
        }

        .config-table tr:hover td {
            background: rgba(255, 255, 255, 0.03);
        }

        .config-table code {
            background: rgba(185, 66, 245, 0.15);
            padding: 0.2em 0.5em;
            border-radius: 4px;
            font-size: 0.9em;
            border: 1px solid rgba(185, 66, 245, 0.3);
            white-space: nowrap;
        }

        /* Example card */
        .example-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 2em;
            margin: 2em 0;
        }

        .example-card h3 {
            font-size: 1.5em;
            margin-bottom: 0.5em;
            color: #b942f5;
            display: flex;
            align-items: center;
            gap: 0.5em;
        }

        .example-card .description {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 1.5em;
            line-height: 1.7;
        }

        /* AI badges */
        .ai-badges {
            display: flex;
            gap: 0.8em;
            flex-wrap: wrap;
            margin: 1.5em 0;
        }

        .ai-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4em;
            padding: 0.5em 1em;
            border-radius: 6px;
            font-size: 0.9em;
            font-weight: 600;
        }

        .ai-badge.chatgpt {
            background: rgba(16, 163, 127, 0.15);
            border: 1px solid rgba(16, 163, 127, 0.3);
            color: #10a37f;
        }

        .ai-badge.claude {
            background: rgba(204, 120, 92, 0.15);
            border: 1px solid rgba(204, 120, 92, 0.3);
            color: #cc785c;
        }

        .ai-badge.perplexity {
            background: rgba(32, 128, 141, 0.15);
            border: 1px solid rgba(32, 128, 141, 0.3);
            color: #20808d;
        }

        .ai-badge.gemini {
            background: rgba(66, 133, 244, 0.15);
            border: 1px solid rgba(66, 133, 244, 0.3);
            color: #4285f4;
        }

        .ai-badge.grok {
            background: rgba(29, 161, 242, 0.15);
            border: 1px solid rgba(29, 161, 242, 0.3);
            color: #1da1f2;
        }

        /* Section divider */
        .section-divider {
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(185, 66, 245, 0.3), transparent);
            margin: 4em 0;
        }

        /* Navigation menu */
        .docs-nav {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 8px;
            padding: 1.5em;
            margin-bottom: 3em;
        }

        .docs-nav h3 {
            font-size: 1.2em;
            margin-bottom: 1em;
            color: #b942f5;
        }

        .docs-nav ul {
            list-style: none;
            padding: 0;
        }

        .docs-nav ul li {
            padding: 0.5em 0;
        }

        .docs-nav ul li a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: color 0.2s ease;
        }

        .docs-nav ul li a:hover {
            color: #b942f5;
        }

        @media screen and (max-width: 736px) {
            .config-table {
                font-size: 0.85em;
            }

            .config-table th,
            .config-table td {
                padding: 0.8em;
            }

            .example-card {
                padding: 1.5em;
            }

            .code-wrapper {
                padding: 1em;
            }
        }
    </style>
</head>

<body>
<?php include("../../inc/header.tpl"); ?>
<?php include("../../inc/nav.tpl"); ?>

<section class="wrapper">
    <div class="inner">
        <article class="box">
            <header style="text-align: center; margin-bottom: 3em;">
                <h1>Esempi e Configurazione</h1>
                <p>Guida completa per personalizzare AI Ask Widget</p>
            </header>

            <!-- Navigation -->
            <div class="docs-nav">
                <h3><i class="fa fa-bars"></i> Indice</h3>
                <ul>
                    <li><a href="#quick-start">→ Quick Start</a></li>
                    <li><a href="#ai-support">→ AI Supportate</a></li>
                    <li><a href="#config-options">→ Opzioni di Configurazione</a></li>
                    <li><a href="#examples">→ Esempi Pratici</a></li>
                    <li><a href="#advanced">→ Configurazioni Avanzate</a></li>
                </ul>
            </div>

            <!-- Quick Start -->
            <div class="content" id="quick-start">
                <h2><i class="fa fa-rocket" style="color: #b942f5;"></i> Quick Start</h2>
                
                <h3>Installazione Base (ChatGPT)</h3>
                <p>La configurazione più semplice, solo ChatGPT:</p>
                
                <div class="code-wrapper">
                    <div class="code-header">
                        <span class="code-label">HTML - Installazione base</span>
                        <button class="copy-button" onclick="copyCode(this)">📋 Copia</button>
                    </div>
                    <code>&lt;script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Your Brand" 
        defer&gt;&lt;/script&gt;</code>
                </div>

                <h3>Tutte le 5 AI</h3>
                <p>Configurazione multi-AI completa:</p>
                
                <div class="code-wrapper">
                    <div class="code-header">
                        <span class="code-label">HTML - Multi-AI</span>
                        <button class="copy-button" onclick="copyCode(this)">📋 Copia</button>
                    </div>
                    <code>&lt;script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask AI"
        data-ai="chatgpt,claude,perplexity,gemini,grok"
        defer&gt;&lt;/script&gt;</code>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- AI Support -->
            <div class="content" id="ai-support">
                <h2><i class="fa fa-robot" style="color: #b942f5;"></i> AI Supportate</h2>
                <p>Il widget supporta 5 diverse AI. Puoi usarne una sola o combinarle.</p>

                <table class="config-table">
                    <thead>
                        <tr>
                            <th>AI</th>
                            <th>Chiave</th>
                            <th>Colore</th>
                            <th>Descrizione</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>ChatGPT</strong> 🤖</td>
                            <td><code>chatgpt</code></td>
                            <td><span style="color: #10a37f;">●</span> #10a37f</td>
                            <td>OpenAI ChatGPT - Default widget</td>
                        </tr>
                        <tr>
                            <td><strong>Claude</strong> 🧠</td>
                            <td><code>claude</code></td>
                            <td><span style="color: #cc785c;">●</span> #cc785c</td>
                            <td>Anthropic Claude — la domanda viene copiata negli appunti e claude.ai si apre pronta per l'incolla (Anthropic ha rimosso il prefill via URL a ott. 2025)</td>
                        </tr>
                        <tr>
                            <td><strong>Perplexity</strong> 🔍</td>
                            <td><code>perplexity</code></td>
                            <td><span style="color: #20808d;">●</span> #20808d</td>
                            <td>Perplexity AI Search</td>
                        </tr>
                        <tr>
                            <td><strong>Google AI Mode</strong> ✨</td>
                            <td><code>gemini</code></td>
                            <td><span style="color: #4285f4;">●</span> #4285f4</td>
                            <td>La modalità AI della Ricerca Google (udm=50)</td>
                        </tr>
                        <tr>
                            <td><strong>Grok</strong> ⚡</td>
                            <td><code>grok</code></td>
                            <td><span style="color: #1da1f2;">●</span> #1da1f2</td>
                            <td>xAI Grok (via X) — richiede login con account X</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="section-divider"></div>

            <!-- Configuration Options -->
            <div class="content" id="config-options">
                <h2><i class="fa fa-cog" style="color: #b942f5;"></i> Opzioni di Configurazione</h2>
                <p>Tutte le opzioni sono configurabili via attributi <code>data-*</code>:</p>

                <table class="config-table">
                    <thead>
                        <tr>
                            <th>Attributo</th>
                            <th>Default</th>
                            <th>Descrizione</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><code>data-brand</code></td>
                            <td><code>"Ask AI"</code></td>
                            <td>Nome/brand visualizzato sul pulsante principale</td>
                        </tr>
                        <tr>
                            <td><code>data-ai</code></td>
                            <td><code>"chatgpt"</code></td>
                            <td>AI provider(s) da usare. Valori: <code>chatgpt</code>, <code>claude</code>, <code>perplexity</code>, <code>gemini</code>, <code>grok</code>. Usa virgola per multipli.</td>
                        </tr>
                        <tr>
                            <td><code>data-color</code></td>
                            <td>Auto (colore prima AI)</td>
                            <td>Colore esadecimale personalizzato (senza #). Es: <code>b942f5</code></td>
                        </tr>
                        <tr>
                            <td><code>data-language</code></td>
                            <td>Auto (dal <code>lang</code> della pagina)</td>
                            <td>Lingua interfaccia. Valori: <code>en</code>, <code>it</code>, <code>es</code>, <code>fr</code>, <code>de</code></td>
                        </tr>
                        <tr>
                            <td><code>data-position</code></td>
                            <td><code>"center"</code></td>
                            <td>Posizione del widget: <code>center</code>, <code>right</code>, <code>left</code></td>
                        </tr>
                        <tr>
                            <td><code>data-analytics</code></td>
                            <td><code>"false"</code></td>
                            <td>Con <code>"true"</code> invia l'evento <code>ai_ask_send</code> al <code>dataLayer</code> (GA4/GTM). In ogni caso il widget emette il CustomEvent JS <code>ai-ask:send</code></td>
                        </tr>
                        <tr>
                            <td><code>data-questions</code></td>
                            <td>Auto (da lingua)</td>
                            <td>Domande suggerite personalizzate (CSV o JSON)</td>
                        </tr>
                        <tr>
                            <td><code>data-context-prefix</code></td>
                            <td><code>""</code></td>
                            <td>Prefisso da aggiungere prima della domanda per impostare "AI Persona"</td>
                        </tr>
                        <tr>
                            <td><code>data-default-question</code></td>
                            <td>Auto (da lingua)</td>
                            <td>Domanda di fallback se l'utente non scrive nulla</td>
                        </tr>
                        <tr>
                            <td><code>data-poweredby</code></td>
                            <td><code>"true"</code></td>
                            <td>Mostra badge "Powered by". Valori: <code>true</code>, <code>false</code></td>
                        </tr>
                        <tr>
                            <td><code>data-tools-url</code></td>
                            <td>URL widget</td>
                            <td>URL personalizzato per il badge "Powered by"</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="section-divider"></div>

            <!-- Examples -->
            <div class="content" id="examples">
                <h2><i class="fa fa-code" style="color: #b942f5;"></i> Esempi Pratici</h2>

                <!-- Example 1: Multi-AI -->
                <div class="example-card">
                    <h3><i class="fa fa-layer-group"></i> Multi-AI Personalizzato</h3>
                    <div class="ai-badges">
                        <span class="ai-badge chatgpt">ChatGPT</span>
                        <span class="ai-badge claude">Claude</span>
                        <span class="ai-badge perplexity">Perplexity</span>
                    </div>
                    <p class="description">
                        Usa 3 AI contemporaneamente con brand, lingua e colore personalizzati.
                    </p>
                    <div class="code-wrapper">
                        <div class="code-header">
                            <span class="code-label">HTML</span>
                            <button class="copy-button" onclick="copyCode(this)">📋 Copia</button>
                        </div>
                        <code>&lt;script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Chiedilo all'AI!"
        data-ai="chatgpt,claude,perplexity"
        data-language="it"
        data-color="b942f5"
        defer&gt;&lt;/script&gt;</code>
                    </div>
                </div>

                <!-- Example 2: Single AI -->
                <div class="example-card">
                    <h3><i class="fa fa-brain"></i> Solo Claude</h3>
                    <div class="ai-badges">
                        <span class="ai-badge claude">Claude</span>
                    </div>
                    <p class="description">
                        Configurazione con una sola AI specifica.
                    </p>
                    <div class="code-wrapper">
                        <div class="code-header">
                            <span class="code-label">HTML</span>
                            <button class="copy-button" onclick="copyCode(this)">📋 Copia</button>
                        </div>
                        <code>&lt;script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask Claude"
        data-ai="claude"
        data-language="en"
        defer&gt;&lt;/script&gt;</code>
                    </div>
                </div>

                <!-- Example 3: Custom Questions -->
                <div class="example-card">
                    <h3><i class="fa fa-question-circle"></i> Domande Personalizzate</h3>
                    <div class="ai-badges">
                        <span class="ai-badge chatgpt">ChatGPT</span>
                    </div>
                    <p class="description">
                        Definisci le tue domande suggerite personalizzate.
                    </p>
                    <div class="code-wrapper">
                        <div class="code-header">
                            <span class="code-label">HTML</span>
                            <button class="copy-button" onclick="copyCode(this)">📋 Copia</button>
                        </div>
                        <code>&lt;script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Il Mio Blog"
        data-language="it"
        data-questions="Come applico questa guida?, Esempio pratico?, Casi d'uso?"
        defer&gt;&lt;/script&gt;</code>
                    </div>
                </div>

                <!-- Example 4: AI Persona -->
                <div class="example-card">
                    <h3><i class="fa fa-user-circle"></i> AI Persona: Developer Helper</h3>
                    <div class="ai-badges">
                        <span class="ai-badge claude">Claude</span>
                    </div>
                    <p class="description">
                        Imposta un contesto/persona per l'AI usando <code>data-context-prefix</code>.
                    </p>
                    <div class="code-wrapper">
                        <div class="code-header">
                            <span class="code-label">HTML</span>
                            <button class="copy-button" onclick="copyCode(this)">📋 Copia</button>
                        </div>
                        <code>&lt;script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Dev Assistant"
        data-ai="claude"
        data-context-prefix="[YOU ARE A SENIOR DEVELOPER. Answer with practical examples.] "
        data-language="en"
        defer&gt;&lt;/script&gt;</code>
                    </div>
                </div>

                <!-- Example 5: No Branding -->
                <div class="example-card">
                    <h3><i class="fa fa-eye-slash"></i> Senza Badge "Powered by"</h3>
                    <div class="ai-badges">
                        <span class="ai-badge chatgpt">ChatGPT</span>
                    </div>
                    <p class="description">
                        Rimuovi il badge "Powered by" per un'integrazione più pulita.
                    </p>
                    <div class="code-wrapper">
                        <div class="code-header">
                            <span class="code-label">HTML</span>
                            <button class="copy-button" onclick="copyCode(this)">📋 Copia</button>
                        </div>
                        <code>&lt;script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="My Company"
        data-poweredby="false"
        defer&gt;&lt;/script&gt;</code>
                    </div>
                </div>

                <!-- Example 6: All AIs -->
                <div class="example-card">
                    <h3><i class="fa fa-star"></i> Tutte le 5 AI</h3>
                    <div class="ai-badges">
                        <span class="ai-badge chatgpt">ChatGPT</span>
                        <span class="ai-badge claude">Claude</span>
                        <span class="ai-badge perplexity">Perplexity</span>
                        <span class="ai-badge gemini">Gemini</span>
                        <span class="ai-badge grok">Grok</span>
                    </div>
                    <p class="description">
                        Configurazione completa con tutte le AI supportate.
                    </p>
                    <div class="code-wrapper">
                        <div class="code-header">
                            <span class="code-label">HTML</span>
                            <button class="copy-button" onclick="copyCode(this)">📋 Copia</button>
                        </div>
                        <code>&lt;script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask AI"
        data-ai="chatgpt,claude,perplexity,gemini,grok"
        data-language="it"
        defer&gt;&lt;/script&gt;</code>
                    </div>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Advanced -->
            <div class="content" id="advanced">
                <h2><i class="fa fa-flask" style="color: #b942f5;"></i> Configurazioni Avanzate</h2>

                <h3>Domande in formato JSON</h3>
                <p>Per domande più complesse, usa il formato JSON:</p>
                <div class="code-wrapper">
                    <div class="code-header">
                        <span class="code-label">HTML - JSON Questions</span>
                        <button class="copy-button" onclick="copyCode(this)">📋 Copia</button>
                    </div>
                    <code>&lt;script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Tech Blog"
        data-questions='["Spiega in parole semplici", "Mostra un esempio di codice", "Quali sono i pro e contro?"]'
        defer&gt;&lt;/script&gt;</code>
                </div>

                <h3>AI Persona per Content Marketing</h3>
                <p>Esempio di AI persona per un blog di marketing:</p>
                <div class="code-wrapper">
                    <div class="code-header">
                        <span class="code-label">HTML - Marketing Persona</span>
                        <button class="copy-button" onclick="copyCode(this)">📋 Copia</button>
                    </div>
                    <code>&lt;script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Marketing Blog"
        data-ai="chatgpt"
        data-context-prefix="[SEI UN MARKETING STRATEGIST. Rispondi con esempi pratici e metriche.] "
        data-language="it"
        data-questions="Come applico questa strategia?, ROI stimato?, Case study simili?"
        defer&gt;&lt;/script&gt;</code>
                </div>

                <h3>Colori Brand Personalizzati</h3>
                <p>Alcuni esempi di colori popolari:</p>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1em; margin: 2em 0;">
                    <div style="background: rgba(185, 66, 245, 0.15); border: 1px solid rgba(185, 66, 245, 0.3); padding: 1em; border-radius: 8px;">
                        <strong style="color: #b942f5;">Purple</strong><br/>
                        <code>b942f5</code>
                    </div>
                    <div style="background: rgba(239, 68, 68, 0.15); border: 1px solid rgba(239, 68, 68, 0.3); padding: 1em; border-radius: 8px;">
                        <strong style="color: #ef4444;">Red</strong><br/>
                        <code>ef4444</code>
                    </div>
                    <div style="background: rgba(59, 130, 246, 0.15); border: 1px solid rgba(59, 130, 246, 0.3); padding: 1em; border-radius: 8px;">
                        <strong style="color: #3b82f6;">Blue</strong><br/>
                        <code>3b82f6</code>
                    </div>
                    <div style="background: rgba(34, 197, 94, 0.15); border: 1px solid rgba(34, 197, 94, 0.3); padding: 1em; border-radius: 8px;">
                        <strong style="color: #22c55e;">Green</strong><br/>
                        <code>22c55e</code>
                    </div>
                </div>

                <h3>Multi-lingua Avanzato</h3>
                <p>Ogni lingua ha domande suggerite localizzate (mostrate come chips cliccabili), ad esempio:</p>
                <ul style="line-height: 2;">
                    <li><strong>Inglese (en):</strong> "Explain this page in simple terms", "Summarize the key points", "Give me a practical example"</li>
                    <li><strong>Italiano (it):</strong> "Spiegami questa pagina in modo semplice", "Riassumi i punti chiave", "Fammi un esempio pratico"</li>
                    <li><strong>Spagnolo (es):</strong> "Explícame esta página de forma sencilla", "Resume los puntos clave", "Dame un ejemplo práctico"</li>
                    <li><strong>Francese (fr):</strong> "Explique-moi cette page simplement", "Résume les points clés", "Donne-moi un exemple pratique"</li>
                    <li><strong>Tedesco (de):</strong> "Erkläre mir diese Seite einfach", "Fasse die wichtigsten Punkte zusammen", "Gib mir ein praktisches Beispiel"</li>
                </ul>

                <h3>Misurare l'uso del widget (GA4 / GTM)</h3>
                <p>Con <code>data-analytics="true"</code> il widget invia <code>{event: 'ai_ask_send', ai_provider: '...'}</code> al <code>dataLayer</code>. In alternativa puoi ascoltare l'evento JavaScript:</p>
                <div class="code-wrapper">
                    <div class="code-header">
                        <span class="code-label">JavaScript - Event hook</span>
                        <button class="copy-button" onclick="copyCode(this)">📋 Copia</button>
                    </div>
                    <code>window.addEventListener('ai-ask:send', function(e) {
    console.log(e.detail); // {ai, question, url, version}
});</code>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Privacy & Notes -->
            <div class="content">
                <h2><i class="fa fa-shield" style="color: #4ade80;"></i> Privacy e Note</h2>
                
                <div style="background: rgba(74, 222, 128, 0.1); border-left: 4px solid #4ade80; padding: 2em; border-radius: 8px; margin: 2em 0;">
                    <h3 style="margin-top: 0; color: #4ade80;">Privacy by Design</h3>
                    <p style="color: rgba(255, 255, 255, 0.85); line-height: 1.8;">
                        Il widget <strong>non raccoglie alcun dato</strong>. Non traccia utenti, non invia informazioni a server esterni, 
                        non usa cookies. È semplicemente un link intelligente che apre l'AI scelta con il contesto della pagina corrente.
                    </p>
                </div>

                <div style="background: rgba(255, 165, 0, 0.1); border-left: 4px solid #ffa500; padding: 2em; border-radius: 8px; margin: 2em 0;">
                    <h3 style="margin-top: 0; color: #ffa500;">Accessibilità Bot AI</h3>
                    <p style="color: rgba(255, 255, 255, 0.85); line-height: 1.8;">
                        Per funzionare al meglio, la tua pagina deve essere <strong>accessibile ai bot delle AI</strong>:
                    </p>
                    <ul style="color: rgba(255, 255, 255, 0.85); line-height: 1.8;">
                        <li>Nessun paywall o login obbligatorio</li>
                        <li>robots.txt configurato per permettere l'accesso</li>
                        <li>Contenuto facilmente scansionabile</li>
                    </ul>
                </div>
            </div>

            <div class="section-divider"></div>

            <!-- Back to main -->
            <div style="text-align: center; margin: 3em 0;">
                <p style="font-size: 1.1em; color: rgba(255, 255, 255, 0.7); margin-bottom: 2em;">
                    Hai altre domande? Torna alla pagina principale o contattami.
                </p>
                <a href="index.php" class="button primary"><i class="fa fa-arrow-left"></i> Torna alla Home</a>
                <a href="../../index.php#formMe" class="button alt" style="margin-left: 1em;"><i class="fa fa-envelope"></i> Contatti</a>
            </div>
        </article>
    </div>
</section>

<?php include("../../inc/footer.tpl"); ?>
<?php include("../../inc/cookies.tpl"); ?>
<?php include("../../inc/scripts.tpl"); ?>

<script>
    function copyCode(btn) {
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
