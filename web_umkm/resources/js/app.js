import './bootstrap';

// Inisialisasi Echo
import Echo from 'laravel-echo';
window.Pusher = require('pusher-js');

window.Echo = new Echo({
    broadcaster: 'pusher',
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true,
    enabledTransports: ['ws', 'wss'],
    authEndpoint: '/broadcasting/auth',
    auth: {
        headers: {
            'X-CSRF-TOKEN': document.head.querySelector('meta[name="csrf-token"]').content
        }
    }
});

// Tambahkan logging
window.Echo.connector.pusher.connection.bind('connected', () => {
    console.log('Pusher connected:', window.Echo.connector.pusher.connection.socket_id);
});

window.Echo.connector.pusher.connection.bind('error', (error) => {
    console.error('Pusher error:', error);
});

window.Echo.channel('orders')
    .listen('OrderCreated', (e) => {
        alert('Pesanan baru masuk: ' + e.order.id);
        // Atau update UI sesuai kebutuhan
    });