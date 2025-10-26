const express = require('express');
const router = express.Router();
const autoUnlockController = require('../controllers/AutoUnlockController');

// Lấy cấu hình auto unlock
router.get('/api-settings', autoUnlockController.getApiSettings);

// Thêm/cập nhật URL API bank
router.post('/add-url-api-bank', autoUnlockController.addUrlApiBank);

// Cập nhật trạng thái auto unlock
router.post('/update-unlock-status', autoUnlockController.updateUnlockStatus);

// Cập nhật số lần lỗi API bank
router.post('/update-error-count', autoUnlockController.updateErrorCount);

// Lấy tất cả cấu hình auto unlock
router.get('/all-settings', autoUnlockController.getAllSettings);

module.exports = router;
