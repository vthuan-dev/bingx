const express = require('express');
const router = express.Router();
const adController = require('../controllers/AdController');

// Lấy danh sách quảng cáo của merchant
router.get('/my-adverts', adController.getMyAdverts);

// Lấy chi tiết quảng cáo
router.get('/detail/:advertNo', adController.getAdDetail);

// Chỉnh sửa quảng cáo
router.post('/modify', adController.modifyAdvert);

// Lấy quảng cáo thị trường
router.get('/market', adController.getMarketAdverts);

// Thêm quảng cáo vào database
router.post('/add', adController.addAd);

// Xóa quảng cáo
router.delete('/:ad_id', adController.removeAd);

// Bật/tắt quảng cáo
router.patch('/:ad_id/toggle', adController.toggleAdStatus);

module.exports = router;
