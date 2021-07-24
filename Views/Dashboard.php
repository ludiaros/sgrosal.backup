<?php
error_reporting(-1);

class DashboardViews {

    private $html;

    public function __construct() {

        $html = "";
    }

    public function add($html) {
        $this->html .= $html;
    }

    public function output($return=false) {

        if ($return) {
            return $this->html;
        }
        else {
            echo $this->html;
        }
    }

    public function open_container($title) {
        $this->html .= "
            <h1 class='title'>$title</h1>
            <div class='dashboard'>
        ";
    }

    public function close_container() {
        $this->html .= "
            </div>
        ";
    }

    public function view_my_profile($path, $profile, $pets) {
        $this->html .= "
                <div class='row'>
                    <div class='dashboard-section'>
                        <div class='dashboard-title'>
                            Mi perfil <a href='$path/edit' title='Editar mi perfil'><i class='fas fa-edit dashboard edit'></i></a>
                        </div>

                        <div class='flexbox'>
                            <span>
        ";

        if ($profile['photo']!="") {
            $this->html .= "
                                <img class='photo' alt='Fotografía cliente' src='http://198.50.191.65/mascotas/".$profile['photo']."' />

            ";
        }
        $this->html .= "
                            </span>

                            <span>
                                Datos personales:<br />
                                <i class='fas fa-id-card'></i> ".$profile['document_type']." ".$profile['document_number']."<br />
                                <i class='fas fa-user'></i> ".$profile['name']."
        ";
        if ($profile['gender_description']=="Femenino") {
            $this->html .= "
                                <i class='fas fa-venus'></i><br />
            ";
        }
        if ($profile['gender_description']=="Masculino") {
            $this->html .= "
                                <i class='fas fa-mars'></i><br />
            ";
        }
        $this->html .= "
                                <i class='fas fa-calendar-alt'></i> ".$profile['birth_date']."
                            </span>

                            <span>
                                Datos de contacto:<br />
                                <i class='fas fa-map-marker-alt'></i> ".$profile['address']."<br />
                                <i class='fas fa-phone'></i> ".$profile['phones']."<br />
                                <i class='fas fa-at'></i> ".$profile['email']."<br />
                                <i class='fas fa-globe'></i> ".$profile['city'].", ".$profile['state'].", ".$profile['country']."
                            </span>
                        </div>
                    </div>

                    <div class='dashboard-section'>
                        <div class='dashboard-title'>
                            Mis últimas 5 mascotas <a href='$path/view' title='Editar mi perfil'><i class='fas fa-eye dashboard view'></i></a>
                        </div>

                        <div class='flexbox centered'>
        ";
        if ($pets!=null && count($pets)>0) {
            foreach ($pets as $pet) {
                $this->html .= "
                            <span class='pet'>
                                <img class='photo' alt='Foto mascota' src='http://198.50.191.65/mascotas/".$pet['photo']."' />
                                <h1>".$pet['name']."<br/><i class='fas ".$pet['species_icon']."'></i></h1>
                            </span>
                ";
            }
        }
        $this->html .= "
                        </div>
                    </div>
                </div>

                <div class='row'>
                    <div class='dashboard-section'>
                        <div class='dashboard-title'>
                            Estadísticas
                        </div>

                        <div class='stats-filter'>
                            <input type='text' size='25' placeholder='Departamento...' />
                            <input type='text' size='50' placeholder='Ciudad...' />
                            
                            <span class='actions'>
                                <button name='action' value='SEARCH' title='Filter shift'><i class='fas fa-search action search'></i></button>
                                <button name='action' value='CLEAR' title='Clear filter'><i class='fas fa-eraser action clear'></i></button>
                            </span>
                        </div>
                        
                        <div class='flexbox centered'>
                            <span><canvas id='chart1'></canvas></span>
                            <span><canvas id='chart2'></canvas></span>
                            <span><canvas id='chart3'></canvas></span>
                            <span><canvas id='chart4'></canvas></span>
                            <span><canvas id='chart5'></canvas></span>
                        </div>
                        
                        <div class='flexbox centered'>
                            <span><canvas id='chart6'></canvas></span>
                            <span><canvas id='chart7'></canvas></span>
                            <span><canvas id='chart8'></canvas></span>
                            <span><canvas id='chart9'></canvas></span>
                        </div>
                    </div>
                </div>

                <div class='row'>
                    <div class='dashboard-section'>
                        <div class='dashboard-title'>
                            Adopciones <a href='$path/view' title='Ver adopciones'><i class='fas fa-eye dashboard view'></i></a>
                        </div>

                        <div class='flexbox centered'>
                            <span><canvas id='chart20' width='600'></canvas></span>
                            <span>
                                <table class='data'>
                                    <thead>
                                        <tr>
                                            <th>FECHA</th>
                                            <th>MASCOTA</th>
                                            <th>INTERÉS</th>
                                            <th></th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                        <tr>
                                            <td>".date('Y-m-d')."</td>
                                            <td>Nombre Mascota</td>
                                            <td>99</td>
                                            <td><i class='fas fa-check-circle'></i></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </span>
                        </div>
                    </div>
                </div>
        ";
    }
}
?>