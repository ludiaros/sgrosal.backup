window.addEvent(
    'domready',
    function() {

        var quill = null;

        if ($('add-production-order')!=null) {
            if ($('casts')!=null) { add_select('cast', 'span', false); }
            if ($('products')!=null) { add_select('product', 'span', false); }
        }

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
            add_editor();
        }

        if ($('search-worker')!=null) {

            $('worker').focus();

            $$('option.worker_ids').each(
                function(e) {
                    e.addEvent(
                        'click',
                        function() {
                            $('worker').value = e.innerHTML;
                            $('search-worker').getElement('div.select-content').setStyle('display', 'none');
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

        if ($('search-job')!=null) {

            $('job').focus();

            $$('option.job_ids').each(
                function(e) {
                    e.addEvent(
                        'click',
                        function() {
                            $('job').value = e.innerHTML;
                            $('search-job').getElement('div.select-content').setStyle('display', 'none');
                        }
                    );
                }
            );

            $('job').addEvent(
                'click',
                function() {
                    $('job').select();
                    var div = $('search-job').getElement('div.select-content');
                    if (div.getStyle('display')=='none') {
                        $('search-job').getElement('div.select-content').setStyle('display', 'block');
                    }
                    else {
                        $('search-job').getElement('div.select-content').setStyle('display', 'none');
                    }
                }
            );

            $('job').addEvent(
                'keyup',
                function() {
                    console.log($('search-job'));
                    if ($('search-job').getElement('div.select-content').getStyle('display')=='none') {
                        $('search-job').getElement('div.select-content').setStyle('display', 'block');
                    }
                    $$('option.job_ids').each(
                        function(e) {
                            e.setStyle('display', 'none');
                            if (e.innerHTML.toLowerCase().contains($('job').value.toLowerCase())) {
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
            add_notifications();
        }
    }
);

function add_select(identifier, container, is_form) {
console.log(identifier);
    if ($(identifier + '_id_visible')!=null) {

        if (!$(identifier + '_id_visible').get('readonly')) { $(identifier + '_id_visible').focus(); }

        $(identifier + '_id_visible').addEvent(
            'click',
            function() {
                var div = $(identifier + 's').getElement('div.select-content');
                if (div.getStyle('display')=='none') {
                    if (!$(identifier + '_id_visible').get('readonly')) {
                        $(identifier + '_id_visible').select();
                        $(identifier + 's').getElement('div.select-content').setStyle('display', 'block');
                    }
                }
                else {
                    $(identifier + 's').getElement('div.select-content').setStyle('display', 'none');
                }
            }
        );

        $(identifier + '_id_visible').addEvent(
            'keyup',
            function() {
                $(identifier + '_id').value = "";
                if ($(identifier + 's').getElement('div.select-content').getStyle('display')=='none') {
                    if (!$(identifier + '_id_visible').get('readonly')) {
                        $(identifier + 's').getElement('div.select-content').setStyle('display', 'block');
                    }
                }
                $$(container + '.' + identifier + '_ids').each(
                    function(e) {
                        e.setStyle('display', 'none');
                        if (e.innerHTML.toLowerCase().contains($(identifier + '_id_visible').value.toLowerCase())) {
                            e.setStyle('display', 'block');
                        }
                    }
                );
            }
        );

        $$(container + '.' + identifier + '_ids').each(
            function(e) {
                e.addEvent(
                    'click',
                    function() {
                        $(identifier + '_id_visible').value = e.innerHTML.replace("<br>", " ");
                        $(identifier + '_id').value = e.get('data-value');
                        $$('div.select-content')[0].setStyle('display', 'none');
                        if (is_form) { $('form_assign_' + identifier).submit(); }
                    }
                );
            }
        );
    }
}