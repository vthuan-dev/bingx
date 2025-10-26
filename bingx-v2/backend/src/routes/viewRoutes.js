const express = require('express');
const router = express.Router();
const { requireAuth } = require('../middleware/requireAuth');

// Home page - yêu cầu auth
router.get('/', requireAuth, (req, res) => {
  res.render('index', {
    title: 'Trang chủ - BingX P2P Trading System',
    user: req.user
  });
});

// Orders page - yêu cầu auth
router.get('/orders', requireAuth, (req, res) => {
  res.render('orders', {
    title: 'Quản lý đơn hàng - BingX P2P',
    user: req.user
  });
});

// Ads page - yêu cầu auth
router.get('/ads', requireAuth, (req, res) => {
  res.render('ads', {
    title: 'Quản lý quảng cáo - BingX P2P',
    user: req.user
  });
});

// QR page - yêu cầu auth
router.get('/qr', requireAuth, (req, res) => {
  res.render('qr', {
    title: 'Tạo mã QR - BingX P2P',
    user: req.user
  });
});

// Auto Unlock page - yêu cầu auth
router.get('/auto-unlock', requireAuth, (req, res) => {
  res.render('auto-unlock', {
    title: 'Cấu hình Auto Unlock - BingX P2P',
    user: req.user
  });
});

// Price Management page - yêu cầu auth
router.get('/price', requireAuth, (req, res) => {
  res.render('price', {
    title: 'Quản lý giá - BingX P2P',
    user: req.user
  });
});

// Login page - không yêu cầu auth
router.get('/login', (req, res) => {
  // Nếu đã đăng nhập, redirect về trang chủ
  if (req.session && req.session.userId) {
    return res.redirect('/');
  }
  res.render('login', {
    title: 'Đăng nhập - BingX P2P'
  });
});

// Profile page - yêu cầu auth
router.get('/profile', requireAuth, (req, res) => {
  res.render('profile', {
    title: 'Profile - BingX P2P',
    user: req.user
  });
});

module.exports = router;
