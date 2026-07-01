# BACKLOG.md

Destinazione canonica delle idee accettate dall'intake (vedi AGENTS.md). Formato: priorità, titolo, contesto in una riga, stato.

## P1 — Distribuzione (il valore del progetto si gioca qui)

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

- [ ] **Revisione regola .htaccess alias AI** (root del sito, fuori da questo repo): la regola attuale produce doppio slash e downgrade a http nel redirect. Proposta consegnata il 2026-07-02, applicazione a carico di Matteo.

## Completato

- [x] 2026-07-02 — Deploy v2.1 sul server, verificato live (IT, EN, min.js). *Matteo*
- [x] 2026-07-02 — Media orfani `images/surreal-*` eliminati (decisione di Matteo; recuperabili da git history)
- [x] 2026-07-01 — Widget v2.1.0 (fix Claude, SVG, chips, analytics) + landing IT/EN + governance (commit `df3fc0f`)
