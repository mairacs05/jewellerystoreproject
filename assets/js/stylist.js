// Cat Stylist: simple PHP product recommendations via AJAX.
var launcher = document.getElementById('chat-launcher');
var chatBox = document.getElementById('simora-chat');
var closeButton = document.getElementById('chat-close');
var stylistForm = document.getElementById('simora-form');
var reply = document.getElementById('simora-reply');

if (launcher && chatBox) {
    launcher.addEventListener('click', function () {
        chatBox.hidden = !chatBox.hidden;
        launcher.setAttribute('aria-expanded', String(!chatBox.hidden));
    });
    closeButton.addEventListener('click', function () {
        chatBox.hidden = true;
        launcher.setAttribute('aria-expanded', 'false');
    });
}

if (stylistForm) {
    stylistForm.addEventListener('submit', function (event) {
        event.preventDefault();
        var button = stylistForm.querySelector('button[type="submit"]');
        var params = 'occasion=' + encodeURIComponent(stylistForm.occasion.value)
            + '&mood=' + encodeURIComponent(stylistForm.mood.value)
            + '&budget=' + encodeURIComponent(stylistForm.budget.value);
        var request = new XMLHttpRequest();
        request.open('GET', 'api/stylist.php?' + params, true);
        button.disabled = true;
        reply.textContent = 'Finding your little favourites...';
        request.onreadystatechange = function () {
            if (this.readyState !== 4) return;
            button.disabled = false;
            if (this.status !== 200) {
                reply.textContent = 'Unable to load recommendations.';
                return;
            }
            try {
                var data = JSON.parse(this.responseText);
                reply.textContent = '';
                if (!data.recommendations.length) {
                    reply.textContent = 'No matches yet. Try another mood or budget.';
                    return;
                }
                var heading = document.createElement('strong');
                heading.textContent = 'Meow! Smart picks';
                reply.appendChild(heading);
                var list = document.createElement('ul');
                for (var i = 0; i < data.recommendations.length; i++) {
                    var product = data.recommendations[i];
                    var item = document.createElement('li');
                    var link = document.createElement('a');
                    link.href = '#product-' + Number(product.id);
                    link.textContent = product.name;
                    item.appendChild(link);
                    item.appendChild(document.createTextNode(' · ' + product.price));
                    list.appendChild(item);
                }
                reply.appendChild(list);
            } catch (error) {
                reply.textContent = 'Unable to read recommendations.';
            }
        };
        request.onerror = function () {
            button.disabled = false;
            reply.textContent = 'Unable to connect to Simora Stylist.';
        };
        request.send();
    });
}
