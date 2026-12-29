// AJAX live search using XMLHttpRequest.
var searchInput = document.getElementById('product-search');
var searchResults = document.getElementById('search-results');
var searchRequest;

if (searchInput) {
    searchInput.addEventListener('input', function () {
        var query = searchInput.value.trim();
        if (searchRequest) {
            searchRequest.onreadystatechange = null;
            searchRequest.abort();
        }
        searchResults.textContent = '';
        if (query === '') {
            return;
        }
        searchRequest = new XMLHttpRequest();
        searchRequest.open('GET', 'api/search.php?q=' + encodeURIComponent(query), true);
        searchRequest.onreadystatechange = function () {
            if (this.readyState !== 4) return;
            if (this.status !== 200) {
                searchResults.textContent = 'Search is unavailable right now.';
                return;
            }
            try {
                var data = JSON.parse(this.responseText);
                searchResults.textContent = '';
                if (!data.results.length) {
                    searchResults.textContent = 'No matching products.';
                }
                for (var i = 0; i < data.results.length; i++) {
                    var product = data.results[i];
                    var link = document.createElement('a');
                    link.href = '#product-' + Number(product.id);
                    link.textContent = product.name + ' · ' + product.price;
                    searchResults.appendChild(link);
                }
            } catch (error) {
                searchResults.textContent = 'Unable to read search results.';
            }
        };
        searchRequest.onerror = function () {
            searchResults.textContent = 'Search is unavailable right now.';
        };
        searchRequest.send();
    });
}
