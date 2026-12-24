# System Status Monitor

![System Status Monitor](https://raw.githubusercontent.com/olligatorugef/pelican_plugins/system-status-monitor/docs/cover.fr.png)

🇬🇧 [Read in English](https://github.com/olligatorugef/pelican_plugins/blob/system-status-monitor/README.md)

L'état de santé de votre **panel et de chaque node** en temps réel, directement dans l'administration de Pelican.
CPU, mémoire, swap, disque, charge et uptime d'un coup d'œil, actualisés toutes les 10 secondes, **sans lancer une seule commande shell**.

![Le tableau de bord complet](https://raw.githubusercontent.com/olligatorugef/pelican_plugins/system-status-monitor/docs/screen-1.fr.png)

![Le widget du tableau de bord admin](https://raw.githubusercontent.com/olligatorugef/pelican_plugins/system-status-monitor/docs/screen-2.fr.png)

## Fonctionnalités

- **Mesures de la machine du panel**, lues directement dans `/proc` et `/sys` :
  - **CPU** : usage en direct (mesuré dans `/proc/stat`), modèle et nombre de cœurs.
  - **Mémoire et swap** : utilisé / total avec barres de progression.
  - **Disque** : espace utilisé, libre et total.
  - **Charge moyenne** : 1, 5 et 15 minutes.
  - **Uptime** : temps depuis le démarrage et date du dernier redémarrage.
  - **Infos système** : OS, version de PHP, nom d'hôte, processus en cours.
- **Chaque node, via Wings** : CPU, RAM, swap, disque, charge et état en ligne / hors ligne de chaque node, même quand Wings tourne sur d'autres machines que le panel.
- **Compatible Docker** : dans un conteneur, la mémoire vient de la limite du cgroup (v1 et v2) au lieu du total de l'hôte, donc les valeurs restent justes.
- **Seuils en couleur** : vert, jaune, rouge.
- **Actualisation automatique** toutes les 10 secondes, sans recharger la page.
- **18 langues** : anglais, français, allemand, espagnol, italien, portugais, néerlandais, polonais, russe, turc, suédois, norvégien, danois, finnois, arabe, japonais, coréen, chinois.

## Ce qui est inclus

| Où | Ce que vous obtenez |
|---|---|
| **Tableau de bord admin** | Un widget pleine largeur : CPU, mémoire et disque du panel, plus une carte compacte par node |
| **Admin → État du système** | Le tableau de bord complet : toutes les mesures ci-dessus, les infos système et des cartes détaillées par node |

## Installation

**Depuis le Hub (recommandé) :** cliquez sur **Install to Panel** sur cette page, ou téléchargez le zip.

**À la main :**
1. Admin → **Plugins** → **Importer**, puis envoyez le zip.
2. Cliquez sur **Installer**.
3. Ouvrez **Admin → État du système**, ou regardez le widget du tableau de bord admin.

Les mises à jour arrivent par le Hub.

## Prérequis

- Pelican Panel **1.0.0-beta30** ou plus récent.
- Un panel sous **Linux** (machine physique, VM ou Docker).
- `/proc` lisible par l'utilisateur PHP (c'est le cas par défaut).
- Pour les nodes : Wings joignable depuis le panel, comme pour la gestion normale des serveurs.

## Permissions

- Le plugin ajoute un groupe **System Status Monitor** dans **Admin → Rôles** avec `view systemStatus` : il affiche la page et le widget du tableau de bord. Les admins root l'ont toujours.
- **Les stats des nodes** demandent aussi la permission `viewList node` du panel ; sans elle, seule la machine du panel est affichée.

## Pelican MCP

Avec le plugin [Pelican MCP](https://github.com/olligatorugef/pelican_mcp), les assistants IA reçoivent aussi `system_status` : la machine du panel et chaque node, avec les mêmes permissions (scope `admin:read`).

## Sécurité et vie privée

- **Aucun `exec`, `shell_exec` ni programme externe** : tout vient de `/proc`, `/sys`, des fonctions natives de PHP et de l'API Wings déjà utilisée par Pelican.
- Rien n'est stocké, rien n'est envoyé : les mesures sont lues quand la page s'actualise et ne sont montrées qu'à vous.

## Dépannage

**« Impossible de charger les informations système »**
- Vérifiez que le panel tourne sous Linux.
- Vérifiez que l'utilisateur PHP peut lire `/proc` (certains hébergements renforcés le montent avec `hidepid`).

**Un node apparaît hors ligne ou vide**
- Wings n'est pas joignable depuis le panel : vérifiez que le node est vert dans **Admin → Nodes**.

**La mémoire semble fausse sous Docker**
- Mettez à jour vers la dernière version : la mémoire est lue dans la limite du cgroup du conteneur.

## Support

Un bug ou une idée ? Ouvrez une issue sur [GitHub](https://github.com/olligatorugef/pelican_plugins/issues) ou rejoignez le [Discord de Pelican](https://discord.gg/pelican-panel).

---

Fait par **X_olli** · Licence MIT
