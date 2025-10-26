require('dotenv').config();
const User = require('./src/models/User');
const bcrypt = require('bcryptjs');
const { sequelize } = require('./src/config/database');

async function createTestUser() {
  try {
    await sequelize.authenticate();
    console.log('Database connection successful.');

    // Tạo user test với API key thật
    const testUser = await User.create({
      api_key: 'test-api-key-12345',
      secret_key: 'test-secret-key-67890',
      api_status: 1,
      created_at: new Date(),
      updated_at: new Date()
    });

    console.log('✅ Đã tạo user test:', testUser.id);
    console.log('API Key:', testUser.api_key);
    console.log('Secret Key:', testUser.secret_key);
  } catch (error) {
    console.error('❌ Lỗi khi tạo user test:', error);
  } finally {
    await sequelize.close();
    console.log('✅ Hoàn thành');
  }
}

createTestUser();
