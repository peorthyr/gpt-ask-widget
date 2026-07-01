# BACKLOG.md

Destinazione canonica delle idee accettate dall'intake (vedi AGENTS.md). Formato: priorità, titolo, contesto in una riga, stato.

## P1 — Distribuzione (il valore del progetto si gioca qui)

- [ ] **Deploy v2.1 sul server** — caricare `js/ai-ask.js`, `js/ai-ask.min.js`, `index.php`, `examples.php`, cartella `en/`; verificare che gli include `../../../inc/*.tpl` della versione EN si risolvano. *Owner: Matteo (deploy manuale).*
- [ ] **Lancio pubblico** — post "Open in ChatGPT button for any website" su Show HN / Product Hunt / dev.to, ora che esistono LICENSE, README EN e landing EN. Prerequisito: deploy v2.1 live.
- [ ] **GIF demo reale del widget** — registrare una demo di 10-15s del flusso (click → chip → risposta in ChatGPT) per README e landing. Le clip esistenti in `images/surreal-*` NON sono demo prodotto.

## P2 — Prodotto

- [ ] **Mini plugin WordPress** (un file) — apre il mercato non-developer, forte in Italia.
- [ ] **Riverifica trimestrale dei link provider** — i prefill sono API non ufficiali (Claude è già cambiato una volta, ott. 2025). Prossima verifica: **2026-10-01**. Stato corrente in DECISIONS.md ADR-1/ADR-2.
- [ ] **Watch: prefill Claude** — se Anthropic ripristina un metodo diretto, sostituire il fallback clipboard (rif. ADR-1).

## P3 — Idee (non impegnate)

- [ ] **"AI-readiness kit"** — evoluzione della pagina: widget + generatore llms.txt + checklist schema/robots per bot AI. Gancio per l'attività di consulenza di Matteo.
- [ ] **Passaggio humanize sul copy landing** — Matteo decide se vale i crediti; il copy attuale è già passato dai criteri della skill copywriting.

## Decisioni in sospeso (richiedono Matteo)

- [ ] **Media orfani `images/surreal-*.gif/.mp4`** (8 file, nessun riferimento nel repo dalla v2.1): eliminare (recuperabili da git) o riutilizzare come materiale social? Finché non deciso, restano nel repo.

## Completato

- [x] 2026-07-01 — Widget v2.1.0 (fix Claude, SVG, chips, analytics) + landing IT/EN + governance (commit `df3fc0f`)
