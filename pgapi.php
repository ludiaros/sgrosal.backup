<?php
error_reporting(-1);
ini_set("memory_limit", "1024M");
date_default_timezone_set('America/Bogota');

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET,POST,OPTIONS");
header("Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept, Authorization, X-Auth-Token");

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] == "OPTIONS") {
    header("HTTP/1.1 200 Ok");
    die();
}

include "./Config/PG.php";
include "./Models/AppModel.php";

$paths = AppModel::getURL();

if (isset($paths[1])) {

    if ($_SERVER['REQUEST_METHOD']=="GET") {

        if ($paths[1]=="empleados") {
            include "./Models/MYModel.php";
            echo json_encode(MYModel::get_workers());
        }
        if ($paths[1]=="nominadestajo") {
            include "./Models/MYModel.php";
            echo json_encode(MYModel::get_payrolls($paths[2] ?? 2025, $paths[3] ?? ""));
        }
        if ($paths[1]=="ventaspormes") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_sistema_compras_Rosal(null));
        }
        if ($paths[1]=="Consultas") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_Consultas(null));
        }
        if ($paths[1]=="DotacionJazmin") {
             include "./Models/PGModel.php";
            echo json_encode(PGModel::get_dotacion_jazmin(null));
        }
        if ($paths[1]=="ventaspormesJA") {
            include "./Models/PGModel.php";
           echo json_encode(PGModel::get_sistema_compras_JA(null));
       }
        if ($paths[1]=="ventasagrupadas") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_ventas_agrupadas($paths[2]));
        }
        if ($paths[1]=="products") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_products($paths[2]));
        }
        if ($paths[1]=="entrega_dotacion") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_dotacion($paths[2]));
        }
        if ($paths[1]=="labores_destajo") {
            include "./Models/MYModel.php";
            echo json_encode(MYModel::get_tasks($paths[2]));
        }
        if ($paths[1]=="Remisiones_SA") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_Remisiones_SA($paths[2]));
        }
        if ($paths[1]=="plants") {
            include "./Models/Plants.php";
            echo json_encode(PlantsModel::pg_get_plants());
        }
        if ($paths[1]=="Remisiones_Rosal") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_Remisiones_Rosal(null));
        }
        if ($paths[1]=="pedidos") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_pedidos_automaticos(null));
        }

        if ($paths[1]=="pedidos_JA") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_pedidos_JAZMIN(null));
        }

        if ($paths[1]=="Informe_Ventas_JA") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_Informe_Ventas_JA(null));
        }
        if ($paths[1]=="Informe_Ventas_SA") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_Informe_Ventas_SA(null));
        }
        if ($paths[1]=="ventasagrupadas2023") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_ventas_agrupadas_2023(null));

        }
        if ($paths[1]=="personalnomina") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_personal_nomina(null));
        }
        if ($paths[1]=="personalnominaJA") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_personal_nominaJA(null));
        }
        if ($paths[1]=="ventas_linea") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_ventas_linea(null));
        }
        if ($paths[1]=="listado_productos") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_stocks_products(null));
        }
        if ($paths[1]=="precioszonas") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_products_precios(null));
        }
        if ($paths[1]=="informebigfertil") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_facturas_bigfertil(null));
        }
        if ($paths[1]=="hora_ventas") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_hora_ventas(null));
        }

        if ($paths[1]=="proveedores") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_proveedores_precios(null));
        }

        if ($paths[1]=="Metas") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_Metas_Ventas(null));
        }
        if ($paths[1]=="Metas_Jazmin") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_Metas_Jazmin(null));
        }
        if ($paths[1]=="Cartera") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_Cartera(null));
        }
        if ($paths[1]=="Productos_metas") {
            include "./Models/MYModel.php";
            echo json_encode(MYModel::get_goals_products());
        }
        if ($paths[1]=="Bodegas") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_bodegas_Metas(null));
        }
        if ($paths[1]=="Lista_Precios") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_Lista_Precios(null));
        }
        if ($paths[1]=="Tareas") {
            include "./Models/MYModel.php";
            echo json_encode(MYModel::get_tareas());
        }
        if ($paths[1]=="Ventas_LineaSA") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_ventas_lineaSA(null));
        }
        if ($paths[1]=="Ventas_productoSA") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_ventasxlineaxproductoSA(null));
        }
        if ($paths[1]=="informebigfertilJazmin") {
            include "./Models/PGModel.php";
            echo json_encode(PGModel::get_facturas_bigfertil_Jazmin(null));
        }
    }
}
?>
