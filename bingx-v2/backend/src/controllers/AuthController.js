const User = require('../models/User');
const bcrypt = require('bcryptjs');
const jwt = require('jsonwebtoken');
const BingXService = require('../services/BingXService');

class AuthController {
  /**
   * Hiển thị trang đăng nhập
   */
  showLogin(req, res) {
    res.render('login', {
      title: 'Đăng nhập - BingX P2P'
    });
  }

  /**
   * Xử lý đăng nhập
   */
  async login(req, res) {
    try {
      const { api_key, secret_key } = req.body;

      if (!api_key || !secret_key) {
        return res.redirect('/login');
      }

      // Test kết nối với BingX API thật
      try {
        const bingxService = new BingXService(api_key, secret_key);
        
        // Test API bằng cách lấy danh sách đơn hàng
        const testResult = await bingxService.getOrders();
        
        if (testResult.code !== 0) {
          console.log('BingX API test failed:', testResult);
          return res.redirect('/login');
        }
        
        console.log('✅ BingX API connection successful');
        
      } catch (apiError) {
        console.log('❌ BingX API connection failed:', apiError.message);
        return res.redirect('/login');
      }

      // Tìm hoặc tạo user trong database
      let user = await User.findOne({
        where: { api_key }
      });

      if (!user) {
        // Tạo user mới nếu chưa có
        user = await User.create({
          api_key,
          secret_key,
          api_status: 1
        });
        console.log('✅ Created new user for API key');
      } else {
        // Cập nhật secret key nếu có thay đổi
        if (user.secret_key !== secret_key) {
          await user.update({ secret_key, api_status: 1 });
          console.log('✅ Updated user secret key');
        }
      }

      // Tạo session
      req.session.userId = user.id;
      req.session.user = {
        id: user.id,
        api_key: user.api_key,
        api_status: user.api_status
      };

      req.flash('success_msg', 'Kết nối BingX API thành công!');
      res.redirect('/');

    } catch (error) {
      console.error('Login error:', error);
      res.redirect('/login');
    }
  }

  /**
   * Đăng xuất
   */
  logout(req, res) {
    req.session.destroy((err) => {
      if (err) {
        console.error('Logout error:', err);
      }
      res.redirect('/');
    });
  }

  /**
   * Hiển thị trang profile
   */
  async showProfile(req, res) {
    try {
      const user = await User.findByPk(req.session.user.id);
      
      res.render('profile', {
        title: 'Profile - BingX P2P',
        user: user
      });
    } catch (error) {
      console.error('Profile error:', error);
      req.flash('error_msg', 'Có lỗi xảy ra khi tải profile');
      res.redirect('/');
    }
  }

  /**
   * Cập nhật profile
   */
  async updateProfile(req, res) {
    try {
      const { api_key, secret_key, api_status } = req.body;
      const userId = req.session.user.id;

      const updateData = {};
      if (api_key) updateData.api_key = api_key;
      if (secret_key) updateData.secret_key = secret_key;
      if (api_status !== undefined) updateData.api_status = parseInt(api_status);

      await User.update(updateData, {
        where: { id: userId }
      });

      // Cập nhật session nếu cần
      if (api_key) {
        req.session.user.api_key = api_key;
      }
      if (api_status !== undefined) {
        req.session.user.api_status = parseInt(api_status);
      }

      req.flash('success_msg', 'Cập nhật profile thành công!');
      res.redirect('/profile');

    } catch (error) {
      console.error('Update profile error:', error);
      req.flash('error_msg', 'Có lỗi xảy ra khi cập nhật profile');
      res.redirect('/profile');
    }
  }

  /**
   * Tạo user mới (admin function)
   */
  async createUser(req, res) {
    try {
      const { api_key, secret_key, api_status = 0 } = req.body;

      if (!api_key || !secret_key) {
        return res.status(400).json({
          success: false,
          message: 'API Key và Secret Key là bắt buộc'
        });
      }

      // Kiểm tra user đã tồn tại
      const existingUser = await User.findOne({
        where: { api_key }
      });

      if (existingUser) {
        return res.status(400).json({
          success: false,
          message: 'API Key đã tồn tại'
        });
      }

      // Tạo user mới
      const newUser = await User.create({
        api_key,
        secret_key,
        api_status: parseInt(api_status)
      });

      res.json({
        success: true,
        message: 'Tạo user thành công',
        data: {
          id: newUser.id,
          api_key: newUser.api_key,
          api_status: newUser.api_status
        }
      });

    } catch (error) {
      console.error('Create user error:', error);
      res.status(500).json({
        success: false,
        message: 'Có lỗi xảy ra khi tạo user',
        error: error.message
      });
    }
  }
}

module.exports = new AuthController();
