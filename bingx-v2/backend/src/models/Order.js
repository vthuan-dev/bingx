const { DataTypes } = require('sequelize');
const { sequelize } = require('../config/database');

const Order = sequelize.define('Order', {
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
  order_id: {
    type: DataTypes.STRING(32),
    allowNull: false,
    unique: true
  },
  amount: {
    type: DataTypes.INTEGER,
    allowNull: false
  },
  quantity: {
    type: DataTypes.DECIMAL(20, 8),
    allowNull: false
  },
  price: {
    type: DataTypes.DECIMAL(20, 2),
    allowNull: false
  },
  status: {
    type: DataTypes.INTEGER(1),
    defaultValue: 1
  },
  payment_info: {
    type: DataTypes.JSON,
    allowNull: true,
    defaultValue: {
      bank_name: null,
      bank_number: null,
      name: null
    }
  },
  seller_info: {
    type: DataTypes.JSON,
    allowNull: true,
    defaultValue: {
      real_name: null
    }
  },
  remaining_time: {
    type: DataTypes.INTEGER,
    defaultValue: 0
  }
}, {
  tableName: 'orders',
  timestamps: true,
  createdAt: 'created_at',
  updatedAt: 'updated_at',
  indexes: [
    { fields: ['user_id', 'status'] },
    { fields: ['order_id'] }
  ]
});

module.exports = Order;
