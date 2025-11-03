const express = require('express');
const app = express();
const cors = require('cors');

app.use(cors());
app.use(express.json());

const restaurants = [
    {
        id: 1,
        name: "Bakso Pak RT",
        lat: -6.200000,
        lng: 106.816666,
        category: "murah",
        rating: 4.5
    },
    {
        id: 2,
        name: "Nasi Goreng Ibu Ani",
        lat: -6.201000,
        lng: 106.817000,
        category: "halal",
        rating: 4.8
    },
    {
        id: 3,
        name: "Vegan Corner",
        lat: -6.202000,
        lng: 106.818000,
        category: "vegan",
        rating: 4.9
    }
];

// endpoint semua restoran
app.get('/restaurants', (req, res) => {
    res.json(restaurants);
});

app.listen(3000, () => {
    console.log('Server running on http://localhost:3000/restaurants');
});
