require('dotenv').config();
const express = require('express');
const sequelize = require('./config/db');
const authRoutes = require('./routes/auth');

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

app.use('/api/auth', authRoutes);
app.get('/health', (_, res) => res.json({ service: 'user-service', status: 'ok' }));

sequelize.sync({ alter: true })
  .then(() => {
    app.listen(process.env.PORT || 3001, () =>
      console.log(`[User Service] Running on port ${process.env.PORT || 3001}`)
    );
  })
  .catch(err => {
    console.error('[User Service] DB connection failed:', err.message);
    process.exit(1);
  });
