<body>
    <h2>Ngemapp 🍜</h2>
    <input type="text" id="search" placeholder="Cari makanan/restoran">
    <select id="category">
        <option value="">Semua</option>
        <option value="murah">Murah</option>
        <option value="halal">Halal</option>
        <option value="vegan">Vegan</option>
        <option value="pedas">Pedas</option>
    </select>
    <button onclick="applyFilter()">Filter</button>

    <div id="map"></div>
    <div id="list"></div>

    <script>
        let map, userLat, userLng, allRestaurants = [], markers = [];

        function initMap() {
            map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: -6.200000, lng: 106.816666 },
                zoom: 15,
            });

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(pos => {
                    userLat = pos.coords.latitude;
                    userLng = pos.coords.longitude;

                    new google.maps.Marker({
                        position: { lat: userLat, lng: userLng },
                        map: map,
                        title: "Lokasi Kamu",
                        icon: "http://maps.google.com/mapfiles/ms/icons/blue-dot.png"
                    });

                    map.setCenter({ lat: userLat, lng: userLng });
                    loadRestaurants();
                });
            } else {
                loadRestaurants();
            }
        }

        function loadRestaurants() {
            fetch(`http://localhost:3000/restaurants`)
                .then(res => res.json())
                .then(data => {
                    allRestaurants = data.map(r => {
                        const distance = getDistanceFromLatLonInKm(userLat||-6.2, userLng||106.816666, r.lat, r.lng);
                        return {...r, distance};
                    });
                    renderList(allRestaurants);
                });
        }

        function renderList(data) {
            clearMarkers();
            const listDiv = document.getElementById('list');
            listDiv.innerHTML = "<h3>Rekomendasi Kuliner:</h3>";

            // sort by distance + rating
            data.sort((a,b) => {
                if(a.distance === b.distance) return b.rating - a.rating;
                return a.distance - b.distance;
            });

            data.forEach(r => {
                const marker = new google.maps.Marker({
                    position: { lat: r.lat, lng: r.lng },
                    map: map,
                    title: `${r.name} (Rating: ${r.rating})`
                });
                markers.push(marker);

                listDiv.innerHTML += `
                    <p>
                        ${r.name} - ${r.category} - Rating: ${r.rating} - Jarak: ${r.distance.toFixed(2)} km
                        <br>
                        <button onclick="openRoute(${r.lat},${r.lng})">Rute ke sini</button>
                    </p>`;
            });
        }

        function applyFilter() {
            const keyword = document.getElementById('search').value.toLowerCase();
            const category = document.getElementById('category').value;

            const filtered = allRestaurants.filter(r => {
                const matchKeyword = r.name.toLowerCase().includes(keyword);
                const matchCategory = category === "" || r.category === category;
                return matchKeyword && matchCategory;
            });
            renderList(filtered);
        }

        function openRoute(lat, lng) {
            const url = `https://www.google.com/maps/dir/?api=1&origin=${userLat},${userLng}&destination=${lat},${lng}&travelmode=driving`;
            window.open(url, "_blank");
        }

        function clearMarkers() {
            markers.forEach(m => m.setMap(null));
            markers = [];
        }

        function getDistanceFromLatLonInKm(lat1, lon1, lat2, lon2) {
            const R = 6371;
            const dLat = deg2rad(lat2-lat1);
            const dLon = deg2rad(lon2-lon1);
            const a = Math.sin(dLat/2)*Math.sin(dLat/2) +
                      Math.cos(deg2rad(lat1))*Math.cos(deg2rad(lat2)) *
                      Math.sin(dLon/2)*Math.sin(dLon/2);
            const c = 2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));
            return R*c;
        }

        function deg2rad(deg) { return deg*(Math.PI/180); }
    </script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyDtU5-tgMkhu0BzaObXWfYt0FStSIscnAI&callback=initMap" async defer></script>
</body>
