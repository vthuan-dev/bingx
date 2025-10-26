const User = require('../models/User');

// Middleware kiểm tra authentication cho web routes
const requireAuth = async (req, res, next) => {
  try {
    // Kiểm tra session
    if (!req.session || !req.session.userId) {
      return res.redirect('/login');
    }

    // Kiểm tra user có tồn tại không
    const user = await User.findByPk(req.session.userId);
    if (!user) {
      req.session.destroy();
      return res.redirect('/login');
    }

    // Kiểm tra API key có hợp lệ không
    if (!user.api_key || !user.secret_key || user.api_status !== 1) {
      return res.redirect('/login');
    }

    // Lưu user vào request để sử dụng trong controllers
    req.user = user;
    next();
  } catch (error) {
    console.error('Auth middleware error:', error);
    return res.redirect('/login');
  }
};

// Middleware kiểm tra authentication cho API routes
const requireApiAuth = async (req, res, next) => {
  try {
    const authHeader = req.headers.authorization;
    
    if (!authHeader || !authHeader.startsWith('Bearer ')) {
      return res.status(401).json({
        success: false,
        message: 'Token không hợp lệ'
      });
    }

    const token = authHeader.substring(7);
    
    // Decode JWT token (simple implementation)
    const jwt = require('jsonwebtoken');
    const decoded = jwt.verify(token, process.env.JWT_SECRET || 'bingx-secret-key');
    
    const user = await User.findByPk(decoded.userId);
    if (!user || user.api_status !== 1) {
      return res.status(401).json({
        success: false,
        message: 'Token không hợp lệ hoặc tài khoản bị vô hiệu hóa'
      });
    }

    req.user = user;
    next();
  } catch (error) {
    console.error('API Auth middleware error:', error);
    return res.status(401).json({
      success: false,
      message: 'Token không hợp lệ'
    });
  }
};

// Middleware kiểm tra session cho API routes (không redirect)
const requireSessionAuth = async (req, res, next) => {
  try {
    // Kiểm tra session
    if (!req.session || !req.session.userId) {
      return res.status(401).json({
        success: false,
        message: 'Chưa đăng nhập'
      });
    }

    // Kiểm tra user có tồn tại không
    const user = await User.findByPk(req.session.userId);
    if (!user) {
      req.session.destroy();
      return res.status(401).json({
        success: false,
        message: 'Tài khoản không tồn tại'
      });
    }

    // Kiểm tra API key có hợp lệ không
    if (!user.api_key || !user.secret_key || user.api_status !== 1) {
      return res.status(401).json({
        success: false,
        message: 'API key không hợp lệ'
      });
    }

    // Lưu user vào request để sử dụng trong controllers
    req.user = user;
    next();
  } catch (error) {
    console.error('Session auth middleware error:', error);
    return res.status(500).json({
      success: false,
      message: 'Lỗi server'
    });
  }
};

module.exports = {
  requireAuth,
  requireApiAuth,
  requireSessionAuth
};
