# cambiar de rama
    git checkout -victordev
# instalar composer
situarte en la carpeta del proyecto y ejecutar el comando : composer install
# darle permisos a la carpeta
    chmod 777 -R renteseg
# crear el archivo de variables de entorno
    cp .env.example .env
# en el .env
    poner las claves de conxionde base de datos y demas variables que se tienen el proyecto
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

# para generar las firmas
    copiar las claves que se encuentran en el servidor , por motivos de seguridad no seran subidas en este repositorio
    la ruta donde deberian estar es: storage/app/public/produccion/firmados del proyecto anterior
    y en esa misma ruta deben estar 

# luego probar con el sgt comando 
    php artisan schedule:run
# en caso de error ejecuar el sgt comando 
    chmod 777 -R storage
    volver a ejecutar el comando anterior


# conectar al sft
    debemos tener la clave rsa que se envio a renteseg para la conexio
# para copiar la clave rsa en caso no se quiera generar una nueva 
    conectarte al servidor actual(101 actualmente) 
    conectarte por sftp al nuevo servidor  (229) usando el sgt comando : sftp -P puerto usuario@ip
# para copiar
    ubicarte en la ruta y hacer un lcd
    hacer un put al archivo del servidor antiguo al nuevo
    una vez copiado salir usando "exit"

# comando de conexio al sftp de renteseg
    sftp -i /var/www/renteseg.dolphinmobile.pe/renteseg/storage/app/public/produccion/id_rsa_sftp -P 31302 26@10.47.0.171


