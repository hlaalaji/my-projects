hello,

1-    in XAMPP: Open the php.ini file in a text editor and look for this line:
        ;extension=gd ==> remove ';'

2-    composer install

3-    php artisan migrate

4-    php artisan db:seed

5-    php artisan storage:link


6-    maybe you have to generate new key, run:
      php artisan key:generate

-----------------------

if you have problems in general clear cashe: run =>

composer dump-autoload
php artisan route:clear
php artisan config:clear
php artisan cache:clear


see all routes: php artisan route:list