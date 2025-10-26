const AutoUnlock = require('../models/AutoUnlock');
const User = require('../models/User');

class AutoUnlockController {
  /**
   * Lấy cấu hình auto unlock
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async getApiSettings(req, res) {
    try {
      // Lấy user từ database
      const user = await User.findOne({ api_status: 1 }).sort({ created_at: -1 });
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy user có API key'
        });
      }

      // Lấy cấu hình auto unlock
      const autoUnlock = await AutoUnlock.findOne({ user_id: user._id });
      
      if (!autoUnlock) {
        return res.json({
          success: true,
          data: {
            url_api_bank: '',
            unlock_status: 0,
            max_amount_unlock: 0,
            delay_seconds: 30,
            count_error_api_bank: 0
          }
        });
      }

      res.json({
        success: true,
        data: {
          url_api_bank: autoUnlock.url_api_bank,
          unlock_status: autoUnlock.unlock_status,
          max_amount_unlock: autoUnlock.max_amount_unlock,
          delay_seconds: autoUnlock.delay_seconds,
          count_error_api_bank: autoUnlock.count_error_api_bank
        }
      });

    } catch (error) {
      console.error('Error in getApiSettings:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi lấy cấu hình auto unlock',
        error: error.message
      });
    }
  }

  /**
   * Thêm/cập nhật URL API bank
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async addUrlApiBank(req, res) {
    try {
      const {
        url_api_bank,
        unlock_status = 0,
        max_amount_unlock = 0,
        delay_seconds = 30
      } = req.body;

      if (!url_api_bank) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu url_api_bank'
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

      // Tìm hoặc tạo auto unlock config
      let autoUnlock = await AutoUnlock.findOne({ user_id: user._id });
      
      if (!autoUnlock) {
        autoUnlock = new AutoUnlock({
          user_id: user._id,
          url_api_bank,
          unlock_status: parseInt(unlock_status),
          max_amount_unlock: parseFloat(max_amount_unlock),
          delay_seconds: parseInt(delay_seconds),
          count_error_api_bank: 0
        });
      } else {
        autoUnlock.url_api_bank = url_api_bank;
        autoUnlock.unlock_status = parseInt(unlock_status);
        autoUnlock.max_amount_unlock = parseFloat(max_amount_unlock);
        autoUnlock.delay_seconds = parseInt(delay_seconds);
      }

      await autoUnlock.save();

      res.json({
        success: true,
        message: 'Cập nhật cấu hình auto unlock thành công',
        data: {
          url_api_bank: autoUnlock.url_api_bank,
          unlock_status: autoUnlock.unlock_status,
          max_amount_unlock: autoUnlock.max_amount_unlock,
          delay_seconds: autoUnlock.delay_seconds,
          count_error_api_bank: autoUnlock.count_error_api_bank
        }
      });

    } catch (error) {
      console.error('Error in addUrlApiBank:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi cập nhật cấu hình auto unlock',
        error: error.message
      });
    }
  }

  /**
   * Cập nhật trạng thái auto unlock
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async updateUnlockStatus(req, res) {
    try {
      const { unlock_status } = req.body;

      if (unlock_status === undefined) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu unlock_status'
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

      // Cập nhật trạng thái auto unlock
      const autoUnlock = await AutoUnlock.findOneAndUpdate(
        { user_id: user._id },
        { unlock_status: parseInt(unlock_status) },
        { new: true, upsert: true }
      );

      res.json({
        success: true,
        message: 'Cập nhật trạng thái auto unlock thành công',
        data: {
          unlock_status: autoUnlock.unlock_status
        }
      });

    } catch (error) {
      console.error('Error in updateUnlockStatus:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi cập nhật trạng thái auto unlock',
        error: error.message
      });
    }
  }

  /**
   * Cập nhật số lần lỗi API bank
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async updateErrorCount(req, res) {
    try {
      const { count_error_api_bank } = req.body;

      if (count_error_api_bank === undefined) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu count_error_api_bank'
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

      // Cập nhật số lần lỗi
      const autoUnlock = await AutoUnlock.findOneAndUpdate(
        { user_id: user._id },
        { count_error_api_bank: parseInt(count_error_api_bank) },
        { new: true, upsert: true }
      );

      res.json({
        success: true,
        message: 'Cập nhật số lần lỗi API bank thành công',
        data: {
          count_error_api_bank: autoUnlock.count_error_api_bank
        }
      });

    } catch (error) {
      console.error('Error in updateErrorCount:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi cập nhật số lần lỗi API bank',
        error: error.message
      });
    }
  }

  /**
   * Lấy tất cả cấu hình auto unlock
   * @param {Object} req - Express request object
   * @param {Object} res - Express response object
   */
  async getAllSettings(req, res) {
    try {
      // Lấy user từ database
      const user = await User.findOne({ api_status: 1 }).sort({ created_at: -1 });
      if (!user) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy user có API key'
        });
      }

      // Lấy tất cả cấu hình auto unlock
      const autoUnlock = await AutoUnlock.findOne({ user_id: user._id });
      
      if (!autoUnlock) {
        return res.json({
          success: true,
          data: {
            url_api_bank: '',
            unlock_status: 0,
            max_amount_unlock: 0,
            delay_seconds: 30,
            count_error_api_bank: 0
          }
        });
      }

      res.json({
        success: true,
        data: {
          url_api_bank: autoUnlock.url_api_bank,
          unlock_status: autoUnlock.unlock_status,
          max_amount_unlock: autoUnlock.max_amount_unlock,
          delay_seconds: autoUnlock.delay_seconds,
          count_error_api_bank: autoUnlock.count_error_api_bank
        }
      });

    } catch (error) {
      console.error('Error in getAllSettings:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi lấy tất cả cấu hình auto unlock',
        error: error.message
      });
    }
  }
}

module.exports = new AutoUnlockController();
