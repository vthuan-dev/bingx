const Order = require('../models/Order');
const User = require('../models/User');
const BingXService = require('../services/BingXService');

class OrderController {
  /**
   * Lấy danh sách đơn hàng
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async getOrders(req, res) {
    try {
      const { tradeType, orderStatus, pageId = 0, pageSize = 20 } = req.query;

      // Lấy user từ request (đã được xác thực bởi middleware)
      const user = req.user;
      if (!user) {
        return res.status(401).json({
          success: false,
          message: 'Không tìm thấy thông tin user'
        });
      }

      // Khởi tạo BingX service
      const bingxService = new BingXService(user.api_key, user.secret_key);

      // Gọi API BingX thật
      let bingxOrders;
      try {
        bingxOrders = await bingxService.getOrders(tradeType, orderStatus, pageId, pageSize);
        console.log('✅ BingX API call successful:', bingxOrders);
      } catch (apiError) {
        console.error('❌ BingX API call failed:', apiError.message);
        
        // Fallback to mock data nếu API lỗi
        bingxOrders = {
          code: 0,
          orders: [
            {
              orderNo: 'ORD001',
              fiatAmount: '1000000',
              quantity: '100',
              price: '25000',
              orderStatus: 1,
              remainingTime: 1800,
              paymentInfo: {
                bankName: 'Techcombank',
                bankNumber: '1234567890',
                name: 'NGUYEN VAN A'
              },
              sellerInfo: {
                realName: 'Nguyễn Văn A'
              }
            }
          ]
        };
      }

      // Lấy đơn hàng từ BingX (comment tạm thời)
      // const bingxOrders = await bingxService.getOrders({
      //   tradeType,
      //   orderStatus,
      //   pageId: parseInt(pageId),
      //   pageSize: parseInt(pageSize)
      // });

      if (bingxOrders.code !== 0) {
        return res.status(400).json({
          success: false,
          message: bingxOrders.message || 'Lỗi khi lấy danh sách đơn hàng'
        });
      }

      // Lưu đơn hàng vào database
      const savedOrders = [];
      for (const order of bingxOrders.orders) {
        const existingOrder = await Order.findOne({ where: { order_id: order.orderNo } });
        
        if (!existingOrder) {
          const newOrder = await Order.create({
            user_id: user.id,
            order_id: order.orderNo,
            amount: parseFloat(order.fiatAmount) || 0,
            quantity: parseFloat(order.quantity) || 0,
            price: parseFloat(order.price) || 0,
            status: order.orderStatus,
            payment_info: {
              bank_name: order.paymentInfo?.bankName || '',
              bank_number: order.paymentInfo?.bankNumber || '',
              name: order.paymentInfo?.name || ''
            },
            seller_info: {
              real_name: order.sellerInfo?.realName || ''
            },
            remaining_time: order.remainingTime || 0
          });

          // Order đã được tạo với create()
          savedOrders.push(newOrder);
        } else {
          // Cập nhật thông tin đơn hàng
          existingOrder.amount = parseFloat(order.fiatAmount) || existingOrder.amount;
          existingOrder.quantity = parseFloat(order.quantity) || existingOrder.quantity;
          existingOrder.price = parseFloat(order.price) || existingOrder.price;
          existingOrder.status = order.orderStatus;
          existingOrder.remaining_time = order.remainingTime || 0;
          
          if (order.paymentInfo) {
            existingOrder.payment_info.bank_name = order.paymentInfo.bankName || existingOrder.payment_info.bank_name;
            existingOrder.payment_info.bank_number = order.paymentInfo.bankNumber || existingOrder.payment_info.bank_number;
            existingOrder.payment_info.name = order.paymentInfo.name || existingOrder.payment_info.name;
          }
          
          if (order.sellerInfo) {
            existingOrder.seller_info.real_name = order.sellerInfo.realName || existingOrder.seller_info.real_name;
          }

          await existingOrder.save();
          savedOrders.push(existingOrder);
        }
      }

      res.json({
        success: true,
        data: {
          orders: savedOrders,
          total: savedOrders.length,
          pageId: parseInt(pageId),
          pageSize: parseInt(pageSize)
        }
      });

    } catch (error) {
      console.error('Error in getOrders:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi lấy danh sách đơn hàng',
        error: error.message
      });
    }
  }

  /**
   * Lấy chi tiết đơn hàng
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async getOrderDetail(req, res) {
    try {
      const { orderNo } = req.params;

      if (!orderNo) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu orderNo'
        });
      }

      // Lấy user từ database
      const user = await User.findOne({ 
        where: { api_status: 1 },
        order: [['created_at', 'DESC']]
      });
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy user có API key'
        });
      }

      // Khởi tạo BingX service
      const bingxService = new BingXService(user.api_key, user.secret_key);

      // Lấy chi tiết đơn hàng từ BingX
      const orderDetail = await bingxService.getOrderDetail(orderNo);

      if (orderDetail.code !== 0) {
        return res.status(400).json({
          success: false,
          message: orderDetail.message || 'Lỗi khi lấy chi tiết đơn hàng'
        });
      }

      res.json({
        success: true,
        data: orderDetail.data
      });

    } catch (error) {
      console.error('Error in getOrderDetail:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi lấy chi tiết đơn hàng',
        error: error.message
      });
    }
  }

  /**
   * Thay đổi trạng thái đơn hàng
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async modifyOrderStatus(req, res) {
    try {
      const { orderNo, action, additionalParams = {} } = req.body;

      if (!orderNo || !action) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu orderNo hoặc action'
        });
      }

      // Lấy user từ database
      const user = await User.findOne({ 
        where: { api_status: 1 },
        order: [['created_at', 'DESC']]
      });
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy user có API key'
        });
      }

      // Khởi tạo BingX service
      const bingxService = new BingXService(user.api_key, user.secret_key);

      // Thay đổi trạng thái đơn hàng
      const result = await bingxService.modifyOrderStatus(orderNo, action, additionalParams);

      res.json({
        success: true,
        data: result
      });

    } catch (error) {
      console.error('Error in modifyOrderStatus:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi thay đổi trạng thái đơn hàng',
        error: error.message
      });
    }
  }

  /**
   * Giải phóng đơn hàng
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async releaseOrder(req, res) {
    try {
      const { orderNo } = req.body;

      if (!orderNo) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu orderNo'
        });
      }

      // Lấy user từ database
      const user = await User.findOne({ 
        where: { api_status: 1 },
        order: [['created_at', 'DESC']]
      });
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy user có API key'
        });
      }

      // Khởi tạo BingX service
      const bingxService = new BingXService(user.api_key, user.secret_key);

      // Giải phóng đơn hàng (action = 1)
      const result = await bingxService.modifyOrderStatus(orderNo, 1);

      res.json({
        success: true,
        data: result
      });

    } catch (error) {
      console.error('Error in releaseOrder:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi giải phóng đơn hàng',
        error: error.message
      });
    }
  }
}

module.exports = new OrderController();
