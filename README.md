# AI Ask Widget

**The "ask your AI" button for any website.**

A free, open-source, privacy-first JavaScript widget. Your visitors type a question about the page they're reading and it opens ready-to-go in **their own AI** — ChatGPT, Perplexity, Google AI Mode, Grok or Claude — with the page URL as context.

🌍 Landing page: [matteobononi.it/tools/gpt-ask](https://www.matteobononi.it/tools/gpt-ask/) ([English](https://www.matteobononi.it/tools/gpt-ask/en/))

> 🇮🇹 Documentazione in italiano: vedi [EXAMPLES.md](EXAMPLES.md) e [MIGRATION.md](MIGRATION.md).

## Why "their" AI and not another chatbot?

A chatbot on your site is a stranger starting from zero. Your visitor's AI already knows them: their level, their language, how they like things explained. This widget just introduces it to your content — no backend, no API keys, no token bills, no data collected.

## Quick start

```html
<script src="https://www.matteobononi.it/tools/gpt-ask/js/ai-ask.min.js"
        data-brand="Ask your AI"
        data-ai="chatgpt,perplexity,gemini"
        defer></script>
```

That's it. The widget appears bottom-centre, in your page's language.

## Supported AIs

| AI | Key | How it opens |
|----|-----|--------------|
| **ChatGPT** | `chatgpt` | Question auto-submitted (works even without login) |
| **Perplexity** | `perplexity` | Question auto-submitted (works even without login) |
| **Google AI Mode** | `gemini` | Question submitted to Google's AI Mode (`udm=50`) |
| **Grok** | `grok` | Question pre-filled (requires an X account) |
| **Claude** | `claude` | Question copied to clipboard + claude.ai opened, ready to paste¹ |

¹ Anthropic removed the `?q=` URL prefill from claude.ai in October 2025. The widget copies the composed prompt, shows a toast and opens claude.ai. See [DECISIONS.md](DECISIONS.md#adr-1).

## Configuration

All options via `data-*` attributes on the script tag:

| Attribute | Default | Description |
|-----------|---------|-------------|
| `data-brand` | `"Ask AI"` | Text on the launcher button |
| `data-ai` | `"chatgpt"` | Provider(s), comma-separated |
| `data-language` | Auto from `<html lang>` | UI language: `en`, `it`, `es`, `fr`, `de` |
| `data-color` | Auto (first AI) | Hex color without `#` |
| `data-questions` | Localized defaults | Suggested questions (JSON array or CSV), shown as clickable chips |
| `data-default-question` | Localized | Fallback question for empty input |
| `data-context-prefix` | `""` | Text prepended to the prompt (AI persona) |
| `data-position` | `"center"` | `center`, `right` or `left` |
| `data-poweredby` | `"true"` | Show the "Powered by" badge |
| `data-tools-url` | Widget page | Custom URL for the badge |
| `data-analytics` | `"false"` | `"true"` pushes `{event:'ai_ask_send'}` to `window.dataLayer` (GA4/GTM) |

### Measuring usage

The widget always dispatches a DOM event you can hook into (nothing leaves the page unless *you* forward it):

```js
window.addEventListener('ai-ask:send', (e) => {
  console.log(e.detail); // {ai, question, url, version}
});
```

## What it does NOT do

Honesty is the product here:

- ❌ It does **not** improve SEO or "AI visibility". User-triggered AI page visits (e.g. `ChatGPT-User`) feed neither search indexes nor model training.
- ❌ It does not answer questions — the visitor's AI does.
- ❌ It does not collect data, set cookies or call any server. 100% client-side.
- ❌ It does not guarantee the AI will fetch the page — that depends on the AI the visitor picks.

## Development

```
tools/gpt-ask/
├── js/
│   ├── ai-ask.js         # v2.1 source (current)
│   ├── ai-ask.min.js     # minified build (production)
│   ├── gpt-ask.js        # v2.0 frozen copy (kept for backwards compatibility)
│   └── gpt-ask.min.js    # v2.0 minified
├── index.php             # Landing page (IT)
├── en/index.php          # Landing page (EN)
├── examples.php          # Docs & examples page
└── test-multi-ai.html    # Local test page
```

### Build

Requires Node. **Do not minify with regex** (it breaks `//` inside URL strings):

```bash
npx terser js/ai-ask.js --compress --mangle -o js/ai-ask.min.js
```

### Test

Open `test-multi-ai.html` in a browser, or serve the folder locally. The v2.1 widget needs no external assets (icons are inline SVG — Font Awesome is no longer required).

## Governance

- [AGENTS.md](AGENTS.md) — how to work on this repo (humans and AI agents)
- [DECISIONS.md](DECISIONS.md) — architecture/product decisions log (ADR)
- [BACKLOG.md](BACKLOG.md) — accepted ideas and follow-ups, by priority
- [MIGRATION.md](MIGRATION.md) — upgrade guides between versions

## License

[MIT](LICENSE) — © Matteo Bononi. Use it, fork it, self-host it.

## Author

**Matteo Bononi** — [matteobononi.it](https://www.matteobononi.it)

## Changelog

### v2.1.0 (July 2026)
- 🔧 **Claude fixed**: clipboard fallback + toast (Anthropic removed URL prefill in Oct 2025)
- 🏷️ **Honest naming**: `gemini` now labeled "Google AI Mode" (that's what it opens)
- 🎨 **No more Font Awesome**: inline SVG icons, works on any site
- 💬 **Suggested-question chips**: clickable, localized, customizable
- 📋 **"Copy for any AI" button**: universal fallback, works with mobile AI apps
- 📊 **Optional analytics**: `data-analytics="true"` → dataLayer event; always fires `ai-ask:send` CustomEvent
- 📍 **`data-position`**: center / right / left
- 🌐 **Language auto-detection** from `<html lang>`
- 🔒 HTML-escaping of all user-provided attributes
- 🧰 Real minified build (terser); prompt recomposed question-first + URL

### v2.0.0 (Nov 2024)
- Multi-AI support (Claude, Perplexity, Gemini, Grok), auto-color, multi-AI buttons

### v1.0.0
- Initial release: ChatGPT, customization, 5 languages, privacy-first
