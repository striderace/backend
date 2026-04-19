var express = require('express');
var Validator = require('Validator');
var randomstring = require("randomstring");

var globals = require('../../../config/constants');
var common = require('../../../config/common');
var template = require('../../../config/template');
var subscription_model = require('./subscription_model');
var lang = require('../../../config/language');

app = express();
var router = express.Router();// get an instance of the express Router

/*
* get subcription
*/
router.post("/get_subscription", function (req, res) {    
    common.decryption(req.body, function (request) {
        var rules = {
           
        }
       
        const messages = {
            'required': lang[req.language]['required'],
        }
        var v = Validator.make(request, rules, messages)
        if (v.fails()) {
            var Validator_errors = v.getErrors();
            for (var key in Validator_errors) {
                error = Validator_errors[key][0];
                break;
            }
            response_data = {
                code: '0',
                message: error
            };
            common.encryption(response_data, function (responseData) {
                res.status(200);
                res.json(responseData);
            })
        }
        else {
         
            request.language = req.language;
            request.timezone = req.timezone;

            subscription_model.get_subscription(request, function (response, msg, code) {
                if (response == null) {
                    response_data = {
                        code: code,
                        message: msg
                    };
                    common.encryption(response_data, function (response) {
                        res.status(200);
                        res.json(response);
                    })
                }
                else {
                    response_data = {
                        code: code,
                        message: msg,
                        data: response
                    };
                    common.encryption(response_data, function (responseData) {
                        res.status(200);
                        res.json(responseData);
                    })
                }
            });
        }
    });
});



/*
* add subscription
*/
router.post("/add_subscription", function (req, res) {    
    common.decryption(req.body, function (request) {
        var rules = {
            subscription_id:'required',
            image:'required',
            amount:'required',
        }
       
        const messages = {
            'required': lang[req.language]['required'],
        }
        var v = Validator.make(request, rules, messages)
        if (v.fails()) {
            var Validator_errors = v.getErrors();
            for (var key in Validator_errors) {
                error = Validator_errors[key][0];
                break;
            }
            response_data = {
                code: '0',
                message: error
            };
            common.encryption(response_data, function (responseData) {
                res.status(200);
                res.json(responseData);
            })
        }
        else {
         
            request.language = req.language;
            request.timezone = req.timezone;
            request.user_id = req.user_id;

            subscription_model.add_subscription(request, function (response, msg, code) {
                if (response == null) {
                    response_data = {
                        code: code,
                        message: msg
                    };
                    common.encryption(response_data, function (response) {
                        res.status(200);
                        res.json(response);
                    })
                }
                else {
                    response_data = {
                        code: code,
                        message: msg,
                        data: response
                    };
                    common.encryption(response_data, function (responseData) {
                        res.status(200);
                        res.json(responseData);
                    })
                }
            });
        }
    });
});


module.exports = router;