const crypto = require('crypto');
const axios = require('axios');

class BingXService {
  constructor(apiKey, secretKey) {
    this.apiKey = apiKey;
    this.secretKey = secretKey;
    this.baseUrl = process.env.BINGX_BASE_URL || 'https://open-api.bingx.com';
  }

  /**
   * Tạo signature cho BingX API
   * @param {Object} params - Parameters to sign
   * @returns {string} - HMAC SHA256 signature
   */
  createSignature(params) {
    const sortedParams = Object.keys(params)
      .sort()
      .map(key => `${key}=${params[key]}`)
      .join('&');
    
    return crypto.createHmac('sha256', this.secretKey)
      .update(sortedParams)
      .digest('hex');
  }

  /**
   * Tạo traceId (UUID v4 không dấu gạch)
   * @returns {string} - Trace ID
   */
  generateTraceId() {
    const data = crypto.randomBytes(16);
    data[6] = (data[6] & 0x0f) | 0x40;
    data[8] = (data[8] & 0x3f) | 0x80;
    return data.toString('hex').replace(/(.{8})(.{4})(.{4})(.{4})(.{12})/, '$1$2$3$4$5');
  }

  /**
   * Lấy danh sách đơn hàng từ BingX
   * @param {Object} options - Query options
   * @returns {Promise<Object>} - Orders data
   */
  async getOrders(options = {}) {
    const params = {
      pageId: options.pageId || 0,
      pageSize: options.pageSize || 20,
      timestamp: Date.now()
    };

    const signature = this.createSignature(params);
    const url = `${this.baseUrl}/openApi/p2p/v1/merchant/order/list?${this.buildQueryString(params)}&signature=${signature}`;

    try {
      const response = await axios.get(url, {
        headers: {
          'X-BX-APIKEY': this.apiKey
        }
      });

      return this.processOrdersResponse(response.data, options);
    } catch (error) {
      throw new Error(`BingX API Error: ${error.message}`);
    }
  }

  /**
   * Lấy chi tiết đơn hàng
   * @param {string} orderNo - Order number
   * @returns {Promise<Object>} - Order detail
   */
  async getOrderDetail(orderNo) {
    const params = {
      orderNo,
      timestamp: Date.now()
    };

    const signature = this.createSignature(params);
    const url = `${this.baseUrl}/openApi/p2p/v1/order/detail?${this.buildQueryString(params)}&signature=${signature}`;

    try {
      const response = await axios.get(url, {
        headers: {
          'X-BX-APIKEY': this.apiKey
        }
      });

      return this.processOrderDetailResponse(response.data);
    } catch (error) {
      throw new Error(`BingX API Error: ${error.message}`);
    }
  }

  /**
   * Thay đổi trạng thái đơn hàng
   * @param {string} orderNo - Order number
   * @param {number} action - Action code
   * @param {Object} additionalParams - Additional parameters
   * @returns {Promise<Object>} - Response data
   */
  async modifyOrderStatus(orderNo, action, additionalParams = {}) {
    const params = {
      orderNo,
      action,
      timestamp: Date.now(),
      ...additionalParams
    };

    const signature = this.createSignature(params);
    const payload = { ...params, signature };
    const traceId = this.generateTraceId();

    try {
      const response = await axios.post(
        `${this.baseUrl}/openApi/p2p/v1/merchant/order/modifyStatus`,
        payload,
        {
          headers: {
            'X-BX-APIKEY': this.apiKey,
            'traceId': traceId,
            'Content-Type': 'application/json'
          }
        }
      );

      return {
        httpCode: response.status,
        payload: this.buildQueryString(params),
        signature,
        traceId,
        response: response.data
      };
    } catch (error) {
      throw new Error(`BingX API Error: ${error.message}`);
    }
  }

  /**
   * Lấy quảng cáo của merchant
   * @param {string} advertNo - Advertisement number (optional)
   * @returns {Promise<Object>} - Advertisements data
   */
  async getMyAdverts(advertNo = null) {
    const params = {
      pageId: 0,
      pageSize: 20,
      timestamp: Date.now()
    };

    const signature = this.createSignature(params);
    const url = `${this.baseUrl}/openApi/p2p/v1/merchant/myAdvert?${this.buildQueryString(params)}&signature=${signature}`;

    try {
      const response = await axios.get(url, {
        headers: {
          'X-BX-APIKEY': this.apiKey
        }
      });

      return this.processAdvertsResponse(response.data, advertNo);
    } catch (error) {
      throw new Error(`BingX API Error: ${error.message}`);
    }
  }

