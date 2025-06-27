var plant_tags = [];

window.addEvent(
    'domready',
    function () {

        if (document.querySelectorAll('.toast')) {
            document.querySelectorAll('.toast').forEach((toast) => {
                bootstrap.Toast.getOrCreateInstance(toast).show();
            });
        }

        if (document.querySelectorAll('input[id=max_stock]')!=null) {
            document.querySelectorAll('input[id=max_stock]').forEach((input) => {
                input.addEventListener('keyup', (event) => {
                    let maxim = event.target.value;
                    let minim = event.target.parentNode.parentNode.parentNode.parentNode.querySelector('input[id=min_stock]');
                    minim.value = Math.ceil(0.7 * maxim);
                });
            });
        }

        document.querySelectorAll('input[type=currency]').forEach((input) => {

            let value = input.value.replaceAll('.', '');
            value = isNaN(value) || input.value == '' ? '0' : value;
            input.value = formatNumber(parseInt(value));

            input.addEventListener('input', (event) => {
                let value = event.target.value.replaceAll('.', '');
                value = isNaN(value) || event.target.value == '' ? '0' : value;
                event.target.value = formatNumber(parseInt(value));
            });
            input.addEventListener('focus', (event) => {
                event.target.select();
            });
        });

        document.querySelectorAll('form').forEach((form) => {
            form.addEventListener('submit', () => {
                document.querySelectorAll('input[type=currency]').forEach((input) => {
                    input.value = input.value.replaceAll('.', '');
                });
            });
        });

        document.querySelectorAll('.back').forEach((back) => {
            back.addEventListener('click', (click) => {
                click.stopPropagation();
                window.history.back();
            });
        });

        if ($('icon-preview') != null) {
            $('icon-preview').set('html', "<i class='fas " + $('icon').value + "'></i>");
            $('icon').addEvent(
                'keyup',
                function (e) {
                    $('icon-preview').set('html',"<i class='fas " + e.target.value + "'></i>");
                }
            );
        }

        if (document.querySelector('.delete') != null) {
            document.querySelector('.delete').addEvent(
                'click',
                function (click) {
                    return confirm('Está seguro que desea eliminar este registro?');
                }
            );
        }

        if (document.querySelector('#schedule_day_select_visible') != null) {
            document.querySelector('#schedule_day_select_visible').addEventListener(
                'change',
                function (e) {
                    const day = e.target.value;
                    const selectedWorkers = JSON.parse(
                        document.querySelector('#schedule_day_select').getAttribute('data-selected-workers')
                    );
                    if (day === "Select day") {
                        list_workers_based_day(selectedWorkers);
                    } else {
                        const filteredWorkers = selectedWorkers.filter((worker) => worker.day === day);
                        list_workers_based_day(filteredWorkers);
                    }
                }
            );
        }

        if (document.querySelector('#rules_select_visible') != null) {
            document.querySelector('#rules_select_visible').addEventListener(
                'change',
                function (e) {
                    const selectedRule = e.target.options[e.target.selectedIndex];
                    const pathToGo = selectedRule.getAttribute('data-path');
                    window.location.href = pathToGo;
                }
            )
        }

        if (document.querySelector('.cancel') != null) {
            document.querySelector('.cancel').addEvent(
                'click',
                function (click) {
                    return confirm('Está seguro que desea eliminar este registro?');
                }
            );
        }

        if (document.querySelectorAll('button[name=action]') != null) {
            document.querySelectorAll('button[name=action]').forEach((input) => {
                input.addEventListener('click', (click) => {
                    setTimeout(function () { click.target.disabled = true; }, 50);
                    setTimeout(function () { click.target.disabled = false; }, 1000);
                })
            })
        }


        if (document.querySelector('input[name=showall]') != null) {
            document.querySelector('input[name=showall]').addEvent(
                'change',
                function (click) {
                    document.querySelector('button[value=SEARCH]').click();
                }
            );
        }

        if (document.querySelector('input[name=photo]') != null) {
            document.querySelector('input[name=photo]').addEvent(
                'change',
                function (e) {
                    if (document.querySelector('img.photo') != null) {
                        document.querySelector('img.photo').src = URL.createObjectURL(document.querySelector('input[name=photo]').files[0]);
                    }
                }
            );
        }
        if (document.querySelector('#manual-payment') != null) {
            document.querySelector('input[name=manual_capital]').addEvent(
                'keyup',
                function (e) {
                    const capital = Number(document.querySelector('input[name=manual_capital]').value.replace('.', ''));
                    const interest = Number(document.querySelector('input[name=manual_interest]').value.replace('.', ''));
                    document.querySelector('input[name=manual_received]').value = formatNumber(capital + interest).toString();
                }
            );
            document.querySelector('input[name=manual_interest]').addEvent(
                'keyup',
                function (e) {
                    const capital = Number(document.querySelector('input[name=manual_capital]').value.replace('.', ''));
                    const interest = Number(document.querySelector('input[name=manual_interest]').value.replace('.', ''));
                    document.querySelector('input[name=manual_received]').value = formatNumber(capital + interest).toString();
                }
            );
        }

        if ($('button-preview') != null) {
            $('button-preview').set(
            'html',
            "<a><i class='fas " + $('action_icon').value + ' ' + $('action_class').value + "'></i></a>"
            );
            $('action_icon').addEvent(
                'keyup',
                function (e) {
                    $('button-preview').set(
                        'html',
                        "<a><i class='fas " + $('action_icon').value + ' ' + $('action_class').value + "'></i></a>"
                    );
                    return false;
                }
            );
            $('action_class').addEvent(
                'keyup',
                function (e) {
                    $('button-preview').set(
                        'html',
                        "<a><i class='fas " + $('action_icon').value + ' ' + $('action_class').value + "'></i></a>"
                    );
                    return false;
                }
            );
        }

        if ($('form_add_order') != null) {
            if ($('items') != null) {add_select('item', 'li', '', null, null, null);}
            if ($('providers') != null) { add_select('provider', 'li', '', null, null, null);}
            $('item_id_visible').focus();
        }

        if ($('form_contracts') != null) {
            if ($('workers') != null) {add_select('worker', 'li', '', null, null, null);}
            $('worker_id_visible').focus();
        }

        if ($('form_add_plant') != null) {
            if ($('tags') != null) { add_select('tag', 'li', '', null, null, true);}
        }

        if ($('form_edit_plant') != null) {
            if ($('tags') != null) {add_select('tag', 'li', 'form_edit_plant', null, null, null);}
        }

        if ($('form_add_arrangement') != null) {
            if ($('products') != null) {add_select('product', 'li', '', null, null, null);}
            if ($('tags') != null) {add_select('tag', 'li', '', null, null, true);}
            $('product_id_visible').focus();
        }

        if ($('form_edit_arrangement') != null) {
            if ($('tags') != null) {add_select('tag', 'span', '', null, null, true);}
        }

        if ($('form_add_task') != null) {
            if ($('workers') != null) {add_select('worker', 'li', '', null, null, null);}
            if ($('jobs') != null) {add_select('job', 'li', '', null, ['precio_unidad'], null);}
            if ($('plants') != null) {add_select('plant', 'li', '', null, null, null);}
            if ($('plant_froms') != null) {add_select('plant_from', 'li', '', null, null, null);}
            $('worker_id_visible').focus();
        }

        if ($('modalFilter') != null) {
            if ($('workers') != null) {add_select('worker', 'li', '', null, null, null);}
            if ($('jobs') != null) {add_select('job', 'li', '', null, null, null);}
            if ($('plants') != null) {add_select('plant', 'li', '', null, null, null);}
            if ($('plant_froms') != null) {add_select('plant_from', 'li', '', null, null, null);}
            $('worker_id_visible').focus();
        }

        if ($('form_edit_task') != null) {
            if ($('workers') != null) {add_select('worker', 'li', '', null, null, null);}
            if ($('jobs') != null) {add_select('job', 'li', '', null, null, null);}
            if ($('plants') != null) {add_select('plant', 'li', '', null, null, null);}
            if ($('plant_froms') != null) {add_select('plant_from', 'li', '', null, null, null);}
            $('worker_id_visible').focus();
        }

        if ($('form_add_meeting') != null) {
            if ($('callers') != null) {add_select('caller', 'li', '', null, null, null);}
            if ($('workers') != null) {add_select('worker', 'li', 'form_add_meeting', null, null, null);}
            if ($('departments') != null) {add_select('department', 'span', '', null, null, null);}
            if ($('assistants') != null) {add_select('assistant', 'li', 'form_add_meeting', null, null, null);}
            $('caller_id_visible').focus();
        }

        if ($('form_edit_meeting') != null) {
            if ($('callers') != null) {add_select('caller', 'li', '', null, null, null);}
            if ($('assistants') != null) {add_select('assistant', 'li', 'form_edit_meeting', null, null, null);}
            $('caller_id_visible').focus();
        }

        if ($('form_add_assigned_task') != null) {
            if ($('workers') != null) {add_select('worker', 'li', '', null, null, null);}
        }

        if ($('form_edit_assigned_task') != null) {
            if ($('workers') != null) {add_select('worker', 'span', '', null, null, null);}
        }

        if ($('form_add_assistant') != null) {
            if ($('assistants') != null) {add_select('assistant', 'span', 'form_add_assistant', null, null, null);}
            $('assistant_id_visible').focus();
        }

        if ($('form_add_permit') != null) {
            if ($('workers') != null) {add_select('worker', 'li', '', null, null, null);}
            $('worker_id_visible').focus();
        }

        if ($('form_add_license') != null) {
            if ($('workers') != null) {add_select('worker', 'li', '', null, null, null);}
            $('worker_id_visible').focus();
        }

        if ($('form_add_referral_partials') != null) {
            if ($('workers') != null) {add_select('worker', 'li', '', null, null, null);}
            $('worker_id_visible').focus();
        }

        if ($('form_add_product_section') != null) {
            if ($('products') != null) {add_select('product', 'li', '', null, null, null);}
            $('product_id_visible').focus();
        }

        if ($('form_add_laboratory_task') != null) {
            if ($('workers') != null) {add_select('worker', 'li', '', null, null, null);}
            if ($('products') != null) {add_select('product', 'li', '', null, null, null);}
            $('worker_id_visible').focus();
        }

        if ($('form_add_product_movement') != null) {
            if ($('workers') != null) {add_select('worker', 'li', '', null, null, null);}
            if ($('product_froms') != null) {add_select('product_from', 'li', '', null, null, null);}
            if ($('product_tos') != null) {add_select('product_to', 'li', '', null, null, null);}
            $('worker_id_visible').focus();

            document.querySelectorAll('div[id=product_from]')[0].classList.add('d-none');
            document.querySelectorAll('div[id=product_to]')[0].classList.remove('d-none');

            if (document.querySelectorAll('input[name=movement_type]') != null) {
                document.querySelectorAll('input[name=movement_type]').forEach((input) => {
                    input.addEventListener(
                        'change',
                        function (e) {
                            console.log(e.target)
                            if (e.target.value == 1) {
                                document.querySelectorAll('div[id=product_from]')[0].classList.add('d-none');
                                document.querySelectorAll('div[id=product_to]')[0].classList.remove('d-none');
                            }
                            if (e.target.value == 2) {
                                document.querySelectorAll('div[id=product_from]')[0].classList.remove('d-none');
                                document.querySelectorAll('div[id=product_to]')[0].classList.remove('d-none');
                            }
                            if (e.target.value == 3) {
                                document.querySelectorAll('div[id=product_from]')[0].classList.remove('d-none');
                                document.querySelectorAll('div[id=product_to]')[0].classList.add('d-none');
                            }
                        }
                    );
                });
            }
        }

        if ($('form_add_investments') != null) {
            if ($('workers') != null) {add_select('worker', 'li', '', null, null, null);}
        }

        if ($('form_simulate_loan') != null) {
            if ($('workers') != null) {add_select('worker', 'li', '', null, null, null);}

            var fees = calculate_fees($('quantity').value.replaceAll('.', ''), $('interest').value, $('fee').value.replaceAll('.', ''));
            $('fees').value = fees;

            var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
            render_payments(payments, $('payments').getElement('tbody'));

            $$('input').each(
                function(input) {
                    input.addEvent(
                        'click',
                        function(click) {
                            click.target.select();
                        }
                    );
                    input.addEvent(
                        'keyup',
                        function(keyup) {
                            if (keyup.target.id=='fee') {
                                var fees = calculate_fees($('quantity').value.replaceAll('.', ''), $('interest').value, $('fee').value.replaceAll('.', ''));
                                $('fees').value = fees;
                                var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                                render_payments(payments, $('payments').getElement('tbody'));
                            }
                            else {
                                var fee = calculate_fee($('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                                $('fee').value = fee;
                                var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                                render_payments(payments, $('payments').getElement('tbody'));
                            }
                        }
                    );
                    input.addEvent(
                        'change',
                        function(keyup) {
                            if (keyup.target.id=='start_date') {
                                var fees = calculate_fees($('quantity').value.replaceAll('.', ''), $('interest').value, $('fee').value.replaceAll('.', ''));
                                $('fees').value = fees;
                                var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                                render_payments(payments, $('payments').getElement('tbody'));
                            }
                        }
                    );
                }
            );
            $('period').addEvent(
                'change',
                function() {
                    var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                    render_payments(payments, $('payments').getElement('tbody'));
                }
            );
        }
        if ($('form_add_loan') != null) {
            if ($('workers') != null) {add_select('worker', 'li', '', null, null, null);}

            var fees = calculate_fees($('quantity').value.replaceAll('.', ''), $('interest').value, $('fee').value.replaceAll('.', ''));
            $('fees').value = fees;

            var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
            render_payments(payments, $('payments').getElement('tbody'));

            $$('input').each(
                function(input) {
                    input.addEvent(
                        'click',
                        function(click) {
                            click.target.select();
                        }
                    );
                    input.addEvent(
                        'keyup',
                        function(keyup) {
                            if (keyup.target.id=='fee') {
                                var fees = calculate_fees($('quantity').value.replaceAll('.', ''), $('interest').value, $('fee').value.replaceAll('.', ''));
                                $('fees').value = fees;
                                var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                                render_payments(payments, $('payments').getElement('tbody'));
                            }
                            else {
                                var fee = calculate_fee($('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                                $('fee').value = fee;
                                var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                                render_payments(payments, $('payments').getElement('tbody'));
                            }
                        }
                    );
                    input.addEvent(
                        'change',
                        function(keyup) {
                            if (keyup.target.id=='start_date') {
                                var fees = calculate_fees($('quantity').value.replaceAll('.', ''), $('interest').value, $('fee').value.replaceAll('.', ''));
                                $('fees').value = fees;
                                var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                                render_payments(payments, $('payments').getElement('tbody'));
                            }
                        }
                    );
                }
            );
            $('period').addEvent(
                'change',
                function() {
                    var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                    render_payments(payments, $('payments').getElement('tbody'));
                }
            );
        }

        if ($('form_extend_loan')!=null) {

            $('quantity').value = parseInt($('debt').value) + parseInt($('extension').value.replaceAll('.', ''));

            var fees = calculate_fees($('quantity').value.replaceAll('.', ''), $('interest').value, $('fee').value.replaceAll('.', ''));
            $('fees').value = fees;

            var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
            render_payments(payments, $('payments').getElement('tbody'));

            $$('input').each(
                function(input) {
                    input.addEvent(
                        'click',
                        function(click) {
                            click.target.select();
                        }
                    );
                    input.addEvent(
                        'keyup',
                        function(keyup) {

                            $('quantity').value = parseInt($('debt').value) + parseInt($('extension').value.replaceAll('.', ''));

                            if (keyup.target.id=='fees') {
                                var fee = calculate_fee($('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                                $('fee').value = fee;
                                var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                                render_payments(payments, $('payments').getElement('tbody'));
                            }
                            else {
                                var fees = calculate_fees($('quantity').value.replaceAll('.', ''), $('interest').value, $('fee').value.replaceAll('.', ''));
                                $('fees').value = fees;
                                var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                                render_payments(payments, $('payments').getElement('tbody'));
                            }
                        }
                    );
                    input.addEvent(
                        'change',
                        function(keyup) {
                            if (keyup.target.id=='start_date') {
                                var fees = calculate_fees($('quantity').value.replaceAll('.', ''), $('interest').value, $('fee').value.replaceAll('.', ''));
                                $('fees').value = fees;
                                var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                                render_payments(payments, $('payments').getElement('tbody'));
                            }
                        }
                    );
                }
            );
            $('period').addEvent(
                'change',
                function() {
                    var payments = calculate_payments($('loan_date').value, $('start_date').value, $('period').value, $('quantity').value.replaceAll('.', ''), $('interest').value, $('fees').value);
                    render_payments(payments, $('payments').getElement('tbody'));
                }
            );
        }

        if ($('form_add_medical_report')!=null) {
            if ($('workers')!=null) { add_select('worker', 'li', '', null, null, null); }
            $('worker_id_visible').focus();
        }

        if ($('form_payment_record')!=null) {
            if ($('payments')!=null) { add_select('payment', 'span', '', null, null, null); }
            $('payment_id_visible').focus();
        }

        if ($('form_add_item')!=null) {
            if ($('products')!=null) { add_select('product', 'li', '', null, null, null); }
            $('product_id_visible').focus();
        }

        if ($('form_edit_referral')!=null) {
            document.querySelector('.end.inactive').addEvent(
                'click',
                function(e) {
                    e.target.classList.remove('inactive');
                    document.querySelector('input[name=responsible]').type='text';
                    document.querySelector('input[name=responsible]').required = true;
                    document.querySelector('div#add-comment').destroy();
                    return false;
                }
            );

            $$('i.copy').each(
                function(i) {
                    i.addEvent(
                        'click',
                        function(click) {
                            document.querySelector('.end.inactive').classList.remove('inactive');
                            document.querySelector('input[name=responsible]').type='text';
                            document.querySelector('input[name=responsible]').required = true;
                            document.querySelector('div#add-comment').destroy();
                            document.querySelector('input[name=responsible]').value = click.target.title;
                            //navigator.clipboard.writeText(click.target.title);
                        }
                    );
                }
            );
        }

        if ($('form_assign_worker')!=null) {
            if ($('workers')!=null) { add_select('worker', 'li', 'form_assign_worker', null, null, null); }
        }

        if ($('form_add_inventory_control')!=null) {
            if ($('workers')!=null) { add_select('worker', 'li', '', null, null, null); }
            if ($('products')!=null) { add_select('product', 'li', 'form_add_inventory_control', null, null, null); }
            if ($('lines')!=null) { add_select('line', 'li', 'form_add_inventory_control', null, null, null); }
        }

        if($('form_add_request') != null) {
            if ($('products')!=null) { add_select('product', 'li', '', null, null, null); }
        }

        if($('form_add_sale_goal') != null) {
            if ($('products')!=null) { add_select('product', 'li', '', null, null, null); }
        }

        if ($('form_add_schedule') != null) {
            if ($('employees') != null) { add_select('employee', 'li', '', null, null, null);}
        }

        if ($('form_add_project') != null) {
            if ($('workers') != null) { add_select('worker', 'li', '', null, null, null);}
            if ($('associates') != null) { add_select('associate', 'li', 'form_add_project', null, null, null);}
        }

        if ($('form_edit_project') != null) {
            if ($('workers') != null) { add_select('worker', 'li', '', null, null, null);}
            if ($('associates') != null) { add_select('associate', 'li', 'form_edit_project', null, null, null);}
        }

        if ($('form_add_interview') != null) {
            const addButton = document.getElementById('addBtn');
            addButton.addEventListener('click', () => {
                unabled_required_and_submit('form_add_interview');
            })

            const deletesButton = document.querySelectorAll('#deleteBtn');
            deletesButton.forEach((btn) => {
                btn.addEventListener('click',
                () => {
                    unabled_required_and_submit('form_add_interview');
                })
                }
            )
        }

        if ($('form_survey_generator') != null) {
            const types = document.getElementById('types');
            types.addEventListener("change", () => {
                $('form_survey_generator').submit()
            });
        }

        if($('form_add_production') != null) {
            if ($('casts')!=null) { add_select('cast', 'li', 'form_add_production', null, null, null); }
            if ($('products')!=null) { add_select('product', 'li', '', null, null, null); }
            if ($('workers')!=null) { add_select('worker', 'li', '', null, null, null); }
            if ($('requests')!=null) { add_select('request', 'li', '', null, null, null); }
        }

        if($('form_add_product') != null) {
            if ($('plants')!=null) { add_select('plant', 'li', '', null, null, null); }
        }

        if($('form_edit_delivery') != null) {
            if ($('workers')!=null) { add_select('worker', 'li', '', null, null, null); }
        }

        if($('form_add_applicant') != null) {
            if ($('applicants')!=null) { add_select('applicant', 'li', 'form_add_applicant', null, null, null); }

            let options = document.querySelectorAll('input[name="preselected"]');

            if(options != null) {
                options.forEach(function (opt) {
                    opt.addEventListener('change', function (e) {
                        $('form_add_applicant').submit();
                    });
                });
            }


        }

        if ($('form_update_inventory_control')!=null) {
            $$('input').each(
                function(input) {
                    input.addEvent(
                        'click',
                        function(click) {
                            click.target.select();
                        }
                    );

                    input.addEvent(
                        'keydown',
                        function(keydown) {
                            if (keydown.code===13) {
                                keydown.stopPropagation();
                                keydown.preventDefault();
                            }
                        }
                    );
                }
            );
        }

        if ($('dispatch-resume')!=null) {
            $$('input').each(
                function(i) {
                    i.addEvent(
                        'click',
                        function(e) {
                            e.target.select();
                        }
                    );
                }
            );
        }

        if ($('form_add_movement')!=null) {
            document.querySelector("input[name=details]").focus();
            document.querySelector("input[name=details]").select();
            if ($('workers')!=null) { add_select('worker', 'li', '', null, null, null); }
            $('department_id').addEvent(
                'change',
                function(e) {
                    if (e.target.value=='11') {
                        $('cash_reg_id').setStyle('display', 'inline');
                    }
                    else {
                        $('cash_reg_id').setStyle('display', 'none');
                    }
                }
            );
            $('category_id').addEvent(
                'change',
                function(e) {
                    if (e.target.value=='37') {
                        $('bank_id').setStyle('display', 'inline');
                    }
                    else {
                        $('bank_id').setStyle('display', 'none');
                    }
                }
            );
        }

        if ($('form_edit_movement')!=null) {
            if ($('workers')!=null) { add_select('worker', 'li', '', null, null, null); }
            $('department_id').addEvent(
                'change',
                function(e) {
                    if (e.target.value=='11') {
                        $('cash_reg_id').setStyle('display', 'inline');
                    }
                    else {
                        $('cash_reg_id').setStyle('display', 'none');
                    }
                }
            );
            $('category_id').addEvent(
                'change',
                function(e) {
                    if (e.target.value=='37') {
                        $('bank_id').setStyle('display', 'inline');
                    }
                    else {
                        $('bank_id').setStyle('display', 'none');
                    }
                }
            );
        }

        if ($('form_add_invoice')!=null) {
            $$('input').each(
                function(i) {
                    i.addEvent(
                        'click',
                        function(e) {
                            e.target.select();
                        }
                    );
                }
            );
        }

        if ($('form_add_pot_request')!=null) {
            if ($('products')!=null) { add_select('product', 'span', '', null, null, null); }
            $('product_id_visible').focus();
        }

        if ($('form_add_pot_delivery')!=null) {
            if ($('workers')!=null) { add_select('worker', 'span', '', null, null, null); }
            $('worker_id_visible').focus();
        }

        if ($('add-production-order')!=null) {
            if ($('casts')!=null) { add_select('cast', 'span', '', ['product', 'request'], ['available'], null); }
            if ($('products')!=null) { add_select('product', 'span', '', null, null, null); }
            if ($('workers')!=null) { add_select('worker', 'span', '', null, null, null); }
            if ($('requests')!=null) { add_select('request', 'span', '', null, null, null); }
            $('cast_id_visible').focus();
        }

        if ($$('select-orders') != null) {
            add_toggle_inventory('select-orders');
        }

        if ($$('select-requests') != null) {
            add_toggle_inventory('select-requests');
        }

        if ($$('select-deliveries') != null) {
            add_toggle_inventory('select-deliveries');
        }

        if($$('form.add').length>0) {
            $$('i.add').each(
                function(i) {
                    i.addEvent(
                        'click',
                        function(e) {
                            e.target.setStyle('display', 'none');
                            e.target.getParent().getElement('form.add').setStyle('display', 'inline-block');
                        }
                    );
                }
            );
        }

        if ($('check_referrals')!=null) {
            $('check_referrals').addEvent(
                'change',
                function(ce) {
                    $$('input[name="referrals[]"]').each(
                        function(cb) {
                            cb.checked = $('check_referrals').checked;
                        }
                    );
                }
            );
        }

        if ($('check_movements')!=null) {
            $('check_movements').addEvent(
                'change',
                function(ce) {
                    $$('input[name="movements[]"]').each(
                        function(cb) {
                            cb.checked = $('check_movements').checked;
                        }
                    );
                }
            );
        }

        if ($('check_items')!=null) {
            $('check_items').addEvent(
                'change',
                function(ce) {
                    $$('input[name^="items"]').each(
                        function(cb) {
                            cb.checked = $('check_items').checked;
                        }
                    );
                }
            );
        }

        if ($('check_invoices')!=null) {
            $('check_invoices').addEvent(
                'change',
                function(ce) {
                    $$('input[name="invoices[]"]').each(
                        function(cb) {
                            cb.checked = $('check_invoices').checked;
                        }
                    );
                }
            );
        }

        if ($('check_zones')!=null) {
            $('check_zones').addEvent(
                'change',
                function(ce) {
                    $$('input[name="zones[]"]').each(
                        function(cb) {
                            cb.checked = $('check_zones').checked;
                        }
                    );
                }
            );
        }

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
            add_hb_editor();
        }

        if ($$('a.rp-section').length>0) {
            add_rp_editor();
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

        if ($('form_add_task')!=null) {

            $$('li.job_ids').each(
                function(e) {
                    e.addEvent(
                        'click',
                        function() {

                            $('job_id_visible').value = e.innerHTML.replaceAll('<br>', ' ');

                            $('precio_unidad').readOnly = true;
                            //console.log(parseFloat(e.innerHTML.substring(e.innerHTML.indexOf('$ ')+2, e.innerHTML.length-1).replace(',', '.')));
                            $('precio_unidad').value = parseFloat(e.innerHTML.substring(e.innerHTML.indexOf('$ ')+2, e.innerHTML.length-1).replace('.', '').replace(',', '.'));

                            if ($('precio_unidad').value=='0') {
                                $('precio_unidad').readOnly = false;
                            }
                        }
                    );
                }
            );
        }

        if ($('form_edit_task')!=null) {

            $$('li.job_ids').each(
                function(e) {
                    e.addEvent(
                        'click',
                        function() {

                            $('job_id_visible').value = e.innerHTML.replaceAll('<br>', ' ');

                            $('precio_unidad').readOnly = true;
                            console.log(parseFloat(e.innerHTML.substring(e.innerHTML.indexOf('$ ')+2, e.innerHTML.length-1).replace(',', '.')));
                            $('precio_unidad').value = parseFloat(e.innerHTML.substring(e.innerHTML.indexOf('$ ')+2, e.innerHTML.length-1).replace(',', '.'));

                            if ($('precio_unidad').value=='0') {
                                $('precio_unidad').readOnly = false;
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

        if ($('message-count')!=null) {
            add_messages();
        }

        if ($('notification-count')!=null) {
            add_notifications();
        }

        if (document.querySelector('select[name=warehouse_id]')!=null) {
            document.querySelector('select[name=warehouse_id]').addEventListener('change', (event)=>{
                document.querySelector('button[value=SEARCH]').click();
            });
        }

        if (document.querySelector('select[name=catalog_id]')!=null) {
            document.querySelector('select[name=catalog_id]').addEventListener('change', (event)=>{
                document.querySelector('button[value=SEARCH]').click();
            });
        }

        if (document.querySelector('select[name=account]')!=null) {
            document.querySelector('select[name=account]').addEventListener('change', (event)=>{
                if (document.querySelector('input[name=quantity]')!=null) {
                    document.querySelector('input[name=quantity]').value = 0;
                }
                document.querySelector('button[value=SEARCH]').click();
            });
        }

        if (document.querySelector('select[name=group]')!=null) {
            document.querySelector('select[name=group]').addEventListener('change', (event)=>{
                document.querySelector('button[value=SEARCH]').click();
            });
        }

        if (document.querySelector('input#with_account')!=null) {
            document.querySelector('input#with_account').addEventListener('change', (event)=>{
                if (event.target.checked) {
                    event.target.parentElement.parentElement.setStyle('opacity', '1.0');
                }
                else {
                    event.target.parentElement.parentElement.setStyle('opacity', '0.5');
                }
            });
        }

        if (document.querySelector('input#exclude_hours')!=null) {
            document.querySelector('input#exclude_hours').addEventListener('change', (event)=>{
                if (event.target.checked) {
                    event.target.parentElement.parentElement.setStyle('opacity', '1.0');
                }
                else {
                    event.target.parentElement.parentElement.setStyle('opacity', '0.5');
                }
            });
        }
    }
);

function list_workers_based_day(list_workers) {
    let schedule_tbody = document.querySelector('#schedule_tbody');
    schedule_tbody.innerHTML = '';

    let i = -1;
    list_workers.forEach((worker) => {
        i++;
        const newRow = document.createElement('tr');
        newRow.innerHTML = `
            <td class="text-center"><input type="checkbox" name="hours[${i}]" checked /></td>
            <td>
                <p class="m-0 p-0">[${worker.document_number}]</p>
                <p class="m-0 p-0">${worker.name}</p>
            </td>
            <td><p class="m-0 p-0">${worker.day}</p></td>
            <td>
                <input type="hidden" name="type[${i}]" value="a" />
                <input type="hidden" name="worker_id[${i}]" value="${worker.worker_id}" />
                <input type="hidden" name="day[${i}]" value="${worker.day}" />
                <input type="hidden" name="normal[${i}]" value="${worker.normal}" />
                <input type="hidden" name="extra[${i}]" value="${worker.extra}" />
                <input type="time" name="hour_ini1[${i}]" value="${worker.hour_ini1}" />
                <input type="time" name="hour_end1[${i}]" value="${worker.hour_end1}" />
            </td>
            <td>
                <input type="time" name="hour_ini2[${i}]" value="${worker.hour_ini2}" />
                <input type="time" name="hour_end2[${i}]" value="${worker.hour_end2}" />
            </td>
            <td class="quantity">${Number.parseFloat(worker.diff_hour).toFixed(2).replace('.', ',')} Horas</td>
            <td class="quantity">${Number.parseFloat(worker.normal).toFixed(2).replace('.', ',')}</td>
            <td class="quantity outcome">${Number.parseFloat(worker.extra).toFixed(2).replace('.', ',')}</td>
        `;
        schedule_tbody.appendChild(newRow);
    });
}

function unabled_required_and_submit(form_identifier) {
    document.querySelectorAll('input[required], textarea[required]').forEach((input) => {
        input.removeAttribute('required')
    })
    $(`${form_identifier}`).submit()
}

function add_toggle_inventory(identifier) {
    elements = document.querySelectorAll(`.${identifier} `);
    elements.forEach(
        function(el) {
            const selectTitle = el.querySelector('.select-title');
            selectTitle.addEventListener(
                'click',
                function() {
                    const selectContent = el.querySelector('.select-content');
                    selectContent.classList.toggle('toggle');
                }
            );
        }
    );
}

function add_select(identifier, container, form_id, chains, fields, istaglist) {

    if ($(identifier + '_id_visible')!=null) {

        $(identifier + '_id_visible').addEvent(
            'click',
            function() {
                var items = $(identifier + 's').getElement('.select-content');
                if (items.getStyle('display')=='none') {
                    if (!$(identifier + '_id_visible').get('readonly')) {
                        $(identifier + '_id_visible').select();
                        $(identifier + 's').getElement('.select-content').setStyle('display', 'block');
                    }
                }
                else {
                    $(identifier + 's').getElement('.select-content').setStyle('display', 'none');
                }
            }
        );

        $(identifier + '_id_visible').addEvent(
            'keyup',
            function() {
                $(identifier + '_id').value = "";
                if ($(identifier + 's').getElement('.select-content').getStyle('display')=='none') {
                    if (!$(identifier + '_id_visible').get('readonly')) {
                        $(identifier + 's').getElement('.select-content').setStyle('display', 'block');
                    }
                }
                let regexp = new RegExp(".*" + $(identifier + '_id_visible').value.toLowerCase().replaceAll('%', '.*') + ".*");
                $$(container + '.' + identifier + '_ids').each(
                    function(e) {
                        e.setStyle('display', 'none');
                        if (regexp.test(e.innerHTML.toLowerCase())) {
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
                        if (fields!=null) {
                            fields.forEach(
                                function(field) {
                                    $(field).value = e.get('data-' + field);
                                    $(field).set('max', e.get('data-' + field));
                                }
                            );
                        }

                        if (chains!=null) {
                            chains.forEach(
                                function(chain) {
                                    $(chain + '_id_visible').value = '';
                                    $(chain + '_id').value = '';
                                    $(chain + 's').getElement('.select-content').innerHTML = '';
                                    let data = JSON.parse(e.get('data-' + chain + 's'));
                                    $(chain + 's').getElement('.select-content').set('html', '');
                                    if (data!=null) {
                                        data[1].split('!').forEach(
                                            function(item) {
                                                item = item.split('|');
                                                $(chain + 's').getElement('.select-content').appendHTML(
                                                    "<span class='item-description " + chain + "_ids' data-value='" + item[0] + "'>" +
                                                     item[1] + (item[3]!=null ? ' ('+ (item[3]-item[4]-item[5]) + ')' : '') +
                                                     "</span>"
                                                );
                                            }
                                        );
                                    }
                                    add_clicks(chain, container);
                                }
                            );
                        }
                        let visible = e.get('data-visible')!=null ? e.get('data-visible') : e.innerHTML.replace("<br>", " ").trim();
                        $(identifier + '_id_visible').value = visible;
                        $(identifier + '_id').value = e.get('data-value');
                        $(identifier + 's').getElement('.select-content').setStyle('display', 'none');
                        if (form_id!='') { $(form_id).submit(); }

                        if (istaglist!=null) {
                            add_tag(e.get('data-value'), e.get('data-text'), identifier);
                        }
                    }
                );
            }
        );
    }
}

function add_tag(id, name, identifier) {
    if (!(id in plant_tags)) {
        plant_tags[id] = name;
        $(identifier + 'list').appendHTML("<input type='hidden' id='" + identifier + id + "' name='" + identifier + "s[]' value='" + id + "' />");
        $(identifier + 'list').appendHTML("<span class='badge text-bg-light border border-secondary' id='span" + id + "'> " + name + "</span>");
        //$('span' + id).appendHTML("<i id='close" + id + "' data-value='" + id + "' class='fas fa-times-circle'></i>", 'top');
        $('span' + id).appendHTML("<button id='close" + id + "' class='btn-close align-top m-0 p-0' data-value='" + id + "'></button>", 'top');
        $(identifier + '_id_visible').value = '';
        $(identifier + '_id').value = '';
        $('close' + id).addEvent(
            'click',
            function(i) {
                id = i.target.get('data-value');
                delete plant_tags[id];
                $('tag' + id).dispose();
                $('span' + id).dispose();
            }
        );
    }
}

function add_clicks(identifier, container) {
    $$(container + '.' + identifier + '_ids').each(
        function(e) {
            e.addEvent(
                'click',
                function() {
                    $(identifier + '_id_visible').value = e.innerHTML.replace("<br>", " ").trim();
                    $(identifier + '_id').value = e.get('data-value');
                    $(identifier + 's').getElement('div.select-content').setStyle('display', 'none');
                }
            );
        }
    );
}

function calculate_fee(quantity, interest, fees) {
    var q = parseFloat(quantity);
    var i = parseFloat(interest) / 100;
    var f = parseFloat(fees);
    return Math.ceil((q * (((1+i)**f)*i) / (((1+i)**f)-1)) / 50) * 50;
}

function calculate_fees(quantity, interest, fee) {
    var q = parseFloat(quantity);
    var i = parseFloat(interest) / 100;
    var f = parseFloat(fee);
    return Math.ceil((Math.log(f/(f-(q*i))) / Math.log(1+i)) / 0.0001) * 0.0001;
}

function calculate_payments(due_date, start_date, period, balance, interest, fees) {
    const weeks = (period == '1 MONTH' ? 4 : 2);
    period = period.split(" ");
    var fee = calculate_fee(balance, interest, fees);
    var payments = [];

    if (start_date) {
        fee = Math.min(Math.ceil(fee/50)*50, Math.ceil(balance*(1+(interest/100))/50)*50);

        const loan_date = moment(due_date, "YYYY-MM-DD");
        start_date = moment(start_date, "YYYY-MM-DD");

        due_date = start_date.format('YYYY-MM-DD');
        max_date = moment(start_date).add(5, 'DAY').format('YYYY-MM-DD');

        const days = moment.duration(start_date.diff(loan_date)).asDays();
        const months = Math.floor(days / 7.5) / weeks;

        var interests = months * balance * interest/100;
        var capital = fee - interests;

        balance = balance - capital;
        payments.push({due_date: due_date, max_date: max_date, days: days, interests: interests, capital: capital, balance: balance, fee: fee});
    }

    while (balance>0) {
        fee = Math.min(Math.ceil(fee/50)*50, Math.ceil(balance*(1+(interest/100))/50)*50);

        const date_ini = moment(due_date, 'YYYY-MM-DD');

        due_date = moment(due_date).add(period[0], period[1]).format('YYYY-MM-DD');
        max_date = moment(due_date).add(5, 'DAY').format('YYYY-MM-DD');
        const date_end = moment(due_date, 'YYYY-MM-DD');

        let days = moment.duration(date_end.diff(date_ini)).asDays() + 2; //El +2 es para corregir los dias de febrero
        days = Math.floor(days / 7.5) * 7.5;

        var interests = balance * interest/100;
        var capital = fee - interests;

        balance = balance - capital;
        payments.push({due_date: due_date, max_date: max_date, days: days, interests: interests, capital: capital, balance: balance, fee: fee});
    }

    return payments;
}

function render_payments(payments, tbody) {
    var rows = "";
    payments.forEach(payment => {
        rows += "<tr>";
        rows += "<td>" + payment.due_date + "<br/>" + payment.max_date + "</td>";
        rows += "<td class='text-center'>" + payment.days + "</td>";
        rows += "<td class='quantity'>$ " + Intl.NumberFormat('es-CO').format(payment.fee.toFixed(2)) + "</td>";
        rows += "<td class='quantity'>$ " + Intl.NumberFormat('es-CO').format(payment.interests.toFixed(2)) + "</td>";
        rows += "<td class='quantity'>$ " + Intl.NumberFormat('es-CO').format(payment.capital.toFixed(2)) + "</td>";
        rows += "<td class='quantity'>$ " + Intl.NumberFormat('es-CO').format(payment.balance.toFixed(2)) + "</td>";
        rows += "</tr>";
    });

    tbody.innerHTML = rows;
}


function formatNumber(num) {
    return num
        .toFixed(0) // always two decimal digits
        .replace(".", ",") // replace decimal point character with ","
        .replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1."); // use " " as a separator
}