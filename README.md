# Le Prêteur de Minuit

Site WordPress d'une boutique clandestine d'armes, de reliques et d'améliorations, dans un New York alternatif des années 1930 figé à minuit. La direction artistique est art déco occulte : laiton vieilli, vert émeraude, ambre et violet ésotérique. Tout se paie en **Souls**.

Projet réalisé par Timothé Mahoukou.

## Pages

| Page | Contenu |
|---|---|
| Accueil | Accroche, vidéo d'ambiance, les trois rayons (Arme, Vitalité, Esprit), le pacte du client, galerie |
| Boutique | 6 objets (2 par rayon), chacun avec une illustration, un rang, des effets et un prix en Souls |
| Nos services | Imprégnation d'âmes, entretien d'armes occultes, livraison par gargouille, consultation avant combat |
| À propos | L'histoire du Cercle des Sept et du Prêteur, depuis 1931 |
| Contact | Coordonnées fictives, horaires, interlocuteurs, itinéraire et formulaire |

## Technique

- **WordPress** avec le thème **Astra** (palette, polices et CSS additionnel personnalisés)
- **Elementor** pour l'Accueil, Nos services et Contact ; l'éditeur de blocs pour la Boutique et À propos
- **WPForms Lite** pour le formulaire de contact
- Polices : Cinzel (titres), Josefin Sans (texte), IBM Plex Mono (étiquettes)

## Contenu du dépôt

```
wp-content/          thèmes, extensions et médias du site
database/            export SQL de la base (nettoyé : sans mots de passe ni clés secrètes)
```

Le cœur de WordPress et `wp-config.php` ne sont pas versionnés.

## Installer le site en local

1. Créer un site WordPress vierge, par exemple avec [Local](https://localwp.com/).
2. Remplacer son dossier `wp-content` par celui de ce dépôt.
3. Importer `database/preteur-de-minuit.sql` dans la base du site (Adminer, phpMyAdmin ou `mysql`).
4. Si l'adresse du site n'est pas `http://wordpress-cra-1.local`, remplacer cette URL dans la base (par exemple avec l'extension *Better Search Replace* ou `wp search-replace`).
5. Les mots de passe ont été retirés de l'export : définir un nouveau mot de passe administrateur avec la commande `wp user update 1 --user_pass=...`, ou depuis Adminer.
6. Dans *Réglages → Permaliens*, cliquer sur *Enregistrer* pour régénérer les liens.

---

*Œuvre de fiction, inspirée par l'esthétique des jeux d'action occultes. Les noms, lieux et objets sont inventés.*
