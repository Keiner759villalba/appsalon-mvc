<?php

namespace Controllers;

use MVC\Router;
use Model\AdminCita;

class AdminController{
    public static function index(Router $router){
        session_start();

        isAdmin();

        $fecha = $_GET['fecha'] ?? date('Y-m-d');

        $fechas = explode('-', $fecha);

        if(!checkdate($fechas[1], $fechas[2], $fechas[0])){
            header('Location: /404');
        }

        
        

        //consultar base de datos
        $consulta = "SELECT appsalon_mvc.citas.id,  appsalon_mvc.citas.hora, CONCAT( appsalon_mvc.usuarios.nombre, ' ',  appsalon_mvc.usuarios.apellido) as cliente, ";
        $consulta .= "  appsalon_mvc.usuarios.email,  appsalon_mvc.usuarios.telefono,  appsalon_mvc.servicios.nombre as servicio,  appsalon_mvc.servicios.precio ";
        $consulta .= " FROM  appsalon_mvc.citas ";
        $consulta .= " LEFT OUTER JOIN  appsalon_mvc.usuarios ";
        $consulta .= " ON  appsalon_mvc.usuarios.id= appsalon_mvc.citas.usuarioId ";
        $consulta .= " LEFT OUTER JOIN  appsalon_mvc.citasServicios ";
        $consulta .= " ON  appsalon_mvc.citasServicios.citaId= appsalon_mvc.citas.id ";
        $consulta .= " LEFT OUTER JOIN  appsalon_mvc.servicios ";
        $consulta .= " ON  appsalon_mvc.servicios.id= appsalon_mvc.citasServicios.servicioId ";
        $consulta .= " WHERE  appsalon_mvc.citas.fecha = '${fecha}' ";

        $citas = AdminCita::SQL($consulta);

        


        $router->render('admin/index', [
            'nombre' => $_SESSION['nombre'],
            'citas' => $citas,
            'fecha' => $fecha
        ]);
    }
}