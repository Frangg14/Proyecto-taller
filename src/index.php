<?php

include_once 'vendor/autoload.php';
include_once 'env.php';
include_once 'auxiliar/funciones-aux.php';
use App\Controller\VehiculoController;
use App\Controller\UserController;
use App\Controller\CitaController;
use App\Controller\ReparacionController;
use App\Controller\VentaController;

session_start();

use Phroute\Phroute\Exception\HttpRouteNotFoundException;
use Phroute\Phroute\RouteCollector;

//Crea una instancia del router
$router = new RouteCollector();

$router->get('/', function (){
    include_once DIRECTORIO_VISTAS_FRONTEND . "index.php";
});
$router->get('/login', function (){
    $passwd = contrasenyaGenerada(12);
    include_once DIRECTORIO_VISTAS_FRONTEND . "login.php";
});
$router->get('/logout', [UserController::class,'logout']);
$router->get('/register', function (){
    include_once DIRECTORIO_VISTAS_FRONTEND . "register.php";
});
$router->get('/registro-vehiculo', function (){
   include_once DIRECTORIO_VISTAS_FRONTEND . "registro-vehiculo.php";
});
$router->get('/registro-cita', function (){
    include_once DIRECTORIO_VISTAS_FRONTEND . "registro-cita.php";
});
$router->get('/registro-reparacion', function (){
    include_once DIRECTORIO_VISTAS_FRONTEND . "registro-reparacion.php";
});
$router->get('/registro-venta', function (){
    include_once DIRECTORIO_VISTAS_FRONTEND . "registro-venta.php";
});

$router->filter('auth', function (){
    if(isset($_SESSION['user'])){
        return true;
    } else {
        header("Location: /login");
        return false;
    }
});

$router->filter('admin', function (){
   if(isset($_SESSION['user']) && $_SESSION['user']->isAdmin()){
       return true;
   } else {
       $error = "Acceso denegado";
        return include_once DIRECTORIO_VISTAS . "error.php";
   }
});

//API de la aplicación
//Para los users
$router->get('/user/create',[UserController::class,'create']);
$router->post('/user/login', [UserController::class, 'verify']);
$router->get('/user/{id}/edit', [UserController::class, 'edit']);
//Para los vehiculos
$router->get('/vehiculo/create',[VehiculoController::class,'create']);
$router->post('/vehiculo/login', [VehiculoController::class, 'verify']);
$router->get('/vehiculo/{id}/edit', [VehiculoController::class, 'edit']);
//Para las citas
$router->get('/cita/create',[CitaController::class,'create']);
$router->post('/cita/login', [CitaController::class, 'verify']);
$router->get('/cita/{id}/edit', [CitaController::class, 'edit']);
//Para las reparaciones
$router->get('/reparacion/create',[ReparacionController::class,'create']);
$router->post('/reparacion/login', [ReparacionController::class, 'verify']);
$router->get('/reparacion/{id}/edit', [ReparacionController::class, 'edit']);
//Para las ventas
$router->get('/venta/create',[VentaController::class,'create']);
$router->post('/venta/login', [VentaController::class, 'verify']);
$router->get('/venta/{id}/edit', [VentaController::class, 'edit']);

//Para los users
$router->get('/user', [UserController::class, 'index']);
$router->get('/user/{id}', [UserController::class, 'show'],/*["before"=>"admin"]*/);
//No me funciona correctamente este tipo de comprobador
$router->post('/user', [UserController::class, 'store']);
$router->put('/user/{id}', [UserController::class, 'update']);
$router->delete('/user/{id}', [UserController::class, 'destroy']);

//Para los vehiculos
$router->get('/vehiculo', [VehiculoController::class, 'index']);
$router->get('/vehiculo/{id}', [VehiculoController::class, 'show']);
$router->post('/vehiculo', [VehiculoController::class, 'store']);
$router->put('/vehiculo/{id}', [VehiculoController::class, 'update']);
$router->delete('/vehiculo/{id}', [VehiculoController::class, 'destroy']);

//Para las citas
$router->get('/cita', [CitaController::class, 'index'],/*["before"=>"admin"]*/);
$router->get('/cita/{id}', [CitaController::class, 'show'],/*["before"=>"admin"]*/);
$router->post('/cita', [CitaController::class, 'store']);
$router->put('/cita/{id}', [CitaController::class, 'update']);
$router->delete('/cita/{id}', [CitaController::class, 'destroy']);

//Para las reparaciones
$router->get('/reparacion', [ReparacionController::class, 'index'],/*["before"=>"admin"]*/);
$router->get('/reparacion/{id}', [ReparacionController::class, 'show'],/*["before"=>"admin"]*/);
$router->post('/reparacion', [ReparacionController::class, 'store']);
$router->put('/reparacion/{id}', [ReparacionController::class, 'update']);
$router->delete('/reparacion/{id}', [ReparacionController::class, 'destroy']);

//Para las ventas
$router->get('/venta', [VentaController::class, 'index']);
$router->get('/venta/{id}', [VentaController::class, 'show']);
$router->post('/venta', [VentaController::class, 'store']);
$router->put('/venta/{id}', [VentaController::class, 'update']);
$router->delete('/venta/{id}', [VentaController::class, 'destroy']);



//Definir las rutas a las que va a responder la aplicación web
/*$router->any('/', function(){
    return 'Página principal';
});
$router->get('/login', function (){
    $passwd = contrasenyaGenerada(12);
    return include_once "views/login.php";
});

$router->get('/administration', function (){
    return include_once "views/index.php";
});
*/
$router->get('/vehiculos',function (){
    return include_once DIRECTORIO_VISTAS_BACKEND . "vehiculo/vehiculos.php";
});

/*$router->post('/vehiculo',function (){
    var_dump($_POST);
    var_dump($_FILES);
    subirArchivo(); //La carpeta "multimedia" se crea en "auxiliar"
});*/

try{
    # NB. You can cache the return value from $router->getData() so you don't have to create the routes each request - massive speed gains
    $dispatcher = new Phroute\Phroute\Dispatcher($router->getData());

    $response = $dispatcher->dispatch($_SERVER['REQUEST_METHOD'], parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

    // Print out the value returned from the dispatched function
        echo $response;
}catch (HttpRouteNotFoundException $e){
    return include_once DIRECTORIO_VISTAS . "404.html";
}
