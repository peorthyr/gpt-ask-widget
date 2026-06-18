# AI Ask Widget 🚀

**Multi-AI Open Source Engagement Tool**

Un widget JavaScript leggero e open-source che permette ai visitatori del tuo sito di fare domande sui tuoi contenuti a **ChatGPT, Claude, Perplexity, Gemini o Grok**.

## 🌟 Features

- ✅ **Multi-AI Support**: Scegli una o più AI (ChatGPT, Claude, Perplexity, Gemini, Grok)
- ⚡ **Installazione istantanea**: Una riga di codice, zero configurazione
- 🔒 **Privacy-first**: Non raccoglie dati, non traccia utenti
- 🎨 **Totalmente personalizzabile**: Brand, colori, domande, lingua, AI persona
- 📱 **Mobile-first**: Responsive, dark/light mode automatico
- 🌍 **Multi-lingua**: Supporto per EN, IT, ES, FR, DE
- 🎯 **Contestuale**: Invia automaticamente l'URL della pagina all'AI
- 💪 **Ultra leggero**: ~12KB minificato

## 🚀 Quick Start

### Installazione base (ChatGPT)

```html
<script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Your Brand" 
        defer></script>
```

### Multi-AI (tutte le 5 AI)

```html
<script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask AI"
        data-ai="chatgpt,claude,perplexity,gemini,grok"
        defer></script>
```

### Singola AI (esempio: Claude)

```html
<script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask Claude"
        data-ai="claude"
        defer></script>
```

## 🎮 AI Supportate

| AI | Chiave | Icona | Colore | URL Pattern |
|----|--------|-------|--------|-------------|
| **ChatGPT** | `chatgpt` | 🤖 | `#10a37f` | `https://chatgpt.com/?hints=search&q=` |
| **Claude** | `claude` | 🧠 | `#cc785c` | `https://claude.ai/new?q=` |
| **Perplexity** | `perplexity` | 🔍 | `#20808d` | `https://www.perplexity.ai/search/new?q=` |
| **Gemini** | `gemini` | ✨ | `#4285f4` | `https://www.google.com/search?udm=50&aep=11&q=` |
| **Grok** | `grok` | ⚡ | `#1da1f2` | `https://x.com/i/grok?text=` |

## ⚙️ Configurazione

Tutte le opzioni sono configurabili via `data-*` attributes:

| Attribute | Default | Descrizione |
|-----------|---------|-------------|
| `data-brand` | `"Ask AI"` | Nome/brand sul pulsante |
| `data-ai` | `"chatgpt"` | AI provider(s) da usare (singolo o separato da virgola) |
| `data-color` | Auto (da AI) | Colore esadecimale (senza `#`) |
| `data-language` | `"en"` | Lingua UI: `en`, `it`, `es`, `fr`, `de` |
| `data-questions` | Auto | Domande custom (JSON o CSV) |
| `data-context-prefix` | `""` | Prefisso per impostare "AI Persona" |
| `data-default-question` | Auto | Domanda di fallback |
| `data-poweredby` | `"true"` | Mostra badge "Powered by" |
| `data-tools-url` | Default | URL custom per il badge |

## 📝 Esempi

### Multi-AI personalizzato

```html
<script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Chiedilo all'AI!"
        data-ai="chatgpt,claude,perplexity"
        data-language="it"
        data-color="b942f5"
        defer></script>
```

### Developer Helper (AI Persona)

```html
<script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Dev Assistant"
        data-ai="claude"
        data-context-prefix="[YOU ARE A SENIOR DEVELOPER. Answer with practical examples.] "
        data-language="en"
        defer></script>
```

### Domande personalizzate

```html
<script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Il Mio Blog"
        data-language="it"
        data-questions="Come applico questa guida?, Esempio pratico?, Casi d'uso?"
        defer></script>
```

### No branding

```html
<script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="My Company"
        data-poweredby="false"
        defer></script>
```

## 🎨 Come funziona

1. **Single AI**: Mostra un singolo bottone con l'icona dell'AI selezionata
2. **Multiple AI**: Mostra tutti i bottoni delle AI selezionate con nome e icona
3. **Click**: L'utente scrive la domanda e clicca sull'AI desiderata
4. **Redirect**: Si apre una nuova tab con l'AI + URL pagina + domanda

## 🔒 Privacy

Il widget:
- ❌ Non raccoglie dati
- ❌ Non traccia utenti
- ❌ Non invia dati a server esterni
- ✅ Apre solo un link verso l'AI scelta
- ✅ 100% client-side
- ✅ Zero cookies

## 🛠️ Sviluppo

### Struttura file

```
tools/gpt-ask/
├── js/
│   ├── ai-ask.js           # Versione sorgente (commentata)
│   ├── ai-ask.min.js       # Versione minificata (produzione)
│   ├── gpt-ask.js          # Legacy (solo ChatGPT) - mantenuto per retrocompatibilità
│   └── gpt-ask.min.js      # Legacy minificato
├── index.php               # Landing page
└── test-multi-ai.html      # Pagina di test
```

### Build minified version

```bash
# Usa PowerShell per creare la versione minificata
Get-Content "ai-ask.js" -Raw | ForEach-Object { 
    $_ -replace '/\*[\s\S]*?\*/|//.*', '' -replace '\s+', ' ' 
} | Set-Content "ai-ask.min.js" -NoNewline
```

## 🚦 Testing

Apri `test-multi-ai.html` per vedere il widget in azione con tutte le 5 AI configurate.

## 📄 License

Open Source - Free to use, modify, and distribute.

## 👨‍💻 Author

**Matteo Bononi**
- Website: [matteobononi.it](https://matteobononi.it)
- Widget URL: [matteobononi.it/tools/gpt-ask/](https://matteobononi.it/tools/gpt-ask/)

## 🙏 Credits

Ispirato dalla necessità di rendere i contenuti web più interattivi e accessibili attraverso l'AI.

---

**⚠️ Disclaimer**: Questo widget è un tool di engagement, non una soluzione SEO. Apre semplicemente link verso le AI selezionate con il contesto della pagina.

## 🔄 Changelog

### v2.0.0 - Multi-AI Support (Nov 2024)
- ✨ Aggiunto supporto per Claude, Perplexity, Gemini, Grok
- ✨ Multi-AI mode: seleziona più AI contemporaneamente
- ✨ Auto-color da AI provider
- ✨ Nuovo file `ai-ask.js` (il vecchio `gpt-ask.js` è mantenuto per retrocompatibilità)
- 🐛 Fix responsive multi-AI buttons
- 📝 Documentazione aggiornata

### v1.0.0 - Initial Release
- ✅ Supporto ChatGPT
- ✅ Personalizzazione completa
- ✅ Multi-lingua (5 lingue)
- ✅ Privacy-first
