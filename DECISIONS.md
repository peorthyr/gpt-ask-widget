# DECISIONS.md — Registro delle decisioni

Formato ADR leggero: contesto → decisione → conseguenze. In ordine cronologico inverso.

---

## ADR-6 — Landing bilingue IT/EN con hreflang (2026-07-01)

**Contesto**: il widget ha mercato globale, la landing era solo in italiano.
**Decisione**: `index.php` (IT) + `en/index.php` (EN), coppia hreflang completa, `x-default` → EN.
**Conseguenze**: ogni modifica di contenuto alla landing va replicata in entrambe le lingue.

## ADR-5 — Analytics opt-in, mai raccolta dati propria (2026-07-01)

**Contesto**: prima obiezione dei marketer: "come misuro se viene usato?". Ma il privacy-first è identità del prodotto.
**Decisione**: il widget emette sempre il CustomEvent DOM `ai-ask:send` (resta nella pagina); con `data-analytics="true"` fa anche push nel `dataLayer` del sito ospite. Nessuna chiamata di rete, mai.
**Conseguenze**: la misurazione è interamente in mano a chi installa; noi non sappiamo (per scelta) quante installazioni esistono.

## ADR-4 — Icone SVG inline, niente Font Awesome (2026-07-01)

**Contesto**: la v2.0 usava `fa fa-comments-o`: l'icona appariva solo sui siti che caricano Font Awesome 4.
**Decisione**: icone SVG inline (chat, send, copy, check) + pallini colorati per i provider. Niente loghi ufficiali dei provider (peso + trademark).
**Conseguenze**: +2KB circa, zero dipendenze, resa identica ovunque.

## ADR-3 — Mai promettere effetti SEO/GEO (2024, riaffermata 2026-07-01)

**Contesto**: la tentazione di vendere il widget come tool di "visibilità AI" è forte, ma le visite user-triggered (ChatGPT-User e simili) non alimentano né indici di ricerca né training dei modelli.
**Decisione**: la comunicazione dice esplicitamente che il widget NON migliora ranking/visibilità. L'onestà è il differenziatore del brand.
**Conseguenze**: sezione "cosa non fa" e FAQ dedicate sulla landing; ogni nuovo testo di marketing va verificato contro questa ADR.

## ADR-2 — `gemini` apre Google AI Mode e si chiama così (2026-07-01)

**Contesto**: non esiste un prefill pubblico per gemini.google.com; l'URL usato (`google.com/search?udm=50`) apre la modalità AI della Ricerca Google.
**Decisione**: la chiave resta `gemini` (retrocompatibilità), ma il nome mostrato è "Google AI Mode".
**Conseguenze**: se Google pubblicherà un prefill per Gemini vero, si potrà aggiungere una chiave nuova senza rompere nulla.

## ADR-1 — Claude via clipboard + toast (2026-07-01)

**Contesto**: Anthropic ha rimosso `claude.ai/new?q=` (ott. 2025). Il bottone apriva una chat vuota perdendo la domanda. Il deep link `claude://` funziona solo con l'app desktop installata (non rilevabile dal browser).
**Decisione**: per Claude il widget copia il prompt negli appunti, mostra un toast localizzato ("Domanda copiata — incollala in Claude") e apre `claude.ai/new`.
**Conseguenze**: UX a un passaggio in più, ma la domanda non si perde. Da rivalutare se Anthropic ripristina un prefill (watch: https://github.com/anthropics/claude-code/issues/19023).

## ADR-0 — Il widget è un ponte, non un servizio (2024)

**Contesto**: i chatbot embedded richiedono backend, API key e costi per token.
**Decisione**: il widget compone un link verso l'AI dell'utente, tutto client-side. Gratuito per sempre perché non costa nulla per installazione.
**Conseguenze**: nessun moat tecnico (per scelta); il valore è distribuzione e brand. Le feature che richiederebbero un backend sono fuori scope.
