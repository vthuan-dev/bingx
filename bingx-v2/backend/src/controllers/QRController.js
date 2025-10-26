const express = require('express');
const router = express.Router();
const QRService = require('../services/QRService');

class QRController {
  /**
   * Tạo QR cho đơn hàng
   */
  async generateOrderQR(req, res) {
    try {
      const { orderNo, contentType = 'order_code' } = req.body;

      if (!orderNo) {
        return res.status(400).json({
          success: false,
          message: 'OrderNo là bắt buộc'
        });
      }

      // Lấy thông tin đơn hàng từ BingX
      const orderDetail = await this.getOrderDetail(orderNo);
      if (!orderDetail) {
        return res.status(404).json({
          success: false,
          message: 'Không tìm thấy đơn hàng'
        });
      }

      // Tạo QR code
      const qrService = new QRService();
      const qrData = await qrService.generateOrderQR(orderDetail, contentType);

      res.json({
        success: true,
        data: qrData
      });

    } catch (error) {
      console.error('Error generating order QR:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi tạo QR',
        error: error.message
      });
    }
  }

  /**
   * Tạo QR thanh toán
   */
  async generatePaymentQR(req, res) {
    try {
      const { amount, currency, address, network, description } = req.body;

      if (!amount || !currency || !address || !network) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu thông tin bắt buộc'
        });
      }

      const qrService = new QRService();
      const qrData = await qrService.generatePaymentQR({
        amount,
        currency,
        address,
        network,
        description
      });

      res.json({
        success: true,
        data: qrData
      });

    } catch (error) {
      console.error('Error generating payment QR:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi tạo QR thanh toán',
        error: error.message
      });
    }
  }

  /**
   * Tạo VietQR
   */
  async generateVietQR(req, res) {
    try {
      const { bankName, accountNumber, amount, orderNo, contentType = 'order_code' } = req.body;

      if (!bankName || !accountNumber || !amount) {
        return res.status(400).json({
          success: false,
          message: 'Thiếu thông tin bắt buộc'
        });
      }

      const qrService = new QRService();
      const qrData = await qrService.generateVietQR({
        bankName,
        accountNumber,
        amount,
        orderNo,
        contentType
      });

      res.json({
        success: true,
        data: qrData
      });

    } catch (error) {
      console.error('Error generating VietQR:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi tạo VietQR',
        error: error.message
      });
    }
  }

  /**
   * Chuẩn hóa tên ngân hàng
   */
  async normalizeBankName(req, res) {
    try {
      const { bankName } = req.body;

      if (!bankName) {
        return res.status(400).json({
          success: false,
          message: 'Tên ngân hàng là bắt buộc'
        });
      }

      const qrService = new QRService();
      const normalizedBank = qrService.normalizeBankName(bankName);

      res.json({
        success: true,
        data: normalizedBank
      });

    } catch (error) {
      console.error('Error normalizing bank name:', error);
      res.status(500).json({
        success: false,
        message: 'Lỗi server khi chuẩn hóa tên ngân hàng',
        error: error.message
      });
    }
  }

  /**
   * Lấy thông tin đơn hàng từ BingX
   */
  async getOrderDetail(orderNo) {
    // Implementation sẽ gọi BingXService
    // Tạm thời return null
    return null;
  }
}

module.exports = new QRController();