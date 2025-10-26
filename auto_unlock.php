<div class="tab-pane fade" id="unlock-content" role="tabpanel" aria-labelledby="unlock-tab">
    <!-- Card cấu hình API Bank -->
    <div class="card mt-3">
        <div class="card-header">
            <h6>🏦 Cấu hình tự động mở khoá</h6>
        </div>
        <div class="card-body">
            <form id="apiConfigForm">
                <div class="form-group mb-3">
                    <label class="form-label">
                        <i class="bi bi-link-45deg me-2"></i>URL API Bank
                    </label>
                    <input type="url" class="form-control" id="urlApiBank" 
                           placeholder="https://api.bank.com/transactions" required>
                    <div class="form-text">
                        URL API trả về danh sách giao dịch ngân hàng theo định dạng JSON chuẩn
                    </div>
                </div>
                
                <div class="form-group mb-3">
                    <label class="form-label">
                        <i class="bi bi-currency-dollar me-2"></i>Số tiền tối đa để mở khóa (VND)
                    </label>
                    <input type="number" class="form-control" id="maxAmountUnlock" required>
                    <div class="form-text">
                        Chỉ mở khóa các lệnh có số tiền nhỏ hơn hoặc bằng giá trị này
                    </div>
                </div>
                
                <div class="form-group mb-3">
                    <label class="form-label">
                        <i class="bi bi-clock me-2"></i>Thời gian delay (giây)
                    </label>
                    <input type="number" class="form-control" id="delaySeconds" 
                           value="30" min="0" max="3600" required>
                    <div class="form-text">
                        Thời gian chờ trước khi tự động mở khóa sau khi khách thanh toán đủ
                    </div>
                </div>
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <div id="apiStatus" class="alert alert-secondary">
                            <i class="bi bi-question-circle me-2"></i>
                            <strong>Trạng thái:</strong> <span id="apiStatusText">Chưa cấu hình</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <button type="submit" class="btn btn-primary" id="testApiBtn">
                            <i class="bi bi-check-circle me-2"></i>Kiểm tra & Lưu cấu hình
                        </button>
                    </div>
                </div>
            </form>
            
            <div class="alert alert-warning">
                <i class="bi bi-exclamation-triangle me-2"></i>
                <strong>Định dạng API yêu cầu:</strong>
                <pre class="mt-2 mb-0"><code>{
  "status": "success",
  "message": "Thành công",
  "msg": "Thành công",
  "transactions": [
    {
      "transactionID": 3221,
      "amount": 45180000,
      "description": "NGUYEN THI LOAN chuyen khoan 1234567891011121314-141025-12:33:48 696657",
      "transactionDate": "19/10/2025",
      "type": "OUT",
      "bank": "ACB"
    }
  ]
}</code></pre>
            </div>
        </div>
    </div>


</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load current settings
    loadApiSettings();
    
    // Handle API config form
    const apiForm = document.getElementById('apiConfigForm');
    apiForm.addEventListener('submit', function(e) {
        e.preventDefault();
        testAndSaveApi();
    });
});

// Load current API settings
function loadApiSettings() {
    fetch('/api/get_api_settings.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Điền dữ liệu vào form nếu có
                if (data.data.url_api_bank) {
                    document.getElementById('urlApiBank').value = data.data.url_api_bank;
                }
                if (data.data.max_amount_unlock) {
                    document.getElementById('maxAmountUnlock').value = data.data.max_amount_unlock;
                }
                if (data.data.delay_seconds) {
                    document.getElementById('delaySeconds').value = data.data.delay_seconds;
                }
                
                // Chỉ hiển thị "Đã cấu hình" khi có cả url_api_bank và unlock_status = 1
                if (data.data.is_configured) {
                    updateApiStatus('success', 'Đã cấu hình');
                } else {
                    updateApiStatus('secondary', 'Chưa cấu hình');
                }
            } else {
                updateApiStatus('secondary', 'Chưa cấu hình');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            updateApiStatus('secondary', 'Chưa cấu hình');
        });
}

// Test and save API
function testAndSaveApi() {
    const url = document.getElementById('urlApiBank').value;
    const maxAmount = document.getElementById('maxAmountUnlock').value;
    const delaySeconds = document.getElementById('delaySeconds').value;
    const button = document.getElementById('testApiBtn');
    const originalText = button.innerHTML;
    
    if (!url) {
        showToast('Vui lòng nhập URL API', 'error');
        return;
    }
    
    if (!maxAmount || maxAmount <= 0) {
        showToast('Vui lòng nhập số tiền tối đa hợp lệ', 'error');
        return;
    }
    
    if (!delaySeconds || delaySeconds < 0) {
        showToast('Vui lòng nhập thời gian delay hợp lệ', 'error');
        return;
    }
    
    // Show loading
    button.disabled = true;
    button.innerHTML = '<i class="spinner-border spinner-border-sm me-2"></i>Đang kiểm tra...';
    updateApiStatus('warning', 'Đang kiểm tra...');
    
    fetch('/api/add_url_api_bank.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            url_api_bank: url,
            max_amount_unlock: parseFloat(maxAmount),
            delay_seconds: parseInt(delaySeconds)
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateApiStatus('success', 'Hoạt động tốt');
            showToast(data.message, 'success');
        } else {
            updateApiStatus('danger', 'Lỗi kết nối');
            showToast(data.message, 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        updateApiStatus('danger', 'Lỗi kết nối');
        showToast('Có lỗi xảy ra khi kết nối server!', 'error');
    })
    .finally(() => {
        button.disabled = false;
        button.innerHTML = originalText;
    });
}

// Update API status display
function updateApiStatus(type, text) {
    const statusDiv = document.getElementById('apiStatus');
    const statusText = document.getElementById('apiStatusText');
    
    statusDiv.className = `alert alert-${type}`;
    statusText.textContent = text;
    
    const icon = statusDiv.querySelector('i');
    switch(type) {
        case 'success':
            icon.className = 'bi bi-check-circle me-2';
            break;
        case 'danger':
            icon.className = 'bi bi-x-circle me-2';
            break;
        case 'warning':
            icon.className = 'bi bi-exclamation-circle me-2';
            break;
        default:
            icon.className = 'bi bi-question-circle me-2';
    }
}

// Show toast notification (simple implementation)
function showToast(message, type) {
    alert(message); // Simple implementation, you can replace with your toast system
}
</script>