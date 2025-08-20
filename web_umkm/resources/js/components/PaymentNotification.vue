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
export default {
    data() {
        return {
            pendingPayments: 0
        }
    },
    mounted() {
        this.fetchPendingPayments();
        this.listenForUpdates();
    },
    methods: {
        fetchPendingPayments() {
            axios.get('/api/admin/pending-payments')
                .then(response => {
                    this.pendingPayments = response.data;
                })
                .catch(error => {
                    console.error('Error fetching pending payments:', error);
                });
        },
        listenForUpdates() {
            window.Echo.channel('admin-orders')
                .listen('NewOrderEvent', (e) => {
                    this.pendingPayments++;
                    console.log('New payment received:', e);
                })
                .error((error) => {
                    console.error('Error in channel:', error);
                });
        }
    }
}
</script>