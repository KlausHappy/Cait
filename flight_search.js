var requestedFlights = [];
var otherFlights = [];

document.addEventListener("DOMContentLoaded", function() {
    searchFlights();
});

function searchFlights() {
    // Search for origin airport
    var request1 = new XMLHttpRequest();
    request1.open('GET', 'https://sky-scrapper.p.rapidapi.com/api/v1/flights/searchAirport?query=' + searchParams.from);
    request1.setRequestHeader('x-rapidapi-key', '7d81f2c7b6msh3b8b2f1c67cbb36p132371jsna2855f5716bd');
    request1.setRequestHeader('x-rapidapi-host', 'sky-scrapper.p.rapidapi.com');
    
    request1.onload = function() {
        var response1 = request1.response;
        var parsedData1 = JSON.parse(response1);
        console.log("Origin airport response:", parsedData1);
        
        if (parsedData1 && parsedData1.status && parsedData1.data && parsedData1.data.length > 0) {
            var originSkyId = parsedData1.data[0].navigation.relevantFlightParams.skyId;
            var originEntityId = parsedData1.data[0].navigation.relevantFlightParams.entityId;
            
            // Search for destination airport
            var request2 = new XMLHttpRequest();
            request2.open('GET', 'https://sky-scrapper.p.rapidapi.com/api/v1/flights/searchAirport?query=' + searchParams.to);
            request2.setRequestHeader('x-rapidapi-key', '7d81f2c7b6msh3b8b2f1c67cbb36p132371jsna2855f5716bd');
            request2.setRequestHeader('x-rapidapi-host', 'sky-scrapper.p.rapidapi.com');
            
            request2.onload = function() {
                var response2 = request2.response;
                var parsedData2 = JSON.parse(response2);
                console.log("Destination airport response:", parsedData2);
                
                if (parsedData2 && parsedData2.status && parsedData2.data && parsedData2.data.length > 0) {
                    var destSkyId = parsedData2.data[0].navigation.relevantFlightParams.skyId;
                    var destEntityId = parsedData2.data[0].navigation.relevantFlightParams.entityId;
                    
                    // Search for flights
                    var cabinClass = getCabinClass(searchParams.cabin_class);
                    var flightURL = 'https://sky-scrapper.p.rapidapi.com/api/v1/flights/searchFlights?' +
                        'originSkyId=' + originSkyId +
                        '&destinationSkyId=' + destSkyId +
                        '&originEntityId=' + originEntityId +
                        '&destinationEntityId=' + destEntityId +
                        '&date=' + searchParams.depart +
                        '&adults=' + searchParams.adults +
                        '&cabinClass=' + cabinClass +
                        '&currency=USD';
                    
                    if (searchParams.children > 0) flightURL += '&childrens=' + searchParams.children;
                    if (searchParams.infant > 0) flightURL += '&infants=' + searchParams.infant;
                    if (searchParams.return) flightURL += '&returnDate=' + searchParams.return;
                    
                    console.log("Flight search URL:", flightURL);
                    
                    var request3 = new XMLHttpRequest();
                    request3.open('GET', flightURL);
                    request3.setRequestHeader('x-rapidapi-key', '7d81f2c7b6msh3b8b2f1c67cbb36p132371jsna2855f5716bd');
                    request3.setRequestHeader('x-rapidapi-host', 'sky-scrapper.p.rapidapi.com');
                    
                    request3.onload = function() {
                        var response3 = request3.response;
                        var parsedData3 = JSON.parse(response3);
                        console.log("Flight search response:", parsedData3);
                        
                        if (parsedData3 && parsedData3.status && parsedData3.data && parsedData3.data.itineraries && parsedData3.data.itineraries.length > 0) {
                            // Process flights
                            for (var i = 0; i < parsedData3.data.itineraries.length && i < 2; i++) {
                                var itinerary = parsedData3.data.itineraries[i];
                                
                                if (itinerary.legs && itinerary.legs.length > 0) {
                                    var leg = itinerary.legs[0];
                                    var price = itinerary.price.raw;
                                    var duration = leg.durationInMinutes;
                                    
                                    var flight = {
                                        id: 'SKY-' + i,
                                        price: {total: price, currency: 'USD'},
                                        leg: leg,
                                        duration: duration
                                    };
                                    
                                    requestedFlights.push(flight);
                                }
                            }
                            console.log("Using Sky-Scrapper flights:", requestedFlights.length);
                        } else {
                            console.log("No flights found, using mock data");
                            generateMockFlights();
                        }
                        
                        displayFlights();
                    };
                    request3.send();
                    
                } else {
                    console.log("Destination airport not found, using mock data");
                    generateMockFlights();
                }
            };
            request2.send();
            
        } else {
            console.log("Origin airport not found, using mock data");
            generateMockFlights();
        }
    };
    request1.send();
}

