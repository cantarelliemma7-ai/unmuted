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
