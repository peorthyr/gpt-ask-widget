/**
 * AI Ask Widget - Multi-AI Open Source Engagement Tool
 * by Matteo Bononi (matteobononi.it)
 * 
 * Ask your content to ChatGPT, Claude, Perplexity, Gemini, or Grok!
 * 
 * Configuration via data-* attributes:
 * - data-brand: Brand name (default: "Ask AI")
 * - data-ai: AI provider(s) to use - single or comma-separated (default: "chatgpt")
 *   Available: chatgpt, claude, perplexity, gemini, grok
 *   Examples: "chatgpt" | "claude" | "chatgpt,claude,perplexity"
 * - data-default-question: Fallback question (also used as placeholder if set)
 * - data-color: Button color (default: auto from AI provider)
 * - data-poweredby: Show "Powered by" badge (default: true)
 * - data-questions: JSON array of custom questions, or comma-separated (optional)
 * - data-language: Language code for default questions (default: "en", supports "it", "es", "fr", "de")
 * - data-context-prefix: Prefix added before the question to set AI context/tone (optional)
 */

(function() {
  'use strict';

  // AI Providers Configuration
  const AI_PROVIDERS = {
    chatgpt: {
      name: 'ChatGPT',
      url: 'https://chatgpt.com/?hints=search&q=',
      icon: '🤖',
      color: '10a37f'
    },
    claude: {
      name: 'Claude',
      url: 'https://claude.ai/new?q=',
      icon: '🧠',
      color: 'cc785c'
    },
    perplexity: {
      name: 'Perplexity',
      url: 'https://www.perplexity.ai/search/new?q=',
      icon: '🔍',
      color: '20808d'
    },
    gemini: {
      name: 'Gemini',
      url: 'https://www.google.com/search?udm=50&aep=11&q=',
      icon: '✨',
      color: '4285f4'
    },
    grok: {
      name: 'Grok',
      url: 'https://x.com/i/grok?text=',
      icon: '⚡',
      color: '1da1f2'
    }
  };

  // Aria labels by language for accessibility
  const ariaLabelsByLanguage = {
    en: 'Ask AI about this page',
    it: 'Fai una domanda all\'AI su questa pagina',
    es: 'Pregunta a la IA sobre esta página',
    fr: 'Pose une question à l\'IA sur cette page',
    de: 'Frag die KI zu dieser Seite'
  };

  // Default questions by language (universal, not brand-specific)
  const defaultQuestionsByLanguage = {
    en: [
      'Who are you?',
      'What does this site offer?',
      'Tell me about your services',
      'How can I contact you?',
      'What makes you different?',
      'How does this work?',
      'What are your prices?',
      'Do you have testimonials?',
      'What\'s your experience?',
      'Can you help with my needs?',
      'What are your certifications?',
      'How long have you been in business?',
      'What\'s your unique value?',
      'Are you available now?',
      'What languages do you speak?'
    ],
    it: [
      'Chi sei?',
      'Cosa offre questo sito?',
      'Parlami dei tuoi servizi',
      'Come posso contattarti?',
      'Cosa ti rende diverso?',
      'Come funziona?',
      'Quali sono i tuoi prezzi?',
      'Hai testimonianze?',
      'Qual è la tua esperienza?',
      'Puoi aiutare con le mie esigenze?',
      'Quali sono le tue certificazioni?',
      'Da quanto tempo lavori in questo settore?',
      'Qual è il tuo valore unico?',
      'Sei disponibile adesso?',
      'Quali lingue parli?'
    ],
    es: [
      '¿Quién eres?',
      '¿Qué ofrece este sitio?',
      'Cuéntame sobre tus servicios',
      '¿Cómo puedo contactarte?',
      '¿Qué te hace diferente?',
      '¿Cómo funciona?',
      '¿Cuáles son tus precios?',
      '¿Tienes testimonios?',
      '¿Cuál es tu experiencia?',
      '¿Puedes ayudar con mis necesidades?',
      '¿Cuáles son tus certificaciones?',
      '¿Cuánto tiempo llevas en el negocio?',
      '¿Cuál es tu valor único?',
      '¿Estás disponible ahora?',
      '¿Qué idiomas hablas?'
    ],
    fr: [
      'Qui êtes-vous?',
      'Que propose ce site?',
      'Parlez-moi de vos services',
      'Comment puis-je vous contacter?',
      'Qu\'est-ce qui vous rend différent?',
      'Comment ça marche?',
      'Quels sont vos tarifs?',
      'Avez-vous des témoignages?',
      'Quelle est votre expérience?',
      'Pouvez-vous m\'aider?',
      'Quelles sont vos certifications?',
      'Depuis combien de temps travaillez-vous?',
      'Quel est votre valeur unique?',
      'Êtes-vous disponible maintenant?',
      'Quelles langues parlez-vous?'
    ],
    de: [
      'Wer bist du?',
      'Was bietet diese Website an?',
      'Erzähl mir von deinen Dienstleistungen',
      'Wie kann ich dich kontaktieren?',
      'Was macht dich anders?',
      'Wie funktioniert es?',
      'Was sind deine Preise?',
      'Hast du Testimonials?',
      'Wie ist deine Erfahrung?',
      'Kannst du mir helfen?',
      'Was sind deine Zertifizierungen?',
      'Wie lange bist du im Geschäft?',
      'Was ist dein einzigartiger Wert?',
      'Bist du jetzt verfügbar?',
      'Welche Sprachen sprichst du?'
    ]
  };

  // Find script tag and extract data attributes
  const script = document.currentScript || document.scripts[document.scripts.length - 1];
  
  // Parse AI providers from data attribute
  let selectedAIs = ['chatgpt']; // default
  if (script?.dataset?.ai) {
    const aiString = script.dataset.ai.toLowerCase().trim();
    const aiArray = aiString.split(',').map(ai => ai.trim()).filter(ai => AI_PROVIDERS[ai]);
    if (aiArray.length > 0) {
      selectedAIs = aiArray;
    }
  }

  // Parse custom questions from data attribute
  let customQuestions = null;
  if (script?.dataset?.questions) {
    try {
      // Try to parse as JSON first
      customQuestions = JSON.parse(script.dataset.questions);
    } catch (e) {
      // Fallback to comma-separated string
      customQuestions = script.dataset.questions.split(',').map(q => q.trim()).filter(q => q);
    }
  }

  const config = {
    brand: script?.dataset?.brand || 'Ask AI',
    defaultQuestion: script?.dataset?.defaultQuestion || null,
    color: script?.dataset?.color || null, // will default to AI color if not set
    showPoweredBy: script?.dataset?.poweredby !== 'false',
    toolsUrl: script?.dataset?.toolsUrl || 'https://matteobononi.it/tools/ai-ask/',
    language: script?.dataset?.language || 'en',
    customQuestions: customQuestions,
    contextPrefix: script?.dataset?.contextPrefix || '',
    selectedAIs: selectedAIs
  };

  // Determine primary color (first AI's color or custom)
  const primaryColor = config.color || AI_PROVIDERS[config.selectedAIs[0]].color;

  // Get questions array (custom > language defaults > english fallback)
  const getQuestions = () => {
    if (config.customQuestions && config.customQuestions.length > 0) {
      return config.customQuestions;
    }
    const lang = config.language || 'en';
    return defaultQuestionsByLanguage[lang] || defaultQuestionsByLanguage['en'];
  };

  // Create widget container
  function createWidget() {
    const container = document.createElement('div');
    container.id = 'ai-ask-mini';
    container.className = 'ai-ask-mini';
    container.setAttribute('aria-live', 'polite');

    const ariaLabel = ariaLabelsByLanguage[config.language] || ariaLabelsByLanguage.en;
    const isSingleAI = config.selectedAIs.length === 1;
    const primaryAI = AI_PROVIDERS[config.selectedAIs[0]];
    
    // Build AI buttons HTML (for multi-AI)
    let aiButtonsHTML = '';
    if (!isSingleAI) {
      aiButtonsHTML = '<div class="ai-ask-buttons">';
      config.selectedAIs.forEach(aiKey => {
        const ai = AI_PROVIDERS[aiKey];
        aiButtonsHTML += `
          <button class="ai-ask-send-btn" 
                  data-ai="${aiKey}" 
                  data-color="${ai.color}"
                  title="Invia a ${ai.name}"
                  aria-label="Invia a ${ai.name}"
                  style="background: rgba(${parseInt(ai.color.slice(0,2), 16)}, ${parseInt(ai.color.slice(2,4), 16)}, ${parseInt(ai.color.slice(4,6), 16)}, 0.8);">
            <span class="ai-btn-icon">${ai.icon}</span> ${ai.name}
          </button>
        `;
      });
      aiButtonsHTML += '</div>';
    }

    const html = `
      <button id="ai-ask-chip" class="ai-ask-chip" aria-expanded="false" aria-controls="ai-ask-box">
        <i class="fa fa-comments-o"></i> ${config.brand}
      </button>

      <div id="ai-ask-box" class="ai-ask-box ai-ask-box-hidden" role="dialog" aria-label="${ariaLabel}">
        <div class="ai-ask-input-wrapper">
          <input id="ai-ask-input" class="ai-ask-input" type="text" />
          ${isSingleAI ? `
          <button id="ai-ask-send" class="ai-ask-send" aria-label="Send to AI" title="Invia a ${primaryAI.name}">
            <span class="ai-icon">${primaryAI.icon}</span>
          </button>
          ` : ''}
        </div>
        ${aiButtonsHTML}
        <button id="ai-ask-close" class="ai-ask-close" aria-label="Close">×</button>
        ${config.showPoweredBy ? `
          <div class="ai-ask-poweredby">
            <a href="${config.toolsUrl}" target="_blank" rel="noopener noreferrer" title="AI Ask Widget by Matteo Bononi">
              Powered by <strong>Matteo Bononi</strong>, put it on your site too!
            </a>
          </div>
        ` : ''}
      </div>
    `;

    container.innerHTML = html;
    return container;
  }

  // Inject styles
  function injectStyles() {
    const style = document.createElement('style');
    style.textContent = `
      .ai-ask-mini {
        position: fixed;
        left: 50%;
        bottom: 16px;
        transform: translateX(-50%);
        z-index: 99999;
        font-family: inherit;
      }

      .ai-ask-chip {
        border: 0;
        border-radius: 4px;
        padding: 0.75em 1.5em;
        cursor: pointer;
        background: rgba(${parseInt(primaryColor.slice(0,2), 16)}, ${parseInt(primaryColor.slice(2,4), 16)}, ${parseInt(primaryColor.slice(4,6), 16)}, 0.8);
        color: #fff;
        font-size: 14px;
        line-height: 1.5;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
        font-weight: 500;
      }

      .ai-ask-chip:hover {
        background: rgba(${parseInt(primaryColor.slice(0,2), 16)}, ${parseInt(primaryColor.slice(2,4), 16)}, ${parseInt(primaryColor.slice(4,6), 16)}, 1);
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.4);
      }

      .ai-ask-chip i {
        margin-right: 0.5em;
      }

      .ai-ask-box {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 8px;
        background: rgba(0, 0, 0, 0.85);
        padding: 8px;
        padding-top: 40px;
        border-radius: 4px;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.4);
        width: min(500px, 90vw);
        border: 1px solid rgba(255, 255, 255, 0.1);
        position: relative;
      }

      .ai-ask-box.ai-ask-box-hidden {
        display: none;
      }

      .ai-ask-input-wrapper {
        display: flex;
        align-items: center;
        gap: 8px;
        flex: 1 1 auto;
        min-width: 0;
      }

      .ai-ask-input {
        flex: 1;
        min-width: 100px;
        border: 1px solid rgba(255, 255, 255, 0.15);
        background: rgba(255, 255, 255, 0.05);
        color: #fff;
        border-radius: 4px;
        padding: 8px 10px;
        font-size: 13px;
        line-height: 1.4;
        transition: all 0.2s ease;
      }

      .ai-ask-input:focus {
        outline: none;
        background: rgba(255, 255, 255, 0.08);
        border-color: rgba(255, 255, 255, 0.25);
      }

      .ai-ask-input::placeholder {
        color: rgba(255, 255, 255, 0.5);
      }

      .ai-ask-send {
        border: 0;
        border-radius: 4px;
        padding: 8px 10px;
        cursor: pointer;
        background: rgba(${parseInt(primaryColor.slice(0,2), 16)}, ${parseInt(primaryColor.slice(2,4), 16)}, ${parseInt(primaryColor.slice(4,6), 16)}, 0.8);
        color: #fff;
        font-weight: 600;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        line-height: 1;
        min-width: 32px;
        height: 32px;
        flex-shrink: 0;
      }

      .ai-ask-send:hover {
        background: rgba(${parseInt(primaryColor.slice(0,2), 16)}, ${parseInt(primaryColor.slice(2,4), 16)}, ${parseInt(primaryColor.slice(4,6), 16)}, 1);
        transform: translateY(-1px);
      }

      .ai-ask-send .ai-icon {
        font-size: 16px;
        line-height: 1;
      }

      /* AI Send Buttons (Multi-AI) */
      .ai-ask-buttons {
        display: flex;
        gap: 6px;
        flex-wrap: wrap;
        justify-content: center;
        padding: 8px 0 4px;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
      }

      .ai-ask-send-btn {
        border: 0;
        border-radius: 4px;
        padding: 8px 12px;
        cursor: pointer;
        color: #fff;
        font-weight: 500;
        transition: all 0.2s ease;
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 13px;
        line-height: 1;
        white-space: nowrap;
      }

      .ai-ask-send-btn:hover {
        opacity: 1 !important;
        transform: translateY(-1px);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
      }

      .ai-ask-send-btn .ai-btn-icon {
        font-size: 16px;
        line-height: 1;
      }

      .ai-ask-close {
        border: 0;
        background: transparent;
        color: rgba(255, 255, 255, 0.6);
        font-size: 18px;
        line-height: 1;
        cursor: pointer;
        padding: 6px 8px;
        transition: color 0.2s ease;
        flex-shrink: 0;
        min-width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        position: absolute;
        top: 8px;
        right: 8px;
      }

      .ai-ask-close:hover {
        color: rgba(255, 255, 255, 1);
      }

      .ai-ask-poweredby {
        font-size: 12px;
        text-align: center;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
        padding-top: 6px;
        margin-top: 6px;
        width: 100%;
      }

      .ai-ask-poweredby a {
        color: rgba(255, 255, 255, 0.6);
        text-decoration: none;
        transition: color 0.2s ease;
      }

      .ai-ask-poweredby a:hover {
        color: rgba(255, 255, 255, 1);
      }

      .ai-ask-poweredby strong {
        font-weight: 600;
      }

      @media (prefers-color-scheme: light) {
        .ai-ask-chip {
          background: #ddd;
          color: #111;
        }

        .ai-ask-chip:hover {
          background: #ccc;
        }

        .ai-ask-box {
          background: rgba(255, 255, 255, 0.95);
          border-color: rgba(0, 0, 0, 0.1);
        }

        .ai-ask-input {
          background: rgba(0, 0, 0, 0.05);
          color: #111;
          border-color: rgba(0, 0, 0, 0.15);
        }

        .ai-ask-input:focus {
          background: rgba(0, 0, 0, 0.08);
          border-color: rgba(0, 0, 0, 0.25);
        }

        .ai-ask-input::placeholder {
          color: rgba(0, 0, 0, 0.5);
        }

        .ai-ask-send {
          background: #ddd;
          color: #111;
        }

        .ai-ask-send:hover {
          background: #ccc;
        }

        .ai-ask-close {
          color: rgba(0, 0, 0, 0.6);
        }

        .ai-ask-close:hover {
          color: rgba(0, 0, 0, 1);
        }

        .ai-ask-poweredby {
          border-color: rgba(0, 0, 0, 0.1);
        }

        .ai-ask-poweredby a {
          color: rgba(0, 0, 0, 0.6);
        }

        .ai-ask-poweredby a:hover {
          color: rgba(0, 0, 0, 1);
        }
      }
    `;
    document.head.appendChild(style);
  }

  // Initialize widget
  function init() {
    // Inject styles
    injectStyles();

    // Create and append widget
    const widget = createWidget();
    document.body.appendChild(widget);

    // Get elements
    const chip = document.getElementById('ai-ask-chip');
    const box = document.getElementById('ai-ask-box');
    const input = document.getElementById('ai-ask-input');
    const sendButton = document.getElementById('ai-ask-send');
    const close = document.getElementById('ai-ask-close');
    const aiButtons = document.querySelectorAll('.ai-ask-send-btn');
    const isSingleAI = config.selectedAIs.length === 1;

    // Set placeholder: prioritize data-default-question, fallback to random
    const questions = getQuestions();
    const placeholder = config.defaultQuestion || questions[Math.floor(Math.random() * questions.length)];
    input.placeholder = placeholder;

    // Functions
    const open = () => {
      box.classList.remove('ai-ask-box-hidden');
      chip.setAttribute('aria-expanded', 'true');
      setTimeout(() => input.focus(), 100);
    };

    const hide = () => {
      box.classList.add('ai-ask-box-hidden');
      chip.setAttribute('aria-expanded', 'false');
      input.value = '';
    };

    const openAI = (aiKey, question) => {
      const pageUrl = location.href.split('#')[0];
      const questionText = question || config.defaultQuestion || '';
      const q = `${config.contextPrefix}${pageUrl} ${questionText}`.trim();
      const ai = AI_PROVIDERS[aiKey];
      const url = `${ai.url}${encodeURIComponent(q)}`;
      window.open(url, '_blank', 'noopener');
    };

    // Event listeners
    chip.addEventListener('click', (e) => {
      e.stopPropagation();
      if (box.classList.contains('ai-ask-box-hidden')) {
        open();
      } else {
        hide();
      }
    });

    close.addEventListener('click', (e) => {
      e.stopPropagation();
      hide();
    });

    // Single AI send button
    if (sendButton) {
      sendButton.addEventListener('click', (e) => {
        e.stopPropagation();
        openAI(config.selectedAIs[0], input.value);
        hide();
      });
    }

    // Multi-AI buttons
    aiButtons.forEach(button => {
      button.addEventListener('click', (e) => {
        e.stopPropagation();
        const aiKey = button.dataset.ai;
        openAI(aiKey, input.value);
        hide();
      });
    });

    input.addEventListener('keydown', (e) => {
      if (e.key === 'Enter') {
        e.preventDefault();
        if (isSingleAI && sendButton) {
          sendButton.click();
        } else if (aiButtons.length > 0) {
          aiButtons[0].click();
        }
      }
      if (e.key === 'Escape') {
        e.preventDefault();
        hide();
      }
    });

    // Close when clicking outside
    document.addEventListener('click', (e) => {
      if (!box.contains(e.target) && !chip.contains(e.target) && !box.classList.contains('ai-ask-box-hidden')) {
        hide();
      }
    });
  }

  // Wait for DOM ready
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
