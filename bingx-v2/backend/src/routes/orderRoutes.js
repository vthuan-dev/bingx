const express = require('express');
const router = express.Router();
const orderController = require('../controllers/OrderController');
const { requireApiAuth } = require('../middleware/requireAuth');

// Lấy danh sách đơn hàng - yêu cầu auth
router.get('/', requireApiAuth, orderController.getOrders);

// Lấy chi tiết đơn hàng - yêu cầu auth
router.get('/:orderNo', requireApiAuth, orderController.getOrderDetail);

// Thay đổi trạng thái đơn hàng - yêu cầu auth
router.post('/modify-status', requireApiAuth, orderController.modifyOrderStatus);

// Giải phóng đơn hàng - yêu cầu auth
router.post('/release', requireApiAuth, orderController.releaseOrder);

module.exports = router;
