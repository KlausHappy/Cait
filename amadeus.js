var amadeusToken = null;

document.addEventListener("DOMContentLoaded", function() {
    getAmadeusToken();
    
    var searchButton = document.getElementById("destSearchButton");
    if (searchButton) {
        searchButton.addEventListener("click", function() {
            var citySelector = document.getElementById("citySelector");
            var selectedValue = citySelector.value;
            var parts = selectedValue.split("|");
            var cityName = parts[0];
            var latitude = parseFloat(parts[1]);
            var longitude = parseFloat(parts[2]);
            
            getActivities(cityName, latitude, longitude);
        });
    }
});

function getAmadeusToken() {
    var tokenUrl = "https://test.api.amadeus.com/v1/security/oauth2/token";
    var request = new XMLHttpRequest();
    request.open("POST", tokenUrl);
    request.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    
    request.onload = function() {
        var response = request.response;
        var parsedData = JSON.parse(response);
        amadeusToken = parsedData.access_token;
        console.log("Amadeus token received");
        
        getActivities("Manila", 14.5995, 120.9842);
    };
    
    var data = "grant_type=client_credentials&client_id=Gni50G5WVcuE3F9ksCTbrjlt7DCVRPnE&client_secret=QsFPltbfU0itjRmi";
    request.send(data);
}

function getActivities(cityName, latitude, longitude) {
    if (!amadeusToken) {
        console.error("No token available");
        return;
    }
    
    var activitiesUrl = "https://test.api.amadeus.com/v1/shopping/activities?latitude=" + latitude + "&longitude=" + longitude + "&radius=20";
    
    var request = new XMLHttpRequest();
    request.open("GET", activitiesUrl);
    request.setRequestHeader("Authorization", "Bearer " + amadeusToken);
    
    request.onload = function() {
        var response = request.response;
        var parsedData = JSON.parse(response);
        console.log("Amadeus API Response:", parsedData);
        renderActivities(parsedData);
    };
    
    request.onerror = function() {
        console.error("Error fetching activities");
    };
    
    request.send();
}

function renderActivities(data) {
    var container = document.getElementById("destinationsGrid");
    if (!container) {
        return;
    }
    
    container.innerHTML = "";
    
    var activities = data.data;
    if (!activities) {
        container.innerHTML = '<div class="col-12"><p class="text-center text-muted py-5">No activities found for this city. Try another destination!</p></div>';
        return;
    }
    
    if (activities.length === 0) {
        container.innerHTML = '<div class="col-12"><p class="text-center text-muted py-5">No activities found for this city. Try another destination!</p></div>';
        return;
    }
    
    var maxActivities = 6;
    if (activities.length < 6) {
        maxActivities = activities.length;
    }
    
    for (var i = 0; i < maxActivities; i++) {
        var activity = activities[i];
        var activityCard = createActivityCard(activity);
        container.innerHTML += activityCard;
    }
    
    if (typeof triggerCurrencyUpdate === 'function') {
        setTimeout(triggerCurrencyUpdate, 100);
    }
}

function createActivityCard(activity) {
    var name = activity.name;
    if (!name) {
        name = "Activity";
    }
    
    var description = activity.shortDescription;
    if (!description) {
        description = "Explore this amazing activity";
    }
    
    if (description.length > 120) {
        description = description.substring(0, 120) + "...";
    }
    
    var imageUrl = "https://via.placeholder.com/500x250?text=Activity";
    if (activity.pictures && activity.pictures.length > 0) {
        imageUrl = activity.pictures[0];
    }
    
    var rating = "4.5";
    if (activity.rating) {
        var ratingNum = parseFloat(activity.rating);
        if (!isNaN(ratingNum)) {
            rating = ratingNum.toFixed(1);
        }
    }
    
    var priceInUSD = 50;
    if (activity.price && activity.price.amount) {
        priceInUSD = parseFloat(activity.price.amount);
        console.log("Original price:", priceInUSD, activity.price.currencyCode);
    }
    
    var bookingLink = "#";
    if (activity.bookingLink) {
        bookingLink = activity.bookingLink;
    }
    
    console.log("Price in USD:", priceInUSD);
    
    var cardHTML = 
        '<div class="col-md-4">' +
        '    <a href="' + bookingLink + '" target="_blank" style="text-decoration: none; color: inherit;">' +
        '        <div class="card destination-card h-100" style="cursor: pointer;">' +
        '            <img src="' + imageUrl + '" class="card-img-top" alt="' + name + '" onerror="this.src=\'https://via.placeholder.com/500x250?text=No+Image\'">' +
        '            <div class="card-body d-flex flex-column">' +
        '                <div>' +
        '                    <span class="badge bg-success mb-2">Tourist Attraction</span>' +
        '                    <h5 class="card-title fw-bold">' + name + '</h5>' +
        '                    <p class="card-text small text-muted">' + description + '</p>' +
        '                </div>' +
        '                <div class="mt-auto">' +
        '                    <div class="d-flex justify-content-between align-items-center mt-3">' +
        '                        <span class="text-warning"><i class="fas fa-star"></i> ' + rating + '</span>' +
        '                        <span class="fw-bold text-primary price" data-base-price="' + priceInUSD.toFixed(2) + '">$' + priceInUSD.toFixed(2) + '</span>' +
        '                    </div>' +
        '                    <button class="btn btn-primary btn-sm w-100 mt-2">' +
        '                        <i class="bi bi-box-arrow-up-right"></i> Book Now' +
        '                    </button>' +
        '                </div>' +
        '            </div>' +
        '        </div>' +
        '    </a>' +
        '</div>';
    
    return cardHTML;
}
