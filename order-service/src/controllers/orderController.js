const axios = require('axios');
const sequelize = require('../config/db');
const Order = require('../models/Order');
const OrderItem = require('../models/OrderItem');

const createOrder = async (req, res) => {
  const { items } = req.body; // [{ productId: 1, quantity: 2 }, ...]
  const authHeader = req.headers['authorization'];

  if (!items?.length) {
    return res.status(400).json({ error: 'items cannot be empty' });
  }

  const t = await sequelize.transaction();

  try {
    let totalPrice = 0;
    const resolvedItems = [];

    // Validasi produk via HTTP ke Product Service — ini inti dari inter-service communication
    for (const item of items) {
      const { data: product } = await axios.get(
        `${process.env.PRODUCT_SERVICE_URL}/api/products/${item.productId}`,
        {
          headers: { Authorization: authHeader }, // Forward JWT dari client
          timeout: 5000,
        }
      );

      if (product.stock < item.quantity) {
        await t.rollback();
        return res.status(409).json({
          error: `Insufficient stock for product: ${product.name} (available: ${product.stock})`,
        });
      }

      totalPrice += parseFloat(product.price) * item.quantity;
      resolvedItems.push({
        product_id: item.productId,
        quantity: item.quantity,
        price_at_purchase: product.price,
      });
    }

    const order = await Order.create(
      {
        user_id: req.user.userId,
        total_price: totalPrice.toFixed(2),
        status: 'pending',
      },
      { transaction: t }
    );

    await OrderItem.bulkCreate(
      resolvedItems.map(i => ({ ...i, order_id: order.id })),
      { transaction: t }
    );

    await t.commit();

    res.status(201).json({
      orderId: order.id,
      totalPrice: order.total_price,
      status: order.status,
      itemCount: resolvedItems.length,
    });
  } catch (err) {
    await t.rollback();

    // Error dari Axios (Product Service)
    if (err.response) {
      return res.status(err.response.status).json({
        error: `Product Service error: ${err.response.data?.error || 'Unknown error'}`,
      });
    }

    // Network error: service unreachable atau timeout
    if (err.code === 'ECONNREFUSED' || err.code === 'ETIMEDOUT') {
      return res.status(503).json({ error: 'Product Service is unavailable' });
    }

    res.status(500).json({ error: 'Internal server error' });
  }
};

const getOrders = async (req, res) => {
  try {
    const orders = await Order.findAll({
      where: { user_id: req.user.userId },
      include: [{ model: OrderItem, as: 'items' }],
      order: [['createdAt', 'DESC']],
    });
    res.json(orders);
  } catch {
    res.status(500).json({ error: 'Internal server error' });
  }
};

module.exports = { createOrder, getOrders };
