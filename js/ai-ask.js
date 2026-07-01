/**
 * AI Ask Widget v2.1.0 - Multi-AI Open Source Engagement Tool
 * by Matteo Bononi (matteobononi.it)
 * https://www.matteobononi.it/tools/gpt-ask/
 *
 * Let your visitors ask THEIR OWN AI about your page:
 * ChatGPT, Perplexity, Google AI Mode, Grok or Claude.
 *
 * Configuration via data-* attributes on the <script> tag:
 * - data-brand:            Text on the launcher button (default: "Ask AI")
 * - data-ai:               Provider(s), comma-separated (default: "chatgpt")
 *                          Available: chatgpt, claude, perplexity, gemini, grok
 * - data-language:         UI language: en, it, es, fr, de (default: auto from <html lang>, fallback "en")
 * - data-color:            Hex color without # (default: auto from first AI)
 * - data-questions:        Custom suggested questions (JSON array or comma-separated)
 * - data-default-question: Fallback question when the user sends an empty input
 * - data-context-prefix:   Text prepended to the prompt (AI persona / instructions)
 * - data-position:         center | right | left (default: "center")
 * - data-poweredby:        Show "Powered by" badge (default: "true")
 * - data-tools-url:        Custom URL for the badge
 * - data-analytics:        "true" to push {event:'ai_ask_send'} to window.dataLayer (default: off)
 *
 * The widget always dispatches a DOM CustomEvent 'ai-ask:send' on window
 * (detail: {ai, question, url}) so any site can hook into it. No data ever
 * leaves the page except the link the user explicitly opens.
 *
 * NOTE on Claude: Anthropic removed the ?q= prefill parameter from claude.ai
 * (Oct 2025). The widget copies the question to the clipboard, shows a toast
 * and opens claude.ai so the user can paste it (Ctrl/Cmd+V).
 */

