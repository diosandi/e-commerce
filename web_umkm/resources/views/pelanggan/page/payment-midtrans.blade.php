@extends('pelanggan.layout.index')

@section('content')
<div class="container mt-5">
    <h4 class="mb-4">Pembayaran</h4>

    <div class="row">
        <!-- Left Panel - Payment Methods -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                    <h5 class="mb-0" style="color: #AD1457; font-weight: 700;">
                        <i class="mdi mdi-credit-card-outline me-2"></i>Pembayaran Online
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3 p-3 border rounded">
                        <img src="{{ asset('logo/midtrans-logo-png_seeklogo-306623.png') }}" alt="Midtrans" style="height: 50px;" class="me-3">
                        <div>
                            <h6 class="mb-1">Pembayaran Aman</h6>
                            <small class="text-muted">Mendukung berbagai metode pembayaran</small>
                        </div>
                    </div>

                    <div class="row text-center mb-4">
                        <div class="col-6 mb-3">
                            <div class="p-3 border rounded payment-method-card" style="border-color: rgba(233, 30, 99, 0.3) !important; transition: all 0.3s ease; cursor: pointer;">
                                <i class="mdi mdi-credit-card fa-2x mb-2" style="color: #AD1457;"></i>
                                <div><small style="color: #AD1457; font-weight: 500;">Credit Card</small></div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="p-3 border rounded payment-method-card" style="border-color: rgba(233, 30, 99, 0.3) !important; transition: all 0.3s ease; cursor: pointer;">
                                <i class="mdi mdi-bank fa-2x mb-2" style="color: #AD1457;"></i>
                                <div><small style="color: #AD1457; font-weight: 500;">Bank Transfer</small></div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="p-3 border rounded payment-method-card" style="border-color: rgba(233, 30, 99, 0.3) !important; transition: all 0.3s ease; cursor: pointer;">
                                <i class="mdi mdi-cellphone fa-2x mb-2" style="color: #AD1457;"></i>
                                <div><small style="color: #AD1457; font-weight: 500;">E-Wallet</small></div>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="p-3 border rounded payment-method-card" style="border-color: rgba(233, 30, 99, 0.3) !important; transition: all 0.3s ease; cursor: pointer;">
                                <i class="mdi mdi-store fa-2x mb-2" style="color: #AD1457;"></i>
                                <div><small style="color: #AD1457; font-weight: 500;">Convenience Store</small></div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <button id="pay-button" class="btn btn-primary btn-lg w-100 mb-3" type="button">
                            <i class="mdi mdi-window-maximize me-2"></i>
                            Bayar Sekarang
                        </button>

                        <!-- Info about automatic checking -->
                        <div class="alert mb-3" style="background: linear-gradient(135deg, #fce4ec 0%, #f8bbd9 100%); border: 1px solid #f8bbd9; color: #e91e63;">
                            <i class="mdi mdi-information me-2"></i>
                            <strong>Tips:</strong> Setelah melakukan pembayaran di aplikasi bank/e-wallet, sistem akan otomatis mengecek status pembayaran Anda. Anda juga bisa mengklik tombol "Cek Status Pembayaran" untuk mengecek secara manual.
                            <hr class="my-2" style="border-color: #f48fb1;">
                            <small>
                                <strong>Credit Card Test:</strong> Gunakan nomor <code style="background: #fff; color: #e91e63; padding: 2px 4px; border-radius: 3px;">4811 1111 1111 1114</code> untuk testing.
                            </small>
                        </div>

                        <!-- Help notification for Midtrans popup issues -->
                        <div class="alert alert-warning mb-3" id="payment-help" style="display: none;">
                            <h6><i class="mdi mdi-alert-circle me-1"></i> Bantuan Pembayaran</h6>
                            <p class="mb-2">Jika tombol "Check Status" di popup Midtrans tidak berfungsi:</p>
                            <ol class="text-start mb-2">
                                <li>Lakukan pembayaran sesuai instruksi di popup</li>
                                <li>Tutup popup Midtrans</li>
                                <li>Sistem akan otomatis mengecek status pembayaran</li>
                                <li>Atau klik tombol "Sudah Bayar?" jika diperlukan</li>
                            </ol>
                        </div>

                        <!-- Emergency Payment Simulation (for testing when Midtrans API is down) -->
                        <div class="alert alert-secondary mb-3" id="emergency-payment" style="display: none;">
                            <h6><i class="mdi mdi-wrench me-1"></i> Mode Testing</h6>
                            <p class="mb-2 small">Jika popup pembayaran tidak berfungsi, gunakan simulasi untuk testing:</p>
                            <button type="button" class="btn btn-sm me-2" onclick="simulatePaymentSuccess()" style="background: linear-gradient(135deg, #4caf50 0%, #388e3c 100%); color: white; border: none; font-weight: 500;">
                                <i class="mdi mdi-check-circle me-1"></i> Simulasi Pembayaran Berhasil
                            </button>
                            <button type="button" class="btn btn-sm me-2" onclick="checkPaymentStatusManual()" style="background: linear-gradient(135deg, #f8bbd9 0%, #f48fb1 100%); color: white; border: none; font-weight: 500;">
                                <i class="mdi mdi-refresh me-1"></i> Cek Status Manual
                            </button>
                            <button type="button" class="btn btn-sm" onclick="simulatePaymentPending()" style="background: linear-gradient(135deg, #ff9800 0%, #f57c00 100%); color: white; border: none; font-weight: 500;">
                                <i class="mdi mdi-clock me-1"></i> Simulasi Pembayaran Pending
                            </button>
                        </div>

                        <small class="text-muted d-block">
                            <i class="mdi mdi-shield-check me-1"></i>
                            Pembayaran dilindungi dengan Enkripsi SSL
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Panel - Order Summary -->
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header" style="background: linear-gradient(135deg, #FCE4EC 0%, #F8BBD9 100%); border-radius: 15px 15px 0 0; border: none; padding: 20px 25px;">
                    <h5 class="mb-0" style="color: #AD1457; font-weight: 700;">
                        <i class="mdi mdi-receipt me-2"></i>Ringkasan Pesanan
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Kode Pesanan:</span>
                            <strong>{{ $order->kode_transaksi }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Nama Penerima:</span>
                            <span>{{ $order->nama_customer }}</span>
                        </div>
                    </div>

                    <hr>

                    <!-- Product Details Section -->
                    <div class="mb-3">
                        <h6 class="mb-3" style="color: #AD1457; font-weight: 600;">
                            <i class="mdi mdi-package-variant me-2"></i>Detail Produk
                        </h6>
                        @foreach($order->items as $item)
                        <div class="d-flex mb-3 p-3" style="background: #f8f9fa; border-radius: 10px; border: 1px solid #e9ecef; min-height: 80px;">
                            <!-- Product Image -->
                            <div class="me-3 d-flex align-items-center">
                                @if($item->variation && $item->variation->foto)
                                    <img src="{{ asset('storage/product/'.$item->variation->foto) }}"
                                         alt="{{ $item->product->nama_produk }}"
                                         style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px; border: 2px solid #e9ecef;">
                                @else
                                    <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-radius: 8px; display: flex; align-items: center; justify-content: center; border: 2px solid #e9ecef;">
                                        <i class="mdi mdi-image text-muted" style="font-size: 24px;"></i>
                                    </div>
                                @endif
                            </div>

                            <!-- Product Info - Positioned slightly lower -->
                            <div class="flex-grow-1 d-flex align-items-center">
                                <div style="margin-top: 8px;">
                                    <h6 class="mb-1" style="font-size: 14px; font-weight: 600; color: #333;">
                                        {{ $item->product->nama_produk }}
                                    </h6>
                                    <div class="small text-muted mb-1">
                                        @if($item->variation)
                                            Warna: {{ $item->variation->warna }}
                                        @endif
                                    </div>
                                    <span class="small text-muted">Qty: {{ $item->qty }}</span>
                                </div>
                            </div>

                            @php
                                $harga = $item->harga;
                                $diskon = $item->variation ? $item->variation->discount : 0;
                                $hargaSetelahDiskon = $diskon > 0 ? $harga - ($harga * $diskon / 100) : $harga;
                                $totalHargaAsli = $harga * $item->qty;
                                $totalHargaDiskon = $hargaSetelahDiskon * $item->qty;
                            @endphp

                            <!-- Price Section - Positioned slightly higher -->
                            <div class="d-flex align-items-center">
                                <div class="text-end" style="min-width: 120px; margin-top: -8px;">
                                    @if($diskon > 0)
                                        <!-- Harga asli dicoret -->
                                        <div class="small text-muted mb-1" style="text-decoration: line-through; font-size: 11px; line-height: 1.2;">
                                            Rp {{ number_format($totalHargaAsli, 0, ',', '.') }}
                                        </div>
                                        <!-- Badge diskon -->
                                        <div class="mb-1">
                                            <span class="badge bg-danger" style="font-size: 9px; padding: 2px 6px; line-height: 1;">{{ $diskon }}% OFF</span>
                                        </div>
                                        <!-- Harga setelah diskon -->
                                        <div class="fw-bold" style="color: #AD1457; font-size: 14px; line-height: 1.2;">
                                            Rp {{ number_format($totalHargaDiskon, 0, ',', '.') }}
                                        </div>
                                    @else
                                        <!-- Harga normal tanpa diskon -->
                                        <div class="fw-bold" style="color: #AD1457; font-size: 14px;">
                                            Rp {{ number_format($totalHargaAsli, 0, ',', '.') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <hr>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal ({{ $order->total_qty }} item):</span>
                            <span>Rp {{ number_format($order->total_harga - $order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Ongkos Kirim:</span>
                            <span>Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Pajak:</span>
                            <span>Rp {{ number_format($tax, 0, ',', '.') }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total:</strong>
                            <strong style="color: #e91e63; font-size: 1.3rem; font-weight: 700;">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Payment Cancelled Modal -->
<div class="modal fade" id="paymentCancelledModal" tabindex="-1" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body text-center p-4">
                <div class="mb-3">
                    <i class="mdi mdi-help-circle fa-3x text-muted"></i>
                </div>
                <h5>Pembayaran Dibatalkan</h5>
                <p class="text-muted">Anda menutup jendela pembayaran. Apakah ingin mencoba lagi?</p>
                <div class="d-flex gap-2 justify-content-center">
                    <button type="button" class="btn btn-primary" id="retry-payment-btn">Coba Lagi</button>
                    <button type="button" class="btn btn-success" onclick="simulatePaymentForTesting()">Sudah Bayar?</button>
                    <button type="button" class="btn btn-secondary" id="back-to-transaction-btn">Kembali ke Transaksi</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.clientKey') }}"></script>
<script>
$(document).ready(function() {
    console.log('=== PAYMENT PAGE LOADED ===');
    console.log('jQuery version:', $.fn.jquery);
    console.log('Snap token:', '{{ $snapToken }}');
    console.log('Client key:', '{{ config('midtrans.clientKey') }}');

    // Wait for Snap to load
    function waitForSnap() {
        if (typeof snap !== 'undefined') {
            console.log('Snap loaded successfully');
            console.log('Snap object:', snap);
            initializePayment();
        } else {
            console.log('Waiting for Snap to load...');
            console.log('Current snap status:', typeof snap);
            setTimeout(waitForSnap, 500);
        }
    }

    function initializePayment() {
        console.log('Initializing payment...');

        // Check elements
        const $payButton = $('#pay-button');
        console.log('Pay button found:', $payButton.length > 0);

        if ($payButton.length === 0) {
            console.error('Pay button not found!');
            alert('Tombol pembayaran tidak ditemukan. Silakan refresh halaman.');
            return;
        }

        // Remove any existing event handlers
        $payButton.off('click');

        // Add click event
        $payButton.on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('=== PAY BUTTON CLICKED ===');
            triggerPayment();
        });

        // Test button
        $('#test-button').on('click', function(e) {
            e.preventDefault();
            console.log('=== TEST BUTTON CLICKED ===');
            alert('Test button works! Triggering payment...');
            triggerPayment();
        });

        // Modal buttons
        $('#retry-payment-btn').on('click', function() {
            console.log('Retry payment clicked');
            $('#paymentCancelledModal').modal('hide');
            triggerPayment();
        });

        $('#back-to-transaction-btn').on('click', function() {
            console.log('Back to transaction clicked');
            window.location.href = '{{ route("transaksi.index") }}';
        });

        // Check status button
        $('#check-status-button').on('click', function() {
            console.log('Check status clicked');
            checkPaymentStatus();
        });

        console.log('Payment initialization complete');
    }

    // Start waiting for Snap
    waitForSnap();

    // Show emergency payment options after 10 seconds if Snap doesn't load
    setTimeout(function() {
        if (typeof snap === 'undefined') {
            console.log('Snap failed to load after 10 seconds, showing emergency options');
            $('#emergency-payment').fadeIn();
        }
    }, 10000);

    // Add visibility change listener to detect when user returns to tab
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            // User returned to tab, check if we should poll for payment status
            console.log('User returned to tab');

            // Only start polling if no polling is currently active and we're on payment page
            if (!pollingInterval && window.location.pathname.includes('/midtrans/payment/')) {
                console.log('Starting payment status check on tab focus');
                checkPaymentStatusSilently();
            }
        }
    });

    function triggerPayment() {
        console.log('=== TRIGGER PAYMENT ===');

        const token = '{{ $snapToken }}';
        console.log('Token:', token);

        if (!token) {
            alert('Token pembayaran tidak valid');
            return;
        }

        // Set loading state
        const $payButton = $('#pay-button');
        $payButton.html('<i class="mdi mdi-loading mdi-spin me-2"></i>Memuat...');
        $payButton.prop('disabled', true);

        try {
            // Show help notification after popup opens
            setTimeout(function() {
                $('#payment-help').fadeIn();
            }, 2000);

            snap.pay(token, {
                onSuccess: function(result) {
                    console.log('=== PAYMENT SUCCESS CALLBACK ===');
                    console.log('Payment success result:', result);

                    // Mark that payment was updated from callback
                    paymentUpdatedFromCallback = true;

                    // Stop any ongoing polling
                    stopPaymentStatusPolling();

                    // Show immediate success notification
                    showSuccessNotification('Pembayaran berhasil! Memproses...');

                    // Update payment details and redirect
                    updatePaymentDetails(result, 'success');
                },
                onPending: function(result) {
                    console.log('Payment pending:', result);

                    // Show pending notification
                    showPendingNotification('Pembayaran tertunda. Silakan selesaikan pembayaran...');

                    // Update payment details
                    updatePaymentDetails(result, 'pending');
                },
                onError: function(result) {
                    console.log('Payment error:', result);
                    resetButton();

                    // Show more detailed error message
                    let errorMessage = 'Terjadi kesalahan saat memproses pembayaran';
                    if (result.status_message) {
                        errorMessage = result.status_message;
                    } else if (result.message) {
                        errorMessage = result.message;
                    }

                    // Show user-friendly error message
                    showAlert('error', 'Pembayaran gagal: ' + errorMessage);

                    // Show emergency payment options for testing
                    $('#emergency-payment').fadeIn();
                },
                onClose: function() {
                    console.log('Payment popup closed');
                    resetButton();

                    // Only start polling if payment wasn't already updated from callback
                    if (!paymentUpdatedFromCallback) {
                        showPollingNotification('Mengecek status pembayaran Anda. Jika sudah melakukan pembayaran, harap tunggu...');
                        startPaymentStatusPolling();
                    } else {
                        console.log('Payment already processed from callback, skipping polling');
                    }
                }
            });
        } catch (error) {
            console.error('Error:', error);
            resetButton();
            alert('Terjadi kesalahan: ' + error.message);

            // Show emergency payment options
            $('#emergency-payment').fadeIn();
        }
    }

    function resetButton() {
        const $payButton = $('#pay-button');
        $payButton.html('<i class="mdi mdi-window-maximize me-2"></i>Bayar Sekarang');
        $payButton.prop('disabled', false);
    }

    function updatePaymentDetails(result, status) {
        console.log('=== UPDATE PAYMENT DETAILS ===');
        console.log('Result:', result);
        console.log('Status:', status);

        // Extract bank information based on payment type
        let bankName = null;

        // For bank transfer with VA numbers
        if (result.va_numbers && result.va_numbers.length > 0) {
            bankName = result.va_numbers[0].bank;
        }
        // For other payment types, use payment_type as bank identifier
        else if (result.payment_type) {
            const paymentTypeToBankMap = {
                // Credit Card
                'credit_card': 'credit_card',

                // Virtual Account / Bank Transfer
                'bank_transfer': 'bank_transfer',
                'echannel': 'mandiri',          // Mandiri VA
                'bca_va': 'bca',                // BCA VA
                'cimb_va': 'cimb',              // CIMB VA
                'danamon_va': 'danamon',        // Danamon VA
                'permata': 'permata',           // Permata VA
                'bni_va': 'bni',                // BNI VA
                'bri_va': 'bri',                // BRI VA
                'other_va': 'other',            // Other VA

                // Convenience Store
                'cstore': 'convenience_store',   // Indomaret

                // E-Wallet
                'gopay': 'gopay',               // GOPAY
                'shopeepay': 'shopeepay',       // ShopeePay
                'dana': 'dana',                 // DANA
                'linkaja': 'linkaja',           // LinkAja
                'ovo': 'ovo',                   // OVO

                // QRIS
                'qris': 'qris',                 // Other QRIS

                // Installment
                'akulaku': 'akulaku'            // Akulaku
            };
            bankName = paymentTypeToBankMap[result.payment_type] || result.payment_type;
        }

        console.log('Extracted bank name:', bankName);

        $.ajax({
            url: '{{ route("midtrans.update-payment-details", $order->id) }}',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            data: {
                transaction_id: result.transaction_id,
                payment_type: result.payment_type,
                payment_status: status,
                transaction_status: result.transaction_status || status, // Add transaction_status
                transaction_time: result.transaction_time,
                status_code: result.status_code,
                status_message: result.status_message,
                fraud_status: result.fraud_status,
                bank: bankName,
                midtrans_response: result
            },
            success: function(data) {
                console.log('Payment update response:', data);
                resetButton();

                if (data.success) {
                    console.log('Payment update successful, redirecting...');

                    // Mark that payment was updated from callback
                    paymentUpdatedFromCallback = true;

                    // Stop any ongoing polling since we have the result
                    stopPaymentStatusPolling();

                    // Show appropriate notification and redirect
                    if (status === 'success') {
                        showSuccessNotification('Pembayaran berhasil! Anda akan diarahkan ke halaman transaksi...');

                        setTimeout(function() {
                            window.location.href = '{{ route("transaksi.index") }}?success=1';
                        }, 1500);
                    } else if (status === 'pending') {
                        showPendingNotification('Pembayaran tertunda. Anda akan diarahkan ke halaman transaksi...');

                        setTimeout(function() {
                            window.location.href = '{{ route("transaksi.index") }}?pending=1';
                        }, 1500);
                    } else {
                        setTimeout(function() {
                            window.location.href = '{{ route("transaksi.index") }}';
                        }, 1000);
                    }
                } else {
                    console.error('Payment update failed:', data.message);
                    alert('Gagal memperbarui status pembayaran: ' + (data.message || 'Unknown error'));

                    // Fallback redirect even if update failed
                    if (status === 'success') {
                        setTimeout(function() {
                            window.location.href = '{{ route("transaksi.index") }}?success=1';
                        }, 2000);
                    }
                }
            },
            error: function(xhr, status, error) {
                console.error('AJAX error:', xhr.responseText);
                resetButton();

                let errorMessage = 'Terjadi kesalahan saat memperbarui status pembayaran';
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.message) {
                        errorMessage += ': ' + response.message;
                    }
                } catch (e) {
                    errorMessage += ': ' + error;
                }

                alert(errorMessage);

                // Fallback redirect even if AJAX failed
                if (status === 'success') {
                    setTimeout(function() {
                        window.location.href = '{{ route("transaksi.index") }}?success=1';
                    }, 2000);
                }
            }
        });
    }

    // Variables for payment status polling
    let pollingInterval = null;
    let pollingAttempts = 0;
    const maxPollingAttempts = 20; // Poll for 2 minutes (6 seconds * 20 = 120 seconds)
    let consecutiveErrors = 0;
    const maxConsecutiveErrors = 3; // Reduced since API is having issues
    let paymentUpdatedFromCallback = false; // Track if payment was updated from callback

    // Alert function
    function showAlert(type, message) {
        const alertClass = type === 'error' ? 'alert-danger' :
                          type === 'success' ? 'alert-success' :
                          type === 'warning' ? 'alert-warning' : 'alert-info';

        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;

        // Remove existing alerts
        $('.alert').remove();

        // Add new alert at top of page
        $('body').prepend(alertHtml);

        // Auto dismiss after 5 seconds
        setTimeout(() => {
            $('.alert').fadeOut();
        }, 5000);
    }

    // Function to start polling payment status after popup is closed
    function startPaymentStatusPolling() {
        console.log('=== STARTING PAYMENT STATUS POLLING ===');

        // Clear any existing polling
        if (pollingInterval) {
            clearInterval(pollingInterval);
        }

        pollingAttempts = 0;

        // Show notification to user
        showPollingNotification();

        // Start polling every 6 seconds
        pollingInterval = setInterval(function() {
            // Stop polling if payment was already updated from callback
            if (paymentUpdatedFromCallback) {
                console.log('Payment already updated from callback, stopping polling');
                stopPaymentStatusPolling();
                return;
            }

            pollingAttempts++;
            console.log(`Polling attempt ${pollingAttempts}/${maxPollingAttempts}`);

            checkPaymentStatusSilently();

            // Stop polling after max attempts
            if (pollingAttempts >= maxPollingAttempts) {
                stopPaymentStatusPolling();
            }
        }, 6000); // Check every 6 seconds
    }

    // Function to stop polling
    function stopPaymentStatusPolling() {
        console.log('=== STOPPING PAYMENT STATUS POLLING ===');

        if (pollingInterval) {
            clearInterval(pollingInterval);
            pollingInterval = null;
        }

        hidePollingNotification();
    }

    // Function to show polling notification
    function showPollingNotification(customMessage = null) {
        // Remove existing notification if any
        $('.polling-notification').remove();

        const message = customMessage || 'Sistem sedang mengecek status pembayaran Anda...';

        const notification = `
            <div class="alert alert-info polling-notification" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                <div class="d-flex align-items-center">
                    <i class="mdi mdi-loading mdi-spin me-2"></i>
                    <div>
                        <strong>Mengecek Status Pembayaran</strong><br>
                        <small>${message}</small>
                    </div>
                    <button type="button" class="btn-close ms-auto" onclick="stopPaymentStatusPolling()"></button>
                </div>
            </div>
        `;

        $('body').append(notification);
    }

    // Function to hide polling notification
    function hidePollingNotification() {
        $('.polling-notification').fadeOut(300, function() {
            $(this).remove();
        });
    }

    // Function to show success notification
    function showSuccessNotification(message) {
        // Remove existing notification if any
        $('.polling-notification').remove();

        const notification = `
            <div class="alert alert-success polling-notification" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                <div class="d-flex align-items-center">
                    <i class="mdi mdi-check-circle text-success me-2" style="font-size: 1.5rem;"></i>
                    <div>
                        <strong>Pembayaran Berhasil!</strong><br>
                        <small>${message}</small>
                    </div>
                </div>
            </div>
        `;

        $('body').append(notification);
    }

    // Function to show pending notification
    function showPendingNotification(message) {
        // Remove existing notification if any
        $('.polling-notification').remove();

        const notification = `
            <div class="alert alert-warning polling-notification" style="position: fixed; top: 20px; right: 20px; z-index: 9999; min-width: 300px;">
                <div class="d-flex align-items-center">
                    <i class="mdi mdi-clock text-warning me-2" style="font-size: 1.5rem;"></i>
                    <div>
                        <strong>Pembayaran Tertunda</strong><br>
                        <small>${message}</small>
                    </div>
                </div>
            </div>
        `;

        $('body').append(notification);
    }

    // Function to simulate payment when API is down (fallback)
    function simulatePaymentForTesting() {
        const message = `INSTRUKSI PEMBAYARAN:

1. Jika Anda sudah melakukan transfer ke nomor rekening virtual yang ditampilkan di popup Midtrans
2. Dan tombol "Check Status" di popup tidak berfungsi
3. Klik "OK" di bawah ini untuk memproses pembayaran

PENTING: Hanya klik OK jika Anda benar-benar sudah melakukan pembayaran!`;

        if (confirm(message)) {
            console.log('=== SIMULATING PAYMENT SUCCESS (FALLBACK) ===');

            // Show loading
            $('.polling-notification').html(`
                <div class="d-flex align-items-center">
                    <i class="mdi mdi-loading mdi-spin me-2"></i>
                    <div>
                        <strong>Memproses Pembayaran</strong><br>
                        <small>Sedang memverifikasi pembayaran Anda...</small>
                    </div>
                </div>
            `).removeClass('alert-warning').addClass('alert-info');

            // Call simulation endpoint
            $.ajax({
                url: '{{ route("test.simulate-payment-success", $order->id) }}',
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                success: function(response) {
                    console.log('Payment simulation response:', response);

                    if (response.success) {
                        // Show success notification
                        $('.polling-notification').html(`
                            <div class="d-flex align-items-center">
                                <i class="mdi mdi-check-circle text-success me-2"></i>
                                <div>
                                    <strong>Pembayaran Berhasil!</strong><br>
                                    <small>Anda akan diarahkan ke halaman transaksi...</small>
                                </div>
                            </div>
                        `).removeClass('alert-info').addClass('alert-success');

                        // Redirect after 2 seconds
                        setTimeout(function() {
                            window.location.href = '{{ route("transaksi.index") }}?success=1';
                        }, 2000);
                    } else {
                        alert('Error: ' + response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Payment simulation error:', error);
                    alert('Terjadi kesalahan saat memproses pembayaran');
                }
            });
        }
    }

    // Function to simulate pending payment
    function simulatePaymentPending() {
        if (confirm('Simulasi pembayaran pending? Ini akan mengubah status pembayaran menjadi pending.')) {
            console.log('=== SIMULATING PENDING PAYMENT ===');

            // Show processing notification
            $('.polling-notification').html(`
                <div class="d-flex align-items-center">
                    <i class="mdi mdi-loading mdi-spin me-2"></i>
                    <div>
                        <strong>Memproses Pembayaran</strong><br>
                        <small>Mengatur status pending...</small>
                    </div>
                </div>
            `).removeClass('alert-warning').addClass('alert-warning').show();

            // Simulate pending payment result
            const pendingResult = {
                order_id: '{{ $order->kode_transaksi }}',
                transaction_status: 'pending',
                payment_type: 'bank_transfer',
                transaction_id: 'test-pending-' + Date.now(),
                status_code: '201',
                status_message: 'Success, Bank Transfer transaction is created'
            };

            // Update payment details with pending status
            updatePaymentDetails(pendingResult, 'pending');
        }
    }

    // Function to check payment status silently (for polling) - Database-based
    function checkPaymentStatusSilently() {
        console.log('=== DATABASE PAYMENT STATUS CHECK ===');
        console.log('Polling attempt:', pollingAttempts, '/', maxPollingAttempts);

        // Build URL manually as fallback
        const checkUrl = '/midtrans/check-database-status/{{ $order->id }}';
        console.log('Checking URL:', checkUrl);

        $.ajax({
            url: checkUrl,
            method: 'GET',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            success: function(data) {
                console.log('Database payment status check response:', data);

                if (data.success) {
                    const paymentStatus = data.payment_status;
                    const orderStatus = data.order_status;
                    console.log('Payment status:', paymentStatus, 'Order status:', orderStatus);

                    // Reset consecutive errors on successful response
                    consecutiveErrors = 0;

                    // Update polling notification with current status
                    $('.polling-notification .d-flex div small').text(`Status: ${paymentStatus} (${pollingAttempts}/${maxPollingAttempts})`);

                    // If payment is successful, stop polling and redirect
                    if (paymentStatus === 'success' || orderStatus === 'completed') {
                        console.log('Payment successful! Stopping polling and redirecting...');
                        stopPaymentStatusPolling();

                        // Show success notification
                        $('.polling-notification').html(`
                            <div class="d-flex align-items-center">
                                <i class="mdi mdi-check-circle text-success me-2"></i>
                                <div>
                                    <strong>Pembayaran Berhasil!</strong><br>
                                    <small>Anda akan diarahkan ke halaman transaksi...</small>
                                </div>
                            </div>
                        `).removeClass('alert-info').addClass('alert-success');

                        // Redirect after 2 seconds
                        setTimeout(function() {
                            window.location.href = '{{ route("transaksi.index") }}?success=1';
                        }, 2000);
                    }
                    // If payment failed, stop polling and show message
                    else if (paymentStatus === 'failed' || paymentStatus === 'cancelled' || orderStatus === 'canceled') {
                        console.log('Payment failed! Status:', paymentStatus);
                        stopPaymentStatusPolling();

                        // Show failure notification
                        $('.polling-notification').html(`
                            <div class="d-flex align-items-center">
                                <i class="mdi mdi-close-circle text-danger me-2"></i>
                                <div>
                                    <strong>Pembayaran Gagal</strong><br>
                                    <small>Status: ${paymentStatus}</small>
                                </div>
                            </div>
                        `).removeClass('alert-info').addClass('alert-warning');

                        // Hide notification after 5 seconds
                        setTimeout(function() {
                            hidePollingNotification();
                        }, 5000);
                    }
                    // If still pending, continue polling (no action needed)
                    else {
                        console.log('Payment still pending, continuing polling...');
                    }
                } else {
                    console.error('Payment status check failed:', data.message);
                    consecutiveErrors++;

                    // Update notification to show error
                    $('.polling-notification .d-flex div small').text(`Error: ${data.message} (${pollingAttempts}/${maxPollingAttempts})`);
                }
            },
            error: function(xhr, status, error) {
                console.error('Database payment status check error:', error);
                console.error('XHR Status:', xhr.status);
                console.error('XHR Response:', xhr.responseText);
                console.error('Error details:', {
                    status: status,
                    error: error,
                    responseText: xhr.responseText,
                    statusCode: xhr.status
                });

                consecutiveErrors++;

                // Parse error message
                let errorMessage = error;
                try {
                    const response = JSON.parse(xhr.responseText);
                    if (response.message) {
                        errorMessage = response.message;
                    }
                } catch (e) {
                    // Use default error message
                }

                // Update notification to show error
                $('.polling-notification .d-flex div small').text(`Error: ${errorMessage} (${pollingAttempts}/${maxPollingAttempts})`);

                // If it's authentication error (401/403), stop polling
                if (xhr.status === 401 || xhr.status === 403) {
                    console.log('Authentication error, stopping polling');
                    stopPaymentStatusPolling();

                    $('.polling-notification').html(`
                        <div class="d-flex align-items-center">
                            <i class="mdi mdi-alert-circle text-warning me-2"></i>
                            <div>
                                <strong>Sesi Berakhir</strong><br>
                                <small>Silakan refresh halaman dan login kembali</small>
                            </div>
                        </div>
                    `).removeClass('alert-info').addClass('alert-warning');
                } else if (consecutiveErrors >= maxConsecutiveErrors) {
                    console.log('Too many consecutive errors, stopping polling');
                    stopPaymentStatusPolling();

                    $('.polling-notification').html(`
                        <div class="d-flex align-items-center">
                            <i class="mdi mdi-alert-circle text-warning me-2"></i>
                            <div>
                                <strong>Sistem Bermasalah</strong><br>
                                <small>Jika sudah melakukan pembayaran, <a href="#" onclick="simulatePaymentForTesting()" class="text-primary">klik di sini</a></small>
                            </div>
                        </div>
                    `).removeClass('alert-info').addClass('alert-warning');
                } else {
                    // Continue polling for other errors (network, server errors)
                    console.log('Network/server error, continuing polling...');
                }
            }
        });
    }



    // Function to simulate payment success
    function simulatePaymentSuccess() {
        console.log('=== SIMULATING PAYMENT SUCCESS ===');

        const button = event.target;
        const originalHtml = button.innerHTML;

        // Disable button and show loading
        button.disabled = true;
        button.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Memproses...';

        $.ajax({
            url: '/midtrans/simulate-success/{{ $order->id }}',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            success: function(data) {
                console.log('Payment simulation success:', data);

                if (data.success) {
                    showAlert('success', 'Pembayaran berhasil disimulasikan! Status: ' + data.status);

                    // Redirect to success page after short delay
                    setTimeout(function() {
                        window.location.href = '{{ route("transaksi.index") }}';
                    }, 2000);
                } else {
                    showAlert('error', data.message || 'Gagal mensimulasikan pembayaran');
                    button.disabled = false;
                    button.innerHTML = originalHtml;
                }
            },
            error: function(xhr, status, error) {
                console.error('Payment simulation error:', error);
                console.error('Response:', xhr.responseText);

                let errorMessage = 'Gagal mensimulasikan pembayaran';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }

                showAlert('error', errorMessage);
                button.disabled = false;
                button.innerHTML = originalHtml;
            }
        });
    }

    // Function to simulate payment pending
    function simulatePaymentPending() {
        console.log('=== SIMULATING PAYMENT PENDING ===');

        const button = event.target;
        const originalHtml = button.innerHTML;

        // Disable button and show loading
        button.disabled = true;
        button.innerHTML = '<i class="mdi mdi-loading mdi-spin"></i> Memproses...';

        $.ajax({
            url: '/midtrans/simulate-pending/{{ $order->id }}',
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
                'Content-Type': 'application/json'
            },
            success: function(data) {
                console.log('Payment simulation pending:', data);

                if (data.success) {
                    showAlert('info', 'Pembayaran disimulasikan sebagai pending! Status: ' + data.status);

                    // Redirect to transactions page after short delay
                    setTimeout(function() {
                        window.location.href = '{{ route("transaksi.index") }}';
                    }, 2000);
                } else {
                    showAlert('error', data.message || 'Gagal mensimulasikan pembayaran');
                    button.disabled = false;
                    button.innerHTML = originalHtml;
                }
            },
            error: function(xhr, status, error) {
                console.error('Payment simulation error:', error);
                console.error('Response:', xhr.responseText);

                let errorMessage = 'Gagal mensimulasikan pembayaran';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }

                showAlert('error', errorMessage);
                button.disabled = false;
                button.innerHTML = originalHtml;
            }
        });
    }

    // Manual status check
    function checkPaymentStatusManual() {
        console.log('=== MANUAL STATUS CHECK ===');
        showAlert('info', 'Mengecek status pembayaran...');

        $.ajax({
            url: '/midtrans/check-status/{{ $order->id }}',
            method: 'GET',
            success: function(data) {
                console.log('Manual status check response:', data);

                if (data.success) {
                    const status = data.payment_status;
                    if (status === 'settlement' || status === 'capture') {
                        showAlert('success', 'Pembayaran berhasil! Redirecting...');
                        setTimeout(() => {
                            window.location.href = '{{ route("transaksi.index") }}?success=1';
                        }, 2000);
                    } else if (status === 'pending') {
                        showAlert('warning', 'Pembayaran masih pending. Silakan selesaikan pembayaran.');
                    } else {
                        showAlert('info', 'Status pembayaran: ' + status);
                    }
                } else {
                    showAlert('error', 'Gagal mengecek status: ' + (data.message || 'Unknown error'));
                }
            },
            error: function(xhr, status, error) {
                console.error('Manual status check error:', error);
                showAlert('error', 'Gagal mengecek status pembayaran');
            }
        });
    }

});
</script>

