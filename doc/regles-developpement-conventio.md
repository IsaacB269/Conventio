# Fonctionnement Git : revue de code obligatoire avant intégration dans `main`

Projet de digitalisation de l'établissement, signature des conventions de stage (**Conventio**). Ce document précise les attentes et le mode de fonctionnement à partir de maintenant.

## Pourquoi ce changement

Le projet avance, mais la gestion des branches reste trop approximative. À partir de maintenant, toute nouvelle fonctionnalité suit un processus simple, identique pour tous, qui nous permet de relire le code ensemble avant qu'il n'entre dans `main`. C'est aussi une pratique professionnelle standard (pull request + revue de code) que vous retrouverez en entreprise.

## Les règles

1. **Une fonctionnalité = une branche.** Nommez-la clairement, par exemple `feature/servicedigital-signature` ou `fix/upload-template-contract`.
2. **On ne code jamais directement dans `main`.** Les seuls commits acceptés sur `main` sont les merges issus d'une revue validée.
3. Une fois la fonctionnalité terminée, **ouvrez une Pull Request sur GitHub** : de votre branche vers `main`, avec un titre explicite et une courte description de ce qui a été fait et comment le tester.
4. **Aucune PR ne sera mergée sans revue orale.** C'est le cœur du processus : la PR est mergée uniquement après notre revue de code à l'oral. Pas de merge « rapide » sans passage par la revue.
5. **La revue est un moment d'apprentissage, pas un jugement.** J'y regarde la lisibilité, les conventions du projet, la sécurité et la robustesse ; vous expliquez vos choix, on corrige ensemble si besoin, puis on merge (vous ou moi, selon la séance).

## Déroulé type d'une contribution

1. `git switch -c feature/ma-fonctionnalite` (ou au clic dans PhpStorm) depuis un `main` à jour
2. Développement, commits réguliers et explicites
3. Push de la branche (au clic ou commande terminal) : `git push -u origin feature/mafonctionnalite`
4. Ouverture de la PR vers `main` sur GitHub ou directement dans PhpStorm
5. Demande de revue : me mettre (`zet74prof`) comme reviewer
6. Revue de code à l'oral ensemble : je commente, vous justifiez et corrigez
7. Corrections éventuelles poussées sur la branche (la PR se met à jour toute seule)
8. Validation : merge de la PR, puis suppression de la branche

## Points d'attention en revue

- Respect des conventions du projet (structure, nommage, commentaires)
- Un commit et une PR ne racontent qu'une seule chose
- Le code fait ce qui est annoncé, sans effet de bord ailleurs

## Note importante

Aucune restriction n'est activée sur GitHub : rien ne vous empêche techniquement de merger sans revue. C'est un choix : la rigueur doit venir du processus et de votre professionnalisme, pas d'une barrière logicielle.

**Tout merge dans `main` sans revue préalable sera considéré comme un non-respect du fonctionnement de l'équipe.**
