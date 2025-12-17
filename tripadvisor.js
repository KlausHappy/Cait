document.addEventListener("DOMContentLoaded", function() {
  loadPopularDestinations(298573);

  var searchBtn = document.getElementById("destSearchButton");
  if (searchBtn) {
    searchBtn.addEventListener("click", function(event) {
      event.preventDefault();
      var dropdown = document.getElementById("destCityDropdown");
      if (dropdown) {
        var locationId = dropdown.value;
        if (locationId) {
          loadPopularDestinations(locationId);
        } else {
          alert("Please select a city");
        }
      }
    });
  }
});

function loadPopularDestinations(locationId) {
  var container = document.getElementById("destinationsGrid");
  if (!container) {
    return;
  }

  container.innerHTML = '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>';

  var xhr = new XMLHttpRequest();
  xhr.open("GET", "https://tripadvisor16.p.rapidapi.com/api/v1/restaurant/searchRestaurants?locationId=" + locationId);
  xhr.setRequestHeader('x-rapidapi-key', 'a1af55c841mshb778f74b63ba8bap1a611ajsn21733f435d17');
  xhr.setRequestHeader('x-rapidapi-host', 'tripadvisor16.p.rapidapi.com');

  xhr.onload = function() {
    var response = xhr.response;
    var parsed = JSON.parse(response);
    console.log("TripAdvisor API Response:", parsed);
    renderDestinations(parsed);
  };

  xhr.onerror = function() {
    console.error("TripAdvisor API error");
    renderDestinations(null);
  };

  xhr.send();
}

function renderDestinations(apiData) {
  var container = document.getElementById("destinationsGrid");
  if (!container) {
    return;
  }

  container.innerHTML = "";

  var items = [];

  if (apiData && apiData.data && apiData.data.data) {
    items = apiData.data.data;
  } else if (apiData && apiData.data && Array.isArray(apiData.data)) {
    items = apiData.data;
  }

  if (!items) {
    container.innerHTML = '<div class="col-12"><div class="alert alert-info text-center"><i class="bi bi-info-circle me-2"></i>No popular destinations found. Please try again later.</div></div>';
    return;
  }

  if (items.length === 0) {
    container.innerHTML = '<div class="col-12"><div class="alert alert-info text-center"><i class="bi bi-info-circle me-2"></i>No popular destinations found. Please try again later.</div></div>';
    return;
  }

  var max = 6;
  if (items.length < 6) {
    max = items.length;
  }

  for (var i = 0; i < max; i++) {
    var cardHTML = createDestinationCard(items[i]);
    container.innerHTML += cardHTML;
  }
}

function createDestinationCard(item) {
  if (!item) {
    return "";
  }

  var name = "Unknown Destination";
  if (item.name) {
    name = item.name;
  }

  var imageUrl = "https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=500&h=300&fit=crop";
  var hasImage = false;
  
  if (item.heroImgUrl) {
    imageUrl = item.heroImgUrl;
    hasImage = true;
  } else if (item.heroImg && item.heroImg.photo && item.heroImg.photo.photoSizeDynamic && item.heroImg.photo.photoSizeDynamic.urlTemplate) {
    imageUrl = item.heroImg.photo.photoSizeDynamic.urlTemplate
      .replace("{width}", "500")
      .replace("{height}", "250");
    hasImage = true;
  } else if (item.photo && item.photo.images && item.photo.images.large && item.photo.images.large.url) {
    imageUrl = item.photo.images.large.url;
    hasImage = true;
  } else if (item.photo && item.photo.images && item.photo.images.original && item.photo.images.original.url) {
    imageUrl = item.photo.images.original.url;
    hasImage = true;
  } else if (item.thumbnail && typeof item.thumbnail === "string") {
    imageUrl = item.thumbnail;
    hasImage = true;
  } else if (item.squareImgUrl && typeof item.squareImgUrl === "string") {
    imageUrl = item.squareImgUrl;
    hasImage = true;
  }

  if (hasImage && imageUrl.indexOf('tripadvisor.com') !== -1) {
    imageUrl = 'https://corsproxy.io/?' + encodeURIComponent(imageUrl);
  }

  var priceRaw = "";
  if (item.price) {
    priceRaw = item.price;
  } else if (item.priceRange) {
    priceRaw = item.priceRange;
  } else if (item.priceLevel) {
    priceRaw = item.priceLevel;
  } else if (item.restaurantPrice) {
    priceRaw = item.restaurantPrice;
  } else if (item.priceTag) {
    priceRaw = item.priceTag;
  }
  
  var symbolCount = 0;
  if (priceRaw) {
    var matches = String(priceRaw).match(/[$₱£€¥]/g);
    if (matches) {
      symbolCount = matches.length;
    }
  }

  var priceCategory = "";
  if (symbolCount === 1) {
    priceCategory = "Cheap Eats";
  } else if (symbolCount >= 2 && symbolCount <= 3) {
    priceCategory = "Mid-range";
  } else if (symbolCount >= 4) {
    priceCategory = "Fine Dining";
  }

  var tagFallback = "";
  if (!priceCategory && item.establishmentTypeAndCuisineTags && item.establishmentTypeAndCuisineTags.length) {
    tagFallback = item.establishmentTypeAndCuisineTags[0];
  }

  var priceText = "Dining";
  if (priceCategory) {
    priceText = priceCategory;
  } else if (priceRaw) {
    priceText = priceRaw;
  } else if (tagFallback) {
    priceText = tagFallback;
  }

  var restaurantUrl = "#";
  if (item.restaurantsId) {
    restaurantUrl = "https://www.tripadvisor.com/Restaurant_Review-d" + item.restaurantsId;
  } else if (item.web_url) {
    restaurantUrl = item.web_url;
  } else if (item.url) {
    restaurantUrl = item.url;
  }

  return '<div class="col-md-4 destination-item">' +
    '<a href="' + restaurantUrl + '" target="_blank" style="text-decoration: none; color: inherit;">' +
      '<div class="card destination-card h-100 shadow-sm" style="cursor: pointer;">' +
        '<div class="position-relative">' +
          '<img src="' + imageUrl + '" class="card-img-top" alt="' + name + '" loading="lazy" onerror="this.src=\'https://images.unsplash.com/photo-1517248135467-4c7edcad34c4?w=500&h=300&fit=crop\'">' +
        '</div>' +
        '<div class="card-body">' +
          '<h5 class="card-title fw-bold">' + name + '</h5>' +
          '<p class="small text-muted"><i class="bi bi-tag-fill"></i> ' + priceText + '</p>' +
          '<button class="btn btn-primary btn-sm w-100 mt-2">' +
            '<i class="bi bi-box-arrow-up-right"></i> View on TripAdvisor' +
          '</button>' +
        '</div>' +
      '</div>' +
    '</a>' +
  '</div>';
}