  /**
   * Chỉnh sửa quảng cáo
   * @param {Object} params - Advertisement parameters
   * @returns {Promise<Object>} - Response data
   */
  async modifyAdvert(params) {
    if (!params.advertNo || !params.advertNo.toString()) {
      throw new Error('Missing or invalid advertNo');
    }

    const timestamp = Date.now();
    const payload = {
      ...params,
      timestamp
    };

    // Xử lý các field phức tạp
    if (payload.userPaymentMethods && Array.isArray(payload.userPaymentMethods)) {
      payload.userPaymentMethods = JSON.stringify(payload.userPaymentMethods);
    }
    if (payload.userMatchConditions && Array.isArray(payload.userMatchConditions)) {
      payload.userMatchConditions = JSON.stringify(payload.userMatchConditions);
    }

    const signature = this.createSignature(payload);
    const finalPayload = { ...payload, signature };
    const traceId = this.generateTraceId();

    try {
      const response = await axios.post(
        `${this.baseUrl}/openApi/p2p/v1/merchant/advert/modify`,
        finalPayload,
        {
          headers: {
            'Content-Type': 'application/json',
            'X-BX-APIKEY': this.apiKey,
            'traceId': traceId
          }
        }
      );

      return {
        httpCode: response.status,
        payload: this.buildQueryString(payload),
        signature,
        response: response.data
      };
    } catch (error) {
      throw new Error(`BingX API Error: ${error.message}`);
    }
  }

  /**
   * Lấy quảng cáo thị trường
   * @param {number} tradeType - Trade type (1: buy, 2: sell)
   * @returns {Promise<Object>} - Market advertisements
   */
  async getMarketAdverts(tradeType = 1) {
    const params = {
      pageId: 0,
      pageSize: 1,
      asset: 'USDT',
      fiatUnit: 'VND',
      tradeType,
      timestamp: Date.now()
    };

    const signature = this.createSignature(params);
    const url = `${this.baseUrl}/openApi/p2p/v1/advert/list?${this.buildQueryString(params)}&signature=${signature}`;

    try {
      const response = await axios.get(url, {
        headers: {
          'X-BX-APIKEY': this.apiKey,
          'Content-Type': 'application/json'
        }
      });

      return response.data;
    } catch (error) {
      throw new Error(`BingX API Error: ${error.message}`);
    }
  }

  /**
   * Xây dựng query string từ parameters
   * @param {Object} params - Parameters object
   * @returns {string} - Query string
   */
  buildQueryString(params) {
    return Object.keys(params)
      .map(key => `${encodeURIComponent(key)}=${encodeURIComponent(params[key])}`)
      .join('&');
  }

  /**
   * Xử lý response từ getOrders
   * @param {Object} data - Raw response data
   * @param {Object} options - Query options
   * @returns {Object} - Processed data
   */
  processOrdersResponse(data, options) {
    if (!data.data || !data.data.result) {
      return {
        code: data.code || -2,
        message: data.msg || 'No data returned',
        orders: []
      };
    }

    let orders = data.data.result;

    // Lọc theo tradeType nếu có
    if (options.tradeType) {
      const tradeType = typeof options.tradeType === 'string' 
        ? (options.tradeType.toLowerCase() === 'buy' ? 1 : 2)
        : options.tradeType;
      orders = orders.filter(order => order.tradeType === tradeType);
    }

    // Lọc theo orderStatus nếu có
    if (options.orderStatus) {
      orders = orders.filter(order => order.orderStatus === options.orderStatus);
    }

    return {
      code: data.code,
      orders: orders,
      total: orders.length
    };
  }

  /**
   * Xử lý response từ getOrderDetail
   * @param {Object} data - Raw response data
   * @returns {Object} - Processed data
   */
  processOrderDetailResponse(data) {
    if (!data.data) {
      return {
        code: data.code || -2,
        message: data.msg || 'No data returned',
        data: null
      };
    }

    // Xử lý thông tin thanh toán
    const paymentInfo = {
      name: null,
      bankName: null,
      bankNumber: null
    };

    if (data.data.userPaymentMethods && data.data.userPaymentMethods[0] && data.data.userPaymentMethods[0].fields) {
      data.data.userPaymentMethods[0].fields.forEach(field => {
        const fieldName = field.name?.trim();
        const value = field.value?.trim();

        if (fieldName === 'Bank Account Number') {
          paymentInfo.bankNumber = value;
        } else if (fieldName === 'Bank Name') {
          paymentInfo.bankName = value;
        } else if (fieldName === 'Name') {
          paymentInfo.name = value;
        }
      });
    }

    // Gắn thông tin thanh toán vào response
    data.data.paymentInfo = paymentInfo;
    delete data.data.userPaymentMethods;

    return data;
  }

  /**
   * Xử lý response từ getMyAdverts
   * @param {Object} data - Raw response data
   * @param {string} advertNo - Advertisement number to filter
   * @returns {Object} - Processed data
   */
  processAdvertsResponse(data, advertNo) {
    if (!data.data || !data.data.result) {
      return {
        code: data.code || -2,
        message: data.msg || 'No data returned',
        data: null
      };
    }

    // Lọc theo advertNo nếu có
    if (advertNo && data.data.result) {
      data.data.result = data.data.result.filter(ad => ad.advertNo == advertNo);
      data.data.total = data.data.result.length;
    }

    return data;
  }
}

module.exports = BingXService;
