<div class="tab-pane fade" id="price-content" role="tabpanel" aria-labelledby="price-tab">
    <!-- Form thêm quảng cáo chỉnh sửa giá -->
    <div class="row g-3">
        <!-- Cột bên trái: Quảng cáo BÁN -->
        <div class="col-md-6">
            <div class="card mt-3 border-success">
                <div class="card-header bg-success text-white">
                    <h6 class="mb-0">📤 Quảng cáo BÁN - Chỉnh sửa giá</h6>
                </div>
                <div class="card-body">
                    <form id="sellPriceAdjustmentForm">
                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="bi bi-hash me-2"></i>ID Quảng cáo BÁN <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="sellAdId" placeholder="Nhập ID quảng cáo bán" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="bi bi-percent me-2"></i>Trượt giá (đ)<span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="sellPriceSlippage" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="bi bi-funnel me-2"></i>Giá lọc (VNĐ) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="sellFilterPrice" placeholder="2000000" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-plus-circle me-2"></i>Thêm quảng cáo BÁN
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Cột bên phải: Quảng cáo MUA -->
        <div class="col-md-6">
            <div class="card mt-3 border-primary">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0">📥 Quảng cáo MUA - Chỉnh sửa giá</h6>
                </div>
                <div class="card-body">
                    <form id="buyPriceAdjustmentForm">
                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="bi bi-hash me-2"></i>ID Quảng cáo MUA <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="buyAdId" placeholder="Nhập ID quảng cáo mua" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="bi bi-percent me-2"></i>Trượt giá (%) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="buyPriceSlippage" required>
                        </div>
                        <div class="form-group mb-3">
                            <label class="form-label">
                                <i class="bi bi-funnel me-2"></i>Giá lọc (VNĐ) <span class="text-danger">*</span>
                            </label>
                            <input type="number" class="form-control" id="buyFilterPrice" placeholder="2000000" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle me-2"></i>Thêm quảng cáo MUA
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bảng quảng cáo đang chờ chỉnh sửa -->
    <div class="row g-3 px-4">
        <div class="col-md-6">
            <div class="card border-success">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">📋 Quảng cáo BÁN đang chạy</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 table-sm">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Giá bán</th>
                                    <th>Trượt giá</th>
                                    <th>Giá lọc</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody id="pendingSellPriceTableBody">
                                <tr>
                                    <td colspan="6" class="empty-row">
                                        <i>📤</i>
                                        <div>Chưa có quảng cáo BÁN nào</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-primary">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0">📋 Quảng cáo MUA đang chạy</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0 table-sm">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Giá bán</th>
                                    <th>Trượt giá</th>
                                    <th>Giá lọc</th>
                                    <th>Trạng thái</th>
                                    <th>Thao tác</th>
                                </tr>
                            </thead>
                            <tbody id="pendingBuyPriceTableBody">
                                <tr>
                                    <td colspan="6" class="empty-row">
                                        <i>📥</i>
                                        <div>Chưa có quảng cáo MUA nào</div>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Xử lý form thêm quảng cáo BÁN
        const sellForm = document.getElementById('sellPriceAdjustmentForm');
        if (sellForm) {
            sellForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const adId = document.getElementById('sellAdId').value.trim();
                const step = document.getElementById('sellPriceSlippage').value;
                const transAmount = document.getElementById('sellFilterPrice').value;

                if (!adId || !step || !transAmount) {
                    showToast('Vui lòng điền đầy đủ thông tin!', 'error');
                    return;
                }

                addAd('sell', adId, step, transAmount, sellForm);
            });
        }

        // Xử lý form thêm quảng cáo MUA
        const buyForm = document.getElementById('buyPriceAdjustmentForm');
        if (buyForm) {
            buyForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const adId = document.getElementById('buyAdId').value.trim();
                const step = document.getElementById('buyPriceSlippage').value;
                const transAmount = document.getElementById('buyFilterPrice').value;

                if (!adId || !step || !transAmount) {
                    showToast('Vui lòng điền đầy đủ thông tin!', 'error');
                    return;
                }

                addAd('buy', adId, step, transAmount, buyForm);
            });
        }

        // Hàm thêm quảng cáo
        function addAd(typeAds, adId, step, transAmount, form) {
            const submitButton = form.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;

            // Disable button và hiển thị loading
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Đang xử lý...';

            // Gửi request
            fetch('/bingx/add_ad.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        type_ads: typeAds,
                        ad_id: adId,
                        step: parseFloat(step),
                        trans_amount: parseFloat(transAmount)
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message || `Thêm quảng cáo ${typeAds.toUpperCase()} thành công!`, 'success');
                        form.reset(); // Reset form

                        // Reload danh sách quảng cáo
                        loadAdList();
                    } else {
                        showToast(data.message || 'Có lỗi xảy ra khi thêm quảng cáo!', 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showToast('Có lỗi xảy ra khi kết nối server!', 'error');
                })
                .finally(() => {
                    // Restore button
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalText;
                });
        }

        // Hàm load danh sách quảng cáo
        function loadAdList() {
            // Load danh sách quảng cáo BÁN
            loadAdsByType('sell');
            // Load danh sách quảng cáo MUA
            loadAdsByType('buy');
        }

        // Hàm load quảng cáo theo loại
        function loadAdsByType(type) {
            const tableBodyId = type === 'sell' ? 'pendingSellPriceTableBody' : 'pendingBuyPriceTableBody';
            const tableBody = document.getElementById(tableBodyId);

            if (!tableBody) return;

            fetch(`/bingx/get_ads.php?type=${type}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.ads) {
                        if (data.ads.length === 0) {
                            const emptyIcon = type === 'sell' ? '📤' : '📥';
                            const emptyText = type === 'sell' ? 'Chưa có quảng cáo BÁN nào' : 'Chưa có quảng cáo MUA nào';

                            tableBody.innerHTML = `
                        <tr>
                            <td colspan="5" class="empty-row">
                                <i>${emptyIcon}</i>
                                <div>${emptyText}</div>
                            </td>
                        </tr>
                    `;
                        } else {
                            let rows = '';
                            data.ads.forEach(ad => {
                                const statusBadge = ad.status == 1 ?
                                    '<span class="badge bg-success">Đang chạy</span>' :
                                    '<span class="badge bg-secondary">Tạm dừng</span>';

                                const toggleButton = ad.status == 1 ?
                                    `<button class="btn btn-sm btn-outline-warning me-1" onclick="toggleAdStatus(${ad.id}, 0, '${type}')" title="Tạm dừng">
                                        <i class="bi bi-pause-fill"></i>
                                    </button>` :
                                    `<button class="btn btn-sm btn-outline-success me-1" onclick="toggleAdStatus(${ad.id}, 1, '${type}')" title="Kích hoạt">
                                        <i class="bi bi-play-fill"></i>
                                    </button>`;

                                rows += `
                            <tr>
                                <td class="order-id">${ad.ad_id}</td>
                                <td>${Number(ad.price).toLocaleString()} đ</td>
                                <td>${Number(ad.step).toLocaleString()} đ</td>
                                <td>${Number(ad.trans_amount).toLocaleString()} đ</td>
                                <td>${statusBadge}</td>
                                <td>
                                    ${toggleButton}
                                    <button class="btn btn-sm btn-outline-danger" onclick="removeAd(${ad.id}, '${type}')" title="Xóa">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        `;
                            });
                            tableBody.innerHTML = rows;
                        }
                    }
                })
                .catch(error => {
                    console.error('Error loading ads:', error);
                });
        }

        // Load danh sách khi trang được tải
        loadAdList();

        // Auto refresh mỗi 10 giây
        setInterval(function() {
            loadAdList();
        }, 10000); // 10000ms = 10 giây
    });

    // Hàm hiển thị toast notification (global scope)
    function showToast(message, type = 'info') {
        const toastContainer = document.querySelector('.toast-container');
        if (!toastContainer) return;

        const toastId = 'toast-' + Date.now();
        const toastClass = type === 'success' ? 'toast-success' : 'toast-error';
        const icon = type === 'success' ? 'bi-check-circle' : 'bi-exclamation-triangle';

        const toastHtml = `
            <div id="${toastId}" class="toast ${toastClass}" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header">
                    <i class="bi ${icon} me-2"></i>
                    <strong class="me-auto">${type === 'success' ? 'Thành công' : 'Lỗi'}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            </div>
        `;

        toastContainer.insertAdjacentHTML('beforeend', toastHtml);

        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement, {
            autohide: true,
            delay: 4000
        });

        toast.show();

        // Remove toast element after hide
        toastElement.addEventListener('hidden.bs.toast', function() {
            toastElement.remove();
        });
    }

    // Hàm xóa quảng cáo (global scope)
    function removeAd(id, type) {
        if (!confirm('Bạn có chắc chắn muốn xóa quảng cáo này?')) return;

        fetch('/bingx/remove_ad.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    id: id
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.text(); // Lấy text trước để debug
            })
            .then(text => {
                console.log('Raw response:', text); // Debug log
                const data = JSON.parse(text);
                if (data.success) {
                    // Reload lại danh sách
                    loadAdsByType(type);

                    // Hiển thị toast
                    showToast(data.message || 'Xóa quảng cáo thành công!', 'success');
                } else {
                    showToast(data.message || 'Có lỗi xảy ra khi xóa!', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Có lỗi xảy ra khi kết nối server: ' + error.message, 'error');
            });
    }

    // Hàm toggle trạng thái quảng cáo (global scope)
    function toggleAdStatus(id, newStatus, type) {
        const actionText = newStatus === 1 ? 'kích hoạt' : 'tạm dừng';
        if (!confirm(`Bạn có chắc chắn muốn ${actionText} quảng cáo này?`)) return;

        fetch('/bingx/toggle_ad_status.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    id: id,
                    status: newStatus
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error(`HTTP error! status: ${response.status}`);
                }
                return response.text();
            })
            .then(text => {
                console.log('Toggle response:', text);
                const data = JSON.parse(text);
                if (data.success) {
                    // Reload lại danh sách
                    loadAdsByType(type);

                    // Hiển thị toast
                    const successText = newStatus === 1 ? 'Kích hoạt' : 'Tạm dừng';
                    showToast(data.message || `${successText} quảng cáo thành công!`, 'success');
                } else {
                    showToast(data.message || `Có lỗi xảy ra khi ${actionText}!`, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showToast('Có lỗi xảy ra khi kết nối server: ' + error.message, 'error');
            });
    }
</script>