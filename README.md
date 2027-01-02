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

Code uses Menlo when installed and falls back to the system monospace font.

## Use it in a project

`main` holds the design system. Each project lives in its own branch.

1. Create the branch: `git switch -c sites-<name> main`.
2. Change the name in `package.json`, `layouts/` and the home page, and replace `public/favicon.svg`.
3. Set the brand colors in `styles/tokens.css`.
4. To get design system updates, run `git merge main` in the project branch.

Make core changes in `main`, and never merge a project branch into `main`. The full rules are in `AGENTS.md`.

## More

- `AGENTS.md`: structure and rules
- [Development dashboard and roadmap](documentation/README.md)
