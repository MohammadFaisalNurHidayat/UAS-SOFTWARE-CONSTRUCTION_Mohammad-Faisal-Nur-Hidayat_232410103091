const router = require('express').Router();
const authenticate = require('../middleware/authMiddleware');
const { createOrder, getOrders } = require('../controllers/orderController');

router.use(authenticate);
router.post('/', createOrder);
router.get('/', getOrders);

module.exports = router;
