var express = require('express');
var Validator = require('Validator');
var randomstring = require("randomstring");

var globals = require('../../../config/constants');
var common = require('../../../config/common');
var template = require('../../../config/template');
var general_model = require('./general_model');
var lang = require('../../../config/language');

app = express();
var router = express.Router();// get an instance of the express Router



/*
* Get encryption
*/
router.post("/get_encryption",function(req,res){
    common.encryption(req.body,function(response){
        res.status(200);
        res.json(response);
    })
});

/*
* Get decryption
*/
router.post("/get_decryption",function(req,res){
    common.decryption(req.body,function(response){
        res.status(200);
        res.json(response);
    })
});


/*
* Get key list
*/
router.post("/get_keys_list",function(req,res){
    
    common.decryption(req.body,function(request){
            request.user_id = req.user_id;
            request.language = req.language;
            common.get_keys_list(request,function(response,msg,code){
                if(response == null){
                    response_data = {
                        code: code,
                        message: msg
                    };
                    common.encryption(response_data,function(response){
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
                    common.encryption(response_data,function(responseData){
                        res.status(200);
                        res.json(responseData);
                    })
                }
            });
       
    });
});

/*
* Send OTP
*/
router.post("/send_otp",function(req,res){
    common.decryption(req.body,function(request){
        var rules = {
            country_code : 'required',
            phone : 'required'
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
            common.encryption(response_data,function(responseData){
                res.status(200);
                res.json(responseData);
            })
        }
        else{
            request.language = req.language;
            general_model.send_otp(request,function(response,msg,code){
                if (response == null) {
                    response_data = {
                        code: code,
                        message: msg
                    };
                    common.encryption(response_data,function(response){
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
                    common.encryption(response_data,function(responseData){
                        res.status(200);
                        res.json(responseData);
                    })
                }
            });
        }
    });
});


/*
* Send OTP
*/
router.post("/send_email",function(req,res){

    common.decryption(req.body,function(request){
        var rules = {
            email : 'required'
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
            common.encryption(response_data,function(responseData){
                res.status(200);
                res.json(responseData);
            })
        }
        else{
            request.language = req.language;
            general_model.send_email(request,function(response,msg,code){
                if (response == null) {
                    response_data = {
                        code: code,
                        message: msg
                    };
                    common.encryption(response_data,function(response){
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
                    common.encryption(response_data,function(responseData){
                        res.status(200);
                        res.json(responseData);
                    })
                }
            });
        }
    });
});



/*
* contact us
*/
router.post("/contact_us", function(req,res){
    common.decryption(req.body,function(request){
        var rules = {
            fullname: 'required',
            subject: 'required',
            email: 'required',
            message: 'required',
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
            common.encryption(response_data,function(responseData){
                res.status(200);
                res.json(responseData);
            })
        }
        else
        {
            request.user_id = req.user_id;
            request.language = req.language;
            general_model.contact_us(request,function(response,msg,code){
                if (response == null) {
                    response_data = {
                        code: code,
                        message: msg
                    };
                    common.encryption(response_data,function(response){
                        res.status(200);
                        res.json(response);
                    })
                }
                else {
                    response_data = {
                        code: code,
                        message: msg
                    };
                    common.encryption(response_data,function(responseData){
                        res.status(200);
                        res.json(responseData);
                    })
                }
            });
        }
    });
});



/*Send notification*/
// router.post("/send_notification",function(req,res){
//     common.decryption(req.body,function(request){
//         var rules = {
//             receiver_id: 'required',
//             sender_id: 'required',
//             reference_id: 'required',
//             message: 'required',
//             flag: 'required',
//             add_notification: 'required',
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
//             common.encryption(response_data,function(responseData){
//                 res.status(200);
//                 res.json(responseData);
//             })
//         }
//         else
//         {
//             var push_msg = 'New Notification';


//             //Send push notification
//             var title = (request.title != undefined) ? request.title :globals.app_name;
//             var push_message = {
//                 title: title, 
//                 message: push_msg,
//                 reference_id: request.reference_id,
//                 notification_type: request.flag
//             }
            

//             const push_data = {
//                 alert: { title: title, body: push_message.message},
//                 custom: { 
//                     title: title, 
//                     body: push_message.message,
//                     message: push_message,
//                     reference_id: push_message.reference_id,
//                     notification_type: request.flag,
//                     property_id: (request.property_id != undefined) ? request.property_id : '0'
//                 },
//                 priority: 'high',
//                 topic: globals.bundle_id,
//             };
            
//             var notification_params = {
//                 add_notification: request.add_notification,
//                 reference_id: push_message.reference_id,
//                 sender_id: request.sender_id,
//                 receiver_id: request.receiver_id,
//                 notification_type: request.flag,
//                 message: push_message.message,
//             }            
            
//             common.send_notification(push_data, notification_params);
//             response_data = {
//                 code: '1',
//                 message: lang[req.language]['text_user_send_notification_success']
//             };
//             common.encryption(response_data,function(response){
//                 res.status(200);
//                 res.json(response);
//             }); 
//          }
//     });
// });



/*
* notification count
*/
router.post("/notification_count", function(req,res){
    common.decryption(req.body,function(request){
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
            common.encryption(response_data,function(responseData){
                res.status(200);
                res.json(responseData);
            })
        }
        else
        {
            request.user_id = req.user_id;
            request.language = req.language;
            
            general_model.notification_count(request,function(response,msg,code){
                if (response == null) {
                    response_data = {
                        code: code,
                        message: msg
                    };
                    common.encryption(response_data,function(response){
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
                    common.encryption(response_data,function(responseData){
                        res.status(200);
                        res.json(responseData);
                    })
                }
            });
        }
    });
});



/*
* notification listing
*/
router.post("/notification_list", function(req,res){
    common.decryption(req.body,function(request){
        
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
            common.encryption(response_data,function(responseData){
                res.status(200);
                res.json(responseData);
            })
        }
        else
        {
            request.user_id = req.user_id;
            request.language = req.language;
            if(request.page == undefined || request.page < 1)
            {
                request.page = 1;
            }
            request.per_page = globals.per_page  
            request.page = (request.page - 1) * request.per_page;
            
            general_model.notification_list(request,function(response,msg,code){
                if (response == null) {
                    response_data = {
                        code: code,
                        message: msg
                    };
                    common.encryption(response_data,function(response){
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
                    common.encryption(response_data,function(responseData){
                        res.status(200);
                        res.json(responseData);
                    })
                }
            });
        }
    });
});



/*
* get faq
*/
router.post("/get_faq",function(req,res){
    common.decryption(req.body,function(request){
       
            request.user_id = req.user_id;
            request.language = req.language;
            general_model.get_faq(request,function(response,msg,code){
                if(response == null){
                    response_data = {
                        code: code,
                        message: msg
                    };
                    common.encryption(response_data,function(response){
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
                    common.encryption(response_data,function(responseData){
                        res.status(200);
                        res.json(responseData);
                    })
                }
            });
        
    });
});



/*
* Update device
*/
router.post("/update_device",function(req,res){
    common.decryption(req.body,function(request){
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
            common.encryption(response_data,function(responseData){
                res.status(200);
                res.json(responseData);
            })
        }
        else
        {
            request.user_id = req.user_id;
            request.language = req.language;
            general_model.update_device(req.user_id ,request,function(response,msg,code){
                if(response == null){
                    response_data = {
                        code: code,
                        message: msg
                    };
                    common.encryption(response_data,function(response){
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
                    common.encryption(response_data,function(responseData){
                        res.status(200);
                        res.json(responseData);
                    })
                }
            });
        }
    });
});


/*Send notification*/
router.post("/send_notification",function(req,res){
    
    common.decryption(req.body,function(request){
        
        var rules = {
            receiver_id: 'required',
            sender_id: 'required',
            reference_id: 'required',
            message: 'required',
            notification_type: 'required',
            add_notification: 'required',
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
            common.encryption(response_data,function(responseData){
                res.status(200);
                res.json(responseData);
            })
        }
        else
        {
            // common.send_noti();
            // return;

            //Send push notification
            var title = (request.title != undefined) ? request.title : globals.app_name;
            var notification = {
                reference_id: request.reference_id,
                sender_id: request.sender_id,
                sender_type: '1',
                receiver_id: request.receiver_id,
                receiver_type: '1',
                others: request.others ? request.others : '',
                notification_type: request.notification_type,
                message: request.message,       
                notification_for: '0',                                     
                status: "0",
            };
            
            //Send push notification
            const push_data = {
                alert: { title: title, body: notification.message}, 
                custom: { 
                    title: globals.app_name, 
                    body: notification.message,
                    message: {
                        title: globals.app_name, 
                        message: notification.message,
                        reference_id: notification.reference_id,
                        flag: notification.notification_type
                    },
                    reference_id: notification.reference_id,
                    flag: notification.notification_type
                },
                topic: globals.bundle_id,
            };
            var notification_params = {
                user_id: notification.receiver_id,
                user_type: notification.receiver_type,
                notification: notification,
                push_data: push_data,
                add_notification: request.add_notification,
            }
            // console.log("done");
            /* Send notification to customer */
            common.send_push_notification(notification_params);    
            // response_data = {
            //     code: '1',
            //     message: 'notification sent successfully',
                
            // };
            // common.encryption(response_data,function(response){
            //     res.status(200);
            //     res.json(response);
            // }); 
         }
    });
});


module.exports = router;