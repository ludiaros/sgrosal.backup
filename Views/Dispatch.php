<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class DispatchViews extends View {

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/dispatch');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
        /*parent::$html .= "
                <div class='form-filter'>
                    <form method='POST' action='$path/filter'>
                        <input type='date' name='referral_date_ini' value='".$filter['referral_date_ini']."' />
                        <input type='date' name='referral_date_end' value='".$filter['referral_date_end']."' />
                        <span class='actions'>
                            <button name='action' value='SEARCH' title='Filter task'><i class='fas fa-search action filter search'></i></button>
                            <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                        </span>
                    </form>
                </div>
        ";*/
    }

    public static function list_dispatch_resume($path, $dispatch_resumes, $sections, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/dispatch');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_dispatch_resume.html',
            [
                'path' => $path,
                'dispatch_resumes' => $dispatch_resumes,
                'sections' => $sections,
                'actions' => $actions
            ]
        );
        /*parent::$html .= "
                <div class='card-list complete screen-divide-".count($dispatch_resumes)."'>
        ";
        $i=-1;
        foreach ($dispatch_resumes as $dispatch_resume) {
            $i++;
            parent::$html .= "
                    <div class='card complete'>
                        <span class='card-title'>
                            <form method='POST' action='$path/filter'>
                                <fieldset class='full-width'>
                                    <legend>Secciones</legend>
                                    <input type='hidden' name='index' value='$i' />
            ";
            if ($dispatch_resume['filter']['checkall']) {
                parent::$html .= "
                                    <button class='section enabled' name='uncheckall' value='".implode(',', $sections)."'><i class='fas fa-check-square'></i> *</button>
                ";
            }
            else {
                parent::$html .= "
                                    <button class='section disabled' name='checkall' value='".implode(',', $sections)."'><i class='fas fa-square'></i> *</button>
                ";
            }
            if ($sections!=null) {
                foreach ($sections as $section) {
                    if ($dispatch_resume['filter']['sections']!==null && in_array($section, $dispatch_resume['filter']['sections'], true)) {
                        parent::$html .= "
                                    <button class='section enabled' name='uncheck' value='".$section."'><i class='fas fa-check-square'></i> ".$section."</button>
                        ";
                    }
                    else {
                        parent::$html .= "
                                    <button class='section disabled' name='check' value='".$section."'><i class='fas fa-square'></i> ".$section."</button>
                        ";
                    }
                }
            }
            parent::$html .= "
                                </fieldset>
                            </form>
                            <form method='POST' action='$path/filter'>
                                <fieldset class='full-width'>
                                    <legend>Buscar item</legend>
                                    <input type='hidden' name='index' value='$i' />
                                    <input type='text' name='zone' size='15' value='".$dispatch_resume['filter']['zone']."' placeholder='Zona' />
                                    <input type='text' name='product' size='20' value='".$dispatch_resume['filter']['product']."' placeholder='Producto' />
                                    <input type='text' name='client' size='20' value='".$dispatch_resume['filter']['client']."' placeholder='Cliente/Remisi&oacute;n' />
                                    <button name='action' value='SEARCH' title='Filter'><i class='fas fa-search action filter search'></i></button>
                                    <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action filter clear'></i></button>
                                </fieldset>
                            </form>
                        </span>
            ";
            if ($dispatch_resume['data']!=null) {
                parent::$html .= "
                        <span class='card-table dispatch'>
                            <table class='data small' id='dispatch-resume'>
                                <thead>
                                    <tr>
                ";

                $order_by = $dispatch_resume['filter']['order_by'];
                $order_asc = $dispatch_resume['filter']['order_asc'];
                $sort_arrow = $dispatch_resume['filter']['order_asc']=='ASC' ? 'up' : 'down';

                if ($order_by=="section") {
                    parent::$html .= "
                                        <th><a class='sorter' href='$path/sort/section/$order_asc/$i'><i class='fas fa-sort-$sort_arrow'></i> Sec</a></th>
                    ";
                }
                else {
                    parent::$html .= "
                                        <th><a class='sorter' href='$path/sort/section/$order_asc/$i'><i class='fas fa-sort'></i> Sec</a></th>
                    ";
                }

                if ($order_by=="product") {
                    parent::$html .= "
                                        <th><a class='sorter' href='$path/sort/product/$order_asc/$i'><i class='fas fa-sort-$sort_arrow'></i> Producto</a></th>
                    ";
                }
                else {
                    parent::$html .= "
                                        <th><a class='sorter' href='$path/sort/product/$order_asc/$i'><i class='fas fa-sort'></i> Producto</a></th>
                    ";
                }

                if ($order_by=="route") {
                    parent::$html .= "
                                        <th><a class='sorter' href='$path/sort/route/$order_asc/$i'><i class='fas fa-sort-$sort_arrow'></i> Cliente</a></th>
                    ";
                }
                else {
                    parent::$html .= "
                                        <th><a class='sorter' href='$path/sort/route/$order_asc/$i'><i class='fas fa-sort'></i> Cliente</a></th>
                    ";
                }

                parent::$html .= "
                                        <th class='quantity' title='Extrayendo'>Ext.</th>
                ";

                if ($order_by=="ready") {
                    parent::$html .= "
                                        <th class='centered'><a class='sorter' href='$path/sort/ready/$order_asc/$i'><i class='fas fa-sort-$sort_arrow'></i> Prep.</a></th>
                    ";
                }
                else {
                    parent::$html .= "
                                        <th class='centered'><a class='sorter' href='$path/sort/ready/$order_asc/$i'><i class='fas fa-sort'></i> Prep.</a></th>
                    ";
                }
                parent::$html .= "
                                    </tr>
                                </thead>
                                <tbody>
                ";
                foreach ($dispatch_resume['data'] as $item) {
                    parent::$html .= "
                                    <tr>
                                        <td>".$item['section']."</td>
                                        <td title='".$item['product_description']."'>
                                            <span id='product'>
                    ";
                    if ($item['status']=='21') {
                        parent::$html .= "
                                                <a class='enabled' href='$path/delete/".$item['referral_id']."/".$item['product_id']."'>".$item['product_description']."</a>
                        ";
                    }
                    else {
                        parent::$html .= "
                                                <a class='disabled' href='$path/restore/".$item['referral_id']."/".$item['product_id']."'>".$item['product_description']."</a>
                        ";
                    }
                    if ($item['details']!='') {
                        parent::$html .= "
                                                <br/><span class='warning' title='".$item['details']."'>(".$item['details'].")</span>
                        ";
                    }
                    parent::$html .= "
                                            </span>
                                        </td>
                                        <td>
                                            <span style='color:".$item['color'].";'>".$item['route_name']." [".$item['route_order']."]</span>
                                            <br/>
                                            <span id='client' title='".$item['referral_id']." - ".$item['client_name']."'>".$item['client_name']."</span>
                                        </td>
                    ";
                    if (intval($item['extracting'])<intval($item['quantity'])) {
                        parent::$html .= "
                                        <td class='outcome'>".number_format($item['extracting'], 0, ',', '.')."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".number_format($item['extracting'], 0, ',', '.')."</td>
                        ";
                    }

                    if (intval($item['ready'])==0) {
                        parent::$html .= "
                                        <td class='outcome'>
                                            ".number_format($item['ready'], 0, ',', '.')."
                        ";
                    }
                    elseif (intval($item['ready'])!=intval($item['quantity'])) {
                        parent::$html .= "
                                        <td class='warning'>
                                            ".number_format($item['ready'], 0, ',', '.')."
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>
                                            ".number_format($item['ready'], 0, ',', '.')."
                        ";
                    }
                    if (isset($actions['add'])) {
                        parent::$html .= "
                                            <form method='POST' action='$path/add'>
                                                <input type='hidden' name='referral_id' value='".$item['referral_id']."' />
                                                <input type='hidden' name='product_id' value='".$item['product_id']."' />
                                                <input type='hidden' name='insert_date' value='".$item['insert_date']."' />
                                                <input type='hidden' name='details' value='".$item['details']."' />
                                                <input type='number' name='ready' min='-".($item['ready'])."' value='".($item['quantity']-$item['ready'])."' />
                                                <button><i class='fas fa-plus action table plus'></i></button>
                                            </form>
                        ";
                    }
                    parent::$html .= "
                                        </td>
                                        <td class='actions'>
                    ";
                    parent::$html .= "
                                        </td>
                                    </tr>
                    ";
                }
                parent::$html .= "
                                </tbody>
                            </table>
                        </span>
                ";
            }
            parent::$html .= "
                    </div>
            ";
        }
        parent::$html .= "
                </div>
        ";*/
    }
}
?>
