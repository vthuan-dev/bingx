const Ad = require('../models/Ad');
const User = require('../models/User');
const BingXService = require('../services/BingXService');

class PriceController {
  /**
   * Thêm quảng cáo với giá tự động
   */
  async addAdWithPrice(req, res) {
    try {
      const { type_ads, ad_id, step, trans_amount } = req.body;

      if (!type_ads || !ad_id || !step || !trans_amount) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu thông tin bắt buộc'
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

      // Lấy thông tin quảng cáo từ BingX
      const bingxService = new BingXService(user.api_key, user.secret_key);
      const adverts = await bingxService.getMyAdverts(ad_id);

      if (!adverts.data || !adverts.data.result || adverts.data.result.length === 0) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy quảng cáo với ID này'
        });
      }

      const advert = adverts.data.result[0];

      // Tạo quảng cáo trong database
      const newAd = await Ad.create({
        user_id: user.id,
        ad_id: ad_id,
        price: advert.price || 0,
        type: type_ads,
        step: parseFloat(step),
        trans_amount: parseFloat(trans_amount),
        status: 1
      });

      res.json({
        success: true,
        message: `Thêm quảng cáo ${type_ads.toUpperCase()} thành công!`,
        data: {
          id: newAd.id,
          ad_id: newAd.ad_id,
          type: newAd.type,
          price: newAd.price,
          step: newAd.step,
          trans_amount: newAd.trans_amount,
          status: newAd.status
        }
      });

    } catch (error) {
      console.error('Error adding ad with price:', error);
      res.status(500).json({
        success: false,
        message: 'Có lỗi xảy ra khi thêm quảng cáo',
        error: error.message
      });
    }
  }

  /**
   * Lấy danh sách quảng cáo theo loại
   */
  async getAdsByType(req, res) {
    try {
      const { type } = req.query;

      if (!type || !['buy', 'sell'].includes(type)) {
        return res.status(400).json({
          success: false,
          message: 'Loại quảng cáo không hợp lệ'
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

      // Lấy quảng cáo từ database
      const ads = await Ad.findAll({
        where: { 
          user_id: user.id,
          type: type
        },
        order: [['created_at', 'DESC']]
      });

      res.json({
        success: true,
        ads: ads
      });

    } catch (error) {
      console.error('Error getting ads by type:', error);
      res.status(500).json({
        success: false,
        message: 'Có lỗi xảy ra khi lấy danh sách quảng cáo',
        error: error.message
      });
    }
  }

  /**
   * Toggle trạng thái quảng cáo
   */
  async toggleAdStatus(req, res) {
    try {
      const { id, status } = req.body;

      if (!id || status === undefined) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu thông tin bắt buộc'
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

      // Cập nhật trạng thái trong database
      const [updatedRows] = await Ad.update(
        { status: parseInt(status) },
        { 
          where: { 
            id: id,
            user_id: user.id
          }
        }
      );

      if (updatedRows === 0) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy quảng cáo'
        });
      }

      const actionText = status == 1 ? 'kích hoạt' : 'tạm dừng';
      res.json({
        success: true,
        message: `${actionText.charAt(0).toUpperCase() + actionText.slice(1)} quảng cáo thành công!`
      });

    } catch (error) {
      console.error('Error toggling ad status:', error);
      res.status(500).json({
        success: false,
        message: 'Có lỗi xảy ra khi thay đổi trạng thái quảng cáo',
        error: error.message
      });
    }
  }

  /**
   * Xóa quảng cáo
   */
  async removeAd(req, res) {
    try {
      const { id } = req.body;

      if (!id) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu ID quảng cáo'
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

      // Xóa quảng cáo từ database
      const deletedRows = await Ad.destroy({
        where: { 
          id: id,
          user_id: user.id
        }
      });

      if (deletedRows === 0) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy quảng cáo'
        });
      }

      res.json({
        success: true,
        message: 'Xóa quảng cáo thành công!'
      });

    } catch (error) {
      console.error('Error removing ad:', error);
      res.status(500).json({
        success: false,
        message: 'Có lỗi xảy ra khi xóa quảng cáo',
        error: error.message
      });
    }
  }

  /**
   * Cập nhật giá quảng cáo tự động
   */
  async updateAdPrice(req, res) {
    try {
      const { ad_id, newPrice } = req.body;

      if (!ad_id || !newPrice) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu thông tin bắt buộc'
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

      // Cập nhật giá trong database
      const [updatedRows] = await Ad.update(
        { price: parseFloat(newPrice) },
        { 
          where: { 
            ad_id: ad_id,
            user_id: user.id
          }
        }
      );

      if (updatedRows === 0) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy quảng cáo'
        });
      }

      res.json({
        success: true,
        message: 'Cập nhật giá quảng cáo thành công!'
      });

    } catch (error) {
      console.error('Error updating ad price:', error);
      res.status(500).json({
        success: false,
        message: 'Có lỗi xảy ra khi cập nhật giá quảng cáo',
        error: error.message
      });
    }
  }
}

module.exports = new PriceController();
