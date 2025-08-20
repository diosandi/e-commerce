<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Payment Success</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4>Test Payment Success - Client Side Method</h4>
                        <small class="text-muted">Untuk order yang statusnya masih pending</small>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <strong>Cara Kerja:</strong><br>
                            1. Masukkan Order ID (kode transaksi) yang statusnya masih pending<br>
                            2. Klik "Test Payment Success" untuk mensimulasikan callback onSuccess dari Midtrans<br>
                            3. Status order akan berubah menjadi "completed" dan payment menjadi "success"
                        </div>

                        <form id="testForm">
                            <div class="mb-3">
                                <label for="orderId" class="form-label">Order ID (Kode Transaksi)</label>
                                <input type="text" class="form-control" id="orderId" placeholder="Contoh: TRX-1751490245-3-138da0" required>
                                <small class="form-text text-muted">Masukkan kode transaksi yang statusnya masih pending</small>
                            </div>
                            
                            <button type="submit" class="btn btn-primary" id="testBtn">
                                <i class="fas fa-play"></i> Test Payment Success
                            </button>

                            <button type="button" class="btn btn-success ms-2" id="quickFixBtn">
                                <i class="fas fa-magic"></i> Quick Fix Payment
                            </button>
                        </form>

                        <div id="result" class="mt-4" style="display: none;">
                            <h5>Hasil Test:</h5>
                            <div id="resultContent"></div>
                        </div>

                        <hr class="my-4">

                        <div class="alert alert-warning">
                            <strong>Catatan:</strong><br>
                            • <strong>Test Payment Success:</strong> Mensimulasikan callback JavaScript onSuccess yang seharusnya dipanggil otomatis saat pembayaran berhasil<br>
                            • <strong>Quick Fix Payment:</strong> Langsung update payment status tanpa simulasi (lebih sederhana)<br>
                            • Kedua method tidak memerlukan webhook dari Midtrans
                        </div>

                        <div class="mt-3">
                            <h6>Troubleshooting:</h6>
                            <ul class="small">
                                <li>Pastikan order ID benar dan ada di database</li>
                                <li>Pastikan user yang membuat order masih ada</li>
                                <li>Cek log Laravel untuk detail error</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        $('#testForm').on('submit', function(e) {
            e.preventDefault();
            
            const orderId = $('#orderId').val().trim();
            const $btn = $('#testBtn');
            const $result = $('#result');
            const $resultContent = $('#resultContent');
            
            if (!orderId) {
                alert('Masukkan Order ID terlebih dahulu');
                return;
            }
            
            // Disable button and show loading
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Testing...');
            $result.hide();
            
            // Make AJAX request
            $.ajax({
                url: `/test-payment-success/${orderId}`,
                method: 'GET',
                success: function(response) {
                    console.log('Test response:', response);
                    
                    if (response.success) {
                        $resultContent.html(`
                            <div class="alert alert-success">
                                <h6><i class="fas fa-check-circle"></i> Test Berhasil!</h6>
                                <p><strong>Message:</strong> ${response.message}</p>
                                <p><strong>Order Status:</strong> ${response.order_status}</p>
                                <p><strong>Payment Status:</strong> ${response.payment_status}</p>
                                <hr>
                                <small><strong>Update Response:</strong><br>
                                <pre>${JSON.stringify(response.update_response, null, 2)}</pre></small>
                            </div>
                        `);
                    } else {
                        $resultContent.html(`
                            <div class="alert alert-danger">
                                <h6><i class="fas fa-times-circle"></i> Test Gagal</h6>
                                <p><strong>Error:</strong> ${response.message}</p>
                            </div>
                        `);
                    }
                    
                    $result.show();
                },
                error: function(xhr, status, error) {
                    console.error('Test error:', xhr.responseText);
                    
                    let errorMessage = 'Terjadi kesalahan';
                    try {
                        const response = JSON.parse(xhr.responseText);
                        errorMessage = response.message || errorMessage;
                    } catch (e) {
                        errorMessage = error;
                    }
                    
                    $resultContent.html(`
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-times-circle"></i> Error</h6>
                            <p><strong>Error:</strong> ${errorMessage}</p>
                            <small><strong>Status:</strong> ${xhr.status}</small>
                        </div>
                    `);
                    
                    $result.show();
                },
                complete: function() {
                    // Re-enable button
                    $btn.prop('disabled', false).html('<i class="fas fa-play"></i> Test Payment Success');
                }
            });
        });

        // Quick Fix Payment button
        $('#quickFixBtn').on('click', function() {
            const orderId = $('#orderId').val().trim();
            const $btn = $(this);
            const $result = $('#result');
            const $resultContent = $('#resultContent');

            if (!orderId) {
                alert('Masukkan Order ID terlebih dahulu');
                return;
            }

            // Disable button and show loading
            $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin"></i> Fixing...');
            $result.hide();

            // Make AJAX request
            $.ajax({
                url: `/fix-payment/${orderId}`,
                method: 'GET',
                success: function(response) {
                    console.log('Quick fix response:', response);

                    if (response.success) {
                        $resultContent.html(`
                            <div class="alert alert-success">
                                <h6><i class="fas fa-check-circle"></i> Quick Fix Berhasil!</h6>
                                <p><strong>Message:</strong> ${response.message}</p>
                                <p><strong>Order Status:</strong> ${response.order_status}</p>
                                <p><strong>Payment Status:</strong> ${response.payment_status}</p>
                            </div>
                        `);
                    } else {
                        $resultContent.html(`
                            <div class="alert alert-danger">
                                <h6><i class="fas fa-times-circle"></i> Quick Fix Gagal</h6>
                                <p><strong>Error:</strong> ${response.message}</p>
                            </div>
                        `);
                    }

                    $result.show();
                },
                error: function(xhr, status, error) {
                    console.error('Quick fix error:', xhr.responseText);

                    let errorMessage = 'Terjadi kesalahan';
                    try {
                        const response = JSON.parse(xhr.responseText);
                        errorMessage = response.message || errorMessage;
                    } catch (e) {
                        errorMessage = error;
                    }

                    $resultContent.html(`
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-times-circle"></i> Error</h6>
                            <p><strong>Error:</strong> ${errorMessage}</p>
                            <small><strong>Status:</strong> ${xhr.status}</small>
                        </div>
                    `);

                    $result.show();
                },
                complete: function() {
                    // Re-enable button
                    $btn.prop('disabled', false).html('<i class="fas fa-magic"></i> Quick Fix Payment');
                }
            });
        });
    </script>
</body>
</html>
