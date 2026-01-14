
require('dotenv').config();
const express = require('express');
const port = process.env.PORT || 3000;
const http = require('http');
const socketIo = require('socket.io');
const cors = require('cors');
const axios = require('axios');

// RUN SERVER WITH CUSTOM PORT
const app = express();
app.use(cors());
const server = http.createServer(app);
const io = socketIo(server, {
    cors: {
        origin: '*',
    }
});


io.on('connection', (socket) => {
    // Fetch data from API every second and emit to client
    const fetchData = async () => {
        try {
            const url = process.env.API_URL || 'http://127.0.0.1:8000';
            console.log('Fetching data from:', url);
            const response = await axios.get(url + '/rig-position');
            const data = response.data;
            console.log('Emitting data:', data);
            socket.emit('locationUpdate', data);
        } catch (error) {
            console.error('Error fetching data:', error);
        }
    };

    fetchData();
    const intervalId = setInterval(fetchData, 5000);

    socket.on('disconnect', () => {
        clearInterval(intervalId);
        console.log('Client disconnected');
    });
});

server.listen(port, '0.0.0.0', () => {
    console.log(`Server running on port ${port}`);
});

// app.get('/', (req, res) => {
//     res.send('Hello World');
// });