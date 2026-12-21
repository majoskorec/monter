WebSupport installation

```bash
git checkout <branche>
git pull
composer install --no-dev --optimize-autoloader --no-interaction
bin/console doctrine:migrations:migrate --env=prod --no-debug --no-interaction
bin/console assets:install
bin/console asset-map:compile --env=prod --no-debug
bin/console cache:clear --env=prod --no-debug
```
