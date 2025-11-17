# BlackCat Frontend Catalog

Katalog front-end modulů (UI komponenty, admin dashboard, identity UI). Obsahuje textové popisy + referenční obrázky renderů (uložené v `assets/`). Tyto materiály slouží AI agentovi i lidským uživatelům pro výběr UI modulů.

## Struktura
- `docs/frontend.md` – popisy modulů (UI kit, Identity UI, Analytics dashboard, Governance console).
- `assets/` – screenshoty/figma exporty (přidáme později).
- `docs/prompts.md` – pokyny pro AI, jak obrázky popisovat a jak klást otázky zákazníkovi ("Chcete identity portal?", "Potřebujete analytics dashboard?").

Repo zatím obsahuje text, obrázky doplníme později.

## Strojový katalog
- `catalog.json` – strukturovaný seznam komponent (id, screenshot, dependencies, tags, actions).
- `bin/list` – rychlý výpis JSON (Node skript) pro AI/CLI.
- `bin/filter` – jednoduché filtrování dle tagu/search (např. `node bin/filter --tag=identity`).

Tyto data využívá `blackcat-agent` při generování shopping listu (obrázky + popisy) a `blackcat-installer` pro doplnění env proměnných a závislostí.
