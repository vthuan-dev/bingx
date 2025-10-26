const { DataTypes } = require('sequelize');
const { sequelize } = require('../config/database');

const User = sequelize.define('User', {
  id: {
    type: DataTypes.INTEGER,
    primaryKey: true,
    autoIncrement: true
  },
  api_key: {
    type: DataTypes.STRING(255),
    allowNull: false,
    unique: true
  },
  secret_key: {
    type: DataTypes.STRING(255),
    allowNull: false
  },
  api_status: {
    type: DataTypes.INTEGER(1),
    defaultValue: 0
  }
}, {
  tableName: 'users',
  timestamps: true,
  createdAt: 'created_at',
  updatedAt: 'updated_at'
});

module.exports = User;
