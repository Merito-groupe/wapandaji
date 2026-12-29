# Wapandaji — version React

Cette branche (`react`) contient la version React/Vite du site Wapandaji.
Le PHP d'origine est conservé dans le dépôt pour référence ; la branche `main` reste la version PHP.

## Lancer en local

Prérequis : Node.js 18 ou plus.

```powershell
npm install
npm run dev
```

Ou double-cliquer sur `start-react.bat`.

Site : http://localhost:5173
Admin : http://localhost:5173/connexion — identifiants de démonstration `ADMIN` / `admin123`

## Fonctionnement

- React + React Router pour les pages (accueil, actions, publications, article, contact, don, connexion, administration).
- Tailwind, Font Awesome, Swiper et Quill sont chargés par CDN comme dans la version PHP, pour conserver les styles à l'identique.
- Les publications, projets et messages sont stockés dans le navigateur (`localStorage`) pour remplacer la base PostgreSQL.
- Les images restent dans `public/assets`.

## Build

```powershell
npm run build
```

Le build est généré dans `dist/`.
