# Acuan

A brand-neutral design system and starter for PHP and Tailwind CSS v4 projects. *Acuan* is Malay for "mould".

It includes design tokens, UI components, a docs site, and layouts for a public site and a dashboard.

## Run it

Needs PHP 7.4 or later and Node.js with npm.

```sh
npm install
npm run dev
```

With MAMP, put this folder in `htdocs` and open `http://localhost/acuan/docs`. Without MAMP, run this in a second terminal
and open `http://localhost:8000/docs`:

```sh
php -S localhost:8000 -t public
```

## Use it in a project

1. Copy this repo into the new project, without its `.git` folder.
2. Note the Acuan version or commit you copied.
3. Change the name in `package.json`, `layouts/` and `pages/home.php`, and replace `public/favicon.svg`.
4. Set the brand colors in `styles/tokens.css`.

Keep project branding, content and data in that project, not here.

## More

- `AGENTS.md`: structure and rules
- `HANDOVER.md`: status, decisions and open gaps
