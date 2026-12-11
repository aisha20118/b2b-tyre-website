// Baut die Testversion für neu.deinreifenprofi.de in dist-test/ und packt sie als website-test.zip.
// Unterschiede zur Live-Version: alle Seiten „noindex“, robots.txt sperrt alles,
// .htaccess ohne Weiterleitung auf die Hauptdomain.
import { execSync } from 'node:child_process';
import { writeFileSync, rmSync } from 'node:fs';

execSync('npx astro build', { stdio: 'inherit', env: { ...process.env, STAGING: '1' } });

writeFileSync(
  'dist-test/.htaccess',
  `# Testversion — neu.deinreifenprofi.de
Options -Indexes
RewriteEngine On
RewriteCond %{HTTPS} off
RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
ErrorDocument 404 /404.html
<IfModule mod_headers.c>
  Header always set X-Robots-Tag "noindex, nofollow"
  <FilesMatch "\\.html$">
    Header set Cache-Control "no-cache"
  </FilesMatch>
</IfModule>
`,
);
writeFileSync('dist-test/robots.txt', 'User-agent: *\nDisallow: /\n');


rmSync('website-test.zip', { force: true });
execSync('tar -a -c -f website-test.zip -C dist-test .', { stdio: 'inherit' });
console.log('\nFertig: website-test.zip → in cPanel in den Ordner der Subdomain hochladen und entpacken.');
