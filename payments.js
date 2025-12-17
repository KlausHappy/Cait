document.addEventListener("DOMContentLoaded", function() {
    loadFlightPrice();
});

function loadFlightPrice() {
    var params = new URLSearchParams(window.location.search);
    var price = params.get('price');
    
    if (!price) {
        price = localStorage.getItem('selectedPrice');
    }
    
    console.log('Flight Price:', price);
    
    if (price) {
        var priceNumber = parseFloat(price);
        document.getElementById('flightPrice').textContent = '$' + priceNumber.toFixed(2);
        document.getElementById('totalPrice').textContent = '$' + priceNumber.toFixed(2);
        document.getElementById('amount').value = priceNumber;
    }
}
