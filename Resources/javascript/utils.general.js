window.addEvent(
    'domready',
    function() {

        var quill = null;

        $$('a.back').each(
            function(e) {
                e.addEvent(
                    'click',
                    function() {
                        window.history.back();
                    }
                );
            }
        );

        if ($('check_all')!=null) {
            $('check_all').addEvent(
                'change',
                function(ce) {
                    $$('input[type="checkbox"]').each(
                        function(cb) {
                            cb.checked = $('check_all').checked;
                        }
                    );
                }
            );
        }

        if ($$('a.hb-section').length>0) {

            var Delta = Quill.import('delta');

            $$('a.hb-section').each(
                function(a) {
                    a.addEvent(
                        'click',
                        function(e) {
                            quill = new Quill(
                                $$(e.target.get('href') + '-content')[0],
                                {
                                    theme: 'snow',
                                    modules: {
                                        toolbar: [
                                            ['bold', 'italic', 'underline'],
                                            [{ 'color': [] }, { 'background': [] }],
                                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                                            [{ 'indent': '-1'}, { 'indent': '+1' }],
                                            ['image']
                                        ]
                                    }
                                }
                            );
                            $$('div.ql-toolbar')[0].appendHTML("<span id='ql-save' class='ql-formats'><i class='fas fa-save'></i></span>");

                            $('ql-save').addEvent(
                                'click',
                                function() {
                                    if (change.length()>0) {
                                        var request = new Request(
                                            {
                                                url: window.location.origin + "/sgrosal/api.php/handbooks",
                                                data: '{"text":"' + quill.root.innerHTML + '"}',
                                                method: 'POST',
                                                onRequest: function() {
                                                },
                                                onSuccess: function(response) {
                                                    console.log(response.trim());
                                                    location.reload();
                                                },
                                                onFailure: function(){
                                                    console.log('Failed!!!');
                                                }
                                            }
                                        );
                                        request.send();

                                        change = new Delta();
                                    }
                                }
                            );

                            // Store accumulated changes
                            var change = new Delta();
                            quill.on(
                                'text-change',
                                function(delta) {
                                    change = change.compose(delta);
                                }
                            );

                            // Save periodically
                            /*setInterval(
                                function() {
                                    if (change.length() > 0) {
                                        //console.log(quill.root.innerHTML);
                                        change = new Delta();
                                    }
                                },
                                5000
                            );*/

                            window.addEvent(
                                'unload',
                                function() {
                                    if (change.length() > 0) {
                                        return confirm('There are unsaved changes. Are you sure you want to leave?');
                                    }
                                }
                            );
                        }
                    );
                }
            )
        }

        if ($('search-worker')!=null) {

            $('worker').focus();

            $$('option.worker_ids').each(
                function(e) {
                    e.addEvent(
                        'click',
                        function() {
                            $('worker').value = e.innerHTML;
                            $$('div.select-content')[0].setStyle('display', 'none');
                        }
                    );
                }
            );

            $('worker').addEvent(
                'click',
                function() {
                    $('worker').select();
                    var div = $('search-worker').getElement('div.select-content');
                    if (div.getStyle('display')=='none') {
                        $('search-worker').getElement('div.select-content').setStyle('display', 'block');
                    }
                    else {
                        $('search-worker').getElement('div.select-content').setStyle('display', 'none');
                    }
                }
            );

            $('worker').addEvent(
                'keyup',
                function() {
                    if ($('search-worker').getElement('div.select-content').getStyle('display')=='none') {
                        $('search-worker').getElement('div.select-content').setStyle('display', 'block');
                    }
                    $$('option.worker_ids').each(
                        function(e) {
                            e.setStyle('display', 'none');
                            if (e.innerHTML.toLowerCase().contains($('worker').value.toLowerCase())) {
                                e.setStyle('display', 'block');
                            }
                        }
                    );
                }
            );
        }

        if ($('worker_id_visible')!=null) {

            $('worker_id_visible').focus();

            $$('span.worker_ids').each(
                function(e) {
                    e.addEvent(
                        'click',
                        function() {
                            $('worker_id_visible').value = e.innerHTML.replace("<br>", " ");
                            $('worker_id').value = e.get('data-value');
                            $$('div.select-content')[0].setStyle('display', 'none');
                            if ($('form_assign_worker')!=null) { $('form_assign_worker').submit(); }
                        }
                    );
                }
            );

            $('worker_id_visible').addEvent(
                'click',
                function() {
                    $('worker_id_visible').select();
                    var div = $('workers').getElement('div.select-content');
                    if (div.getStyle('display')=='none') {
                        $('workers').getElement('div.select-content').setStyle('display', 'block');
                    }
                    else {
                        $('workers').getElement('div.select-content').setStyle('display', 'none');
                    }
                }
            );

            $('worker_id_visible').addEvent(
                'keyup',
                function() {
                    $('worker_id').value = "";
                    if ($('workers').getElement('div.select-content').getStyle('display')=='none') {
                        $('workers').getElement('div.select-content').setStyle('display', 'block');
                    }
                    $$('span.worker_ids').each(
                        function(e) {
                            e.setStyle('display', 'none');
                            if (e.innerHTML.toLowerCase().contains($('worker_id_visible').value.toLowerCase())) {
                                e.setStyle('display', 'block');
                            }
                        }
                    );
                }
            );
        }

        if ($('product_id_visible')!=null) {

            if (!$('product_id_visible').get('readonly')) { $('product_id_visible').focus(); }

            $$('span.product_ids').each(
                function(e) {
                    e.addEvent(
                        'click',
                        function() {
                            $('product_id_visible').value = e.innerHTML.replace("<br>", " ");
                            $('product_id').value = e.get('data-value');
                            //$('price').value = e.innerHTML.substring(e.innerHTML.indexOf('$ ')+2, e.innerHTML.length-1);
                            $$('div.select-content')[0].setStyle('display', 'none');
                            $('form_assign_product').submit();
                        }
                    );
                }
            );

            $$('div.product_ids').each(
                function(e) {
                    e.addEvent(
                        'click',
                        function() {
                            $('product_id_visible').value = e.getElementsByTagName('span')[1].innerHTML;
                            $('product_id').value = e.getElementsByTagName('span')[0].innerHTML;
                            //$('price').value = e.innerHTML.substring(e.innerHTML.indexOf('$ ')+2, e.innerHTML.length-1);
                            $$('div.select-content')[0].setStyle('display', 'none');
                            //$('form_assign_product').submit();
                        }
                    );
                }
            );

            $('product_id_visible').addEvent(
                'click',
                function() {
                    var div = $('products').getElement('div.select-content');
                    if (div.getStyle('display')=='none') {
                        if (!$('product_id_visible').get('readonly')) {
                            $('product_id_visible').select();
                            $('products').getElement('div.select-content').setStyle('display', 'block');
                        }
                    }
                    else {
                        $('products').getElement('div.select-content').setStyle('display', 'none');
                    }
                }
            );

            $('product_id_visible').addEvent(
                'keyup',
                function() {
                    $('product_id').value = "";
                    if ($('products').getElement('div.select-content').getStyle('display')=='none') {
                        if (!$('product_id_visible').get('readonly')) {
                            $('products').getElement('div.select-content').setStyle('display', 'block');
                        }
                    }
                    $$('span.product_ids').each(
                        function(e) {
                            e.setStyle('display', 'none');
                            if (e.innerHTML.toLowerCase().contains($('product_id_visible').value.toLowerCase())) {
                                e.setStyle('display', 'block');
                            }
                        }
                    );
                    $$('div.product_ids').each(
                        function(e) {
                            e.setStyle('display', 'none');
                            if (e.innerHTML.toLowerCase().contains($('product_id_visible').value.toLowerCase())) {
                                e.setStyle('display', 'block');
                            }
                        }
                    );
                }
            );
        }

        if ($('form_add_task')!=null) {
            $$('span.worker_ids').each(
                function(e) {
                    e.addEvent(
                        'click',
                        function() {
                            $('worker_id_visible').value = e.innerHTML.replace("<br>", " ");
                            $('worker_id').value = e.get('data-value');
                            $$('div.select-content')[0].setStyle('display', 'none');
                        }
                    );
                }
            );

            $$('span.job_ids').each(
                function(e) {
                    e.addEvent(
                        'click',
                        function() {

                            $('job_id_visible').value = e.innerHTML.replaceAll('<br>', ' ');
                            $('job_id').value = e.get('data-value');
                            $$('div.select-content')[1].setStyle('display', 'none');

                            $('precio_unidad').readOnly = true;
                            $('precio_unidad').value = e.innerHTML.substring(e.innerHTML.indexOf('$ ')+2, e.innerHTML.length-1);

                            if ($('precio_unidad').value=='0') {
                                $('precio_unidad').readOnly = false;
                            }
                        }
                    );
                }
            );

            $$('span.plant_ids').each(
                function(e) {
                    e.addEvent(
                        'click',
                        function() {
                            $('plant_id_visible').value = e.innerHTML.replace("<br>", " ");
                            $('plant_id').value = e.get('data-value');
                            $$('div.select-content')[2].setStyle('display', 'none');
                        }
                    );
                }
            );


            $('job_id_visible').addEvent(
                'click',
                function() {
                    $('job_id_visible').select();
                    var div = $('jobs').getElement('div.select-content');
                    if (div.getStyle('display')=='none') {
                        $('jobs').getElement('div.select-content').setStyle('display', 'block');
                    }
                    else {
                        $('jobs').getElement('div.select-content').setStyle('display', 'none');
                    }
                }
            );

            $('plant_id_visible').addEvent(
                'click',
                function() {
                    $('plant_id_visible').select();
                    var div = $('plants').getElement('div.select-content');
                    if (div.getStyle('display')=='none') {
                        $('plants').getElement('div.select-content').setStyle('display', 'block');
                    }
                    else {
                        $('plants').getElement('div.select-content').setStyle('display', 'none');
                    }
                }
            );

            $('job_id_visible').addEvent(
                'keyup',
                function() {
                    $('job_id').value = "";
                    $$('span.job_ids').each(
                        function(e) {
                            e.setStyle('display', 'none');
                            if (e.innerHTML.toLowerCase().contains($('job_id_visible').value.toLowerCase())) {
                                e.setStyle('display', 'block');
                            }
                        }
                    );
                }
            );

            $('plant_id_visible').addEvent(
                'keyup',
                function() {
                    $('plant_id').value = "";
                    $$('span.plant_ids').each(
                        function(e) {
                            e.setStyle('display', 'none');
                            if (e.innerHTML.toLowerCase().contains($('plant_id_visible').value.toLowerCase())) {
                                e.setStyle('display', 'block');
                            }
                        }
                    );
                }
            );
        }

        if ($('modal-box')!=null) {
            if ($('modal-filter')!=null) {
                $('modal-filter').addEvent(
                    'click',
                    function() {
                        $('modal-box').setStyle('display', 'block');
                    }
                );
            }

            $('modal-box').getElement('span#modal-box-close').addEvent('click', function() { $('modal-box').setStyle('display', 'none'); });

            $('modal-box').addEvent('click', function(event) { if (event.target == $('modal-box')) { $('modal-box').setStyle('display', 'none'); } });
        }

        if ($('modal-box-notifications')!=null) {
            if ($('notifications')!=null) {
                $('notifications').addEvent(
                    'click',
                    function() {
                        $('modal-box-notifications').setStyle('display', 'block');
                    }
                );
            }
            $('modal-box-notifications').getElement('span#modal-box-close').addEvent('click', function() { $('modal-box-notifications').setStyle('display', 'none'); });

            $('modal-box-notifications').addEvent('click', function(event) { if (event.target == $('modal-box-notifications')) { $('modal-box-notifications').setStyle('display', 'none'); } });
        }

        if (document.getElementsByClassName("caret")!=null) {
            var toggler = document.getElementsByClassName("caret");
            var i;
            for (i = 0; i < toggler.length; i++) {
                toggler[i].addEventListener(
                    "click",
                    function() {
                        this.parentElement.querySelector(".nested").classList.toggle("active");
                        this.classList.toggle("caret-down");
                    }
                );
            }
        }

        if ($('notification-count')!=null) {
            var get_comments = function(event) {
                var request = new Request(
                    {
                        url: window.location.origin + "/sgrosal/api.php/comments",
                        method: 'POST',
                        onRequest: function() {
                        },
                        onSuccess: function(response) {
                            response = JSON.decode(response.trim());
                            if (response.comments!=null && response.comments!='') {
                                var pending_requests = Object.getLength(response.comments);
                                var current_count = Number($('notification-count').get('text'));

                                $('notification-count').set('text', pending_requests);
                                $('notification-count').setStyle('color', '#880000');

                                var output = "";
                                for (var i=0; i<pending_requests; i++) {
                                    output += "<tr>";
                                    output += "<td>" + response.comments[i].referral_id + " - " + response.comments[i].zone_id + "<br/>" + response.comments[i].client_name + "</td>";
                                    output += "<td>" + response.comments[i].worker_name + "<br/>" + response.comments[i].plate + " - " + response.comments[i].driver + "</td>";
                                    output += "<td class='quantity'>" + response.comments[i].unread + "</td>";
                                    output += "<td class='actions'>";
                                    output += "<a href='" + window.location.origin + "/sgrosal/sales/referrals/edit/" + response.comments[i].referral_id + "/" + response.comments[i].zone_id +"'>";
                                    output += "<i class='fas fa-eye view'></i>";
                                    output += "</a>";
                                    output += "</td>";
                                    output += "</tr>";
                                }

                                $('comments-resume').tBodies[0].set('html', output);
                            }
                            else {
                                $('notification-count').set('text', '0');
                                $('notification-count').setStyle('color', '#004400');

                                $('comments-resume').tBodies[0].set('html', '');
                            }
                        },
                        onFailure: function(){
                        }
                    }
                );

                request.send();
            }

            get_comments();
            var intervalID = get_comments.periodical(30000);
        }

        /*
        const sortable = new Draggable.Sortable(
            document.querySelectorAll('div.sortable'),
            {
                draggable: 'div'
            }
        );
        */

        /*
        var canvas = [];

        canvas.push(
            new Chart(
                document.getElementById('chart1').getContext('2d'),
                {
                    type: 'doughnut',
                    data: {
                        labels: ['Gato', 'Perro'],
                        datasets: [
                            {
                                data: [3, 7],
                                backgroundColor: ['#33999933', '#33999966']
                            }
                        ]
                    },
                    options: {
                        rotation: 1 * Math.PI,
                        circumference: 1 * Math.PI,
                        cutoutPercentage: 25,
                        responsive: false,
                        legend: { position:'bottom' },
                        title: {
                            display: true,
                            text: 'Especie',
                            position:'bottom'
                        }
                    }
                }
            )
        );

        canvas.push(
            new Chart(
                document.getElementById('chart2').getContext('2d'),
                {
                    type: 'doughnut',
                    data: {
                        labels: ['Macho', 'Hembra'],
                        datasets: [
                            {
                                data: [4, 6],
                                backgroundColor: ['#33999999', '#33999966']
                            }
                        ]
                    },
                    options: {
                        rotation: 1 * Math.PI,
                        circumference: 1 * Math.PI,
                        cutoutPercentage: 25,
                        responsive: false,
                        legend: { position:'bottom' },
                        title: {
                            display: true,
                            text: 'Género',
                            position:'bottom'
                        }
                    }
                }
            )
        );

        canvas.push(
            new Chart(
                document.getElementById('chart3').getContext('2d'),
                {
                    type: 'doughnut',
                    data: {
                        labels: ['Esterilizado', 'Sin esterilizar'],
                        datasets: [
                            {
                                data: [6, 4],
                                backgroundColor: ['#33CC3399', '#CC333399']
                            }
                        ]
                    },
                    options: {
                        rotation: 1 * Math.PI,
                        circumference: 1 * Math.PI,
                        cutoutPercentage: 25,
                        responsive: false,
                        legend: { position:'bottom' },
                        title: {
                            display: true,
                            text: 'Esterilización',
                            position:'bottom'
                        }
                    }
                }
            )
        );

        canvas.push(
            new Chart(
                document.getElementById('chart4').getContext('2d'),
                {
                    type: 'doughnut',
                    data: {
                        labels: ['No', 'Si'],
                        datasets: [
                            {
                                data: [9, 1],
                                backgroundColor: ['#33CC3399', '#CC333399']
                            }
                        ]
                    },
                    options: {
                        rotation: 1 * Math.PI,
                        circumference: 1 * Math.PI,
                        cutoutPercentage: 25,
                        responsive: false,
                        legend: { position:'bottom' },
                        title: {
                            display: true,
                            text: 'Posiblemente agresivo',
                            position:'bottom'
                        }
                    }
                }
            )
        );

        canvas.push(
            new Chart(
                document.getElementById('chart5').getContext('2d'),
                {
                    type: 'doughnut',
                    data: {
                        labels: ['Si', 'No'],
                        datasets: [
                            {
                                data: [10, 0],
                                backgroundColor: ['#33CC3399', '#CC333399']
                            }
                        ]
                    },
                    options: {
                        rotation: 1 * Math.PI,
                        circumference: 1 * Math.PI,
                        cutoutPercentage: 25,
                        responsive: false,
                        legend: { position:'bottom' },
                        title: {
                            display: true,
                            text: 'Vacuna antirrábica',
                            position:'bottom'
                        }
                    }
                }
            )
        );

        canvas.push(
            new Chart(
                document.getElementById('chart6').getContext('2d'),
                {
                    type: 'doughnut',
                    data: {
                        labels: ['Sin identificar', 'Cédula', 'Placa', 'Microchip'],
                        datasets: [
                            {
                                label: 'Identification',
                                data: [1, 1, 1, 1],
                                backgroundColor: ['#00808033', '#00808066', '#00808099', '#008080CC'],
                            }
                        ]
                    },
                    options: {
                        cutoutPercentage: 25,
                        responsive: false,
                        legend: { position:'right' },
                        title: {
                            display: true,
                            text: 'Identificaciones',
                            position:'bottom'
                        }
                    }
                }
            )
        );

        canvas.push(
            new Chart(
                document.getElementById('chart7').getContext('2d'),
                {
                    type: 'doughnut',
                    data: {
                        labels: ['Pequeño', 'Mediano', 'Grande'],
                        datasets: [
                            {
                                data: [1, 1, 1],
                                backgroundColor: ['#00808033', '#00808066', '#00808099']
                            }
                        ]
                    },
                    options: {
                        cutoutPercentage: 25,
                        responsive: false,
                        legend: { position:'right' },
                        title: {
                            display: true,
                            text: 'Tamaño',
                            position:'bottom'
                        }
                    }
                }
            )
        );

        canvas.push(
            new Chart(
                document.getElementById('chart8').getContext('2d'),
                {
                    type: 'doughnut',
                    data: {
                        labels: ['Vacuna 1', 'Vacuna 2', 'Vacuna 3'],
                        datasets: [
                            {
                                data: [1, 1, 1],
                                backgroundColor: ['#00808033', '#00808066', '#00808099']
                            }
                        ]
                    },
                    options: {
                        cutoutPercentage: 25,
                        responsive: false,
                        legend: { position:'right' },
                        title: {
                            display: true,
                            text: 'Vacunas adicionales',
                            position:'bottom'
                        }
                    }
                }
            )
        );

        canvas.push(
            new Chart(
                document.getElementById('chart20').getContext('2d'),
                {
                    type: 'bar',
                    data: {
                        labels: ['ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC'],
                        datasets: [
                            {
                                label: 'Adopciones completadas',
                                backgroundColor: '#00CC00',/*['#80000033', '#80000066', '#80000099', '#800000CC', '#800000FF'],*
                                stack: 'Stack 0',
                                data: [1, 4, 1, 0, 5, 2, 1, 0, 0, 0, 2, 9]
                            },
                            {
                                label: 'Adopciones abiertas',
                                backgroundColor: '#CC0000',/*['#80000033', '#80000066', '#80000099', '#800000CC', '#800000FF'],*
                                stack: 'Stack 0',
                                data: [2, 4, 1, 0, 5, 2, 4, 1, 1, 2, 2, 9]
                            }
                        ]
                    },
                    options: {
                        cutoutPercentage: 25,
                        responsive: false,
                        legend: { position:'bottom' },
                        /*tooltips: {
                            mode: 'index',
                            intersect: false
                        },*
                        layout: {
                            padding: {
                                left: 0,
                                right: 0,
                                top: 0,
                                bottom: 0
                            }
                        },
                        title: {
                            display: true,
                            text: 'Adopciones',
                            position:'bottom'
                        },
                        scales: {
                            xAxes: [{stacked: true}],
                            yAxes: [{stacked: false}]
                        }
                    }
                }
            )
        );
        /*
        var chart3 = new Chart(
            canvas3,
            {
                type: 'doughnut',
                data: {
                    labels: ['Esterilizado', 'Sin esterilizar'],
                    datasets: [
                        {
                            label: 'Neutered',
                            data: [3, 2],
                            backgroundColor: ['#EFE', '#FEE'],
                            labels: ['Esterilizado', 'Sin esterilizar']
                        }
                    ]
                },
                options: {
                    cutoutPercentage: 25,
                    responsive: true,
                    legend: { display:true, position:'bottom' },
                    tooltips: {
                        callbacks: {
                            label: function(tooltipItem, data) {
                                var dataset = data.datasets[tooltipItem.datasetIndex];
                                var index = tooltipItem.index;
                                return dataset.labels[index] + ': ' + dataset.data[index];
                            }
                        }
                    }
                }
            }
        );
        */
    }
);
