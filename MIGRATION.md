# Migration Guide: GPT Ask → AI Ask Widget

## 🔄 Dalla v2.0 alla v2.1 (luglio 2026)

**Nessuna azione richiesta**: la v2.1 è retrocompatibile al 100% con gli attributi `data-*` della v2.0. Aggiornando il file ottieni automaticamente:

- **Claude funzionante di nuovo**: Anthropic ha rimosso il prefill via URL (ott. 2025); ora la domanda viene copiata negli appunti con un toast e claude.ai si apre pronta per l'incolla
- **Niente più Font Awesome**: icone SVG inline (prima l'icona spariva sui siti senza FA)
- **"Gemini" ora si chiama "Google AI Mode"** sul bottone (è ciò che apre davvero; la chiave `gemini` resta invariata)
- Chips di domande suggerite cliccabili, bottone "copia per qualsiasi AI", `data-position`, `data-analytics`, auto-rilevamento lingua da `<html lang>`

Piccole differenze di comportamento:
- Il prompt ora è composto come `domanda + URL` (prima era `URL + domanda`)
- Se non imposti `data-language`, il widget usa la lingua della pagina invece dell'inglese

## 🔄 Dalla v1 (gpt-ask.js) alla v2 (ai-ask.js)

### ⚠️ Retrocompatibilità

**Buone notizie!** Il vecchio file `gpt-ask.js` continua a funzionare. Non è necessario aggiornare immediatamente.

Tuttavia, il nuovo `ai-ask.js` offre:
- ✅ Supporto multi-AI (ChatGPT, Claude, Perplexity, Gemini, Grok)
- ✅ Colori automatici dalle AI
- ✅ UX migliorata per multiple AI
- ✅ Brand default più generico ("Ask AI" invece di "Ask Me")

---

## 🚀 Come migrare (Step-by-step)

### Step 1: Aggiorna il file JS

**Prima (v1):**
```html
<script src="https://matteobononi.it/tools/gpt-ask/js/gpt-ask.min.js" 
        data-brand="Your Brand" 
        defer></script>
```

**Dopo (v2):**
```html
<script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Your Brand" 
        defer></script>
```

### Step 2: (Opzionale) Aggiungi AI multiple

Se vuoi supportare più AI:

```html
<script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Your Brand"
        data-ai="chatgpt,claude,perplexity"
        defer></script>
```

---

## 📋 Breaking Changes

### Nessuna! 🎉

Tutte le vecchie configurazioni funzionano ancora:

| Attributo | v1 (gpt-ask) | v2 (ai-ask) | Note |
|-----------|--------------|-------------|------|
| `data-brand` | ✅ | ✅ | Default cambiato: "Ask Me" → "Ask AI" |
| `data-color` | ✅ | ✅ | Ora auto-scelto dall'AI se non specificato |
| `data-language` | ✅ | ✅ | Invariato |
| `data-questions` | ✅ | ✅ | Invariato |
| `data-context-prefix` | ✅ | ✅ | Invariato |
| `data-default-question` | ✅ | ✅ | Invariato |
| `data-poweredby` | ✅ | ✅ | Invariato |
| `data-tools-url` | ✅ | ✅ | Default: `/gpt-ask/` → `/ai-ask/` |

### Nuovo Attributo

| Attributo | Descrizione | Esempio |
|-----------|-------------|---------|
| `data-ai` | AI provider(s) da usare | `"chatgpt"` (default)<br/>`"claude"`<br/>`"chatgpt,claude,perplexity"` |

---

## 🎯 Scenari di migrazione

### Scenario 1: Vuoi solo ChatGPT (come prima)

**Non cambiare nulla!** Oppure:

```html
<!-- Esplicita ChatGPT (opzionale) -->
<script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Your Brand"
        data-ai="chatgpt"
        defer></script>
```

### Scenario 2: Vuoi aggiungere Claude

```html
<script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Your Brand"
        data-ai="chatgpt,claude"
        defer></script>
```

### Scenario 3: Vuoi tutte le AI

```html
<script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask AI"
        data-ai="chatgpt,claude,perplexity,gemini,grok"
        defer></script>
```

### Scenario 4: Vuoi solo un'AI diversa da ChatGPT

```html
<!-- Solo Perplexity -->
<script src="https://matteobononi.it/tools/gpt-ask/js/ai-ask.min.js" 
        data-brand="Ask Perplexity"
        data-ai="perplexity"
        defer></script>
```

---

## 🔧 Troubleshooting

### "Non vedo il widget"
- Controlla la console browser per errori
- Verifica che il path al file JS sia corretto
- Assicurati di avere Font Awesome caricato (per l'icona)

### "Il colore è cambiato"
- In v2, il colore default viene dall'AI selezionata
- Per mantenere il tuo colore: aggiungi `data-color="tuoCodiceEsadecimale"`

### "Voglio mantenere la v1"
- Continua a usare `gpt-ask.min.js` – è ancora supportato!
- Non ci sono piani di deprecazione

---

## 📊 Comparison Table

| Feature | v1 (gpt-ask) | v2 (ai-ask) |
|---------|--------------|-------------|
| AI Supportate | ChatGPT | ChatGPT, Claude, Perplexity, Gemini, Grok |
| Peso | ~10KB | ~12KB |
| Multi-AI | ❌ | ✅ |
| Auto-color | ❌ | ✅ |
| Retrocompatibilità | N/A | ✅ 100% |

---

## ✅ Checklist Migrazione

- [ ] Leggi questa guida
- [ ] Backup del codice attuale
- [ ] Sostituisci `gpt-ask.min.js` con `ai-ask.min.js`
- [ ] (Opzionale) Aggiungi `data-ai` se vuoi multiple AI
- [ ] Testa su ambiente di staging
- [ ] Verifica funzionalità su mobile
- [ ] Deploy in produzione

---

## 💬 Support

Domande? [Contatta Matteo Bononi](https://matteobononi.it)

---

**Grazie per aver usato AI Ask Widget! 🚀**
