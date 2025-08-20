<template>
  <div class="order-notification">
    <div class="notification-badge" v-if="newOrders.length > 0">
      {{ newOrders.length }}
    </div>
    <div class="notification-list" v-if="showNotifications">
      <div v-for="order in newOrders" :key="order.id" class="notification-item">
        <div class="notification-content">
          <span class="customer-name">{{ order.customer_name }}</span>
          <span class="total-amount">Rp {{ order.total_amount }}</span>
          <span class="created-at">{{ order.created_at }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Pusher from 'pusher-js';

export default {
  data() {
    return {
      newOrders: [],
      showNotifications: false,
    };
  },
  mounted() {
    this.initPusher();
  },
  methods: {
    initPusher() {
      console.log('Initializing Pusher...');
      
      // Pastikan Anda mengganti app key dengan yang sesuai
      Pusher.logToConsole = true;
      const pusher = new Pusher('YOUR_PUSHER_APP_KEY', {
        cluster: 'ap1',
        encrypted: true,
      });

      console.log('Pusher initialized');
      
      const channel = pusher.subscribe('admin-orders');
      console.log('Subscribed to admin-orders channel');
      
      channel.bind('App\\Events\\NewOrderEvent', (data) => {
        console.log('Received new order notification:', data);
        this.newOrders.unshift(data);
        this.showNotifications = true;
        
        // Tutup notifikasi setelah 5 detik
        setTimeout(() => {
          this.showNotifications = false;
        }, 5000);
      });
    },
  },
};
</script>

<style scoped>
.order-notification {
  position: relative;
}

.notification-badge {
  position: absolute;
  top: -5px;
  right: -5px;
  background-color: #ff4444;
  color: white;
  border-radius: 50%;
  padding: 2px 6px;
  font-size: 12px;
}

.notification-list {
  position: absolute;
  top: 100%;
  right: 0;
  background: white;
  border: 1px solid #ddd;
  border-radius: 4px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  width: 300px;
  z-index: 1000;
}

.notification-item {
  padding: 10px;
  border-bottom: 1px solid #eee;
}

.notification-content {
  display: flex;
  flex-direction: column;
}

.customer-name {
  font-weight: bold;
}

.total-amount {
  color: #2ecc71;
}

.created-at {
  font-size: 12px;
  color: #666;
}
</style>
