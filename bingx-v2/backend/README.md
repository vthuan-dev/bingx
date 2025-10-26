# BingX P2P Trading System - Backend

Hệ thống backend Node.js cho BingX P2P Trading, chuyển đổi từ PHP sang Node.js với kiến trúc MVC.

## 🚀 Tính năng

- **BingX API Integration** - Tích hợp đầy đủ với BingX OpenAPI
- **Order Management** - Quản lý đơn hàng real-time
- **Advertisement Management** - Quản lý quảng cáo P2P
- **QR Code Generation** - Tạo mã QR cho thanh toán
- **Auto Unlock System** - Hệ thống tự động mở khóa
- **Database Models** - MongoDB với Mongoose ODM

## 📁 Cấu trúc dự án

```
backend/
├── src/
│   ├── controllers/     # API Controllers
│   ├── models/         # Database Models
│   ├── services/       # Business Logic
│   ├── routes/         # Express Routes
│   ├── middleware/     # Custom Middleware
│   ├── config/         # Configuration
│   └── app.js         # Main Application
├── package.json
└── README.md
```

## 🛠️ Cài đặt

### Yêu cầu hệ thống
- Node.js >= 16.0.0
- MongoDB >= 4.4
- Redis (optional, cho caching)

### Cài đặt dependencies
```bash
npm install
```

### Cấu hình environment
```bash
cp env.example .env
```

Chỉnh sửa file `.env`:
```env
# Database
MONGODB_URI=mongodb://localhost:27017/bingx_p2p

# JWT
JWT_SECRET=your-super-secret-jwt-key

# BingX API
BINGX_API_KEY=your-bingx-api-key
BINGX_SECRET_KEY=your-bingx-secret-key

# Server
PORT=3001
NODE_ENV=development
```

### Chạy ứng dụng
```bash
# Development
npm run dev

# Production
npm start
```

## 📚 API Endpoints

### Orders
- `GET /api/orders` - Lấy danh sách đơn hàng
- `GET /api/orders/:orderNo` - Lấy chi tiết đơn hàng
- `POST /api/orders/modify-status` - Thay đổi trạng thái đơn hàng
- `POST /api/orders/release` - Giải phóng đơn hàng

### Advertisements
- `GET /api/ads/my-adverts` - Lấy quảng cáo của merchant
- `GET /api/ads/detail/:advertNo` - Lấy chi tiết quảng cáo
- `POST /api/ads/modify` - Chỉnh sửa quảng cáo
- `GET /api/ads/market` - Lấy quảng cáo thị trường
- `POST /api/ads/add` - Thêm quảng cáo
- `DELETE /api/ads/:ad_id` - Xóa quảng cáo
- `PATCH /api/ads/:ad_id/toggle` - Bật/tắt quảng cáo

### QR Codes
- `POST /api/qr/order` - Tạo QR cho đơn hàng
- `POST /api/qr/payment` - Tạo QR thanh toán
- `POST /api/qr/vietqr` - Tạo VietQR
- `POST /api/qr/normalize-bank` - Chuẩn hóa tên ngân hàng

### Auto Unlock
- `GET /api/auto-unlock/api-settings` - Lấy cấu hình auto unlock
- `POST /api/auto-unlock/add-url-api-bank` - Thêm URL API bank
- `POST /api/auto-unlock/update-unlock-status` - Cập nhật trạng thái
- `POST /api/auto-unlock/update-error-count` - Cập nhật số lần lỗi
- `GET /api/auto-unlock/all-settings` - Lấy tất cả cấu hình

## 🔧 Development

### Scripts
```bash
npm run dev      # Development với nodemon
npm start        # Production
npm test         # Chạy tests
```

### Database Migration
```bash
# Import từ MySQL sang MongoDB
npm run migrate
```

## 🔒 Security

- **Helmet.js** - Security headers
- **Rate Limiting** - Giới hạn requests
- **Input Validation** - Validate dữ liệu đầu vào
- **CORS** - Cross-origin resource sharing
- **JWT** - JSON Web Token authentication

## 📊 Monitoring

- Health check: `GET /health`
- Logs được ghi vào console
- Error handling toàn diện

## 🚀 Deployment

### Docker
```bash
docker build -t bingx-p2p-backend .
docker run -p 3001:3001 bingx-p2p-backend
```

### PM2
```bash
npm install -g pm2
pm2 start src/app.js --name bingx-backend
```

## 📝 Changelog

### v1.0.0
- ✅ Chuyển đổi hoàn toàn từ PHP sang Node.js
- ✅ Kiến trúc MVC
- ✅ MongoDB integration
- ✅ BingX API services
- ✅ QR code generation
- ✅ Auto unlock system
- ✅ Security middleware
- ✅ Rate limiting
- ✅ Input validation

## 🤝 Contributing

1. Fork repository
2. Tạo feature branch
3. Commit changes
4. Push to branch
5. Tạo Pull Request

## 📄 License

MIT License