function generateMockFlights() {
    var mockPrices = [150, 120, 180];
    var mockAirlines = ['PR', '5J', 'CX'];
    
    for (var i = 0; i < 2; i++) {
        var departTime = new Date(searchParams.depart + 'T06:30:00');
        departTime.setHours(departTime.getHours() + (i * 3));
        
        var arriveTime = new Date(departTime);
        arriveTime.setHours(arriveTime.getHours() + 3);
        
        var flight = {
            id: 'MOCK-' + i,
            price: {total: mockPrices[i], currency: 'USD'},
            leg: {
                segments: [{
                    departure: departTime.toISOString(),
                    arrival: arriveTime.toISOString(),
                    origin: {displayCode: searchParams.from},
                    destination: {displayCode: searchParams.to},
                    marketingCarrier: {name: mockAirlines[i]},
                    flightNumber: '10' + i
                }],
                durationInMinutes: 180
            },
            duration: 180
        };
        
        requestedFlights.push(flight);
    }
    
    displayFlights();
}

function displayFlights() {
    document.getElementById('loadingSpinner').style.display = 'none';
    var container = document.getElementById('flightCards');
    container.innerHTML = '';
    
    if (requestedFlights.length === 0) {
        document.getElementById('noResults').style.display = 'block';
        return;
    }
    
    document.getElementById('flightResults').style.display = 'block';
    document.getElementById('resultsCount').textContent = requestedFlights.length + ' flight(s) found';
    
    // Create header
    var isLive = requestedFlights[0].id.indexOf('SKY') === 0;
    var headerText = 'Available flights for your search';
    if (isLive) {
        headerText = 'Flights matching your search (Live Sky-Scrapper Data)';
    }
    
    var header = document.createElement('div');
    header.className = 'alert alert-success mb-4';
    header.innerHTML = '<i class="bi bi-check-circle me-2"></i><strong>' + headerText + '</strong>';
    container.appendChild(header);
    
    // Create flight cards
    for (var i = 0; i < requestedFlights.length; i++) {
        var flight = requestedFlights[i];
        var leg = flight.leg;
        var firstSeg = leg.segments[0];
        var lastSeg = leg.segments[leg.segments.length - 1];
        var price = flight.price.total;
        var duration = flight.duration;
        var stops = leg.segments.length - 1;
        
        var departTime = new Date(firstSeg.departure);
        var arriveTime = new Date(lastSeg.arrival);
        
        var airlineName = 'Airline';
        if (firstSeg.marketingCarrier) {
            airlineName = firstSeg.marketingCarrier.name;
        }
        
        var card = document.createElement('div');
        card.className = 'card flight-card mb-3 shadow-sm';
        card.innerHTML = 
            '<div class="card-body">' +
                '<div class="row align-items-center">' +
                    '<div class="col-md-8">' +
                        '<div class="d-flex align-items-center mb-3">' +
                            '<span class="badge bg-success me-3">' + airlineName + '</span>' +
                            '<div class="flex-grow-1">' +
                                '<div class="row text-center">' +
                                    '<div class="col-4">' +
                                        '<h5>' + departTime.toLocaleTimeString('en-US', {hour: '2-digit', minute: '2-digit'}) + '</h5>' +
                                        '<small class="text-muted">' + firstSeg.origin.displayCode + '</small>' +
                                    '</div>' +
                                    '<div class="col-4">' +
                                        '<small>' + Math.floor(duration / 60) + 'h ' + (duration % 60) + 'm</small><br>' +
                                        '<i class="bi bi-airplane text-primary"></i><br>' +
                                        '<small>' + (stops === 0 ? 'Direct' : stops + ' stop(s)') + '</small>' +
                                    '</div>' +
                                    '<div class="col-4">' +
                                        '<h5>' + arriveTime.toLocaleTimeString('en-US', {hour: '2-digit', minute: '2-digit'}) + '</h5>' +
                                        '<small class="text-muted">' + lastSeg.destination.displayCode + '</small>' +
                                    '</div>' +
                                '</div>' +
                            '</div>' +
                        '</div>' +
                        '<div class="small text-muted">' +
                            '<i class="bi bi-suitcase-lg me-2"></i>Cabin: ' + searchParams.cabin_class +
                            '<span class="ms-3"><i class="bi bi-people-fill me-2"></i>' + searchParams.adults + ' Adult(s)</span>' +
                        '</div>' +
                    '</div>' +
                    '<div class="col-md-4 text-end">' +
                        '<h4 class="text-primary price" data-base-price="' + price + '">$' + price.toFixed(2) + '</h4>' +
                        '<small class="text-muted d-block mb-2">per person</small>' +
                        '<button class="btn btn-primary w-100" onclick="selectFlight(' + i + ', ' + price + ')">' +
                            '<i class="bi bi-check-lg me-2"></i>Select Flight' +
                        '</button>' +
                    '</div>' +
                '</div>' +
            '</div>';
        
        container.appendChild(card);
    }
    
    if (typeof triggerCurrencyUpdate === 'function') {
        triggerCurrencyUpdate();
    }
}

function getCabinClass(className) {
    var classMap = {
        'Economy': 'economy',
        'Premium Economy': 'premium_economy',
        'Business': 'business',
        'First Class': 'first'
    };
    
    var result = classMap[className];
    if (!result) {
        result = 'economy';
    }
    return result;
}

function selectFlight(index, price) {
    // Store flight data for payment page
    localStorage.setItem('selectedPrice', price);
    localStorage.setItem('selectedFlight', index);
    
    // Also use form method as backup
    document.getElementById('selectedPrice').value = price;
    document.getElementById('selectedFlight').value = index;
    document.getElementById('proceedForm').submit();
}
