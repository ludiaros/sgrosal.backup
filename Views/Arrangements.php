<?php
if(!@include_once("Views/View.php")) { include_once("../Views/View.php"); }

require __DIR__ . '/../vendor/autoload.php';

use Twig\Environment;
use Twig\Loader\FilesystemLoader;

class ArrangementsViews extends View {

    public static function form_add_arrangement($path, $products, $tags) {

        $loader = new FilesystemLoader(__DIR__ . '/arrangements');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_add_arrangement.html',
            [
                'path' => $path,
                'products' => $products,
                'tags' => $tags
            ]
        );
    }

    public static function form_edit_arrangement($path, $arrangement, $tags, $variants) {

        $loader = new FilesystemLoader(__DIR__ . '/arrangements');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_edit_arrangement.html',
            [
                'path' => $path,
                'arrangement' => $arrangement,
                'tags' => $tags,
                'variants' => $variants
            ]
        );
    }

    public static function form_view_arrangement($path, $arrangement, $variants) {

        $loader = new FilesystemLoader(__DIR__ . '/arrangements');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_view_arrangement.html',
            [
                'path' => $path,
                'arrangement' => $arrangement,
                'variants' => $variants
            ]
        );
    }

    public static function form_printable_card($path, $arrangement, $variants) {

        $loader = new FilesystemLoader(__DIR__ . '/arrangements');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_printable_card.html',
            [
                'path' => $path,
                'arrangement' => $arrangement,
                'variants' => $variants
            ]
        );
    }

    public static function form_catalogue($path, $arrangements) {

        $loader = new FilesystemLoader(__DIR__ . '/arrangements');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_catalogue.html',
            [
                'path' => $path,
                'arrangements' => $arrangements
            ]
        );
        /*parent::$html .= "
                <div class='form-action'>
                    <form id='form_catalogue' method='POST' action='$path/catalogue'>
                        <span class='form-title'>
                            <a class='back' title='Ir atras'><i class='fas fa-chevron-left action back'></i></a>
                            Cat&aacute;logo de arreglos
                        </span>

                        <div class='printable' style='max-height:50%;'>
        ";
        if ($arrangements != null) {
            $i=0;
            foreach ($arrangements as $arrangement) {
                $i++;
                $r = intval($arrangement['sunlight']*255/100);
                $g = intval($arrangement['sunlight']*239/100);

                $desc = $arrangement['product_description'];
                $posi = strpos($desc, 'REF');

                $name = ($posi!==false ? substr($desc, 0, $posi) : $desc);

                parent::$html .= "

                            <div class='datasheet' id='datasheet-$i'>
                                <h1 class='datasheet-title'><i class='fas fa-tree label'></i> ".$name."</h1>
                ";

                if ($arrangement['photo']!="") {
                    parent::$html .= "
                                    <br /><img class='photo big' style='width:18em;' alt='FOTO' src='".$path."/../../".$arrangement['photo']."' />
                    ";
                }

                parent::$html .= "
                                    <span class='record-data' style='width:calc(100% - 14em); font-size:1.75em;'>
                                        <span>
                                            <i class='fas fa-seedling label'></i>
                                            <span>
                        ";
                        if ($arrangement['plants']!="") {
                            foreach (explode(',', $arrangement['plants']) as $plant) {
                                $plant = explode('|', $plant);
                                parent::$html .= "
                                                <span class='item'>".$plant[1]."</span>
                                ";
                            }
                        }
                        parent::$html .= "
                                            </span>
                                        </span>
                                        <br/>
                                        <span><i class='fas fa-comment-dots label'></i> <span style='display:inline-block; width:calc(100% - 5em); vertical-align:top;'>".$arrangement['arrangement_description']."</span></span>
                                        <br/>
                                        <span>
                                            <i class='fas fa-umbrella label'></i>
                                            <div class='meter'>
                                                <div style='width:calc(".$arrangement['sunlight']."px * 92 / 100);background:rgb($r, $g, 0);'></div>
                                            </div>
                                            <i class='fas fa-sun'></i>
                                        </span>
                                        <span><i class='fas fa-water label'></i> ".$arrangement['irrigation']."</span>
                                        <span><i class='fas fa-bowl-rice label'></i> ".$arrangement['substratum']."</span>
                                        <hr class='separator' />
                                        <span class='item-list'>
                    ";
                    if ($arrangement['variants']!='') {
                        foreach (explode(',', $arrangement['variants']) as $variant) {
                            $variant = explode('|', $variant);
                            parent::$html .= "
                                            <span class='item big'>
                                                <img src='".$path."/../../".$variant[1]."' />
                                                [ <em>".$variant[0]."</em> ]<br/>".$variant[2]."
                                            </span>
                            ";
                        }
                    }
                    parent::$html .= "
                                        </span>
                                    </span>
                                </div>
                            <script>
                                html2canvas(document.querySelector('#datasheet-$i')).then(function(canvas) {
                                    document.querySelector('#datasheet-$i').innerHTML = '';
                                    document.querySelector('#datasheet-$i').appendChild(canvas);
                                });
                            </script>
                ";
            }
        }
        parent::$html .= "
                        </div>
                    </form>
                </div>
        ";*/
    }

    public static function form_filter($path, $filter) {

        $loader = new FilesystemLoader(__DIR__ . '/arrangements');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'form_filter.html',
            [
                'path' => $path,
                'filter' => $filter
            ]
        );
    }

    public static function list_arrangements($path, $arrangements, $actions) {

        $loader = new FilesystemLoader(__DIR__ . '/arrangements');
        $twig = new Environment($loader);

        parent::$html .= $twig->render(
            'list_arrangements.html',
            [
                'path' => $path,
                'arrangements' => $arrangements,
                'actions' => $actions
            ]
        );
    }
}
?>
