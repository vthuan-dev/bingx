const { DataTypes } = require('sequelize');
const { sequelize } = require('../config/database');

const AutoUnlock = sequelize.define('AutoUnlock', {
  id: {
    type: DataTypes.INTEGER,
    primaryKey: true,
    autoIncrement: true
  },
  user_id: {
    type: DataTypes.INTEGER,
    allowNull: false,
    references: {
      model: 'users',
      key: 'id'
    }
  },
  url_api_bank: {
    type: DataTypes.TEXT,
    allowNull: false
  },
  unlock_status: {
    type: DataTypes.INTEGER(1),
    defaultValue: 0
  },
  max_amount_unlock: {
    type: DataTypes.INTEGER,
    allowNull: false
  },
  delay_seconds: {
    type: DataTypes.INTEGER,
    defaultValue: 30
  },
  count_error_api_bank: {
    type: DataTypes.INTEGER,
    defaultValue: 0
  }
}, {
  tableName: 'auto_unlock',
  timestamps: true,
  createdAt: 'created_at',
  updatedAt: 'updated_at',
  indexes: [
    { fields: ['user_id'] }
  ]
});

module.exports = AutoUnlock;
