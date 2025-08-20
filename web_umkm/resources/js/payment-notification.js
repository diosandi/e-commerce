document.addEventListener('DOMContentLoaded', function() {
    // Inisialisasi Echo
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

    // Fungsi untuk menampilkan notifikasi
    function showNotification(count) {
        const notificationContainer = document.querySelector('.payment-notification-container');
        if (!notificationContainer) return;

        if (count > 0) {
            notificationContainer.style.display = 'block';
            const pendingCount = notificationContainer.querySelector('.pending-count');
            if (pendingCount) {
                pendingCount.textContent = count;
            }
        } else {
            notificationContainer.style.display = 'none';
        }
    }

    // Mengambil jumlah pending payments awal
    function fetchPendingPayments() {
        axios.get('/api/admin/pending-payments')
            .then(response => {
                showNotification(response.data);
            })
            .catch(error => {
                console.error('Error fetching pending payments:', error);
            });
    }

    // Mendengarkan event baru
    window.Echo.channel('admin-orders')
        .listen('NewOrderEvent', (e) => {
            console.log('New order received:', e);
            // Update jumlah pending payments
            showNotification(e.pending_count);
        })
        .error((error) => {
            console.error('Error in channel:', error);
        });

    // Memanggil fungsi untuk mengambil data awal
    fetchPendingPayments();

    // Refresh data setiap 30 detik
    setInterval(fetchPendingPayments, 30000);
});
