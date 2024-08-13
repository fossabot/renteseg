# cambiar de rama
    git checkout -victordev
# instalar composer
situarte en la carpeta del proyecto y ejecutar el comando : composer install
# darle permisos a la carpeta
    chmod 777 -R renteseg
# crear el archivo de variables de entorno
    cp .env.example .env
# crear key del projecto 
    php artisan key:generate
# crear link del storage
    php artisan storage:link
# darle permisos a las sgt carpetas
    chmod 777 -R vendor
    chmod 777 -R bootstrap
    chmod 777 -R public
    chmod 777 -R storage
    chmod 777 -R app
# verificar si el proyeto levanta
# ingresar url del servidor donde se esta instalando y agregar lo sgt
        /oauth/token
# necesitmaos crear las claves para genere el token en la api 
    php artisan passport:keys

