<div class="tab-pane fade" id="qr-content" role="tabpanel" aria-labelledby="qr-tab">
    <!-- Card nội dung chuyển khoản -->
    <div class="card mt-3">
        <div class="card-header">
            <h6>⚙️ Cài đặt nội dung chuyển khoản</h6>
        </div>
        <div class="card-body">
            <div class="btn-group-custom">
                <button class="btn-toggle active" id="description_order_id">
                    🏷️ Mã lệnh
                </button>
                <button class="btn-toggle" id="description_default">
                    📝 Mặc định
                </button>
            </div>
        </div>
    </div>

    <!-- Card bảng đơn hàng -->
    <div class="card mt-3">
        <div class="card-header">
            <h6>📋 Danh sách đơn hàng</h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Trạng thái</th>
                            <th>Mã lệnh</th>
                            <th>Số lượng (USDT)</th>
                            <th>Giá (VNĐ/USDT)</th>
                            <th>Tổng tiền</th>
                            <th>Thời gian còn lại</th>
                            <th>Người bán</th>
                            <th>Ngân hàng</th>
                            <th>QR Code</th>
                        </tr>
                    </thead>
                    <tbody id="qrTableBody">
                        <tr>
                            <td colspan="9" class="empty-row">
                                <i>📭</i>
                                <div>Không có đơn hàng MUA nào đợi thanh toán</div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal QR -->
<div class="modal fade" id="qrModal" tabindex="-1" aria-labelledby="qrModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="qrModalLabel">Chi tiết QR</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="qrImage" src="" alt="QR Code" style="max-width: 300px; height: auto;">
                <div class="modal-info">
                    <p><strong>� Ngân hàng:</strong> <span id="modalBank"></span></p>
                    <p><strong>💳 Số tài khoản:</strong> <span id="modalAccount"></span></p>
                    <p><strong>� Chủ tài khoản:</strong> <span id="modalSeller"></span></p>
                    <p><strong>🏷️ Mã lệnh:</strong> <span id="modalOrderId"></span></p>
                    <p><strong>💰 Số tiền:</strong> <span id="modalAmount" class="amount-display"></span></p>
                    <p><strong>⏰ Thời gian còn lại:</strong> <span id="modalTimeLeft" class="countdown-text"></span></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-success me-2" id="modalMarkPaidBtn" onclick="markOrderFromModal()">
                    <i class="bi bi-check-circle me-1"></i>Đã thanh toán
                </button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Đóng</button>
            </div>
        </div>
    </div>
</div>

