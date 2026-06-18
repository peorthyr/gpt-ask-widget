/**
 * AI Ask Widget - Multi-AI Open Source Engagement Tool
 * by Matteo Bononi (matteobononi.it)
 * 
 * Simple version: Each AI gets its own button
 */

(function() {
    'use strict';
    
    const AI_PROVIDERS = {
        chatgpt: {
            name: 'ChatGPT',
            url: 'https://chatgpt.com/?hints=search&q=',
            icon: '🤖',
            color: '#10a37f'
        },
        claude: {
            name: 'Claude',
            url: 'https://claude.ai/new?q=',
            icon: '🧠',
            color: '#cc9567'
        },
        perplexity: {
            name: 'Perplexity',
            url: 'https://www.perplexity.ai/search/new?q=',
            icon: '🔍',
            color: '#20a4f3'
        },
        gemini: {
            name: 'Gemini',
            url: 'https://www.google.com/search?udm=50&aep=11&q=',
            icon: '✨',
            color: '#4285f4'
        },
        grok: {
            name: 'Grok',
            url: 'https://x.com/i/grok?text=',
            icon: '⚡',
            color: '#000000'
        }
    };
    
    function openAI(aiId, question) {
        const ai = AI_PROVIDERS[aiId];
        if (!ai) return;
        
        const url = ai.url + encodeURIComponent(question);
        window.open(url, '_blank', 'noopener,noreferrer');
    }
    
    function createWidget(config) {
        const ais = config.ai.split(',').map(ai => ai.trim());
        const hasMultipleAIs = ais.length > 1;
        
        let buttonsHTML = '';
        ais.forEach(aiId => {
            const ai = AI_PROVIDERS[aiId];
            if (ai) {
                const buttonText = hasMultipleAIs 
                    ? `${ai.icon} ${config.buttonText} su ${ai.name}` 
                    : `${ai.icon} ${config.buttonText}`;
                    
                buttonsHTML += `
                    <button type="button" class="ai-ask-send" data-ai="${aiId}" style="background-color: ${ai.color};">
                        ${buttonText}
                    </button>
                `;
            }
        });
        
        const widget = document.createElement('div');
        widget.className = 'ai-ask-widget';
        widget.innerHTML = `
            <textarea 
                placeholder="${config.placeholder}" 
                rows="${config.rows}"
            ></textarea>
            <div class="ai-ask-buttons ${hasMultipleAIs ? 'multiple' : ''}">
                ${buttonsHTML}
            </div>
        `;
        
        return widget;
    }
    
    function init() {
        document.querySelectorAll('[data-ai-ask]').forEach(element => {
            const config = {
                ai: element.dataset.ai || 'chatgpt',
                placeholder: element.dataset.placeholder || 'Chiedi qualcosa...',
                buttonText: element.dataset.buttonText || 'Chiedi',
                rows: element.dataset.rows || '3'
            };
            
            const widget = createWidget(config);
            element.appendChild(widget);
            
            const textarea = widget.querySelector('textarea');
            const sendButtons = widget.querySelectorAll('.ai-ask-send');
            
            sendButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const question = textarea.value.trim();
                    if (!question) return;
                    
                    const aiId = this.dataset.ai;
                    openAI(aiId, question);
                });
            });
            
            textarea.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) {
                    sendButtons[0].click();
                }
            });
        });
    }
    
    // Add styles
    const style = document.createElement('style');
    style.textContent = `
        .ai-ask-widget {
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 20px;
            background-color: rgba(0, 0, 0, 0.8);
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
            max-width: 800px;
            margin: 2em auto;
        }
        .ai-ask-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .ai-ask-widget textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background: rgba(255, 255, 255, 0.1);
            color: #fff;
            border-radius: 4px;
            font-size: 14px;
            font-family: inherit;
            resize: vertical;
            box-sizing: border-box;
        }
        .ai-ask-widget textarea::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }
        .ai-ask-send {
            padding: 10px 20px;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: opacity 0.2s;
            white-space: nowrap;
        }
        .ai-ask-send:hover {
            opacity: 0.85;
            transform: translateY(-1px);
        }
    `;
    document.head.appendChild(style);
    
    // Init on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
