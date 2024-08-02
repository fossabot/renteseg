# la configuracion esta en 
     cd /etc/supervisor/conf.d/

# los archivos a modificar son 
    laravel-worker-fail.conf -> cola de errores
    laravel-worker-ftres.conf -> cola principal

# cada archivo contiene lo sgt:
    [program:laravel-worker]
    process_name=%(program_name)s_%(process_num)02d
    command=php /var/www/html/renteseg/artisan queue:work
    autostart=true
    autorestart=true
    user=root
    numprocs=1600
    redirect_stderr=true
    stdout_logfile=/home/worker.log

# siginifica
    [program:laravel-worker]: Define el nombre del programa en Supervisor.
    process_name=%(program_name)s_%(process_num)02d: Define el nombre de cada proceso. Será laravel-worker_00, laravel-worker_01, etc.
    command=php /home/forge/app.com/artisan queue:work
    autostart=true: Los procesos se inician automáticamente cuando Supervisor se inicia.
    autorestart=true: Los procesos se reinician automáticamente si se detienen o fallan.
    autorestart=true: Los procesos se reinician automáticamente si se detienen o fallan.
    stopasgroup=true: Envía la señal de parada al grupo de procesos, no solo al proceso maestro.
    user=root: El usuario con el que se ejecutarán los procesos es forge.
    numprocs=1600: Se ejecutarán 8 procesos en paralelo.
    redirect_stderr=true: Redirige la salida estándar de error (stderr) al archivo de log especificado para stdout.
    stdout_logfile=/home/forge/app.com/worker.log: Especifica el archivo donde se almacenará la salida estándar (stdout).

# para aumentar el nro de procesos 
    numprocs=1600 cambiar el 1600 por el nro que deseemos

# para actualizar los archivos ya modificados 
    sudo supervisorctl reread
# para actualizar los procesos
    sudo supervisorctl update

# opcion 
    # levantar colas 
        sudo supervisorctl start laravel-worker laravel-worker-fail
    # parar colas 
        sudo supervisorctl stop laravel-worker laravel-worker-fail





[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/html/renteseg/artisan queue:work
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=root
numprocs=4
redirect_stderr=true
stdout_logfile=/home/worker.log



[program:laravel-worker-fail]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/html/renteseg/artisan queue:retry all
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=root
numprocs=4
redirect_stderr=true
stdout_logfile=/home/worker-fail.log



