# CLAUDE.md

@AGENTS.md

## Pour Claude Code

- Les règles d'`AGENTS.md` (ci-dessus) s'appliquent toujours. Réponds en français.
- Avant de modifier quoi que ce soit, demande le numéro de l'issue si l'utilisateur ne l'a pas donné, puis lis-la (`gh issue view <numéro>`).
- Vérifie la branche courante (`git branch --show-current`). Si c'est `main`, récupère ou crée la branche de l'issue avant toute modification.
- Après une modification de code, lance `php artisan test` et `./vendor/bin/pint`, puis rappelle à l'utilisateur de remplir son journal de suivi.
