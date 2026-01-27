window.map = undefined;

let markers = [];
let geocoder;
let infowindow;

// Initialize and add the map
function initMap() {
  // The location of Bucharest
  const Bucharest = { lat: 44.5, lng: 26.083333 };
  // The initialized map is centered at Bucharest
  initMap2();
  let optionsInitMap = {
    zoom: 7,
    center: new google.maps.LatLng(Bucharest.lat, Bucharest.lng)
  }

  window.map = new google.maps.Map(document.getElementById("map_tuts"), optionsInitMap);

  geocoder = new google.maps.Geocoder();
  infowindow = new google.maps.InfoWindow();

  window.map.addListener('click', function(e) {
    placeMarkers(e, geocoder, window.map, infowindow);
  });
}

 function initMap2(){
    map2 = new google.maps.Map(document.getElementById("map-din"), {
      center: new google.maps.LatLng(45.784611, 24.377160),
      zoom: 7,
      mapTypeId: google.maps.MapTypeId.ROADMAP
    });
  }

function placeMarkers(e, geocoder, map, infowindow, selectedLocation = false) {
  let markerOnMap;

  if (!selectedLocation) {
    markerCoords = { lat: e.latLng.toJSON().lat, lng: e.latLng.toJSON().lng };
  } else {
    markerCoords = { lat: e.lat, lng: e.long };
  }


  geocoder.geocode({ location: markerCoords }).then((response) => {
    if (response.results[0]) {

      let nrMarkers = markers.length;

      if (nrMarkers) {

        for (let i = 0; i < nrMarkers; i++) {
          markers[i].setMap(null);
        }

      }

      markerOnMap = new google.maps.Marker({
        position: markerCoords
      })

      markerOnMap.setMap(window.map);

      markerOnMap.addListener('click', (e) => {
        markerOnMap.setMap(null);
        window.map.setZoom(7);
      });

      markers.push(markerOnMap);

      infowindow.setContent(response.results[0].address_components[1].long_name);
      infowindow.open(window.map, markerOnMap);

      let coordsContainer = document.getElementById('gps-label');
      let lat;
      let long;

      if (!selectedLocation) {
        lat = e.latLng.toJSON().lat.toFixed(4);
        long = e.latLng.toJSON().lng.toFixed(4);
      } else {
        lat = e.lat.toFixed(4);
        long = e.long.toFixed(4);
      }

      coordsContainer.innerHTML = 'Coordonate GPS, Latitudine: ' + lat + ' N, Longitudine: ' + long + ' E';

      coordsContainer.setAttribute('data-exact-location', response.results[0].address_components[1].long_name);
      coordsContainer.setAttribute('data-exact-location-coord', lat + ',' + long);

    } else {
      window.alert("No results found");
    }}).catch((e) => window.alert("Geocoder failed due to: " + e));
}
