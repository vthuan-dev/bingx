require('dotenv').config();
const User = require('./src/models/User');
const bcrypt = require('bcryptjs');

async function createSampleUser() {
  try {
    // Kiểm tra xem đã có user chưa
    const existingUser = await User.findOne({
      where: { api_status: 1 }
    });

    if (existingUser) {
      console.log('✅ User đã tồn tại:', existingUser.id);
      return existingUser;
    }

    // Tạo user mẫu
    const hashedPassword = await bcrypt.hash('123456', 10);
    
    const user = await User.create({
      api_key: '9FAp3ASluuKnYy8KMu35UWwXxUuCvO966OXdH9GT9ZW0Eu5P0rE3jzV4Dt3xijNAw3E0wq0Xf8emkkFyPj4XA',
      secret_key: 'P2lzTlk5UJ87Icp76qJwonJKNMS0WVNJsTGrM8TMkSEXhH63fNIqFPcU487tvvGvDpBTCcFj0u86odk7zorBw',
      api_status: 1,
      password: hashedPassword
    });

    console.log('✅ Đã tạo user mẫu:', user.id);
    return user;

  } catch (error) {
    console.error('❌ Lỗi khi tạo user mẫu:', error);
    throw error;
  }
}

// Chạy function nếu file được gọi trực tiếp
if (require.main === module) {
  createSampleUser()
    .then(() => {
      console.log('✅ Hoàn thành tạo user mẫu');
      process.exit(0);
    })
    .catch((error) => {
      console.error('❌ Lỗi:', error);
      process.exit(1);
    });
}

module.exports = createSampleUser;
