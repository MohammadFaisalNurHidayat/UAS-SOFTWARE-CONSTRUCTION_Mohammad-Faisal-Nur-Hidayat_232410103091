require('dotenv').config();
const express = require('express');
const sequelize = require('./config/db');
const orderRoutes = require('./routes/orders');

// Import OrderItem agar relasi terdefinisi sebelum sync
require('./models/OrderItem');

const app = express();

// CORS — agar frontend bisa akses API
app.use((req, res, next) => {
  res.header('Access-Control-Allow-Origin', '*');
  res.header('Access-Control-Allow-Headers', 'Content-Type, Authorization');
  res.header('Access-Control-Allow-Methods', 'GET, POST, PUT, DELETE, OPTIONS');
  if (req.method === 'OPTIONS') return res.sendStatus(204);
  next();
});

app.use(express.json());

app.use('/api/orders', orderRoutes);
app.get('/health', (_, res) => res.json({ service: 'order-service', status: 'ok' }));

sequelize.sync({ alter: true })
  .then(() => {
    app.listen(process.env.PORT || 3002, () =>
      console.log(`[Order Service] Running on port ${process.env.PORT || 3002}`)
    );
  })
  .catch(err => {
    console.error('[Order Service] DB connection failed:', err.message);
    process.exit(1);
  });
