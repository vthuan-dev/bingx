const express = require('express');
const router = express.Router();
const qrController = require('../controllers/QRController');
const { requireSessionAuth } = require('../middleware/requireAuth');

// Tạo mã QR cho đơn hàng
router.post('/order', requireSessionAuth, qrController.generateOrderQR);

// Tạo mã QR cho thanh toán
router.post('/payment', requireSessionAuth, qrController.generatePaymentQR);

// Alias cho /payment để tương thích với frontend
router.post('/generate', requireSessionAuth, qrController.generatePaymentQR);

// Tạo VietQR cho ngân hàng
router.post('/vietqr', qrController.generateVietQR);

// Chuẩn hóa tên ngân hàng
router.post('/normalize-bank', qrController.normalizeBankName);

module.exports = router;
