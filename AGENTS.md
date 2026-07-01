# AGENTS.md — Come si lavora su questo repo

Guida per chiunque (umano o agente AI) metta mano a questo progetto.

## Cos'è questo progetto

**AI Ask Widget**: widget JS open-source (MIT) che apre le domande dei visitatori di un sito nella *loro* AI (ChatGPT, Perplexity, Google AI Mode, Grok, Claude) con l'URL della pagina come contesto. Non è un chatbot, non è un tool SEO/GEO — e la comunicazione non deve mai suggerire il contrario (vedi DECISIONS.md, ADR-3).

## Struttura

| Path | Cosa | Note |
|---|---|---|
| `js/ai-ask.js` | Sorgente v2.1 (corrente) | Vanilla JS, IIFE, zero dipendenze |
| `js/ai-ask.min.js` | Build produzione | Generata SOLO con terser, mai con regex |
| `js/gpt-ask.js` + `.min.js` | Copia congelata v2.0 | Retrocompatibilità: NON toccare |
| `js/ai-ask-v2.js` | Variante inline sperimentale | Non pubblicizzata, non documentata |
| `index.php` | Landing IT | Include template del sito (`../../inc/*.tpl`) |
| `en/index.php` | Landing EN | Include con path `../../../inc/*.tpl` |
| `examples.php` | Docs/esempi | Linkata dalla landing |
| `test-multi-ai.html` | Pagina di test locale | |
| `compare.html` | Demo single vs multi-AI | Solo locale, non linkata |
| `BACKLOG.md` | Idee accettate e follow-up | Destinazione dell'intake |
| `DECISIONS.md` | Registro decisioni (ADR) | File unico, non dir `adr/` |

**Changelog**: vive nella sezione finale di `README.md` — non esiste (né serve) un `CHANGELOG.md` separato.

## Vincoli non negoziabili

1. **Zero dipendenze esterne** nel widget (niente Font Awesome, CDN, framework).
2. **Zero raccolta dati**: nessuna chiamata a server, nessun cookie. L'unico output verso terzi è il link che l'utente apre. `data-analytics` scrive solo nel `dataLayer` del sito ospite.
3. **Retrocompatibilità** degli attributi `data-*`: chi ha installato v1/v2 non deve rompere nulla aggiornando.
4. **Onestà nella comunicazione**: mai promettere effetti SEO/ranking/visibilità AI (ADR-3).
5. **Peso**: la build minificata deve restare sotto ~20KB.

## Build & test

```bash
npx terser js/ai-ask.js --compress --mangle -o js/ai-ask.min.js
```

Test manuale: aprire `test-multi-ai.html` (o una pagina con lo script) e verificare: apertura box, chips, invio a ChatGPT/Perplexity (auto-submit), fallback clipboard di Claude (toast), evento `ai-ask:send` in console.

**I link di prefill dei provider vanno riverificati periodicamente**: sono API non ufficiali e cambiano senza preavviso (è già successo con Claude, ott. 2025). Stato verificato l'ultima volta: 2026-07-01.

## Deploy

Il repo non ha CI/CD: Matteo carica i file a mano sul server (`matteobononi.it/tools/gpt-ask/`). La landing è PHP e dipende dai template del sito principale (non presenti in questo repo): **non è renderizzabile in locale**, solo il widget e le pagine di test lo sono.

## Intake di nuove idee

Nessuna richiesta diventa implementazione diretta. Percorso:

1. **Classifica** la richiesta: fix banale (→ fai), feature (→ passo 2), decisione strutturale (→ ADR in DECISIONS.md prima di toccare codice).
2. **Valuta contro i vincoli** qui sopra. Le idee che aumentano peso/complessità per casi d'uso marginali si rifiutano di default.
3. **Registra in BACKLOG.md** con priorità (P1 distribuzione, P2 prodotto, P3 idee); implementa solo pescando dal backlog.
4. A feature completata: spunta nel backlog, aggiorna il changelog nel README e, se la scelta è strutturale, aggiungi l'ADR.
