function add_editor() {

    var Delta = Quill.import('delta');

    $$('a.hb-section').each(
        function(a) {
            a.addEvent(
                'click',
                function(e) {
                    let quill = new Quill(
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
                                console.log('{"hb_section_id":"' + e.target.id + '", "content":"' + quill.root.innerHTML + '"}');
                                var request = new Request(
                                    {
                                        url: window.location.origin + "/sgrosal/api.php/update/handbooks",
                                        data: '{"hb_section_id":"' + e.target.id + '", "content":"' + quill.root.innerHTML + '"}',
                                        method: 'POST',
                                        onRequest: function() {
                                        },
                                        onSuccess: function(response) {
                                            console.log(response);
                                            if (JSON.parse(response).status==true) {
                                                location.reload();
                                            }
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
                }
            );
        }
    );
}