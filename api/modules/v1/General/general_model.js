var con = require('../../../config/database');
var globals = require('../../../config/constants');
var common = require('../../../config/common');
var template = require('../../../config/template');
var user_model = require('../User/user_model');
var emailTemplate = require('../../../config/template');

var asyncLoop = require('node-async-loop');

var lang = require('../../../config/language');

var General = {

    /* Send OTP */
    send_otp: function (params, callback) {
        
        common.randomOtpGenerator(function (randomotp) {

            var response = {
                otp: randomotp,
            }
            callback(response, lang[params.language]['text_verify_phone_email'].replace(/{field}/, params.country_code + params.phone), '4');


        })

    },

    send_email: function (req, callback) {
        common.randomOtpGenerator(function (randomotp) {
            /** send email */
            var data = {
                otp: randomotp
            };

            emailTemplate.otp_verify(data, function (emailTemplate) {
                common.send_mail(req.email, "OTP Verification", emailTemplate,randomotp, function (isSend) {
                    callback(data, lang[req.language]['text_verify_phone_email'].replace(/{field}/, req.email), '4');
                });
            });
        });
    },



    /*Update Device Info*/
    update_device: function (user_id, params, callback) {
        /*Generate token*/
        // var token = Math.round((new Date()).getTime() / 100) + user_id + randomstring.generate(24);

        var device_params = {
            language: params.language,
            timezone: (params.timezone != undefined) ? params.timezone : '',
            currency: (params.currency != undefined) ? params.currency : '',
            device_id: (params.device_id != undefined) ? params.device_id : '',
            device_type: (params.device_type != undefined) ? params.device_type : '',
            uuid: (params.uuid != undefined) ? params.uuid : '',
            os_version: (params.os_version != undefined) ? params.os_version : '',
            app_version: (params.app_version != undefined) ? params.app_version : '',
            version_name: (params.version_name != undefined) ? params.version_name : '',
            device_name: (params.device_name != undefined) ? params.device_name : '',
            model_name: (params.model_name != undefined) ? params.model_name : '',
            ip: (params.ip != undefined) ? params.ip : '',
        };
        // if(params.request_type != undefined && params.request_type == "Login")
        //     device_params.token = token;
        con.query("UPDATE tbl_user_device SET ? WHERE user_id = '" + user_id + "'", device_params, function (err, result, fields) {
            if (!err) {
                user_model.get_user(user_id ,function(data){
                    callback(data, lang[params.language]['text_updatedevice_success'], '1');
                });
            } else {
                callback(null, lang[req.language]['text_rest_mysql_query_error'], '0');
            }
        });
    },


    /* Contact us */
    contact_us: function (req, callback) {
        var params = {
            user_id: req.user_id,
            fullname: req.fullname,
            subject: req.subject,
            email: req.email,
            message: req.message,
            status: 'Pending',
        };
        con.query('INSERT INTO tbl_contact_us SET ?', params, function (err, result, fields) {
            if (!err) {
                /*Sent email pending*/
                callback(result, lang[req.language]['text_contactus_success'], '1');
            } else {
                callback(null, lang[req.language]['text_rest_mysql_query_error'], '0');
            }
        });
    },

    /* notification count */
    notification_count: function (req, callback) {
        con.query(`SELECT COUNT(id) as total_unread_message FROM tbl_notification WHERE receiver_id = '${req.user_id}' AND status = 'Unread';`, function (err, result, fields) {
            if (!err) {
                if(result.length > 0){
                    callback(result[0], lang[req.language]['text_rest_notification_count_found'], '1');
                }else{
                    callback(null, lang[req.language]['text_rest_notification_count_notfound'], '2');
                }
            } else {
                callback(null, lang[req.language]['text_rest_mysql_query_error'], '0');
            }
        });
    },

    /* Notification list */
    notification_list: function (req, callback) {

        con.query(`SELECT * FROM tbl_notification WHERE receiver_id = ${req.user_id} ORDER BY insertdate DESC LIMIT ${req.page},${req.per_page};`, function (err, result) {
            if (!err) {
                if (result != '') {

                    /*---- Update status "Read"------*/
                    con.query("UPDATE tbl_notification SET ? WHERE receiver_id = '" + req.user_id + "'", { "status": "1" });

                    callback(result, lang[req.language]['text_notification_found'], '1');
                } else {
                    callback(null, lang[req.language]['text_notification_not_found'], '2');
                }
            } else {
                callback(null, lang[req.language]['text_rest_mysql_query_error'], '0');
            }
        });
    },


    /* new_offer_notify */
    new_offer_notify: function (req, callback) {

        con.query(`SELECT user_id 
        FROM tbl_booking 
        WHERE property_id IN (SELECT id FROM tbl_property WHERE property_owner_id = '${req.owner_id}') GROUP BY user_id;`, function (err, result, fields) {
            if (!err) {
                asyncLoop(result, function (item, next) {
                    /*Send push notification customer side */
                    common.get_info({ 'reference_id': '0', 'reference_type': 'New_offer' }, function (new_offer) {

                        var push_message = `Your latest offer is here.`;

                        var push_message = {
                            title: globals.app_name,
                            message: push_message,
                            reference_id: '0',
                            notification_type: 'New_offer'
                        }

                        const push_data = {
                            alert: { title: globals.app_name, body: push_message.message },
                            custom: {
                                title: globals.app_name,
                                body: push_message.message,
                                message: push_message,
                                reference_id: '0',
                                notification_type: 'New_offer',
                            },
                            topic: globals.bundle_id,
                            priority: 'high'
                        };
                        var notification_params = {
                            add_notification: 'Yes',
                            reference_id: '0',
                            sender_id: req.owner_id,
                            receiver_id: item.user_id,
                            notification_type: 'New_offer',
                            message: push_message.message,
                        }
                        common.send_notification(push_data, notification_params);
                    });

                    next();


                }, function () {
                    callback(result, lang[req.language]['text_notification_found'], '1');
                });
            } else {
                callback(null, lang[req.language]['text_rest_mysql_query_error'], '0');
            }
        });
    },

    get_faq:function(req,callback){
        con.query(`SELECT * FROM tbl_faq WHERE status = 'Active'`,function(err,result){
            if(!err){
                if(result.length > 0){
                    callback(result,lang[req.language]['api_data_found'], '1');
                }else{
                    callback(null,lang[req.language]['api_no_data'], '0');
                }
            }else{  
                callback(null,lang[req.language]['text_rest_mysql_query_error'],'0');
            }
        });
    },

    check_sub:function(callback){
        con.query(`SELECT id , user_id , per FROM tbl_subscription_request where curdate() = date(end_date) AND status = 'Active';`,function(err,result){
            if(result.length > 0){
                //Send push notification
                var title = 'subscription expired';
                var notification = {
                    reference_id: result[0].user_id,
                    sender_id: '0',
                    sender_type: '1',
                    receiver_id: result[0].user_id,
                    receiver_type: '1',
                    others: result[0].id,
                    notification_type: 'subscription_expired',
                    message: "Your subscription has ended❗ To continue enjoying our services, please renew your subscription.",       
                    title: 'subscription expired',
                    notification_for: 1,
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
                    add_notification:'Yes',
                }
                // console.log("done");
                /* Send notification to customer */
                common.send_push_notification(notification_params); 
                con.query("UPDATE tbl_subscription_request SET status = 'Expire' WHERE id = '" + result[0].id + "'", function (err, result, fields) {
                    con.query(`UPDATE tbl_user SET percentage = percentage - ${result[0].per} WHERE id = '${result[0].id}'`, function (err, result, fields) {
                        callback('1');
                    });
                })
            }else{
                callback('0');
            }
        });
        
    },


}
module.exports = General;