## Ejercicio 2 BD - Optativa GS
**Autor:** Jorge Garre Corrales

**Descripción:** En esta práctica he creado un proyecto en laravel que muestra una vista en forma de tabla de el contenido de la BBDD venta_coches y sus campos

**Requisitos para lanzar el proyecto:** Hay que tener un bbdd con el mismo nombre y usuario que en el fichero .env, una vez descargado el archivo y creada la BBDD, hay que ejecutar $php artisan key:generate para generar la APP_KEY, $php artisan migrate:fresh para que cree la tabla de la BBDD con las tablas necesarias. Después ejecutamos $php artisan db:seed para que inserte los 20 coches predefinidos en la BBDD. En caso de que tengamos el proyecto en nuestro ordenador local y no en un servidor es necesario ejecutar $php artisan serve, en caso de que tengamos el proyecto en un servidor web como puede ser una máquina de AWS no sería necesario, y ya podríamos visualizar la tabla con su contenido desde el navegador.
