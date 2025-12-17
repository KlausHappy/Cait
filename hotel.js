document.addEventListener("DOMContentLoaded", function() {
    searchHotels("Tokyo");

    var searchButton = document.getElementById("hotelSearchButton");
    if (searchButton) {
        searchButton.addEventListener("click", function(event) {
            event.preventDefault();
            var dropdown = document.getElementById("hotelCityDropdown");
            var query = dropdown.value;
            if (query) {
                searchHotels(query);
            } else {
                alert("Please select a city");
            }
        });
    }
});

function searchHotels(query) {
    var searchUrl = "https://xotelo-hotel-prices.p.rapidapi.com/api/search?query=" + encodeURIComponent(query);
    var request = new XMLHttpRequest();
    request.open("GET", searchUrl);
    request.setRequestHeader("X-RapidAPI-Key", "9e600f4bddmsh40d2f1f9b0245e7p1d95c0jsn04b0bb4fd54c");
    request.setRequestHeader("X-RapidAPI-Host", "xotelo-hotel-prices.p.rapidapi.com");

    request.onload = function() {
        var response = request.response;
        var parsedData = JSON.parse(response);
        
        console.log("Xotelo Search Response:", parsedData);
        
        if (parsedData && parsedData.result && parsedData.result.list && parsedData.result.list.length > 0) {
            var locationKey = parsedData.result.list[0].location_key;
            getHotelList(locationKey);
        } else {
            var container = document.getElementById("hot-deals-grid");
            if (container) {
                container.innerHTML = '<div class="col-12"><p class="text-center text-muted py-4">No hotels found for this city.</p></div>';
            }
        }
    };

    request.onerror = function() {
        console.error("Error fetching hotels");
    };

    request.send();
}

function getHotelList(locationKey) {
    var listUrl = "https://xotelo-hotel-prices.p.rapidapi.com/api/list?location_key=" + locationKey + "&limit=6&sort=best_value";
    var request = new XMLHttpRequest();
    request.open("GET", listUrl);
    request.setRequestHeader("X-RapidAPI-Key", "9e600f4bddmsh40d2f1f9b0245e7p1d95c0jsn04b0bb4fd54c");
    request.setRequestHeader("X-RapidAPI-Host", "xotelo-hotel-prices.p.rapidapi.com");

    request.onload = function() {
        var response = request.response;
        var parsedData = JSON.parse(response);
        console.log("Xotelo List Response:", parsedData);
        renderDeals(parsedData);
    };

    request.onerror = function() {
        console.error("Error fetching hotel list");
    };

    request.send();
}

function renderDeals(data) {
    var container = document.getElementById("hot-deals-grid");
    if (!container) {
        return;
    }

    container.innerHTML = "";

    var hotels = null;
    if (data && data.result && data.result.list) {
        hotels = data.result.list;
    }

    if (!hotels) {
        container.innerHTML = '<div class="col-12"><p class="text-center text-muted py-4">No hotels found.</p></div>';
        return;
    }

    if (hotels.length === 0) {
        container.innerHTML = '<div class="col-12"><p class="text-center text-muted py-4">No hotels found.</p></div>';
        return;
    }

    for (var i = 0; i < hotels.length; i++) {
        var hotel = hotels[i];
        var hotelCard = createHotelCard(hotel);
        container.innerHTML += hotelCard;
    }
    
    if (typeof triggerCurrencyUpdate === 'function') {
        setTimeout(triggerCurrencyUpdate, 100);
    }
}

function createHotelCard(hotel) {
    var city = "";
    if (hotel.geo && hotel.geo.city) {
        city = hotel.geo.city;
    }

    var priceUSD = null;
    if (hotel.price_ranges && hotel.price_ranges.minimum) {
        priceUSD = hotel.price_ranges.minimum;
    }

    var priceBaseUSD = 100;
    if (priceUSD) {
        priceBaseUSD = priceUSD;
    }
    
    var priceText = '<span class="price" data-base-price="' + priceBaseUSD.toFixed(2) + '">$' + priceBaseUSD.toFixed(2) + '</span> / night';
    
    console.log("Hotel:", hotel.name, "Price USD:", priceBaseUSD);

    var imageUrl = "https://via.placeholder.com/400x250?text=Hotel";
    if (hotel.image) {
        imageUrl = hotel.image;
    }

    var hotelName = "Hotel";
    if (hotel.name) {
        hotelName = hotel.name;
    }
    
    var rating = "4.5";
    if (hotel.rating) {
        rating = parseFloat(hotel.rating).toFixed(1);
    }

    var bookingUrl = "#";
    if (hotel.url) {
        bookingUrl = hotel.url;
    }

    var cardHTML = 
        '<div class="col-md-4">' +
            '<a href="' + bookingUrl + '" target="_blank" style="text-decoration: none; color: inherit;">' +
                '<div class="card h-100 shadow-sm" style="cursor: pointer;">' +
                    '<img src="' + imageUrl + '" class="card-img-top" alt="' + hotelName + '" style="height: 200px; object-fit: cover;" onerror="this.src=\'https://via.placeholder.com/400x250?text=Hotel\'">' +
                    '<div class="card-body d-flex flex-column">' +
                        '<h6 class="card-title fw-bold mb-1">' + hotelName + '</h6>' +
                        '<p class="text-muted small mb-2">' + city + '</p>' +
                        '<div class="mt-auto">' +
                            '<div class="d-flex justify-content-between align-items-center mb-2">' +
                                '<span class="text-warning">★ ' + rating + '</span>' +
                                '<span class="fw-bold text-primary">' + priceText + '</span>' +
                            '</div>' +
                            '<button class="btn btn-primary btn-sm w-100">' +
                                '<i class="bi bi-box-arrow-up-right"></i> Book Now' +
                            '</button>' +
                        '</div>' +
                    '</div>' +
                '</div>' +
            '</a>' +
        '</div>';

    return cardHTML;
}
