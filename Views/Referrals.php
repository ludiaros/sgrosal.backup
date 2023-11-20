<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ReferralsViews extends View {

    public static function form_load_referrals($path, $filter, $colors, $referrals) {

        $loader = new FilesystemLoader(__DIR__ . '/referrals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_load_referrals.html',
            [
                'path' => $path,
                'filter' => $filter,
                'colors' => $colors,
                'referrals' => $referrals
            ]
        );
    }

    public static function form_list_comments($path, $comments) {

        $loader = new FilesystemLoader(__DIR__ . '/referrals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_list_comments.html',
            [
                'path' => $path,
                'comments' => $comments
            ]
        );
    }

    public static function form_add_item($path, $referral, $products) {

        $loader = new FilesystemLoader(__DIR__ . '/referrals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_item.html',
            [
                'path' => $path,
                'referral' => $referral,
                'products' => $products
            ]
        );
    }

    public static function form_review_items($path, $items) {

        $loader = new FilesystemLoader(__DIR__ . '/referrals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_review_items.html',
            [
                'path' => $path,
                'items' => $items
            ]
        );
    }

    public static function form_edit_referral($path, $user_id, $role, $referral, $workers, $comments) {

        $loader = new FilesystemLoader(__DIR__ . '/referrals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_referral.html',
            [
                'path' => $path,
                'user_id' => $user_id,
                'role' => $role,
                'referral' => $referral,
                'workers' => $workers,
                'comments' => $comments
            ]
        );
    }

    public static function form_print_referral($path, $referral) {

        $loader = new FilesystemLoader(__DIR__ . '/referrals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_print_referral.html',
            [
                'path' => $path,
                'referral' => $referral
            ]
        );
    }

    public static function form_delete_referral($path, $referral) {
        parent::$html .= "
                <div class='form-action'>
                    <form id='form_view_referral' method='POST' action='$path/delete'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Borrar remisi&oacute;n
                        </span>

                        <br/><label>ID Remisi&oacute;n</label>
                        <input type='number' name='referral_id' min='1' max='999999' value='".$referral['referral_id']."' readonly />
                        <input type='text' name='zone_id' size='6' value='".$referral['zone_id']."' readonly />

                        <br/><label>Fecha</label>
                        <input type='text' size='15' value='".$referral['creation_date']."' readonly />

                        <br/><label>Cliente</label>
                        <input type='text' size='75' value='".$referral['client_name']."' readonly />

                        <br/><label>Productos</label>
                        <div style='max-height:480px; overflow:auto;' >
                            <table class='data'>
                                <thead>
                                    <th>COD.</th>
                                    <th>DESCRIPCI&Oacute;N</th>
                                    <th>SECC.</th>
                                    <th class='quantity'>Ext.</th>
                                    <th class='quantity'>Prep.</th>
                                    <th class='quantity'>Valor</th>
                                </thead>

                                <tbody>
                ";
                /*foreach (explode('!', $referral['items']) as $item) {
                    $referral_items = explode('|', $item);
                    parent::$html .= "
                                    <tr>
                                        <td>".$referral_items[0]."</td>
                                        <td title='".$referral_items[1]."'>
                    ";
                    if (isset($referral_items[9]) && $referral_items[9]=='21') {
                        parent::$html .= "
                                            <span class='enabled'>
                        ";
                    }
                    if (isset($referral_items[9]) && $referral_items[9]=='20') {
                        parent::$html .= "
                                            <span class='disabled'>
                        ";
                    }
                    parent::$html .= "
                                            ".$referral_items[1]."
                    ";
                    if ($referral_items[3]!="") {
                        parent::$html .= "
                                            <br/>(".$referral_items[3].")
                        ";
                    }
                    parent::$html .= "
                                            </span>
                                        </td>
                                        <td>".$referral_items[2]."</td>
                    ";
                    if ($referral_items[5]<$referral_items[4]) {
                        parent::$html .= "
                                        <td class='outcome'>".$referral_items[5]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".$referral_items[5]."</td>
                        ";
                    }
                    if ($referral_items[6]<$referral_items[4]) {
                        parent::$html .= "
                                        <td class='outcome'>".$referral_items[6]." / ".$referral_items[4]."</td>
                        ";
                    }
                    else {
                        parent::$html .= "
                                        <td class='income'>".$referral_items[6]." / ".$referral_items[4]."</td>
                        ";
                    }
                    parent::$html .= "
                                        <td class='quantity'>$ ".number_format($referral_items[8], 0, ',', '.')."</td>
                    ";
                    parent::$html .= "
                                    </tr>
                    ";
                }*/
                parent::$html .= "
                                </tbody>
                            </table>
                        </div>

                        <span class='actions'>
                            <button name='action' value='DELETE' title='Borrar remisi&oacute;n'><i class='fas fa-trash button delete'></i></button>
                        </span>
                    </form>
                </div>
        ";
    }

    public static function form_filter($path, $totals, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/referrals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'totals' => $totals,
                'filter' => $filter
            ]
        );
    }

    public static function list_referrals($path, $referrals, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/referrals');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_referrals.html',
            [
                'path' => $path,
                'referrals' => $referrals,
                'actions' => $actions
            ]
        );
    }
}
?>