Pour aller plus loin :

https://www.datacamp.com/fr/blog/git-commands?dc\_referrer=https%3A%2F%2Fwww.google.com%2F

https://git-scm.com/docs

1\. Configurer son nom d'utilisateur et son email (obligatoire pour tracer les modifications apportées au projet)

`git config --global user.email "moi@sio.lan" `

`git config --global user.name "moi" `

2\. Initialiser un dépôt Git dans un dossier de projet :

`git init`

3\. Voir l'état de notre dépôt local (nom de la branche, fichiers modifiés, fichiers non suivis, ....) :

`git status`

4\. Ajouter les modifications dans l'index Git afin de les intégrer dans la prochaine version du projet

`git add .  `: ajoute toutes les modifications

`git add nomfichier` : ajoute les modifications du fichier concerné

5.Créer une version :

`git commit -m "description brève des maj réalisées" `

6.Définir un dépôt distant :

`git remote add <repo\_name> <remote\_url>   ` (<repo_name> facultatif, le surnom sera 'origin' par défaut)

7.Transférer une branche locale vers un dépôt distant :

`git push <remote> <branch> `(<remote> est par défaut 'origin')

Quelques variantes :

`git push ---all origin  ` : pousse touts les branches locales vers le dépôt distant

`git push --force origin main ` : remplace la branche main distante par la branche locale (attention, historique peut être perdu - à utiliser que si nécessité absolue)

`git pull --rebase origin main` : reorganise l'historique des versions si le dépôt distant est en 'retard' par rapport à la branche locale.

8\. Récupérer les modifications présentes sur le dépôt distant pour une branche afin de synchroniser cette branche locale :

`git pull origin branchName `

9\. Cloner un dépôt distant en local :

`git clone <copied\_URL>` (récupérer dans l'url du dépôt à copier)

10.Gérer les branches

10a : lister les branches : `git branch`

10b : Créer une branche : `git branch nomBranche`

10c : Se placer sur une branche : `git switch nomBrancheDestination`

10d : Supprimer une branche : `git branch -d nomBranche`

10e : fusionner la branche avec une autre branche( souvent avec main) :

> se placer dans main : `git switch main`

> fusionner la branche autreBranche avec main : `git merge autreBranche`

\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*\*

mon token GitLab : mon_token

Commande en ligne avec mon token :

> `git push https://mon\_token@sio.lycee-saint-john-perse.fr:8018/loginPortailSIO/nomProjet.git`

> `git pull https://mon\_token@sio.lycee-saint-john-perse.fr:8018/loginPortailSIO/nomProjet.git`
