<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BingX - Tự động tạo mã QR Thanh toán</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- QR Code Generator -->
    <script src="https://cdn.jsdelivr.net/npm/qrcode@1.5.3/build/qrcode.min.js"></script>
    
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        
        .card-custom {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: none;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }
        
        .bingx-logo {
            color: #f39c12;
            font-weight: bold;
            font-size: 2rem;
        }
        
        .btn-bingx {
            background: linear-gradient(45deg, #f39c12, #e67e22);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-bingx:hover {
            background: linear-gradient(45deg, #e67e22, #d35400);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(243, 156, 18, 0.3);
        }
        
        .form-control:focus {
            border-color: #f39c12;
            box-shadow: 0 0 0 0.2rem rgba(243, 156, 18, 0.25);
        }
        
        .qr-container {
            background: white;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: none;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: center;
            transition: transform 0.3s ease;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .feature-icon {
            color: #f39c12;
            font-size: 3rem;
            margin-bottom: 15px;
        }
        
        .loading {
            display: none;
        }
        
        .spinner-border-custom {
            color: #f39c12;
        }
        
        .alert-custom {
            border-radius: 15px;
            border: none;
        }
    </style>
</head>
<body class="gradient-bg">
    <div class="container py-5">
        <!-- Header -->
        <div class="row justify-content-center mb-5">
            <div class="col-md-12 text-center">
                <h1 class="text-white mb-3">
                    <i class="fab fa-bitcoin bingx-logo"></i> 
                    BingX QR Generator
                </h1>
                <p class="text-white-50 lead">Tự động tạo mã QR thanh toán BingX nhanh chóng và an toàn</p>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card card-custom">
                    <div class="card-body p-5">
                        <!-- Form -->
                        <form id="qrForm">
                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <label for="amount" class="form-label fw-bold">
                                        <i class="fas fa-dollar-sign text-warning"></i> Số tiền
                                    </label>
                                    <div class="input-group">
                                        <input type="number" class="form-control form-control-lg" id="amount" 
                                               placeholder="Nhập số tiền" min="0" step="0.01" required>
                                        <span class="input-group-text">USDT</span>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="currency" class="form-label fw-bold">
                                        <i class="fas fa-coins text-warning"></i> Loại tiền tệ
                                    </label>
                                    <select class="form-select form-select-lg" id="currency" required>
                                        <option value="">Chọn loại tiền</option>
                                        <option value="USDT">USDT - Tether</option>
                                        <option value="BTC">BTC - Bitcoin</option>
                                        <option value="ETH">ETH - Ethereum</option>
                                        <option value="BNB">BNB - Binance Coin</option>
                                        <option value="BUSD">BUSD - Binance USD</option>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="walletAddress" class="form-label fw-bold">
                                        <i class="fas fa-wallet text-warning"></i> Địa chỉ ví
                                    </label>
                                    <input type="text" class="form-control form-control-lg" id="walletAddress" 
                                           placeholder="Nhập địa chỉ ví BingX" required>
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="network" class="form-label fw-bold">
                                        <i class="fas fa-network-wired text-warning"></i> Mạng lưới
                                    </label>
                                    <select class="form-select form-select-lg" id="network" required>
                                        <option value="">Chọn mạng</option>
                                        <option value="TRC20">TRC20 (TRON)</option>
                                        <option value="ERC20">ERC20 (Ethereum)</option>
                                        <option value="BEP20">BEP20 (BSC)</option>
                                        <option value="BEP2">BEP2 (Binance Chain)</option>
                                    </select>
                                </div>

                                <div class="col-12 mb-4">
                                    <label for="description" class="form-label fw-bold">
                                        <i class="fas fa-comment-alt text-warning"></i> Mô tả (không bắt buộc)
                                    </label>
                                    <textarea class="form-control" id="description" rows="3" 
                                              placeholder="Nhập mô tả giao dịch..."></textarea>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="text-center">
                                <button type="submit" class="btn btn-bingx btn-lg me-3">
                                    <i class="fas fa-qrcode"></i> Tạo mã QR
                                </button>
                                <button type="button" class="btn btn-outline-secondary btn-lg" id="clearBtn">
                                    <i class="fas fa-eraser"></i> Xóa form
                                </button>
                            </div>

                            <!-- Loading -->
                            <div class="text-center mt-3 loading" id="loadingDiv">
                                <div class="spinner-border spinner-border-custom" role="status">
                                    <span class="visually-hidden">Đang tạo...</span>
                                </div>
                                <p class="mt-2 text-muted">Đang tạo mã QR...</p>
                            </div>
                        </form>

                        <!-- Alert Messages -->
                        <div id="alertContainer" class="mt-4"></div>

                        <!-- QR Code Display -->
                        <div class="qr-container mt-4" id="qrContainer">
                            <div class="text-center">
                                <h4 class="mb-3 text-primary">
                                    <i class="fas fa-qrcode"></i> Mã QR Thanh toán
                                </h4>
                                <div id="qrcode" class="mb-3"></div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>Số tiền:</strong> <span id="displayAmount"></span></p>
                                        <p><strong>Loại tiền:</strong> <span id="displayCurrency"></span></p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Mạng:</strong> <span id="displayNetwork"></span></p>
                                        <p><strong>Địa chỉ:</strong> <span id="displayAddress" class="text-break"></span></p>
                                    </div>
                                </div>
                                <div class="mt-3">
                                    <button type="button" class="btn btn-success me-2" id="downloadBtn">
                                        <i class="fas fa-download"></i> Tải xuống
                                    </button>
                                    <button type="button" class="btn btn-info" id="shareBtn">
                                        <i class="fas fa-share-alt"></i> Chia sẻ
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Features Section -->
        <div class="row mt-5">
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h5>Bảo mật cao</h5>
                    <p class="text-muted">Mã hóa thông tin giao dịch với công nghệ blockchain tiên tiến</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h5>Nhanh chóng</h5>
                    <p class="text-muted">Tạo mã QR chỉ trong vài giây, xử lý giao dịch tức thì</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-mobile-alt"></i>
                    </div>
                    <h5>Dễ sử dụng</h5>
                    <p class="text-muted">Giao diện thân thiện, tương thích mọi thiết bị</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Form handling
        const qrForm = document.getElementById('qrForm');
        const qrContainer = document.getElementById('qrContainer');
        const loadingDiv = document.getElementById('loadingDiv');
        const alertContainer = document.getElementById('alertContainer');
        const clearBtn = document.getElementById('clearBtn');
        const downloadBtn = document.getElementById('downloadBtn');
        const shareBtn = document.getElementById('shareBtn');
        
        let currentQRData = '';

        // Show alert message
        function showAlert(message, type = 'danger') {
            alertContainer.innerHTML = `
                <div class="alert alert-${type} alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'}"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
        }

        // Generate QR Code
        function generateQR(data) {
            const qrCodeDiv = document.getElementById('qrcode');
            qrCodeDiv.innerHTML = '';
            
            QRCode.toCanvas(qrCodeDiv, data, {
                width: 300,
                height: 300,
                colorDark: '#000000',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.H
            }, function (error) {
                if (error) {
                    showAlert('Có lỗi xảy ra khi tạo mã QR: ' + error.message);
                } else {
                    showAlert('Tạo mã QR thành công!', 'success');
                }
            });
        }

        // Form submit handler
        qrForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Get form data
            const amount = document.getElementById('amount').value;
            const currency = document.getElementById('currency').value;
            const walletAddress = document.getElementById('walletAddress').value;
            const network = document.getElementById('network').value;
            const description = document.getElementById('description').value;

            // Validate required fields
            if (!amount || !currency || !walletAddress || !network) {
                showAlert('Vui lòng điền đầy đủ thông tin bắt buộc!');
                return;
            }

            // Show loading
            loadingDiv.style.display = 'block';
            qrContainer.style.display = 'none';
            alertContainer.innerHTML = '';

            // Create QR data (BingX payment format)
            const qrData = {
                platform: 'BingX',
                type: 'payment',
                amount: parseFloat(amount),
                currency: currency,
                address: walletAddress,
                network: network,
                description: description,
                timestamp: Date.now()
            };

            currentQRData = JSON.stringify(qrData);

            // Simulate processing time
            setTimeout(() => {
                loadingDiv.style.display = 'none';
                
                // Update display info
                document.getElementById('displayAmount').textContent = amount + ' ' + currency;
                document.getElementById('displayCurrency').textContent = currency;
                document.getElementById('displayNetwork').textContent = network;
                document.getElementById('displayAddress').textContent = walletAddress;
                
                // Generate and show QR code
                generateQR(currentQRData);
                qrContainer.style.display = 'block';
                
                // Scroll to QR code
                qrContainer.scrollIntoView({ behavior: 'smooth' });
            }, 1500);
        });

        // Clear form
        clearBtn.addEventListener('click', function() {
            qrForm.reset();
            qrContainer.style.display = 'none';
            alertContainer.innerHTML = '';
            currentQRData = '';
        });

        // Download QR code
        downloadBtn.addEventListener('click', function() {
            const canvas = document.querySelector('#qrcode canvas');
            if (canvas) {
                const link = document.createElement('a');
                link.download = 'bingx-qr-payment.png';
                link.href = canvas.toDataURL();
                link.click();
                showAlert('Đã tải xuống mã QR thành công!', 'success');
            }
        });

        // Share QR code
        shareBtn.addEventListener('click', function() {
            if (navigator.share && currentQRData) {
                navigator.share({
                    title: 'BingX Payment QR Code',
                    text: 'Mã QR thanh toán BingX',
                    url: window.location.href
                }).then(() => {
                    showAlert('Chia sẻ thành công!', 'success');
                }).catch(() => {
                    copyToClipboard();
                });
            } else {
                copyToClipboard();
            }
        });

        // Copy to clipboard fallback
        function copyToClipboard() {
            navigator.clipboard.writeText(currentQRData).then(() => {
                showAlert('Đã sao chép dữ liệu QR vào clipboard!', 'info');
            }).catch(() => {
                showAlert('Không thể sao chép. Vui lòng thử lại!');
            });
        }

        // Auto-update network based on currency
        document.getElementById('currency').addEventListener('change', function() {
            const currency = this.value;
            const networkSelect = document.getElementById('network');
            
            // Reset network options
            networkSelect.innerHTML = '<option value="">Chọn mạng</option>';
            
            if (currency === 'USDT') {
                networkSelect.innerHTML += `
                    <option value="TRC20">TRC20 (TRON) - Phí thấp</option>
                    <option value="ERC20">ERC20 (Ethereum)</option>
                    <option value="BEP20">BEP20 (BSC)</option>
                `;
            } else if (currency === 'BTC') {
                networkSelect.innerHTML += '<option value="Bitcoin">Bitcoin Network</option>';
            } else if (currency === 'ETH') {
                networkSelect.innerHTML += '<option value="ERC20">ERC20 (Ethereum)</option>';
            } else if (currency === 'BNB') {
                networkSelect.innerHTML += `
                    <option value="BEP20">BEP20 (BSC)</option>
                    <option value="BEP2">BEP2 (Binance Chain)</option>
                `;
            } else if (currency === 'BUSD') {
                networkSelect.innerHTML += `
                    <option value="BEP20">BEP20 (BSC)</option>
                    <option value="ERC20">ERC20 (Ethereum)</option>
                `;
            }
        });

        // Add some animation effects
        document.addEventListener('DOMContentLoaded', function() {
            // Fade in animation
            document.body.style.opacity = '0';
            setTimeout(() => {
                document.body.style.transition = 'opacity 0.5s ease-in';
                document.body.style.opacity = '1';
            }, 100);
        });
    </script>
</body>
</html>