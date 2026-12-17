# unmuted — Project Guidelines

## Progetto
Sito web per eventi podcast **unmuted**, basato su **Kirby CMS 6.0.1** (Plainkit).

## Regola Git (obbligatoria dopo ogni modifica)
- Repository remota: `https://github.com/cantarelliemma7-ai/unmuted.git` (remote `origin`, branch `main`).
- **Dopo ogni modifica al sito** (template, snippet, blueprint, stili, script, configurazioni, contenuti o asset):
  1. Verificare con `git status` che non siano inclusi file sensibili o temporanei (account, sessioni, cache, licenza, media generati — già esclusi in `.gitignore`).
  2. Fare `git add` dei file modificati.
  3. Creare un **commit con messaggio personalizzato e descrittivo** che riassuma chiaramente la modifica effettuata (es. `feat: add hero section template and styles`, `style: refine event card typography`, `fix: adjust mobile navigation spacing`).
  4. Eseguire sempre `git push origin main` per sincronizzare subito la repository su GitHub.

## Regole di layout globali (valide per tutte le pagine attuali e future)
- **Header (`3.0625rem` / `49px`, `#64002f`):** logo a sinistra (larghezza fluida fino a `11.6875rem`, margine `--edge`, centrato verticalmente, nascosto solo sulla Home) e 6 voci menu a destra (`HAL Four Grotesk Book 1rem`, peso `Ultra 900` + leggero ingrandimento `scale(1.08)` in hover, `#fcfaf2`, centrate verticalmente; menu hamburger su smartphone `<= 48em`). Sulle pagine con hero, la barra bordeaux sottostante parte trasparente sopra la hero e compare scorrendo quando ci si avvicina alla sezione sottostante (`.page-scroll-sheet`, es. il rettangolo azzurro in Home).
- **Misure relative e compatibilità smartphone:** tutto il CSS e gli snippet usano esclusivamente unità relative (`rem`, `em`, `%`, `vw`, `svh`, `clamp(...)`) con layout responsive su desktop, tablet (`<= 64em`) e smartphone (`<= 48em`).
- **Hero sticky con effetto tendina (su TUTTE le pagine):** la prima foto/video sotto il menu resta fissa (`position: sticky; top: 0; z-index: 0; height: var(--sticky-hero-height)`) dimensionata in modo che nella prima schermata (`100svh`) siano sempre visibili sia la foto principale sia il primo titolo della pagina con il proprio rettangolo sottostante; allo scorrere sale solo la parte sottostante (`.page-scroll-sheet`, `z-index: 2`, sfondo `#fcfaf2`) coprendola.
- **Footer globale (su TUTTE le pagine):** grande scritta `UNMUTED` in `#64002f` (`1412 × 78,54 px`, margini `14px`) seguita dal footer `#64002f` a 3 colonne con linea `#fcfaf2` e riga legale centrata.
- **Palette e font:** sfondo pagina `#fcfaf2`, accento bordeaux `#64002f`, azzurro `#6DA6D0`; titoli display in *ABC Gravity* (`Wide Black` / `Wide Ultra`), testi in *HAL Four Grotesk* (`Book` / `Light`).
