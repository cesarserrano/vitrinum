# Vitrinum Labs

`index.html` is the public catalog for the Vitrinum project ecosystem. It links to each project's canonical app or site; it does not copy or proxy the independent applications.

Production path: `/var/www/vitrinum/labs/index.html`, served at `https://vitrinum.com/labs/`.

The Nginx server block for `vitrinum.com` needs a `/labs/` static location with `root /var/www/vitrinum`, `index index.html`, and `try_files $uri $uri/ =404`. Keep the more specific routes for `/labs/hqc/`, `/labs/mao-leve/`, and `/labs/vagas/` intact.

The catalog should list current Vitrinum projects and state clearly when a project is a prototype. Keep independent brand identities and their canonical domains.