<script>
    const BANK_MAP = {
        'Techcombank': {
            standardName: 'Techcombank',
            keywords: ['techcombank', 'techcombanh', 'tcb', 'techcom'],
            priority: 1
        },
        'ACB': {
            standardName: 'ACB',
            keywords: ['acb', 'acbbank', 'a c b',],
            priority: 1
        },
        'Sacombank': {
            standardName: 'Sacombank',
            keywords: ['sacombank', 'sacom', ],
            priority: 1
        },
        'BIDV': {
            standardName: 'BIDV',
            keywords: ['bidv'],
            priority: 1
        },
        'Vietcombank': {
            standardName: 'Vietcombank',
            keywords: ['vietcombank', 'vcb'],
            priority: 1
        },
        'VietinBank': {
            standardName: 'VietinBank',
            keywords: ['vietinbank', 'viettinbank', 'vietin'],
            priority: 1
        },
        'MBBank': {
            standardName: 'MBBank',
            keywords: ['mbbank', 'mb'],
            priority: 1
        },
        'SeaBank': {
            standardName: 'SeaBank',
            keywords: ['sea', 'seabank', 'sea bank'],
            priority: 1
        },
        'VPBank': {
            standardName: 'VPBank',
            keywords: ['vpbank', 'vp'],
            priority: 1
        },
        'TPBank': {
            standardName: 'TPBank',
            keywords: ['tpbank', 'tp'],
            priority: 1
        },
        'LPBank': {
            standardName: 'LPBank',
            keywords: ['lộc phát', 'lpbank'],
            priority: 1
        },
        'Agribank': {
            standardName: 'Agribank',
            keywords: ['agribank', 'agri'],
            priority: 1
        },
        'VIB': {
            standardName: 'VIB',
            keywords: ['vib'],
            priority: 1
        },
        'OCB': {
            standardName: 'OCB',
            keywords: ['ocb', 'phương đông'],
            priority: 1
        },
        'HDBank': {
            standardName: 'HDBank',
            keywords: ['hdbank', 'hd bank'],
            priority: 1
        },
        'BVBank': {
            standardName: 'BVBank',
            keywords: ['bản việt bank', 'bản việt', 'bvbank'],
            priority: 1
        },
        'Woribank': {
            standardName: 'Woribank',
            keywords: ['woribank', 'wori'],
            priority: 1
        },
        'SCB': {
            standardName: 'SCB',
            keywords: ['scb'],
            priority: 1
        },
        'SHB': {
            standardName: 'SHB',
            keywords: ['shb', 'shb bank'],
            priority: 1
        },
        'Eximbank': {
            standardName: 'Eximbank',
            keywords: ['eximbank', 'exim', 'ngân hàng tmcp eximbank'],
            priority: 1
        },
        'MSB': {
            standardName: 'MSB',
            keywords: ['msb', 'hàng hải (msb)', 'msb new', 'ngân hàng msb'],
            priority: 1
        },
        'Timo': {
            standardName: 'Timo',
            keywords: ['timo', 'timobank', 'timo bank', 'timo by ban viet bank', 'ngân hàng timo', 'bvbank timo'],
            priority: 1
        },
        'BacABank': {
            standardName: 'BacABank',
            keywords: ['bắc á', 'bắc á bank'],
            priority: 1
        },
        'VietBank': {
            standardName: 'VietBank',
            keywords: ['VietBank', 'ViệtBank', 'Viet Bank', 'Việt Bank'],
            priority: 1
        },
        'Shinhan': {
            standardName: 'Shinhan',
            keywords: ['shinhan'],
            priority: 1
        },
        'NCB': {
            standardName: 'NCBBank',
            keywords: ['ncb', 'ncb bank'],
            priority: 1
        },
        'Viki': {
            standardName: 'Viki',
            keywords: ['viki', 'viki bank', 'vikibank'],
            priority: 1
        },
        'PVCombank': {
            standardName: 'PVCombank',
            keywords: ['pv', 'pvcombank'],
            priority: 1
        },
        'KLBank': {
            standardName: 'KLBank',
            keywords: ['klbank', 'kl'],
            priority: 1
        },
        'HSBC': {
            standardName: 'HSBC',
            keywords: ['hsbc'],
            priority: 1
        },
        'Cake': {
            standardName: 'Cake',
            keywords: ['Cake'],
            priority: 1
        }
    };
