require('dotenv').config();
const User = require('./src/models/User');
const { sequelize } = require('./src/config/database');

async function createRealUser() {
  try {
    await sequelize.authenticate();
    console.log('Database connection successful.');

    // Tạo user với API key thật của bạn
    const realUser = await User.create({
      api_key: 'USZv4OASuDJKhDKqUffwu3A9jYdVEHH5iJsg4S7mgaEtRSHvQoIrgq08LJkJTvS3ZiumWFsY7TaEYU1w',
      secret_key: 'P2lzTlk5UJ87Icp76qJwonJKNMS0WVNJsTGrM8TMkSEXhH63fNIqFPcU487tvvGvDpBTCcFj0u86odk7zorBw',
      api_status: 1,
      created_at: new Date(),
      updated_at: new Date()
    });

    console.log('✅ Đã tạo user với API key thật:', realUser.id);
    console.log('API Key:', realUser.api_key);
    console.log('Secret Key:', realUser.secret_key);
  } catch (error) {
    if (error.name === 'SequelizeUniqueConstraintError') {
      console.log('✅ User với API key này đã tồn tại');
    } else {
      console.error('❌ Lỗi khi tạo user:', error.message);
    }
  } finally {
    await sequelize.close();
    console.log('✅ Hoàn thành');
  }
}

createRealUser();
