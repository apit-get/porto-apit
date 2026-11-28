# Ceng Afit Afrizal — Portfolio

Personal portfolio website highlighting IT Infrastructure, Data Center Operations, Database Service Desk, and IT Support experience.

## Live site
https://apit-get.github.io/ceng-afit-afrizal/

## Project structure
```
.
├── index.html
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── main.js
├── projects/
│   └── dba-operations-lab/
└── .github/
    └── workflows/
        └── deploy.yml
```

## Technology
- HTML5 for semantic page structure
- CSS3 in `assets/css/style.css` for layout, responsive design, and visual styling
- Vanilla JavaScript in `assets/js/main.js` for mobile navigation, scroll reveal, active-section navigation, and dynamic year
- GitHub Pages + GitHub Actions for deployment

## Local preview
Open `index.html` in a browser, or run a local static server from the repository root.

## Deployment
The GitHub Actions workflow deploys the repository root to GitHub Pages when changes are pushed to `main`.

## Backend note
GitHub Pages serves static websites and does not execute PHP. If server-side functionality is needed later (for example, a contact form that stores submissions), it must use an external backend/API or move to PHP-capable hosting.

© Ceng Afit Afrizal
