const express = require('express');
const router = express.Router();
const authController = require('../controllers/AuthController');

// Hiển thị trang đăng nhập
router.get('/login', authController.showLogin);

// Xử lý đăng nhập
router.post('/login', authController.login);

// Đăng xuất
router.get('/logout', authController.logout);

// Hiển thị profile
router.get('/profile', authController.showProfile);

// Cập nhật profile
router.post('/profile', authController.updateProfile);

// API: Tạo user mới
router.post('/api/users', authController.createUser);

module.exports = router;
