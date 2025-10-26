const Ad = require('../models/Ad');
const User = require('../models/User');
const BingXService = require('../services/BingXService');

class AdController {
  /**
   * Lấy danh sách quảng cáo của merchant
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async getMyAdverts(req, res) {
    try {
      const { advertNo } = req.query;

      // Lấy user từ database
      const user = await User.findOne({ api_status: 1 }).sort({ created_at: -1 });
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy user có API key'
        });
      }

      // Khởi tạo BingX service
      const bingxService = new BingXService(user.api_key, user.secret_key);

      // Lấy quảng cáo từ BingX
      const bingxAdverts = await bingxService.getMyAdverts(advertNo);

      if (bingxAdverts.code !== 0) {
        return res.status(400).json({
          success: false,
          message: bingxAdverts.message || 'Lỗi khi lấy danh sách quảng cáo'
        });
      }

      res.json({
        success: true,
        data: bingxAdverts.data
      });

    } catch (error) {
      console.error('Error in getMyAdverts:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi lấy danh sách quảng cáo',
        error: error.message
      });
    }
  }

  /**
   * Lấy chi tiết quảng cáo
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async getAdDetail(req, res) {
    try {
      const { advertNo } = req.params;

      if (!advertNo) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu advertNo'
        });
      }

      // Lấy user từ database
      const user = await User.findOne({ api_status: 1 }).sort({ created_at: -1 });
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy user có API key'
        });
      }

      // Khởi tạo BingX service
      const bingxService = new BingXService(user.api_key, user.secret_key);

      // Lấy chi tiết quảng cáo từ BingX
      const adDetail = await bingxService.getMyAdverts(advertNo);

      if (adDetail.code !== 0) {
        return res.status(400).json({
          success: false,
          message: adDetail.message || 'Lỗi khi lấy chi tiết quảng cáo'
        });
      }

      res.json({
        success: true,
        data: adDetail.data
      });

    } catch (error) {
      console.error('Error in getAdDetail:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi lấy chi tiết quảng cáo',
        error: error.message
      });
    }
  }

  /**
   * Chỉnh sửa quảng cáo
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async modifyAdvert(req, res) {
    try {
      const {
        advertNo,
        price,
        minPerOrderAmount,
        maxPerOrderAmount,
        userPaymentMethods,
        userMatchConditions,
        autoReplyMsg
      } = req.body;

      if (!advertNo) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu advertNo'
        });
      }

      // Lấy user từ database
      const user = await User.findOne({ api_status: 1 }).sort({ created_at: -1 });
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy user có API key'
        });
      }

      // Khởi tạo BingX service
      const bingxService = new BingXService(user.api_key, user.secret_key);

      // Chuẩn bị parameters
      const params = {
        advertNo: parseInt(advertNo),
        price: price ? parseFloat(price) : undefined,
        minPerOrderAmount: minPerOrderAmount ? parseFloat(minPerOrderAmount) : undefined,
        maxPerOrderAmount: maxPerOrderAmount ? parseFloat(maxPerOrderAmount) : undefined,
        userPaymentMethods: userPaymentMethods || undefined,
        userMatchConditions: userMatchConditions || undefined,
        autoReplyMsg: autoReplyMsg || undefined
      };

      // Loại bỏ các field undefined
      Object.keys(params).forEach(key => {
        if (params[key] === undefined) {
          delete params[key];
        }
      });

      // Chỉnh sửa quảng cáo
      const result = await bingxService.modifyAdvert(params);

      res.json({
        success: true,
        data: result
      });

    } catch (error) {
      console.error('Error in modifyAdvert:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi chỉnh sửa quảng cáo',
        error: error.message
      });
    }
  }

  /**
   * Lấy quảng cáo thị trường
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async getMarketAdverts(req, res) {
    try {
      const { tradeType = 1 } = req.query;

      // Lấy user từ database
      const user = await User.findOne({ api_status: 1 }).sort({ created_at: -1 });
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy user có API key'
        });
      }

      // Khởi tạo BingX service
      const bingxService = new BingXService(user.api_key, user.secret_key);

      // Lấy quảng cáo thị trường
      const marketAdverts = await bingxService.getMarketAdverts(parseInt(tradeType));

      res.json({
        success: true,
        data: marketAdverts
      });

    } catch (error) {
      console.error('Error in getMarketAdverts:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi lấy quảng cáo thị trường',
        error: error.message
      });
    }
  }

  /**
   * Thêm quảng cáo vào database
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async addAd(req, res) {
    try {
      const { ad_id, price, type, step, trans_amount } = req.body;

      if (!ad_id || !price || !type || !step || !trans_amount) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu thông tin bắt buộc'
        });
      }

      // Lấy user từ database
      const user = await User.findOne({ api_status: 1 }).sort({ created_at: -1 });
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy user có API key'
        });
      }

      // Kiểm tra quảng cáo đã tồn tại
      const existingAd = await Ad.findOne({ ad_id });
      if (existingAd) {
        return res.status(400).json({
          success: false,
          message: 'Quảng cáo đã tồn tại'
        });
      }

      // Tạo quảng cáo mới
      const newAd = new Ad({
        user_id: user._id,
        ad_id,
        price: parseFloat(price),
        type: type.toLowerCase(),
        step: parseInt(step),
        trans_amount: parseFloat(trans_amount),
        status: 1
      });

      await newAd.save();

      res.json({
        success: true,
        message: 'Thêm quảng cáo thành công',
        data: newAd
      });

    } catch (error) {
      console.error('Error in addAd:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi thêm quảng cáo',
        error: error.message
      });
    }
  }

  /**
   * Xóa quảng cáo
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async removeAd(req, res) {
    try {
      const { ad_id } = req.params;

      if (!ad_id) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu ad_id'
        });
      }

      // Lấy user từ database
      const user = await User.findOne({ api_status: 1 }).sort({ created_at: -1 });
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy user có API key'
        });
      }

      // Tìm và xóa quảng cáo
      const ad = await Ad.findOneAndDelete({ 
        ad_id, 
        user_id: user._id 
      });

      if (!ad) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy quảng cáo'
        });
      }

      res.json({
        success: true,
        message: 'Xóa quảng cáo thành công'
      });

    } catch (error) {
      console.error('Error in removeAd:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi xóa quảng cáo',
        error: error.message
      });
    }
  }

  /**
   * Bật/tắt quảng cáo
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async toggleAdStatus(req, res) {
    try {
      const { ad_id } = req.params;
      const { status } = req.body;

      if (!ad_id || status === undefined) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu ad_id hoặc status'
        });
      }

      // Lấy user từ database
      const user = await User.findOne({ api_status: 1 }).sort({ created_at: -1 });
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy user có API key'
        });
      }

      // Cập nhật trạng thái quảng cáo
      const ad = await Ad.findOneAndUpdate(
        { ad_id, user_id: user._id },
        { status: parseInt(status) },
        { new: true }
      );

      if (!ad) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy quảng cáo'
        });
      }

      res.json({
        success: true,
        message: 'Cập nhật trạng thái quảng cáo thành công',
        data: ad
      });

    } catch (error) {
      console.error('Error in toggleAdStatus:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi cập nhật trạng thái quảng cáo',
        error: error.message
      });
    }
  }
}

module.exports = new AdController();
