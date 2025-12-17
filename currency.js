var BASE_CURRENCY = "USD";
var SUPPORTED_CURRENCIES = ["USD", "EUR", "PHP", "GBP", "JPY"];
var latestRates = {};

function changeCurrency() {
  var selector = document.getElementById("currencySelector");
  if (!selector) {
    return;
  }

  var currency = selector.value;

  if (latestRates && latestRates[currency]) {
    updatePrices(currency);
  } else {
    fetchLatestRates(currency);
  }
}

function fetchLatestRates(targetCurrency) {
  var url = "https://currency-conversion-and-exchange-rates.p.rapidapi.com/latest?base=" + encodeURIComponent(BASE_CURRENCY);

  var request = new XMLHttpRequest();
  request.open("GET", url);
  request.setRequestHeader("X-RapidAPI-Key", "9e600f4bddmsh40d2f1f9b0245e7p1d95c0jsn04b0bb4fd54c");
  request.setRequestHeader("X-RapidAPI-Host", "currency-conversion-and-exchange-rates.p.rapidapi.com");

  request.onload = function() {
    var response = request.response;
    var data = JSON.parse(response);

    if (!data) {
      console.error("Unexpected currency API response:", data);
      return;
    }

    if (!data.rates) {
      console.error("Unexpected currency API response:", data);
      return;
    }

    latestRates = {};
    for (var i = 0; i < SUPPORTED_CURRENCIES.length; i++) {
      var code = SUPPORTED_CURRENCIES[i];
      if (code === BASE_CURRENCY) {
        latestRates[code] = 1;
      } else {
        if (data.rates[code]) {
          latestRates[code] = data.rates[code];
        }
      }
    }

    console.log("Exchange rates loaded:", latestRates);
    updatePrices(targetCurrency);
  };

  request.onerror = function() {
    console.error("Currency API error:", request.statusText);
  };

  request.send();
}

function updatePrices(currency) {
  if (!latestRates[currency]) {
    console.warn("No rate available for", currency);
    return;
  }

  var prices = document.querySelectorAll(".price");
  var rate = latestRates[currency];

  var symbols = {
    "USD": "$",
    "EUR": "€",
    "PHP": "₱",
    "GBP": "£",
    "JPY": "¥"
  };

  var symbol = symbols[currency];
  if (!symbol) {
    symbol = "";
  }

  for (var i = 0; i < prices.length; i++) {
    var priceElem = prices[i];
    var basePrice = parseFloat(priceElem.getAttribute("data-base-price"));
    
    if (isNaN(basePrice)) {
      continue;
    }

    var converted = basePrice * rate;
    
    if (currency === "JPY") {
      priceElem.textContent = symbol + Math.round(converted).toLocaleString();
    } else {
      priceElem.textContent = symbol + converted.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }
  }
}

function triggerCurrencyUpdate() {
  var selector = document.getElementById("currencySelector");
  if (selector && latestRates[selector.value]) {
    updatePrices(selector.value);
  }
}

document.addEventListener("DOMContentLoaded", function() {
  var selector = document.getElementById("currencySelector");
  var defaultCurrency = "USD";
  if (selector) {
    defaultCurrency = selector.value;
  }
  fetchLatestRates(defaultCurrency);
});
