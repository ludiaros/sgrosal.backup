function add_hb_editor() {

    var quill = null;
    var Delta = Quill.import('delta');

    $$('span.editable').each(
        function(a) {
            a.addEvent(
                'dblclick',
                function(e) {
                    let article = e.target.getParent();
                    switch (article.tagName) {
                        case 'ARTICLE':
                            break;
                        case 'P':
                            article = article.getParent();
                            break;
                        default:
                            article = article.getElement('article');
                            break;
                    }
                    if (quill!=null) { return false; }
                    quill = new Quill(
                        article,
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
                                let content = '{"hb_section_id":"' + article.get('data-id') + '", "content":"' + quill.root.innerHTML.replaceAll('\"', '\'') + '"}';
                                var request = new Request(
                                    {
                                        url: window.location.origin + "/sgrosal/api.php/update/handbooks",
                                        data: content,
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
                            else {
                                location.reload();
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

function add_rp_editor() {

    var quill = null;
    var Delta = Quill.import('delta');

    $$('span.editable').each(
        function(a) {
            a.addEvent(
                'dblclick',
                function(e) {
                    let article = e.target.getParent();
                    switch (article.tagName) {
                        case 'ARTICLE':
                            break;
                        case 'P':
                            article = article.getParent();
                            break;
                        default:
                            article = article.getElement('article');
                            break;
                    }
                    if (quill!=null) { return false; }
                    quill = new Quill(
                        article,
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
                                let content = '{"section_id":"' + article.get('data-id') + '", "content":"' + quill.root.innerHTML.replaceAll('\"', '\'') + '"}';
                                var request = new Request(
                                    {
                                        url: window.location.origin + "/sgrosal/api.php/update/reports",
                                        data: content,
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
                            else {
                                location.reload();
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