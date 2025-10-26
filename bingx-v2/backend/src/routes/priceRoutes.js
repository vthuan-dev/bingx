const express = require('express');
const router = express.Router();
const priceController = require('../controllers/PriceController');

// Thêm quảng cáo với giá tự động
router.post('/add', priceController.addAdWithPrice);

// Lấy danh sách quảng cáo theo loại
router.get('/list', priceController.getAdsByType);

// Toggle trạng thái quảng cáo
router.post('/toggle-status', priceController.toggleAdStatus);

// Xóa quảng cáo
router.post('/remove', priceController.removeAd);

// Cập nhật giá quảng cáo
router.post('/update-price', priceController.updateAdPrice);

module.exports = router;