</script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        let orderData = [];
        let descriptionPaymentType = 'order_code'; // Nội dung khi chuyển tiền
        let isFirstLoad = true;

        // Lắng nghe sự thay đổi của description select
        document.querySelectorAll('.description-select').forEach(element => {
            element.addEventListener('click', function() {
                // Remove active class from all elements
                document.querySelectorAll('.description-select').forEach(el => el.classList.remove('active'));

                // Add active class to clicked element
                this.classList.add('active');

                const selectedValue = this.getAttribute('data-value');
                descriptionPaymentType = selectedValue;
                console.log('Content type changed to:', selectedValue);

                // Reset và regenerate tất cả QR codes
                regenerateAllQRCodes();
            });
        });

        document.querySelectorAll('#description_order_id, #description_default').forEach(element => {
            element.addEventListener('click', async function() {
                // Xóa class 'active' khỏi tất cả các nút
                document.querySelectorAll('#description_order_id, #description_default').forEach(el => el.classList.remove('active'));

                // Thêm class 'active' vào nút được bấm  
                this.classList.add('active');

                // Cập nhật kiểu nội dung chuyển khoản
                const newType = this.id === 'description_order_id' ? 'order_code' : 'default';

                // Chỉ regenerate nếu thực sự thay đổi
                if (descriptionPaymentType !== newType) {
                    descriptionPaymentType = newType;
                    console.log('Content type changed to:', descriptionPaymentType);

                    // Tải lại và render lại danh sách QR
                    await regenerateAllQRCodes();
                }
            });
        });

        // Hàm regenerate tất cả QR codes khi thay đổi content type
        async function regenerateAllQRCodes() {
            // Clear table body
            const tbody = document.getElementById('qrTableBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="empty-row">
                        <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                        Đang tạo lại mã QR...
                    </td>
                </tr>
            `;

            // Clear orderData để force re-render
            const currentOrders = [...orderData];
            orderData = [];

            // Đợi một chút để user thấy loading
            await new Promise(resolve => setTimeout(resolve, 500));

            // Re-render từng order với QR code mới
            currentOrders.forEach(order => {
                renderOrder(order);
                orderData.push(order);
            });

            console.log('Đã regenerate tất cả QR codes với content type:', descriptionPaymentType);
        }

        // Hàm refresh dữ liệu
        function refreshQRData() {
            const tbody = document.getElementById('qrTableBody');
            tbody.innerHTML = `
                <tr>
                    <td colspan="9" class="empty-row">
                        <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div>
                        Đang làm mới...
                    </td>
                </tr>
            `;

            // Clear cache và reload
            orderData = [];
            handleQrGenerator();
        }

        // Hàm tạo và hiển thị toast
        function showToast(type, title, message, duration = 4000) {
            const toastContainer = document.querySelector('.toast-container');
            const toastId = 'toast-' + Date.now();

            const iconMap = {
                success: '<i class="bi bi-check-circle-fill me-2"></i>',
                error: '<i class="bi bi-x-circle-fill me-2"></i>'
            };

            const toastHtml = `
                    <div id="${toastId}" class="toast toast-${type}" role="alert" aria-live="assertive" aria-atomic="true">
                        <div class="toast-header">
                            ${iconMap[type] || ''}
                            <strong class="me-auto">${title}</strong>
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
                delay: duration
            });

            toast.show();

            // Tự động xóa toast sau khi ẩn
            toastElement.addEventListener('hidden.bs.toast', () => {
                toastElement.remove();
            });
        }

        // Hàm format thời gian từ giây sang phút:giây
        function formatTime(seconds) {
            if (seconds <= 0) return "00:00";
            const minutes = Math.floor(seconds / 60);
            const remainingSeconds = seconds % 60;
            return `${minutes.toString().padStart(2, '0')}:${remainingSeconds.toString().padStart(2, '0')}`;
        }

        // Hàm tạo status badge
        function createStatusBadge(orderStatus) {
            if (orderStatus == 1) {
                return '<span class="status-badge status-waiting">Chờ thanh toán</span>';
            } else if (orderStatus == 4) {
                return '<span class="status-badge status-paid">Đã thanh toán</span>';
            } else {
                return '<span class="status-badge">Không xác định</span>';
            }
        }

        // Hàm tạo countdown element
        function createCountdownElement(seconds, orderId, orderStatus = 1) {
            // Nếu đã thanh toán (status = 4), hiển thị "--"
            if (orderStatus == 4) {
                return `<span class="countdown-cell countdown-paid" data-order-id="${orderId}" data-remaining="0" data-status="4">--</span>`;
            }

            let timeClass = 'countdown-normal';
            if (seconds <= 300) timeClass = 'countdown-urgent'; // Dưới 5 phút
            else if (seconds <= 600) timeClass = 'countdown-warning'; // Dưới 10 phút

            return `<span class="countdown-cell ${timeClass}" data-order-id="${orderId}" data-remaining="${seconds}" data-status="${orderStatus}">${formatTime(seconds)}</span>`;
        }

        // Hàm cập nhật tất cả countdown
        function updateAllCountdowns() {
            const countdownElements = document.querySelectorAll('.countdown-cell');
            countdownElements.forEach(element => {
                const orderStatus = element.getAttribute('data-status');

                // Nếu đã thanh toán (status = 4), giữ nguyên "--"
                if (orderStatus == '4') {
                    element.textContent = '--';
                    element.className = 'countdown-cell countdown-paid';
                    return;
                }

                let remaining = parseInt(element.getAttribute('data-remaining'));
                if (remaining > 0) {
                    remaining--;
                    element.setAttribute('data-remaining', remaining);
                    element.textContent = formatTime(remaining);

                    // Cập nhật class theo thời gian còn lại
                    element.className = 'countdown-cell';
                    if (remaining <= 300) element.classList.add('countdown-urgent');
                    else if (remaining <= 600) element.classList.add('countdown-warning');
                    else element.classList.add('countdown-normal');

                    // Cập nhật modal nếu đang mở
                    const modalTimeLeft = document.getElementById('modalTimeLeft');
                    if (modalTimeLeft && currentModalOrderNumber) {
                        const orderIdFromElement = element.getAttribute('data-order-id');
                        if (orderIdFromElement === currentModalOrderNumber) {
                            modalTimeLeft.textContent = formatTime(remaining);
                            modalTimeLeft.className = 'countdown-text';
                            if (remaining <= 300) modalTimeLeft.classList.add('countdown-urgent');
                            else if (remaining <= 600) modalTimeLeft.classList.add('countdown-warning');
                            else modalTimeLeft.classList.add('countdown-normal');
                        }
                    }
                } else {
                    element.textContent = "Hết hạn";
                    element.className = 'countdown-cell countdown-urgent';
                }
            });
        }

        // Hàm chuẩn hóa tên ngân hàng
        function normalizeBankName(userInput) {
            if (!userInput || typeof userInput !== 'string') {
                return {
                    bankName: null,
                    displayName: `<span class="text-danger bank-text" title="Không xác định">Không xác định</span>`
                };
            }

            // Hàm bỏ dấu & chuẩn hóa chuỗi
            function normalize(str) {
                return str
                    .normalize("NFD")
                    .replace(/[\u0300-\u036f]/g, "") // Bỏ dấu tiếng Việt
                    .toLowerCase()
                    .replace(/[^a-z0-9\s]/g, " ") // Giữ lại chữ + số + khoảng trắng
                    .replace(/\s+/g, " ") // Gộp nhiều khoảng trắng
                    .trim();
            }

            const normalizedInput = normalize(userInput);
            let bestMatch = null;
            let maxScore = 0;

            for (const [bankKey, bankData] of Object.entries(BANK_MAP)) {
                let score = 0;

                for (const keywordRaw of bankData.keywords) {
                    const keyword = normalize(keywordRaw);

                    // Regex: match chính xác theo ranh giới từ
                    const regex = new RegExp(`(^|\\s)${keyword}(?=\\s|$)`, "i");

                    if (regex.test(normalizedInput)) {
                        score += 10;
                    }
                }

                if (score > maxScore) {
                    maxScore = score;
                    bestMatch = bankData.standardName;
                }
            }

            if (bestMatch) {
                const truncatedName = bestMatch.length > 18 ? bestMatch.substring(0, 18) + '...' : bestMatch;
                return {
                    bankName: bestMatch,
                    displayName: `<span class="text-success bank-text" title="${bestMatch}">${truncatedName}</span>`
                };
            } else {
                const truncatedInput = userInput.length > 16 ? userInput.substring(0, 16) + '...' : userInput;
                return {
                    bankName: null,
                    displayName: `<span class="text-danger bank-text" title="${userInput}">${truncatedInput}</span>`
                };
            }
        }

        // Hàm tạo mã QR
        function generateQrCode(bankName, accountNumber, amount, orderNumber = '') {
            // Lấy contentType hiện tại từ biến global
            const contentType = descriptionPaymentType;

            // Xử lý amount - chỉ lấy phần nguyên, loại bỏ phần thập phân
            let cleanAmount = '';
            if (amount) {
                let amountStr = amount.toString()
                    .replace(/đ/g, '') // Xóa ký tự đ
                    .replace(/\s/g, '') // Xóa khoảng trắng
                    .trim();

                // Tách phần nguyên và phần thập phân
                // Kiểm tra dấu phẩy cuối (phần thập phân theo kiểu Việt Nam: 508.179,46)
                if (amountStr.includes(',')) {
                    amountStr = amountStr.split(',')[0]; // Chỉ lấy phần trước dấu phẩy
                }

                // Kiểm tra dấu chấm cuối (phần thập phân theo kiểu Anh: 508179.46) 
                // Chỉ xử lý nếu có ít nhất 3 chữ số trước dấu chấm cuối cùng
                const lastDotIndex = amountStr.lastIndexOf('.');
                if (lastDotIndex > 0) {
                    const afterDot = amountStr.substring(lastDotIndex + 1);
                    const beforeDot = amountStr.substring(0, lastDotIndex);
                    // Nếu phần sau dấu chấm cuối <= 2 chữ số, coi như phần thập phân
                    if (afterDot.length <= 2 && beforeDot.length >= 3) {
                        amountStr = beforeDot;
                    }
                }

                // Xóa tất cả dấu chấm còn lại (phân cách hàng nghìn)
                cleanAmount = amountStr.replace(/\./g, '');

                // Debug log để kiểm tra
                console.log('Amount processing:', {
                    original: amount,
                    processed: cleanAmount
                });
            }

            // Xử lý addInfo dựa trên contentType
            let addInfo = '';
            if (contentType === 'order_code' && orderNumber) {
                addInfo = `?addInfo=${encodeURIComponent(orderNumber)}`;
                if (cleanAmount) {
                    addInfo += `&amount=${cleanAmount}`;
                }
            } else {
                // Nếu không có order code nhưng có amount
                if (cleanAmount) {
                    addInfo = `?amount=${cleanAmount}`;
                }
            }

            // Tạo URL QR
            const qrUrl = `https://img.vietqr.io/image/${bankName}-${accountNumber}-qr_only.png${addInfo}`;

            console.log('Generated QR URL with contentType:', contentType, '- URL:', qrUrl);
            return qrUrl;
        }

        // Gọi API lấy danh sách đơn hàng
        async function fetchOrderList() {
            try {
                const response = await fetch('/bingx/get_orders.php', {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                });

                const data = await response.json();
                console.log('API Response:', data); // Ghi log phản hồi API

                if (data.code === 0 && Array.isArray(data.orders)) {
                    if (isFirstLoad) {
                        console.log('Tải dữ liệu thành công!', 'Đã lấy được danh sách đơn hàng');
                        isFirstLoad = false;
                    }
                    return data.orders;
                } else if (data.code == -1) {
                    window.location.href = "/bingx/logout.php";
                } else {
                    console.log('Lỗi kết nối!', 'Không thể lấy danh sách đơn hàng');
                    return [];
                }
            } catch (error) {
                console.error('Lỗi hệ thống!', 'Không thể kết nối đến server');
                return [];
            }
        }

        // Hàm render một đơn hàng lên bảng
        function renderOrder(order) {
            const tbody = document.getElementById('qrTableBody');

            // Xóa hàng thông báo nếu tồn tại
            const emptyRow = tbody.querySelector('.empty-row');
            if (emptyRow) {
                emptyRow.remove();
            }

            // Normalize bank name
            const bankInfo = normalizeBankName(order.paymentInfo.bankName);

            // Tạo status badge
            const statusBadge = createStatusBadge(order.orderStatus);

            // Tạo countdown element
            const countdownHtml = createCountdownElement(order.remainingOrderExpirySeconds || 0, order.orderNo, order.orderStatus);

            let qrCellContent = '';

            // Kiểm tra trạng thái đơn hàng
            if (order.orderStatus == 4) {
                // Đã thanh toán - hiển thị text thay vì QR
                qrCellContent = '<div class="paid-text">Đã thanh toán</div>';
            } else {
                // Chưa thanh toán - hiển thị QR hoặc dropdown
                if (bankInfo.bankName) {
                    // Có nhận diện được ngân hàng - tạo QR code
                    const qrUrl = generateQrCode(
                        bankInfo.bankName,
                        order.paymentInfo.bankNumber,
                        order.amount,
                        order.orderNo
                    );

                    qrCellContent = `
                            <div class="qr-container">
                                <img src="${qrUrl}" alt="QR Code" class="qr-image" onclick="showQrModal('${qrUrl}', '${order.orderNo}', '${bankInfo.bankName}', '${order.paymentInfo.bankNumber}', '${order.amount}', '${order.sellerInfo.realName}', ${order.remainingOrderExpirySeconds || 0})">
                            </div>
                        `;
                } else {
                    // Không nhận diện được ngân hàng - hiển thị dropdown
                    qrCellContent = createBankSelectDropdown(
                        order.orderNo,
                        order.paymentInfo.bankNumber,
                        order.amount,
                        order.sellerInfo.realName,
                        order.remainingOrderExpirySeconds || 0
                    );
                }
            }

            // Create HTML for the order row
            const orderRowHtml = `
                <tr data-order-id="${order.orderNo}">
                    <td>${statusBadge}</td>
                    <td><span class="order-id">${order.orderNo}</span></td>
                    <td><strong>${order.quantity} USDT</strong></td>
                    <td><span class="price-cell">${parseInt(order.price).toLocaleString('vi-VN')} ₫</span></td>
                    <td><span class="amount-cell">${parseInt(order.amount).toLocaleString('vi-VN')} ₫</span></td>
                    <td>${countdownHtml}</td>
                    <td><span class="seller-info">${order.sellerInfo.realName}</span></td>
                    <td>
                        <div class="bank-info">
                            <div class="bank-name">${bankInfo.displayName}</div>
                            <div class="bank-account">${order.paymentInfo.bankNumber}</div>
                        </div>
                    </td>
                    <td>${qrCellContent}</td>
                </tr>
            `;

            // Append the row to the table body
            tbody.insertAdjacentHTML('beforeend', orderRowHtml);
        }

        // Hàm xóa đơn hàng khỏi bảng
        function removeOrderFromTable(orderNumber) {
            const row = document.querySelector(`tr[data-order-id="${orderNumber}"]`);
            if (row) {
                row.remove();
            }
        }

        // Biến lưu orderNumber hiện tại trong modal
        let currentModalOrderNumber = null;

        // Hàm hiển thị modal QR
        function showQrModal(qrUrl, orderNumber, bankName, accountNumber, amount, sellerName, remainingSeconds = 0) {
            // Lưu orderNumber để sử dụng cho nút đánh dấu
            currentModalOrderNumber = orderNumber;

            // Regenerate QR URL với contentType hiện tại để đảm bảo đúng
            const normalizedBankInfo = normalizeBankName(bankName);
            const currentQrUrl = generateQrCode(
                normalizedBankInfo.bankName || bankName,
                accountNumber,
                amount,
                orderNumber
            );

            // Cập nhật modal QR
            const qrImage = document.getElementById('qrImage');
            const modalOrderId = document.getElementById('modalOrderId');
            const modalBank = document.getElementById('modalBank');
            const modalAccount = document.getElementById('modalAccount');
            const modalAmount = document.getElementById('modalAmount');
            const modalTimeLeft = document.getElementById('modalTimeLeft');
            const modalSeller = document.getElementById('modalSeller');

            if (qrImage) qrImage.src = currentQrUrl;
            if (modalOrderId) modalOrderId.textContent = orderNumber;
            if (modalBank) modalBank.textContent = bankName;
            if (modalAccount) modalAccount.textContent = accountNumber;
            if (modalAmount) modalAmount.textContent = `${parseInt(amount).toLocaleString('vi-VN')} đ`;
            if (modalSeller) modalSeller.textContent = sellerName;

            // Cập nhật thời gian còn lại
            if (modalTimeLeft) {
                modalTimeLeft.textContent = formatTime(remainingSeconds);
                modalTimeLeft.className = 'countdown-text';
                if (remainingSeconds <= 300) modalTimeLeft.classList.add('countdown-urgent');
                else if (remainingSeconds <= 600) modalTimeLeft.classList.add('countdown-warning');
                else modalTimeLeft.classList.add('countdown-normal');
            }

            // Reset nút đánh dấu về trạng thái ban đầu
            const modalMarkPaidBtn = document.getElementById('modalMarkPaidBtn');
            if (modalMarkPaidBtn) {
                modalMarkPaidBtn.disabled = false;
                modalMarkPaidBtn.className = 'btn btn-success me-2';
                modalMarkPaidBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Đã thanh toán';
            }

            // Hiển thị modal
            const qrModal = new bootstrap.Modal(document.getElementById('qrModal'));
            qrModal.show();
        }

        // Hàm đánh dấu đơn hàng từ modal
        async function markOrderFromModal() {
            if (!currentModalOrderNumber) {
                console.log('Lỗi!', 'Không tìm thấy mã đơn hàng');
                return;
            }

            const modalButton = document.getElementById('modalMarkPaidBtn');

            try {
                // Disable button và thay đổi text
                modalButton.disabled = true;
                const originalHtml = modalButton.innerHTML;
                modalButton.innerHTML = '<i class="bi bi-arrow-repeat me-1" style="animation: spin 1s linear infinite;"></i>Đang xử lý...';

                // Tạo FormData để gửi dưới dạng form POST
                const formData = new FormData();
                formData.append('order_id', currentModalOrderNumber);

                const response = await fetch('/bingx/mark_order_as_paid.php', {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.status === 1) {
                    // Thành công - đổi màu và text
                    modalButton.className = 'btn btn-success me-2';
                    modalButton.innerHTML = '<i class="bi bi-check-circle me-1"></i>Đã thanh toán';
                    modalButton.disabled = true;

                    // Hiển thị toast thành công
                    showToast('success', 'Thành công!', 'Đã đánh dấu đơn hàng đã thanh toán');

                    // Đóng modal sau 1 giây và reload data
                    setTimeout(() => {
                        const qrModal = bootstrap.Modal.getInstance(document.getElementById('qrModal'));
                        if (qrModal) {
                            qrModal.hide();
                        }

                        // Gọi lại handleQrGenerator để tải lại data
                        handleQrGenerator();
                    }, 1000);

                } else {
                    // Lỗi - khôi phục button
                    modalButton.disabled = false;
                    modalButton.innerHTML = originalHtml;

                    // Hiển thị toast lỗi
                    showToast('error', 'Lỗi!', data.message || 'Không thể đánh dấu đơn hàng');
                }

            } catch (error) {
                console.error('Error marking order as paid from modal:', error);

                // Khôi phục button
                modalButton.disabled = false;
                modalButton.innerHTML = originalHtml;

                // Hiển thị toast lỗi hệ thống
                showToast('error', 'Lỗi hệ thống!', 'Không thể kết nối đến server');
            }
        }

        // Hàm tạo dropdown select ngân hàng
        function createBankSelectDropdown(orderNo, accountNumber, amount, sellerName, remainingSeconds) {
            const bankOptions = Object.entries(BANK_MAP)
                .map(([key, bank]) => `<option value="${key}">${bank.standardName}</option>`)
                .join('');

            return `
                    <select class="form-select form-select-sm bank-select" 
                            onchange="handleBankSelect(this, '${orderNo}', '${accountNumber}', '${amount}', '${sellerName}', ${remainingSeconds})"
                            style="min-width: 120px;">
                        <option value="">Chọn ngân hàng...</option>
                        ${bankOptions}
                    </select>
                `;
        }

        // Hàm xử lý khi chọn ngân hàng từ select
        function handleBankSelect(selectElement, orderNumber, accountNumber, amount, sellerName, remainingSeconds = 0) {
            const selectedBankKey = selectElement.value;

            if (!selectedBankKey) {
                return;
            }

            const selectedBankName = BANK_MAP[selectedBankKey].standardName;

            // Tạo QR code với ngân hàng đã chọn
            const qrUrl = generateQrCode(selectedBankKey, accountNumber, amount, orderNumber);

            // Tạo QR image với click handler
            const qrImage = `
                    <div class="qr-container">
                        <img src="${qrUrl}" 
                             alt="QR Code" 
                             class="qr-image" 
                             onclick="showQrModal('${qrUrl}', '${orderNumber}', '${selectedBankName}', '${accountNumber}', '${amount}', '${sellerName}', ${remainingSeconds})"
                             title="Bấm để xem QR lớn">
                    </div>
                `;

            // Cập nhật QR trong cột QR
            const row = selectElement.closest('tr');
            const qrCell = row.querySelector('td:last-child');
            if (qrCell) {
                qrCell.innerHTML = qrImage;
            }

            // Cập nhật tên ngân hàng trong cột ngân hàng
            const bankCell = row.querySelector('.bank-name');
            if (bankCell) {
                const truncatedName = selectedBankName.length > 18 ? selectedBankName.substring(0, 18) + '...' : selectedBankName;
                bankCell.innerHTML = `<span class="text-success bank-text" title="${selectedBankName}">${truncatedName}</span>`;
            }

            // Hiển thị thông báo thành công
            console.log('Thành công!', `Đã tạo mã QR cho ngân hàng ${selectedBankName}`);
        }

        // Hàm chính để xử lý
        async function handleQrGenerator() {
            // Lấy danh sách lệnh từ API
            const orders = await fetchOrderList();
            console.log('Fetched Orders:', orders); // Ghi log danh sách đơn hàng

            const tbody = document.getElementById('qrTableBody');

            if (!orders || orders.length === 0) {
                // Nếu không có đơn hàng nào, xóa loading và hiển thị thông báo
                tbody.innerHTML = `
                    <tr>
                        <td colspan="9" class="empty-row">
                            <i>📭</i>
                            <div>Không có đơn hàng nào</div>
                        </td>
                    </tr>
                `;
                orderData = []; // Clear orderData
                return;
            }

            const ordersMap = new Map(orders.map(order => [order.orderNo, order]));
            const orderDataMap = new Map(orderData.map(order => [order.orderNo, order]));

            // 1. Xóa các đơn hàng không còn tồn tại trong API response
            orderData = orderData.filter(order => {
                if (!ordersMap.has(order.orderNo)) {
                    // Xóa khỏi bảng
                    removeOrderFromTable(order.orderNo);
                    console.log('Removed order:', order.orderNo);
                    return false; // Xóa khỏi orderData
                }
                return true; // Giữ lại
            });

            // 2. Thêm đơn hàng mới và cập nhật đơn hàng có thay đổi
            orders.forEach(order => {
                const existingOrder = orderDataMap.get(order.orderNo);

                if (!existingOrder) {
                    // Đơn hàng mới - thêm vào orderData và render
                    orderData.push(order);
                    renderOrder(order);
                    console.log('Rendered new order:', order.orderNo);
                } else {
                    // Kiểm tra xem có thay đổi gì quan trọng không
                    const hasStatusChange = existingOrder.orderStatus !== order.orderStatus;
                    const hasTimeChange = Math.abs((existingOrder.remainingOrderExpirySeconds || 0) - (order.remainingOrderExpirySeconds || 0)) > 5; // Chỉ update nếu chênh lệch > 5 giây

                    if (hasStatusChange || hasTimeChange) {
                        console.log(`Order ${order.orderNo} updated:`, {
                            statusChange: hasStatusChange ? `${existingOrder.orderStatus} → ${order.orderStatus}` : 'No change',
                            timeChange: hasTimeChange ? `${existingOrder.remainingOrderExpirySeconds} → ${order.remainingOrderExpirySeconds}` : 'No significant change'
                        });

                        // Xóa order cũ khỏi bảng
                        removeOrderFromTable(order.orderNo);

                        // Cập nhật order trong orderData
                        const orderIndex = orderData.findIndex(o => o.orderNo === order.orderNo);
                        if (orderIndex !== -1) {
                            orderData[orderIndex] = order;
                        }

                        // Render lại order với data mới
                        renderOrder(order);
                        console.log('Re-rendered updated order:', order.orderNo);
                    }
                }
            });

            console.log('Final orderData:', orderData); // Ghi log dữ liệu cuối cùng
        }

        // Hàm đánh dấu đơn hàng đã thanh toán
        async function markOrderAsPaid(orderNumber, buttonElement) {
            try {
                buttonElement.disabled = true;
                const originalHtml = buttonElement.innerHTML;
                buttonElement.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i>Đang xử lý...';

                const response = await fetch('/binance/order/mark_order_as_paid', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        order_id: orderNumber
                    })
                });

                const data = await response.json();

                if (data.status === 1) {
                    buttonElement.className = 'btn btn-sm btn-success';
                    buttonElement.innerHTML = '<i class="bx bx-check me-1"></i>Đã thanh toán';
                    buttonElement.disabled = true;

                    console.log('Thành công!', 'Đã đánh dấu đơn hàng đã thanh toán');
                } else {
                    buttonElement.disabled = false;
                    buttonElement.innerHTML = originalHtml;

                    console.log('Lỗi!', data.message || 'Không thể đánh dấu đơn hàng');
                }

            } catch (error) {
                console.error('Lỗi hệ thống!', 'Không thể kết nối đến server');

                buttonElement.disabled = false;
                buttonElement.innerHTML = originalHtml;
            }
        }

        // Làm các function có thể truy cập global
        window.refreshQRData = refreshQRData;
        window.showQrModal = showQrModal;
        window.handleBankSelect = handleBankSelect;
        window.markOrderAsPaid = markOrderAsPaid;
        window.markOrderFromModal = markOrderFromModal;

        // Khởi chạy lần đầu
        handleQrGenerator();

        // Tự động tải lại dữ liệu mỗi 15 giây
        setInterval(handleQrGenerator, 10000);

        // Cập nhật countdown mỗi giây
        setInterval(updateAllCountdowns, 1000);
    });
</script>