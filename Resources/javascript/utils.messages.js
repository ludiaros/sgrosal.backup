function add_messages() {

    if (document.querySelector('a[id=messages]') != null) {
        document.querySelector('a[id=messages]').addEventListener('click', (event)=>{
            window.location.reload()
        })
    }

    if (document.querySelector('input[name=search-department]') != null) {
        document.querySelector('input[name=search-department]').addEventListener('keyup', (event)=>{
            const value = event.target.value.toLowerCase()
            const departments = document.querySelectorAll('button[data-name=department]')
            departments.forEach((department) => {
                if (department.getAttribute('data-value').toLowerCase().includes(value)) {
                    department.addClass('d-inline-flex');
                    department.removeClass('d-none');
                }
                else {
                    department.addClass('d-none');
                    department.removeClass('d-inline-flex');
                }
            })
        })
    }

    if (document.querySelector('input[name=search-user]') != null) {
        document.querySelector('input[name=search-user]').addEventListener('keyup', (event)=>{
            const value = event.target.value.toLowerCase()
            const users = document.querySelectorAll('button[data-name=user]')
            users.forEach((user) => {
                if (user.getAttribute('data-value').toLowerCase().includes(value)) {
                    user.addClass('d-inline-flex');
                    user.removeClass('d-none');
                }
                else {
                    user.addClass('d-none');
                    user.removeClass('d-inline-flex');
                }
            });
        });
    }

    var get_messages = function(event) {

        const count = document.getElementById('message-count');

        count.set('text', 1);
        count.removeClass('bg-success');
        count.addClass('bg-danger');

        var request = new Request(
            {
                url: window.location.origin + "/sgrosal/api.php/messages",
                method: 'POST',
                onRequest: function() {
                },
                onSuccess: function(response) {
                    response = JSON.decode(response.trim());

                    $('message-count').set('text', '');
                    $('message-count').addClass('bg-transparent');
                    $('message-count').removeClass('bg-danger');

                    if (response.count!=null && response.count!='') {
                        var pending_requests = Object.getLength(response.count);

                        if (pending_requests!=null && pending_requests>0) {
                            $('message-count').set('text', pending_requests);
                            $('message-count').removeClass('bg-transparent');
                            $('message-count').addClass('bg-danger');
                        }
                    }
                },
                onFailure: function(){
                }
            }
        );

        request.send();
    }

    get_messages();
    var intervalID = get_messages.periodical(5000);
}