const crypto = require('crypto');

class QRService {
  constructor() {
    this.BANK_MAP = {
      'Techcombank': {
        standardName: 'Techcombank',
        keywords: ['techcombank', 'techcombanh', 'tcb', 'techcom'],
        priority: 1
      },
      'ACB': {
        standardName: 'ACB',
        keywords: ['acb', 'acbbank', 'a c b'],
        priority: 1
      },
      'Sacombank': {
        standardName: 'Sacombank',
        keywords: ['sacombank', 'sacom'],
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
  }

  /**
   * Chuẩn hóa tên ngân hàng
   */
  normalizeBankName(userInput) {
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

    for (const [bankKey, bankData] of Object.entries(this.BANK_MAP)) {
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

  /**
   * Tạo VietQR
   */
  generateVietQR({ bankName, accountNumber, amount, orderNo, contentType = 'order_code' }) {
    // Xử lý amount - chỉ lấy phần nguyên, loại bỏ phần thập phân
    let cleanAmount = '';
    if (amount) {
      let amountStr = amount.toString()
        .replace(/đ/g, '') // Xóa ký tự đ
        .replace(/\s/g, '') // Xóa khoảng trắng
        .trim();

      // Tách phần nguyên và phần thập phân
      if (amountStr.includes(',')) {
        amountStr = amountStr.split(',')[0]; // Chỉ lấy phần trước dấu phẩy
      }

      const lastDotIndex = amountStr.lastIndexOf('.');
      if (lastDotIndex > 0) {
        const afterDot = amountStr.substring(lastDotIndex + 1);
        const beforeDot = amountStr.substring(0, lastDotIndex);
        if (afterDot.length <= 2 && beforeDot.length >= 3) {
          amountStr = beforeDot;
        }
      }

      cleanAmount = amountStr.replace(/\./g, '');
    }

    // Xử lý addInfo dựa trên contentType
    let addInfo = '';
    if (contentType === 'order_code' && orderNo) {
      addInfo = `?addInfo=${encodeURIComponent(orderNo)}`;
      if (cleanAmount) {
        addInfo += `&amount=${cleanAmount}`;
      }
    } else {
      if (cleanAmount) {
        addInfo = `?amount=${cleanAmount}`;
      }
    }

    // Tạo URL QR
    const qrUrl = `https://img.vietqr.io/image/${bankName}-${accountNumber}-qr_only.png${addInfo}`;

    return {
      qrUrl,
      bankName,
      accountNumber,
      amount: cleanAmount,
      orderNo,
      contentType
    };
  }

  /**
   * Tạo QR cho đơn hàng
   */
  async generateOrderQR(orderDetail, contentType = 'order_code') {
    const { paymentInfo, amount, orderNo } = orderDetail;
    
    if (!paymentInfo || !paymentInfo.bankName || !paymentInfo.bankNumber) {
      throw new Error('Thiếu thông tin thanh toán');
    }

    // Chuẩn hóa tên ngân hàng
    const normalizedBank = this.normalizeBankName(paymentInfo.bankName);
    
    if (!normalizedBank.bankName) {
      throw new Error('Không thể nhận diện ngân hàng');
    }

    return this.generateVietQR({
      bankName: normalizedBank.bankName,
      accountNumber: paymentInfo.bankNumber,
      amount,
      orderNo,
      contentType
    });
  }

  /**
   * Tạo QR thanh toán crypto
   */
  async generatePaymentQR({ amount, currency, address, network, description }) {
    const qrData = {
      platform: 'BingX',
      type: 'payment',
      amount: parseFloat(amount),
      currency: currency,
      address: address,
      network: network,
      description: description,
      timestamp: Date.now()
    };

    return {
      qrData: JSON.stringify(qrData),
      displayData: {
        amount: `${amount} ${currency}`,
        currency,
        network,
        address,
        description
      }
    };
  }

  /**
   * Format thời gian từ giây sang phút:giây
   */
  formatTime(seconds) {
    if (seconds <= 0) return "00:00";
    const minutes = Math.floor(seconds / 60);
    const remainingSeconds = seconds % 60;
    return `${minutes.toString().padStart(2, '0')}:${remainingSeconds.toString().padStart(2, '0')}`;
  }

  /**
   * Tạo status badge
   */
  createStatusBadge(orderStatus) {
    if (orderStatus == 1) {
      return '<span class="status-badge status-waiting">Chờ thanh toán</span>';
    } else if (orderStatus == 4) {
      return '<span class="status-badge status-paid">Đã thanh toán</span>';
    } else {
      return '<span class="status-badge">Không xác định</span>';
    }
  }

  /**
   * Tạo countdown element
   */
  createCountdownElement(seconds, orderId, orderStatus = 1) {
    if (orderStatus == 4) {
      return `<span class="countdown-cell countdown-paid" data-order-id="${orderId}" data-remaining="0" data-status="4">--</span>`;
    }

    let timeClass = 'countdown-normal';
    if (seconds <= 300) timeClass = 'countdown-urgent'; // Dưới 5 phút
    else if (seconds <= 600) timeClass = 'countdown-warning'; // Dưới 10 phút

    return `<span class="countdown-cell ${timeClass}" data-order-id="${orderId}" data-remaining="${seconds}" data-status="${orderStatus}">${this.formatTime(seconds)}</span>`;
  }
}

module.exports = QRService;