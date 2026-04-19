var express = require('express');
var router = express.Router();
/*Load routing files*/
var user = require('./User/route');
var general = require('./General/route');
var subscription = require('./Subscription/route');


/* Token Check */
var common = require('./../../config/common');

/*Use common files*/
router.use('/', common.validate_token);

/*Use routing files*/
router.use('/user', user);
router.use('/general', general);
router.use('/subscription', subscription);


module.exports = router;