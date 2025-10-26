const { body, validationResult } = require('express-validator');

const validate = (req, res, next) => {
  const errors = validationResult(req);
  if (!errors.isEmpty()) {
    return res.status(400).json({
      success: false,
      message: 'Dữ liệu không hợp lệ',
      errors: errors.array()
    });
  }
  next();
};

// Validation rules for orders
const validateOrderStatus = [
  body('orderNo').notEmpty().withMessage('OrderNo là bắt buộc'),
  body('action').isInt({ min: 1, max: 3 }).withMessage('Action phải là số từ 1-3'),
  validate
];

// Validation rules for ads
const validateAdvert = [
  body('advertNo').isInt().withMessage('AdvertNo phải là số'),
  body('price').optional().isFloat({ min: 0 }).withMessage('Price phải là số dương'),
  body('minPerOrderAmount').optional().isFloat({ min: 0 }).withMessage('MinPerOrderAmount phải là số dương'),
  body('maxPerOrderAmount').optional().isFloat({ min: 0 }).withMessage('MaxPerOrderAmount phải là số dương'),
  validate
];

// Validation rules for QR generation
const validateQR = [
  body('orderNo').notEmpty().withMessage('OrderNo là bắt buộc'),
  body('contentType').optional().isIn(['order_code', 'default']).withMessage('ContentType không hợp lệ'),
  validate
];

// Validation rules for auto unlock
const validateAutoUnlock = [
  body('url_api_bank').isURL().withMessage('URL API bank không hợp lệ'),
  body('unlock_status').optional().isInt({ min: 0, max: 1 }).withMessage('Unlock status phải là 0 hoặc 1'),
  body('max_amount_unlock').optional().isFloat({ min: 0 }).withMessage('Max amount unlock phải là số dương'),
  body('delay_seconds').optional().isInt({ min: 1, max: 300 }).withMessage('Delay seconds phải từ 1-300'),
  validate
];

module.exports = {
  validate,
  validateOrderStatus,
  validateAdvert,
  validateQR,
  validateAutoUnlock
};