(function() {
  'use strict';

  const WIDGET_VERSION = '2.1.0';

  // mode 'link'      → open URL + encoded prompt
  // mode 'clipboard' → copy prompt, toast, then open URL as-is
  const AI_PROVIDERS = {
    chatgpt: {
      name: 'ChatGPT',
      url: 'https://chatgpt.com/?hints=search&q=',
      color: '10a37f',
      mode: 'link'
    },
    perplexity: {
      name: 'Perplexity',
      url: 'https://www.perplexity.ai/search/new?q=',
      color: '20808d',
      mode: 'link'
    },
    gemini: {
      name: 'Google AI Mode',
      url: 'https://www.google.com/search?udm=50&aep=11&q=',
      color: '4285f4',
      mode: 'link'
    },
    grok: {
      name: 'Grok',
      url: 'https://x.com/i/grok?text=',
      color: '1da1f2',
      mode: 'link',
      loginRequired: true
    },
    claude: {
      name: 'Claude',
      url: 'https://claude.ai/new',
      color: 'cc785c',
      mode: 'clipboard'
    }
  };

  // UI strings by language
  const I18N = {
    en: {
      aria: 'Ask AI about this page',
      send: 'Send to',
      close: 'Close',
      copy: 'Copy question for any AI',
      copiedGeneric: 'Copied! Paste it into your favourite AI',
      copiedClaude: 'Question copied — paste it into Claude (Ctrl+V)',
      loginHint: 'Requires an X account',
      emptyAsk: 'Explain this page to me in simple terms'
    },
    it: {
      aria: 'Fai una domanda all\'AI su questa pagina',
      send: 'Invia a',
      close: 'Chiudi',
      copy: 'Copia la domanda per qualsiasi AI',
      copiedGeneric: 'Copiato! Incollalo nella tua AI preferita',
      copiedClaude: 'Domanda copiata — incollala in Claude (Ctrl+V)',
      loginHint: 'Richiede un account X',
      emptyAsk: 'Spiegami questa pagina in modo semplice'
    },
    es: {
      aria: 'Pregunta a la IA sobre esta página',
      send: 'Enviar a',
      close: 'Cerrar',
      copy: 'Copiar la pregunta para cualquier IA',
      copiedGeneric: '¡Copiado! Pégalo en tu IA favorita',
      copiedClaude: 'Pregunta copiada — pégala en Claude (Ctrl+V)',
      loginHint: 'Requiere una cuenta de X',
      emptyAsk: 'Explícame esta página de forma sencilla'
    },
    fr: {
      aria: 'Pose une question à l\'IA sur cette page',
      send: 'Envoyer à',
      close: 'Fermer',
      copy: 'Copier la question pour n\'importe quelle IA',
      copiedGeneric: 'Copié ! Collez-le dans votre IA préférée',
      copiedClaude: 'Question copiée — collez-la dans Claude (Ctrl+V)',
      loginHint: 'Nécessite un compte X',
      emptyAsk: 'Explique-moi cette page simplement'
    },
    de: {
      aria: 'Frag die KI zu dieser Seite',
      send: 'Senden an',
      close: 'Schließen',
      copy: 'Frage für jede KI kopieren',
      copiedGeneric: 'Kopiert! Füge es in deine Lieblings-KI ein',
      copiedClaude: 'Frage kopiert — füge sie in Claude ein (Strg+V)',
      loginHint: 'Erfordert ein X-Konto',
      emptyAsk: 'Erkläre mir diese Seite einfach'
    }
  };

  // Default suggested questions by language (universal, page-centric)
  const QUESTIONS = {
    en: [
      'Explain this page in simple terms',
      'Summarize the key points',
      'How does this apply to my case?',
      'What should I do next?',
      'Give me a practical example',
      'What are the pros and cons?',
      'Is this trustworthy? Verify it',
      'Go deeper on this topic'
    ],
    it: [
      'Spiegami questa pagina in modo semplice',
      'Riassumi i punti chiave',
      'Come si applica al mio caso?',
      'Cosa dovrei fare adesso?',
      'Fammi un esempio pratico',
      'Quali sono pro e contro?',
      'È affidabile? Verificalo',
      'Approfondisci questo argomento'
    ],
    es: [
      'Explícame esta página de forma sencilla',
      'Resume los puntos clave',
      '¿Cómo se aplica a mi caso?',
      '¿Qué debería hacer ahora?',
      'Dame un ejemplo práctico',
      '¿Cuáles son los pros y contras?',
      '¿Es fiable? Verifícalo',
      'Profundiza en este tema'
    ],
    fr: [
      'Explique-moi cette page simplement',
      'Résume les points clés',
      'Comment cela s\'applique-t-il à mon cas ?',
      'Que devrais-je faire ensuite ?',
      'Donne-moi un exemple pratique',
      'Quels sont les avantages et inconvénients ?',
      'Est-ce fiable ? Vérifie-le',
      'Approfondis ce sujet'
    ],
    de: [
      'Erkläre mir diese Seite einfach',
      'Fasse die wichtigsten Punkte zusammen',
      'Wie gilt das für meinen Fall?',
      'Was sollte ich als Nächstes tun?',
      'Gib mir ein praktisches Beispiel',
      'Was sind Vor- und Nachteile?',
      'Ist das vertrauenswürdig? Prüfe es',
      'Vertiefe dieses Thema'
    ]
  };

  // Inline SVG icons — no external dependency (v2.0 required Font Awesome)
  const ICONS = {
    chat: '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>',
    send: '<svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>',
    copy: '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="13" height="13" rx="2" ry="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg>',
    check: '<svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>'
  };

  // Escape user-provided strings before injecting into HTML
  function esc(s) {
    return String(s).replace(/[&<>"']/g, function(c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }

  // ---------------------------------------------------------------
  // Configuration
  // ---------------------------------------------------------------
  const script = document.currentScript || document.scripts[document.scripts.length - 1];
  const ds = (script && script.dataset) || {};

  let selectedAIs = ['chatgpt'];
  if (ds.ai) {
    const arr = ds.ai.toLowerCase().split(',').map(function(a) { return a.trim(); })
      .filter(function(a) { return AI_PROVIDERS[a]; });
    if (arr.length > 0) selectedAIs = arr;
  }

  let customQuestions = null;
  if (ds.questions) {
    try {
      customQuestions = JSON.parse(ds.questions);
    } catch (e) {
      customQuestions = ds.questions.split(',').map(function(q) { return q.trim(); })
        .filter(function(q) { return q; });
    }
    if (!Array.isArray(customQuestions) || customQuestions.length === 0) customQuestions = null;
  }

  // Language: explicit attribute > <html lang> > english
  const docLang = (document.documentElement.lang || '').slice(0, 2).toLowerCase();
  const language = (ds.language || (I18N[docLang] ? docLang : '') || 'en').slice(0, 2);
  const t = I18N[language] || I18N.en;

  const config = {
    brand: ds.brand || 'Ask AI',
    defaultQuestion: ds.defaultQuestion || null,
    color: (ds.color || '').replace(/[^0-9a-fA-F]/g, '') || null,
    showPoweredBy: ds.poweredby !== 'false',
    toolsUrl: ds.toolsUrl || 'https://www.matteobononi.it/tools/gpt-ask/?utm_source=widget&utm_medium=poweredby',
    position: ['center', 'right', 'left'].indexOf(ds.position) >= 0 ? ds.position : 'center',
    analytics: ds.analytics === 'true',
    contextPrefix: ds.contextPrefix || '',
    customQuestions: customQuestions,
    selectedAIs: selectedAIs
  };

  const primaryColor = (config.color && config.color.length === 6)
    ? config.color
    : AI_PROVIDERS[config.selectedAIs[0]].color;

  const rgb = [
    parseInt(primaryColor.slice(0, 2), 16),
    parseInt(primaryColor.slice(2, 4), 16),
    parseInt(primaryColor.slice(4, 6), 16)
  ].join(', ');

  function getQuestions() {
    return config.customQuestions || QUESTIONS[language] || QUESTIONS.en;
  }

  // ---------------------------------------------------------------
  // Prompt composition: question first (reads naturally in the AI),
  // page URL on its own line so the AI fetches it as context.
  // ---------------------------------------------------------------
  function composePrompt(question) {
    const pageUrl = location.href.split('#')[0];
    const q = (question || '').trim() || config.defaultQuestion || t.emptyAsk;
    return (config.contextPrefix + q + '\n\n' + pageUrl).trim();
  }

  function track(ai, question) {
    try {
      window.dispatchEvent(new CustomEvent('ai-ask:send', {
        detail: { ai: ai, question: question, url: location.href, version: WIDGET_VERSION }
      }));
      if (config.analytics && Array.isArray(window.dataLayer)) {
        window.dataLayer.push({ event: 'ai_ask_send', ai_provider: ai });
      }
    } catch (e) { /* never break the host page */ }
  }

  function copyText(text) {
    if (navigator.clipboard && navigator.clipboard.writeText) {
      return navigator.clipboard.writeText(text);
    }
    // Legacy fallback
    return new Promise(function(resolve, reject) {
      const ta = document.createElement('textarea');
      ta.value = text;
      ta.style.cssText = 'position:fixed;opacity:0';
      document.body.appendChild(ta);
      ta.select();
      try {
        document.execCommand('copy') ? resolve() : reject(new Error('copy failed'));
      } catch (e) { reject(e); }
      document.body.removeChild(ta);
    });
  }

  // ---------------------------------------------------------------
  // Widget DOM
  // ---------------------------------------------------------------
  function buildWidget() {
    const container = document.createElement('div');
    container.id = 'ai-ask-mini';
    container.className = 'ai-ask-mini ai-ask-pos-' + config.position;

    const isSingle = config.selectedAIs.length === 1;

    let aiButtonsHTML = '';
    if (isSingle) {
      const key = config.selectedAIs[0];
      const ai = AI_PROVIDERS[key];
      aiButtonsHTML =
        '<button type="button" class="ai-ask-send" data-ai="' + key + '" ' +
        'aria-label="' + esc(t.send) + ' ' + esc(ai.name) + '" title="' + esc(t.send) + ' ' + esc(ai.name) + '">' +
        ICONS.send +
        '</button>';
    } else {
      aiButtonsHTML = '<div class="ai-ask-buttons">';
      config.selectedAIs.forEach(function(key) {
        const ai = AI_PROVIDERS[key];
        const hint = ai.loginRequired ? ' — ' + t.loginHint : '';
        aiButtonsHTML +=
          '<button type="button" class="ai-ask-send ai-ask-send-multi" data-ai="' + key + '" ' +
          'style="--ai-dot:#' + ai.color + '" ' +
          'aria-label="' + esc(t.send) + ' ' + esc(ai.name) + '" title="' + esc(t.send) + ' ' + esc(ai.name) + esc(hint) + '">' +
          '<span class="ai-ask-dot" aria-hidden="true"></span>' +
          '<span class="ai-ask-name">' + esc(ai.name) + '</span>' +
          '</button>';
      });
      aiButtonsHTML += '</div>';
    }

    // Up to 3 suggested-question chips
    const pool = getQuestions().slice();
    let chipsHTML = '';
    for (let i = 0; i < 3 && pool.length > 0; i++) {
      const q = pool.splice(Math.floor(Math.random() * pool.length), 1)[0];
      chipsHTML += '<button type="button" class="ai-ask-chip-q">' + esc(q) + '</button>';
    }

    container.innerHTML =
      '<div class="ai-ask-toast" role="status" aria-live="polite" hidden></div>' +
      '<button type="button" id="ai-ask-launcher" class="ai-ask-launcher" aria-expanded="false" aria-controls="ai-ask-box">' +
      ICONS.chat + '<span>' + esc(config.brand) + '</span>' +
      '</button>' +
      '<div id="ai-ask-box" class="ai-ask-box" role="dialog" aria-label="' + esc(t.aria) + '" hidden>' +
        '<button type="button" class="ai-ask-close" aria-label="' + esc(t.close) + '">&times;</button>' +
        '<div class="ai-ask-chips">' + chipsHTML + '</div>' +
        '<div class="ai-ask-input-wrapper">' +
          '<input id="ai-ask-input" class="ai-ask-input" type="text" autocomplete="off" />' +
          '<button type="button" class="ai-ask-copy" aria-label="' + esc(t.copy) + '" title="' + esc(t.copy) + '">' + ICONS.copy + '</button>' +
          (isSingle ? aiButtonsHTML : '') +
        '</div>' +
        (isSingle ? '' : aiButtonsHTML) +
        (config.showPoweredBy
          ? '<div class="ai-ask-poweredby"><a href="' + esc(config.toolsUrl) + '" target="_blank" rel="noopener noreferrer">Powered by <strong>AI Ask Widget</strong> — free, add it to your site</a></div>'
          : '') +
      '</div>';

    return container;
  }

  // ---------------------------------------------------------------
  // Styles
  // ---------------------------------------------------------------
  function injectStyles() {
    const style = document.createElement('style');
    style.textContent =
      '.ai-ask-mini{position:fixed;bottom:16px;z-index:99999;font-family:system-ui,-apple-system,"Segoe UI",Roboto,sans-serif;font-size:14px;line-height:1.5;display:flex;flex-direction:column;align-items:center}' +
      '.ai-ask-pos-center{left:50%;transform:translateX(-50%)}' +
      '.ai-ask-pos-right{right:16px;align-items:flex-end}' +
      '.ai-ask-pos-left{left:16px;align-items:flex-start}' +

      '.ai-ask-launcher{display:inline-flex;align-items:center;gap:.5em;border:0;border-radius:999px;padding:.7em 1.4em;cursor:pointer;background:rgba(' + rgb + ',.92);color:#fff;font-size:14px;font-weight:600;box-shadow:0 4px 16px rgba(0,0,0,.35);transition:transform .2s ease,box-shadow .2s ease;font-family:inherit}' +
      '.ai-ask-launcher:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,0,0,.45);background:rgba(' + rgb + ',1)}' +
      '.ai-ask-launcher svg{flex-shrink:0}' +

      '.ai-ask-box{position:relative;display:flex;flex-direction:column;gap:10px;margin-top:10px;background:rgba(18,18,22,.92);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);padding:14px;padding-top:18px;border-radius:14px;box-shadow:0 12px 40px rgba(0,0,0,.5);width:min(520px,92vw);border:1px solid rgba(255,255,255,.12)}' +
      '.ai-ask-box[hidden]{display:none}' +

      '.ai-ask-chips{display:flex;flex-wrap:wrap;gap:6px;padding-right:24px}' +
      '.ai-ask-chip-q{border:1px solid rgba(255,255,255,.18);background:rgba(255,255,255,.06);color:rgba(255,255,255,.85);border-radius:999px;padding:.35em .9em;font-size:12px;cursor:pointer;transition:all .15s ease;font-family:inherit}' +
      '.ai-ask-chip-q:hover{background:rgba(' + rgb + ',.25);border-color:rgba(' + rgb + ',.6)}' +

      '.ai-ask-input-wrapper{display:flex;align-items:center;gap:8px;min-width:0}' +
      '.ai-ask-input{flex:1;min-width:80px;border:1px solid rgba(255,255,255,.15);background:rgba(255,255,255,.06);color:#fff;border-radius:9px;padding:9px 12px;font-size:14px;font-family:inherit;transition:border-color .2s ease}' +
      '.ai-ask-input:focus{outline:none;border-color:rgba(' + rgb + ',.7);background:rgba(255,255,255,.09)}' +
      '.ai-ask-input::placeholder{color:rgba(255,255,255,.45)}' +

      '.ai-ask-send,.ai-ask-copy{display:inline-flex;align-items:center;justify-content:center;gap:6px;border:0;border-radius:9px;cursor:pointer;color:#fff;font-weight:600;font-size:13px;font-family:inherit;transition:all .15s ease;flex-shrink:0}' +
      '.ai-ask-send{background:rgba(' + rgb + ',.85);min-width:36px;height:36px;padding:0 10px}' +
      '.ai-ask-send:hover{background:rgba(' + rgb + ',1);transform:translateY(-1px)}' +
      '.ai-ask-copy{background:rgba(255,255,255,.08);border:1px solid rgba(255,255,255,.15);min-width:36px;height:36px;color:rgba(255,255,255,.75)}' +
      '.ai-ask-copy:hover{background:rgba(255,255,255,.15);color:#fff}' +

      '.ai-ask-buttons{display:flex;flex-wrap:wrap;gap:6px}' +
      '.ai-ask-send-multi{flex:1 1 auto;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);height:34px;padding:0 12px}' +
      '.ai-ask-send-multi:hover{background:rgba(255,255,255,.14);transform:translateY(-1px)}' +
      '.ai-ask-dot{width:9px;height:9px;border-radius:50%;background:var(--ai-dot,#888);flex-shrink:0}' +
      '.ai-ask-name{white-space:nowrap;font-size:12.5px}' +

      '.ai-ask-close{position:absolute;top:6px;right:8px;border:0;background:transparent;color:rgba(255,255,255,.55);font-size:20px;line-height:1;cursor:pointer;padding:4px 8px;transition:color .15s ease;font-family:inherit}' +
      '.ai-ask-close:hover{color:#fff}' +

      '.ai-ask-poweredby{font-size:11.5px;text-align:center;border-top:1px solid rgba(255,255,255,.1);padding-top:8px}' +
      '.ai-ask-poweredby a{color:rgba(255,255,255,.55);text-decoration:none}' +
      '.ai-ask-poweredby a:hover{color:#fff}' +

      '.ai-ask-toast{position:absolute;bottom:calc(100% + 10px);left:50%;transform:translateX(-50%);background:rgba(18,18,22,.95);color:#fff;border:1px solid rgba(' + rgb + ',.6);border-radius:10px;padding:.6em 1.1em;font-size:13px;box-shadow:0 8px 24px rgba(0,0,0,.45);width:max-content;max-width:92vw;text-align:center}' +
      '.ai-ask-toast[hidden]{display:none}' +

      '@media (prefers-color-scheme: light){' +
        '.ai-ask-box{background:rgba(255,255,255,.96);border-color:rgba(0,0,0,.12)}' +
        '.ai-ask-input{background:rgba(0,0,0,.04);color:#111;border-color:rgba(0,0,0,.15)}' +
        '.ai-ask-input:focus{background:rgba(0,0,0,.06)}' +
        '.ai-ask-input::placeholder{color:rgba(0,0,0,.45)}' +
        '.ai-ask-chip-q{background:rgba(0,0,0,.05);border-color:rgba(0,0,0,.15);color:rgba(0,0,0,.75)}' +
        '.ai-ask-chip-q:hover{background:rgba(' + rgb + ',.15)}' +
        '.ai-ask-copy{background:rgba(0,0,0,.05);border-color:rgba(0,0,0,.15);color:rgba(0,0,0,.6)}' +
        '.ai-ask-copy:hover{background:rgba(0,0,0,.1);color:#111}' +
        '.ai-ask-send-multi{background:rgba(0,0,0,.05);border-color:rgba(0,0,0,.14);color:#111}' +
        '.ai-ask-send-multi:hover{background:rgba(0,0,0,.1)}' +
        '.ai-ask-close{color:rgba(0,0,0,.5)}' +
        '.ai-ask-close:hover{color:#000}' +
        '.ai-ask-poweredby{border-color:rgba(0,0,0,.1)}' +
        '.ai-ask-poweredby a{color:rgba(0,0,0,.5)}' +
        '.ai-ask-poweredby a:hover{color:#000}' +
        '.ai-ask-toast{background:rgba(255,255,255,.98);color:#111;border-color:rgba(' + rgb + ',.5)}' +
      '}';
    document.head.appendChild(style);
  }

  // ---------------------------------------------------------------
  // Behaviour
  // ---------------------------------------------------------------
  function init() {
    injectStyles();
    const widget = buildWidget();
    document.body.appendChild(widget);

    const launcher = widget.querySelector('.ai-ask-launcher');
    const box = widget.querySelector('.ai-ask-box');
    const input = widget.querySelector('.ai-ask-input');
    const closeBtn = widget.querySelector('.ai-ask-close');
    const copyBtn = widget.querySelector('.ai-ask-copy');
    const toast = widget.querySelector('.ai-ask-toast');
    const sendButtons = widget.querySelectorAll('.ai-ask-send');
    const chips = widget.querySelectorAll('.ai-ask-chip-q');

    // Placeholder: explicit default question or a random suggestion
    const qs = getQuestions();
    input.placeholder = config.defaultQuestion || qs[Math.floor(Math.random() * qs.length)];

    let toastTimer = null;
    function showToast(msg, ms) {
      toast.textContent = msg;
      toast.hidden = false;
      clearTimeout(toastTimer);
      toastTimer = setTimeout(function() { toast.hidden = true; }, ms || 3200);
    }

    function openBox() {
      box.hidden = false;
      launcher.setAttribute('aria-expanded', 'true');
      setTimeout(function() { input.focus(); }, 80);
    }

    function hideBox() {
      box.hidden = true;
      launcher.setAttribute('aria-expanded', 'false');
    }

    function sendTo(aiKey) {
      const ai = AI_PROVIDERS[aiKey];
      if (!ai) return;
      const question = input.value.trim();
      const prompt = composePrompt(question);
      track(aiKey, question || '(default)');

      if (ai.mode === 'clipboard') {
        // claude.ai dropped ?q= support (Oct 2025): copy + open + toast
        copyText(prompt).then(function() {
          showToast(t.copiedClaude, 4000);
        }).catch(function() { /* clipboard denied: still open the AI */ });
        window.open(ai.url, '_blank', 'noopener');
      } else {
        window.open(ai.url + encodeURIComponent(prompt), '_blank', 'noopener');
      }
      input.value = '';
      hideBox();
    }

    launcher.addEventListener('click', function(e) {
      e.stopPropagation();
      if (box.hidden) { openBox(); } else { hideBox(); }
    });

    closeBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      hideBox();
    });

    copyBtn.addEventListener('click', function(e) {
      e.stopPropagation();
      const prompt = composePrompt(input.value.trim());
      copyText(prompt).then(function() {
        track('clipboard', input.value.trim() || '(default)');
        copyBtn.innerHTML = ICONS.check;
        showToast(t.copiedGeneric);
        setTimeout(function() { copyBtn.innerHTML = ICONS.copy; }, 2000);
      }).catch(function() { /* ignore */ });
    });

    sendButtons.forEach(function(btn) {
      btn.addEventListener('click', function(e) {
        e.stopPropagation();
        sendTo(btn.dataset.ai);
      });
    });

    chips.forEach(function(chip) {
      chip.addEventListener('click', function(e) {
        e.stopPropagation();
        input.value = chip.textContent;
        input.focus();
      });
    });

    input.addEventListener('keydown', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        sendTo(config.selectedAIs[0]);
      }
      if (e.key === 'Escape') {
        e.preventDefault();
        hideBox();
      }
    });

    document.addEventListener('click', function(e) {
      if (!box.hidden && !box.contains(e.target) && !launcher.contains(e.target)) {
        hideBox();
      }
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
