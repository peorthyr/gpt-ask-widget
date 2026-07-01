# AI Ask Widget - Ready-to-Use Examples

Copia e incolla questi snippet pronti all'uso nel tuo sito!

> **Nota v2.1**: tutti gli esempi restano validi. Novità: `data-position` (center/right/left), `data-analytics` (evento GA4/GTM) e lingua auto-rilevata da `<html lang>`. Il provider `gemini` apre Google AI Mode; `claude` copia la domanda negli appunti (Anthropic ha rimosso il prefill via URL). Dettagli nel [README](README.md).

---

## 🚀 Quick Start

### Default (ChatGPT)
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" defer></script>
```

---

## 🤖 Single AI Examples

### ChatGPT Only
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask ChatGPT"
        data-ai="chatgpt"
        defer></script>
```

### Claude Only
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask Claude"
        data-ai="claude"
        defer></script>
```

### Perplexity Only
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Search with Perplexity"
        data-ai="perplexity"
        defer></script>
```

### Gemini Only
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask Gemini"
        data-ai="gemini"
        defer></script>
```

### Grok Only
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask Grok"
        data-ai="grok"
        defer></script>
```

---

## 🌈 Multi-AI Examples

### All 5 AIs
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask AI"
        data-ai="chatgpt,claude,perplexity,gemini,grok"
        defer></script>
```

### Research Combo (Perplexity + Gemini)
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Research Assistant"
        data-ai="perplexity,gemini"
        defer></script>
```

### Conversation Combo (ChatGPT + Claude)
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Chat with AI"
        data-ai="chatgpt,claude"
        defer></script>
```

### Top 3 (ChatGPT, Claude, Perplexity)
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Choose Your AI"
        data-ai="chatgpt,claude,perplexity"
        defer></script>
```

---

## 🎨 Customized Examples

### Custom Brand + Color
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="My Company"
        data-color="FF6B35"
        data-ai="chatgpt,claude"
        defer></script>
```

### Italian Language
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Chiedi all'AI"
        data-language="it"
        data-ai="chatgpt,claude,perplexity"
        defer></script>
```

### Spanish Language
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Pregunta a la IA"
        data-language="es"
        data-ai="chatgpt,claude"
        defer></script>
```

### French Language
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Demandez à l'IA"
        data-language="fr"
        data-ai="chatgpt,claude"
        defer></script>
```

### German Language
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Frag die KI"
        data-language="de"
        data-ai="chatgpt,claude"
        defer></script>
```

---

## 🎯 Use Case Examples

### Blog / Content Site
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask about this article"
        data-ai="chatgpt,perplexity"
        data-language="en"
        defer></script>
```

### Technical Documentation
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Get Help"
        data-ai="claude,chatgpt"
        data-context-prefix="[You are a senior developer. Provide practical code examples.] "
        data-language="en"
        defer></script>
```

### E-commerce / Product Page
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Product Questions?"
        data-ai="chatgpt,gemini"
        data-language="en"
        data-color="00B894"
        defer></script>
```

### Portfolio / Personal Site
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask about my work"
        data-ai="chatgpt"
        data-language="en"
        data-color="6C5CE7"
        defer></script>
```

### News / Media Site
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Fact Check"
        data-ai="perplexity,gemini"
        data-language="en"
        defer></script>
```

### SaaS Landing Page
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Learn More"
        data-ai="chatgpt,claude,perplexity"
        data-language="en"
        data-color="0984E3"
        defer></script>
```

---

## 🧠 AI Persona Examples

### Senior Developer Helper
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Dev Assistant"
        data-ai="claude,chatgpt"
        data-context-prefix="[You are a senior software engineer with 15 years of experience. Provide detailed technical explanations with code examples.] "
        data-language="en"
        defer></script>
```

### Marketing Expert
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Marketing Help"
        data-ai="chatgpt,perplexity"
        data-context-prefix="[You are a marketing expert. Focus on ROI, conversion optimization, and practical strategies.] "
        data-language="en"
        defer></script>
```

### Legal Advisor
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Legal Questions"
        data-ai="claude,chatgpt"
        data-context-prefix="[You are a legal expert. Provide clear explanations with references to relevant laws. Always add a disclaimer.] "
        data-language="en"
        defer></script>
```

### Educational Tutor
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Study Help"
        data-ai="chatgpt,gemini"
        data-context-prefix="[You are a patient tutor. Explain concepts step-by-step with examples. Encourage learning.] "
        data-language="en"
        defer></script>
```

---

## 🔧 Advanced Examples

### Custom Questions (Italian Blog)
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Il Mio Blog"
        data-language="it"
        data-ai="chatgpt,claude"
        data-questions="Come applico questa guida?, Esempio pratico?, Casi d'uso?"
        defer></script>
```

### No Branding (Corporate Site)
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Company Name"
        data-ai="chatgpt,claude,gemini"
        data-poweredby="false"
        data-color="333333"
        defer></script>
```

### Full Custom (All Options)
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Custom Widget"
        data-ai="chatgpt,claude,perplexity"
        data-color="E74C3C"
        data-language="it"
        data-context-prefix="[Custom AI persona instructions] "
        data-questions="Custom question 1?, Custom question 2?"
        data-default-question="Custom fallback question"
        data-poweredby="true"
        defer></script>
```

---

## 📱 Mobile-Optimized Example
```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask"
        data-ai="chatgpt,perplexity"
        data-language="en"
        defer></script>
```
*Note: Il widget è già responsive by default!*

---

## 🎓 Tips

1. **Brand Name**: Keep it short (2-4 words) per mobile
2. **AI Selection**: 
   - 1 AI = UI più pulita
   - 2-3 AI = balanced
   - 5 AI = show-off mode
3. **Color**: Lascia vuoto per usare il colore dell'AI
4. **Language**: Cambia le domande predefinite e i label
5. **Context Prefix**: Usa per dare "personalità" all'AI

---

**Happy coding! 🚀**