<style>
/* Payment Method Cards Hover Effects */
.payment-method-card:hover {
    background: linear-gradient(135deg, rgba(233, 30, 99, 0.05) 0%, rgba(173, 20, 87, 0.1) 100%) !important;
    border-color: #E91E63 !important;
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(233, 30, 99, 0.3) !important;
}

.payment-method-card:hover i {
    transform: scale(1.1);
    color: #E91E63 !important;
}

/* Pay Button Hover Effects - Using global .btn-primary styles */
#pay-button:hover {
    /* Styles will be inherited from global .btn-primary:hover */
}

#pay-button:active {
    transform: translateY(0);
    box-shadow: 0 2px 8px rgba(248, 187, 217, 0.4) !important;
}

/* Discount Price Styling for Product Details */
.discount-price-container {
    text-align: right;
}

.discount-price-container .original-price {
    font-size: 11px !important;
    color: #999 !important;
    text-decoration: line-through !important;
    margin-bottom: 2px;
}

.discount-price-container .discount-badge {
    font-size: 9px !important;
    padding: 2px 6px !important;
    border-radius: 4px;
    margin-bottom: 2px;
}

.discount-price-container .final-price {
    font-weight: 600 !important;
    color: #AD1457 !important;
    font-size: 14px !important;
}

/* Ensure proper spacing for discount elements */
.product-price-section {
    min-width: 120px;
    text-align: right;
}

.product-price-section .small {
    line-height: 1.2;
}

.product-price-section .badge {
    display: inline-block;
    white-space: nowrap;
}

/* Compact layout for product details */
.product-detail-row {
    gap: 15px;
}

.product-qty-price {
    min-width: 120px;
    max-width: 150px;
}

/* Tighter spacing for discount elements */
.discount-price-stack > * {
    margin-bottom: 2px !important;
}

.discount-price-stack > *:last-child {
    margin-bottom: 0 !important;
}

/* Card Enhancements */
.card {
    border: none;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
}

.card:hover {
    box-shadow: 0 4px 20px rgba(248, 187, 217, 0.2);
}

/* Alert Enhancements */
.alert {
    border-radius: 8px;
    border: none;
}

/* Code styling */
code {
    font-family: 'Courier New', monospace;
    font-weight: 600;
}
</style>
@endsection
