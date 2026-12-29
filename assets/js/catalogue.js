// DOM events and category filtering.
var cards = document.querySelectorAll('.product');
var filters = document.querySelectorAll('.categories button');
var emptyMessage = document.getElementById('no-products');

function filterProducts(category) {
    var count = 0;
    for (var i = 0; i < cards.length; i++) {
        var card = cards[i];
        card.hidden = category !== '' && card.dataset.category !== category;
        if (!card.hidden) {
            count++;
        }
    }
    for (var i = 0; i < filters.length; i++) {
        var button = filters[i];
        button.setAttribute('aria-pressed', String(button.dataset.category === category));
    }
    emptyMessage.hidden = count > 0;
}
for (var i = 0; i < filters.length; i++) {
    filters[i].onclick = function () {
        filterProducts(this.dataset.category);
    };
}

var categoryNav = document.getElementById('category-nav');
if (categoryNav && categoryNav.dataset.initialCategory) {
    filterProducts(categoryNav.dataset.initialCategory);
}

// Make every search/stylist result visible even if a different category is selected.
document.addEventListener('click', function (event) {
    if (event.target.closest('#search-results a, #simora-reply a')) {
        filterProducts('');
    }
});
