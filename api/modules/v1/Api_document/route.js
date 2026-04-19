var express = require('express');
var bodyParser = require('body-parser');
var path = require('path');
var common = require('../../../config/common');
var globals = require('../../../config/constants');
var user_model = require('../User/user_model');
app = express();
var router = express.Router();
  //set the template engine ejs
  app.set('view engine', 'ejs')
  router.get('/', (req, res) => {
    res.render(path.join(__dirname+'/view/api_doc.ejs'), { globals: globals })
  })
  router.get('/code', (req, res) => {
    res.render(path.join(__dirname+'/view/reference_code.ejs'), { globals: globals })
  })
  router.get('/user_list', (req, res) => {
    user_model.api_user_list(function(response){
      res.render(path.join(__dirname+'/view/user_list.ejs'), { data: response })
    })
  })
module.exports = router;