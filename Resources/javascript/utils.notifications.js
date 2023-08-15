function add_notifications() {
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
                        $('notification-count').setStyle('background', '#DD0000');
                        $('notification-count').setStyle('display', 'inline-block');

                        var output = "";
                        for (var i=0; i<pending_requests; i++) {
                            output += "<tr>";
                            output += "<td>" + response.comments[i].referral_date + "</td>";
                            output += "<td>" + response.comments[i].referral_id + " - " + response.comments[i].zone_id + "<br/>" + response.comments[i].client_name + "</td>";
                            output += "<td>" + response.comments[i].worker_name + "<br/>" + response.comments[i].plate + " - " + response.comments[i].driver + "</td>";
                            output += "<td class='quantity " + (response.comments[i].messages==response.comments[i].viewed ? "income" : "outcome") +"'>" + (response.comments[i].messages-response.comments[i].viewed) + " / " + response.comments[i].messages + "</td>";
                            output += "<td class='actions'>";
                            output += "<a href='" + window.location.origin + "/sgrosal/dispatch/referrals/edit/" + response.comments[i].referral_id + "/" + response.comments[i].zone_id.trim() +"#new'>";
                            output += "<i class='fas fa-eye view'></i>";
                            output += "</a>";
                            output += "</td>";
                            output += "</tr>";
                        }

                        $('comments-resume').tBodies[0].set('html', output);
                    }
                    else {
                        $('notification-count').set('text', '0');
                        $('notification-count').setStyle('background', '#00C000');
                        $('notification-count').setStyle('display', 'none');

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