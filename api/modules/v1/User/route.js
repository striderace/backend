var express = require('express');
var Validator = require('Validator');
var randomstring = require("randomstring");

var globals = require('../../../config/constants');
var common = require('../../../config/common');
var template = require('../../../config/template');
var user_model = require('./user_model');
var lang = require('../../../config/language');

app = express();
var router = express.Router();// get an instance of the express Router

/*
* Customer login
*/
router.post("/login", function (req, res) {    
    common.decryption(req.body, function (request) {
        var rules = {
            device_id: 'required',
            device_type: 'required',
            // email: 'required',
            password: 'required',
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

            user_model.login(request, function (response, msg, code) {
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
* Customer signup 
*/
router.post("/signup", function (req, res) {

    common.decryption(req.body, function (request) {
        var rules = {
            email: 'required',
            fullname: 'required',
            device_type: 'required',
            device_id: 'required',
            password: 'required',
        }
       
        const messages = {
            'required': lang[req.language]['required'],
            'email': lang[req.language]['email'],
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
            var unique_key = { };

            if (request.email != undefined && request.email != '')
                unique_key.email = request.email;
            if (request.country_code != undefined && request.country_code != '' && request.phone != undefined && request.phone != ''){
                unique_key.country_code = request.country_code;
                unique_key.phone = request.phone;
            }
            user_model.check_duplication(unique_key, 'add', req.user_id, req.language, function (response, msg, code) {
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
                    request.language = req.language;
                    request.timezone = req.timezone;
                    user_model.add_user(request, function (response, msg, code) {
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
        }
    });
});


/*
* check_duplication 
*/
router.post("/check_duplication", function (req, res) {

    common.decryption(req.body, function (request) {
        var rules = {
           email: 'required',
           country_code: 'required',
           phone: 'required',
        }

        const messages = {
            'required': lang[req.language]['required'],
            'email': lang[req.language]['email'],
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
            var unique_key = { };
            if (request.email != undefined && request.email != '')
                unique_key.email = request.email;
            if (request.country_code != undefined && request.country_code != '' && request.phone != undefined && request.phone != ''){
                unique_key.country_code = request.country_code;
                unique_key.phone = request.phone;
            }
            user_model.check_duplication(unique_key, 'add', req.user_id, req.language, function (response, msg, code) {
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
* check_referral_reward
*/
router.post("/check_referral_reward", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {
            sub_id: "required"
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
            // request.user_id = req.user_id;
            
            request.language = req.language;
            user_model.check_referral_reward(request, function (response, msg, code) {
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
                        message: msg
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
* Get user detail
*/
router.post("/get_user", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {}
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
            var user_id = req.user_id;
            user_model.get_user(user_id, function (response, msg, code) {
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
                        code: '1',
                        message: lang[req.language]['text_user_detail_found'],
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
* Edit user profile
*/
router.post("/edit_profile", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {
            country_code: 'required',
            phone: 'required',
            email: 'required',
            fullname: 'required',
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

            request.user_id = req.user_id;
            request.language = req.language;
            var unique_key = { };
            if (request.email != undefined && request.email != '')
                unique_key.email = request.email;
            if (request.phone != undefined && request.phone != ''){
                unique_key.country_code = request.country_code;
                unique_key.phone = parseInt(request.phone);
            }
            user_model.check_duplication(unique_key, 'edit', request.user_id, req.language, function (response, msg, code) {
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
                    user_model.edit_profile(request, function (response, msg, code) {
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
        }
    });
});

/*
* Change password
*/
router.post("/change_password", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {
            old_password: 'required',
            new_password: 'required',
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
            request.user_id = req.user_id;
            
            request.language = req.language;
            user_model.change_password(request, function (response, msg, code) {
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
                        message: msg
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
* Update device details
*/
router.post("/update_device", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {
            device_id: 'required',
            device_type: 'required',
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

            var user_id = req.user_id;
            common.update_device(user_id, request, function (response, msg, code) {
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
                        message: msg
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
 * Logout
*/
router.post("/logout", function (req, res) {
    common.decryption(req.body, function (request) {
        request.user_id = req.user_id;
        
        request.language = req.language;
        user_model.logout(request, function (response, msg, code) {
            response_data = {
                code: code,
                message: msg,
            };
            common.encryption(response_data, function (responseData) {
                res.status(200);
                res.json(responseData);
            })
        });
    });
});


/*
 * Check duplication for Forgot password
*/
router.post("/check_duplication_for_forgot", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {
            country_code: 'required',
            phone: 'required',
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
            user_model.check_forgot(request, function (response, msg, code) {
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
 * Forgot password
*/
router.post("/forgot_password", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {
            // country_code: 'required',
            // phone: 'required',
            email: 'required',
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
            user_model.forgot_password(request, function (response, msg, code) {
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
 * Reset password
*/
router.post("/reset_password", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {
            new_password: 'required',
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
            request.user_id = req.user_id;
            
            request.language = req.language;
            user_model.reset_password(request, function (response, msg, code) {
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
                        message: msg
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
 * Delete Account
*/
router.post("/delete_account", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {
            // user_id: 'required',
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
            request.user_id = req.user_id;
            
            request.language = req.language;
            user_model.delete_account(request, function (response, msg, code) {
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
                        message: msg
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
 * Add Bank
*/
router.post("/add_update_bank", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {
            bank_name: 'required',
            account_number: 'required',
            account_holder_name: 'required',
            iban_number: 'required'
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
            request.user_id = req.user_id;
            
            request.language = req.language;
            user_model.add_bank(request, function (response, msg, code) {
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
 * Add payment option
*/
router.post("/add_payment_option", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {
            // nagad: 'required',
            // bkash: 'required'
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
            request.user_id = req.user_id;
            
            request.language = req.language;
            user_model.add_payment_option(request, function (response, msg, code) {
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
 * Add Step
*/
// router.post("/add_step", function (req, res) {
//     common.decryption(req.body, function (request) {
//         var rules = {
//             total_step: 'required'
//         }
//         const messages = {
//             'required': lang[req.language]['required'],
//         }
//         var v = Validator.make(request, rules, messages)
//         if (v.fails()) {
//             var Validator_errors = v.getErrors();
//             for (var key in Validator_errors) {
//                 error = Validator_errors[key][0];
//                 break;
//             }
//             response_data = {
//                 code: '0',
//                 message: error
//             };
//             common.encryption(response_data, function (responseData) {
//                 res.status(200);
//                 res.json(responseData);
//             })
//         }
//         else {
//             request.user_id = req.user_id;
            
//             request.language = req.language;
//             user_model.add_step(request, function (response, msg, code) {
//                 if (response == null) {
//                     response_data = {
//                         code: code,
//                         message: msg
//                     };
//                     common.encryption(response_data, function (response) {
//                         res.status(200);
//                         res.json(response);
//                     })
//                 }
//                 else {
//                     response_data = {
//                         code: code,
//                         message: msg,
//                         data: response
//                     };
//                     common.encryption(response_data, function (responseData) {
//                         res.status(200);
//                         res.json(responseData);
//                     })
//                 }
//             });
//         }
//     });
// });

router.post("/add_step", async function (req, res) {
    try {
        common.decryption(req.body, async function (request) {
            const rules = { total_step: 'required' };
            const messages = {
                'required': lang[req.language]['required'],
            }

            var v = Validator.make(request, rules, messages);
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
                return common.encryption(response_data, function (responseData) {
                    res.status(200).json(responseData);
                });
            }

            request.user_id = req.user_id;
            request.language = req.language;

            try {
                const { response, msg, code } = await user_model.add_step(request);

                response_data = { code, message: msg };
                if (response) response_data.data = response;

                common.encryption(response_data, function (responseData) {
                    res.status(200).json(responseData);
                });

            } catch (error) {
                response_data = {
                    code: '0',
                    message: lang[req.language]['text_rest_something_went_wrong']
                };
                common.encryption(response_data, function (responseData) {
                    res.status(200).json(responseData);
                });
            }
        });

    } catch (err) {
        res.status(500).json({ code: '0', message: 'Internal Server Error' });
    }
});


/*
 * Today step and avaiable bal
*/
router.post("/total_step_n_earn", function (req, res) {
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
            request.user_id = req.user_id;
            
            request.language = req.language;
            user_model.total_step_n_earn(request, function (response, msg, code) {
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
 * get admin bank detail
*/
router.post("/get_admin_bank", function (req, res) {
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
            request.user_id = req.user_id;
            
            request.language = req.language;
            user_model.get_admin_bank(request, function (response, msg, code) {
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
 * do kyc
*/
router.post("/do_kyc", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {
            fullname:'required',
            country_code:'required',
            phone:'required',
            country:'required',
            address:'required',
            dob:'required',
            upload_doc:'required',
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
            request.user_id = req.user_id;
             
            request.language = req.language;
            user_model.do_kyc(request, function (response, msg, code) {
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
 * send withdraw request
*/
router.post("/send_withdraw_request", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {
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
            request.user_id = req.user_id;
             
            request.language = req.language;
            user_model.send_withdraw_request(request, function (response, msg, code) {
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
 * withdraw log
*/
router.post("/get_withdraw_log", function (req, res) {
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
            request.user_id = req.user_id;
             
            request.language = req.language;

            if(request.page == undefined || request.page < 1)
                {
                    request.page = 1;
                }
            request.per_page = globals.per_page  
            request.page = (request.page - 1) * request.per_page;
            user_model.get_withdraw_log(request, function (response, msg, code) {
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
 * referral log
*/
router.post("/get_referral_log", function (req, res) {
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
            request.user_id = req.user_id;
             
            request.language = req.language;

            if(request.page == undefined || request.page < 1)
                {
                    request.page = 1;
                }
            request.per_page = globals.per_page  
            request.page = (request.page - 1) * request.per_page;
            user_model.get_referral_log(request, function (response, msg, code) {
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
 * user sub log
*/
router.post("/get_user_sub", function (req, res) {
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
            request.user_id = req.user_id;
             
            request.language = req.language;

            if(request.page == undefined || request.page < 1)
                {
                    request.page = 1;
                }
            request.per_page = globals.per_page  
            request.page = (request.page - 1) * request.per_page;
            
            user_model.get_user_sub(request, function (response, msg, code) {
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
 * get user step
*/
router.post("/get_user_step", function (req, res) {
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
            request.user_id = req.user_id;
             
            request.language = req.language;

            if(request.page == undefined || request.page < 1)
                {
                    request.page = 1;
                }
            request.per_page = globals.per_page  
            request.page = (request.page - 1) * request.per_page;
            
            user_model.get_user_step(request, function (response, msg, code) {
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
 * get sub by amount
*/
router.post("/get_sub_by_amount", function (req, res) {
    common.decryption(req.body, function (request) {
        var rules = {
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
            request.user_id = req.user_id;  
            request.language = req.language;
            
            user_model.get_sub_by_amount(request, function (response, msg, code) {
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