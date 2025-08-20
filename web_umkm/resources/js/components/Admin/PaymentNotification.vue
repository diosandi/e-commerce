<template>
    <div v-if="pendingPayments > 0" class="col-12">
        <div class="alert alert-warning d-flex align-items-center" role="alert">
            <i class="mdi mdi-alert me-2 fs-4"></i>
            <div>
                <strong>Perhatian!</strong> Ada <b>{{ pendingPayments }}</b> transaksi yang menunggu verifikasi pembayaran.
                <a href="{{ route('admin.payments.index') }}" class="alert-link ms-2">Verifikasi sekarang</a>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    data() {
        return {
            pendingPayments: 0
        }
    },
    mounted() {
        console.log('PaymentNotification component mounted');
        this.fetchPendingPayments();
        this.listenForUpdates();
    },
    methods: {
        fetchPendingPayments() {
            console.log('Fetching pending payments...');
            axios.get('/api/admin/pending-payments')
                .then(response => {
                    console.log('Pending payments fetched:', response.data);
                    this.pendingPayments = response.data;
                })
                .catch(error => {
                    console.error('Error fetching pending payments:', error);
                });
        },
        listenForUpdates() {
            console.log('Listening for updates...');
            window.Echo.channel('admin-orders')
                .listen('NewOrderEvent', (e) => {
                    console.log('New order received:', e);
                    this.pendingPayments++;
                })
                .error((error) => {
                    console.error('Error in channel:', error);
                });
        }
    }
}
</script>
